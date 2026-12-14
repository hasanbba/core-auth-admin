<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use App\Roles\RoleCsvImport;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RoleCsvImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Role import tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    private function superAdmin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('import-admin', 'correct-horse-1')->create();

        RoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->value('id'),
                'scope_id' => ResourceScope::query()->value('id'),
            ],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );

        return $user;
    }

    private function csvFile(string $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('roles.csv', $contents);
    }

    public function test_user_without_roles_permission_cannot_preview_an_import(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('import-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)
            ->post('/admin/roles/import/preview', ['file' => $this->csvFile("role_key,status,permissions\nfield_clerk,active,core.user.read\n")])
            ->assertForbidden();

        $this->assertFalse(Role::query()->where('role_key', 'field_clerk')->exists());
    }

    public function test_preview_reports_each_row_and_writes_nothing(): void
    {
        $admin = $this->superAdmin();
        $before = Role::query()->count();

        $csv = "role_key,status,permissions\n"
            ."field_clerk,active,core.user.read\n"
            ."super_admin,active,core.user.read\n"
            ."bad key,active,core.user.read\n"
            ."unknown_perm_role,active,no.such.permission\n"
            ."field_clerk,active,core.user.read\n";

        $this->actingAs($admin)->post('/admin/roles/import/preview', ['file' => $this->csvFile($csv)])
            ->assertRedirect()
            ->assertSessionHas('role_import', fn (array $report) => $report['counts'] === ['create' => 1, 'skip' => 1, 'error' => 3]
                && $report['rows'][0]['result'] === 'create'
                && $report['rows'][1]['result'] === 'skip'
                && str_contains($report['rows'][2]['message'], 'Invalid role key')
                && str_contains($report['rows'][3]['message'], 'Unknown permission: no.such.permission')
                && str_contains($report['rows'][4]['message'], 'more than once'));

        $this->assertSame($before, Role::query()->count());
    }

    public function test_a_file_cannot_grant_a_protected_permission(): void
    {
        // DEC-060: only the protected Super Admin role may hold core.audit.read.
        $admin = $this->superAdmin();
        $before = Role::query()->count();

        $this->actingAs($admin)->post('/admin/roles/import/preview', [
            'file' => $this->csvFile("role_key,status,permissions\nfield_clerk,active,core.audit.read\n"),
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/roles/import')->assertRedirect('/admin/roles');

        $this->assertSame($before, Role::query()->count());
        $this->assertFalse(Role::query()->where('role_key', 'field_clerk')->exists());
    }

    public function test_an_earlier_capability_key_is_refused_with_its_replacement_named(): void
    {
        $admin = $this->superAdmin();
        $before = Role::query()->count();

        $this->actingAs($admin)->post('/admin/roles/import/preview', [
            'file' => $this->csvFile("role_key,status,permissions\nfield_clerk,active,users.view\nmanager_x,active,users.manage\n"),
        ])
            ->assertRedirect()
            ->assertSessionHas('role_import', fn (array $report) => $report['counts'] === ['create' => 0, 'skip' => 0, 'error' => 2]
                && str_contains($report['rows'][0]['message'], 'has been replaced. Use: core.user.read.')
                && str_contains($report['rows'][1]['message'], 'core.user.create, core.user.update, core.user.status.manage, core.user.invite'));

        $this->assertSame($before, Role::query()->count());
    }

    public function test_apply_creates_only_the_reviewed_rows_with_their_permissions_and_is_audited(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/admin/roles/import/preview', [
            'file' => $this->csvFile("\xEF\xBB\xBFrole_key,status,permissions\nfield_clerk,disabled,core.user.read;core.settings.read\n"),
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/roles/import')->assertRedirect('/admin/roles');

        $role = Role::query()->where('role_key', 'field_clerk')->firstOrFail();
        $this->assertSame(Role::STATUS_DISABLED, $role->status);
        $this->assertFalse((bool) $role->protected_flag);
        $this->assertEqualsCanonicalizing(
            ['core.settings.read', 'core.user.read'],
            $role->permissions()->pluck('capability_key')->all(),
        );

        $event = AuditEvent::query()->where('event_key', 'role.imported')->firstOrFail();
        $this->assertSame(1, json_decode((string) $event->context, true)['created']);
    }

    public function test_apply_without_a_preview_creates_nothing(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/admin/roles/import')->assertRedirect('/admin/roles');

        $this->assertFalse(Role::query()->where('role_key', 'field_clerk')->exists());
        $this->assertFalse(AuditEvent::query()->where('event_key', 'role.imported')->exists());
    }

    public function test_a_previewed_permission_is_checked_again_at_import_time(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/admin/roles/import/preview', [
            'file' => $this->csvFile("role_key,status,permissions\nfield_clerk,active,core.user.read\n"),
        ])->assertRedirect();

        // A key taken after the preview must be skipped, not overwritten.
        Role::query()->create(['role_key' => 'field_clerk', 'status' => Role::STATUS_ACTIVE, 'protected_flag' => false]);

        $this->actingAs($admin)->post('/admin/roles/import')->assertRedirect('/admin/roles');

        $this->assertSame(1, Role::query()->where('role_key', 'field_clerk')->count());
        $this->assertSame(0, Role::query()->where('role_key', 'field_clerk')->firstOrFail()->permissions()->count());
    }

    public function test_parser_rejects_a_wrong_header_and_too_many_rows(): void
    {
        $parser = app(RoleCsvImport::class);

        $this->assertStringContainsString('first row must be exactly', (string) $parser->parse("key,status\na,b\n")['error']);

        $rows = "role_key,status,permissions\n";
        for ($i = 0; $i <= RoleCsvImport::MAX_ROWS; $i++) {
            $rows .= 'role_'.$i.",active,\n";
        }

        $this->assertStringContainsString('at most 100 rows', (string) $parser->parse($rows)['error']);
    }
}
