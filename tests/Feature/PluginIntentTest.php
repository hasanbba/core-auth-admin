<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Plugin;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PluginIntentTest extends TestCase
{
    use RefreshDatabase;

    private string $root;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Plugin intent tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-intent-'.bin2hex(random_bytes(6));
        mkdir($this->root);
        config(['psd.plugins_path' => $this->root]);

        $this->writePlugin('branch-tools', ['key' => 'branch-tools', 'name' => 'Branch tools', 'version' => '1.0.0']);
        $this->writePlugin('broken-plugin', ['key' => 'other-key', 'name' => 'Broken', 'version' => '1.0.0']);

        $this->seed(RbacSeeder::class);
    }

    protected function tearDown(): void
    {
        if (isset($this->root) && is_dir($this->root)) {
            foreach (glob($this->root.DIRECTORY_SEPARATOR.'*', GLOB_ONLYDIR) as $dir) {
                @unlink($dir.DIRECTORY_SEPARATOR.'plugin.json');
                @rmdir($dir);
            }
            @rmdir($this->root);
        }

        parent::tearDown();
    }

    private function writePlugin(string $folder, array $manifest): void
    {
        mkdir($this->root.DIRECTORY_SEPARATOR.$folder);
        file_put_contents(
            $this->root.DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.'plugin.json',
            json_encode($manifest),
        );
    }

    private function userWithRole(string $username, ?string $roleKey): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, 'correct-horse-1')->create();

        if ($roleKey !== null) {
            RoleAssignment::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'role_id' => Role::query()->where('role_key', $roleKey)->value('id'),
                    'scope_id' => ResourceScope::query()->value('id'),
                ],
                ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
            );
        }

        return $user;
    }

    public function test_user_without_manage_permission_cannot_change_intent(): void
    {
        $viewer = $this->userWithRole('intent-plain', null);

        $this->actingAs($viewer)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => 'enabled'])
            ->assertForbidden();

        $this->assertSame(0, Plugin::query()->count());
    }

    public function test_admin_records_enabled_intent_with_audit_and_no_side_effects(): void
    {
        $admin = $this->userWithRole('intent-boss', Role::SUPER_ADMIN);
        $before = scandir($this->root.DIRECTORY_SEPARATOR.'branch-tools');

        $this->actingAs($admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => 'enabled'])
            ->assertSessionHas('status', 'Intent recorded. Nothing was installed, activated or run.');

        $this->assertSame(
            'enabled',
            Plugin::query()->where('plugin_key', 'branch-tools')->value('administrative_intent'),
        );
        $this->assertSame($before, scandir($this->root.DIRECTORY_SEPARATOR.'branch-tools'));

        $event = AuditEvent::query()->where('event_key', 'plugin.intent_changed')->firstOrFail();
        $this->assertSame('plugin:branch-tools', $event->subject_ref);
        $this->assertStringContainsString('"to":"enabled"', (string) $event->context);
    }

    public function test_repeating_the_same_intent_writes_no_audit(): void
    {
        $admin = $this->userWithRole('intent-repeat', Role::SUPER_ADMIN);

        $this->actingAs($admin)->patch('/admin/plugins/branch-tools/intent', ['intent' => 'disabled'])
            ->assertSessionHas('status', 'No change.');

        $this->assertSame(0, AuditEvent::query()->where('event_key', 'plugin.intent_changed')->count());
    }

    public function test_invalid_manifest_and_unknown_plugin_are_not_found(): void
    {
        $admin = $this->userWithRole('intent-404', Role::SUPER_ADMIN);

        $this->actingAs($admin)->patch('/admin/plugins/broken-plugin/intent', ['intent' => 'enabled'])->assertNotFound();
        $this->actingAs($admin)->patch('/admin/plugins/no-such-plugin/intent', ['intent' => 'enabled'])->assertNotFound();

        $this->assertSame(0, Plugin::query()->count());
    }

    public function test_unknown_intent_value_is_rejected(): void
    {
        $admin = $this->userWithRole('intent-bad', Role::SUPER_ADMIN);

        $this->actingAs($admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => 'activate'])
            ->assertSessionHasErrors('intent');
    }

    public function test_page_shows_stored_intent_and_manage_controls_for_admin(): void
    {
        $admin = $this->userWithRole('intent-page', Role::SUPER_ADMIN);
        Plugin::query()->create([
            'plugin_key' => 'branch-tools',
            'technical_state' => Plugin::STATE_DISCOVERED,
            'applicability' => Plugin::APPLICABILITY_NOT_REQUIRED,
            'administrative_intent' => Plugin::INTENT_ENABLED,
        ]);

        $this->actingAs($admin)->get('/admin/plugins')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Plugins/Index')
                ->where('canManage', true)
                ->has('plugins', 2)
                ->where('plugins.0.intent', 'enabled')
            );
    }
}
