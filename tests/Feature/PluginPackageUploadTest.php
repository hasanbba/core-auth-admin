<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Support\PluginPackageBuilder;
use Tests\TestCase;

class PluginPackageUploadTest extends TestCase
{
    use RefreshDatabase;

    private string $pluginsRoot;

    private string $zipPath;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Package upload tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-upload-'.bin2hex(random_bytes(6));
        mkdir($this->pluginsRoot);
        config(['psd.plugins_path' => $this->pluginsRoot]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-upload-zip-');

        $this->seed(RbacSeeder::class);
    }

    protected function tearDown(): void
    {
        // setUp may skip before these are set, so check before touching them.
        if (isset($this->zipPath)) {
            @unlink($this->zipPath);
        }
        if (isset($this->pluginsRoot) && is_dir($this->pluginsRoot)) {
            @rmdir($this->pluginsRoot);
        }

        parent::tearDown();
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

    private function upload(): UploadedFile
    {
        return new UploadedFile($this->zipPath, 'branch-tools.zip', 'application/zip', null, true);
    }

    public function test_user_without_manage_permission_cannot_verify_packages(): void
    {
        $viewer = $this->userWithRole('pkg-plain', null);
        $publicKey = PluginPackageBuilder::build($this->zipPath)['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($viewer)
            ->post('/admin/plugins/packages/verify', ['package' => $this->upload()])
            ->assertForbidden();
    }

    public function test_trusted_package_is_reported_and_not_installed(): void
    {
        $admin = $this->userWithRole('pkg-boss', Role::SUPER_ADMIN);
        $publicKey = PluginPackageBuilder::build($this->zipPath)['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($admin)
            ->post('/admin/plugins/packages/verify', ['package' => $this->upload()])
            ->assertSessionHas('package_report.key', 'branch-tools')
            ->assertSessionHas('package_report.digest', hash_file('sha256', $this->zipPath))
            ->assertSessionHasNoErrors();

        $this->assertSame([], array_values(array_diff(scandir($this->pluginsRoot), ['.', '..'])));

        $event = AuditEvent::query()->where('event_key', 'plugin.package_verified')->firstOrFail();
        $this->assertSame('plugin:branch-tools', $event->subject_ref);
    }

    public function test_untrusted_package_is_rejected_with_audit(): void
    {
        $admin = $this->userWithRole('pkg-reject', Role::SUPER_ADMIN);
        PluginPackageBuilder::build($this->zipPath, ['publisher' => 'stranger']);
        config(['psd.plugin_publishers' => []]);

        $this->actingAs($admin)
            ->post('/admin/plugins/packages/verify', ['package' => $this->upload()])
            ->assertSessionHasErrors(['package' => 'The publisher is not in the trust store.']);

        $event = AuditEvent::query()->where('event_key', 'plugin.package_rejected')->firstOrFail();
        $this->assertSame('failure', $event->outcome);
    }

    public function test_non_zip_upload_is_rejected_by_validation(): void
    {
        $admin = $this->userWithRole('pkg-text', Role::SUPER_ADMIN);
        file_put_contents($this->zipPath, 'plain text');

        $this->actingAs($admin)
            ->post('/admin/plugins/packages/verify', ['package' => $this->upload()])
            ->assertSessionHasErrors('package');
    }
}
