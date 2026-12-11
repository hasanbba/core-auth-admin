<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Plugin;
use App\Models\PluginVersion;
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

class PluginUninstallTest extends TestCase
{
    use RefreshDatabase;

    private string $pluginsRoot;

    private string $stagingRoot;

    private string $zipPath;

    private User $admin;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Plugin uninstall tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-uninstall-plugins-'.bin2hex(random_bytes(6));
        $this->stagingRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-uninstall-staging-'.bin2hex(random_bytes(6));
        mkdir($this->stagingRoot);
        config(['psd.plugins_path' => $this->pluginsRoot, 'psd.staging_path' => $this->stagingRoot]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-uninstall-zip-');

        $this->seed(RbacSeeder::class);
        $this->admin = $this->userWithRole('uninstall-boss', Role::SUPER_ADMIN);
    }

    protected function tearDown(): void
    {
        if (isset($this->zipPath)) {
            @unlink($this->zipPath);
        }
        if (isset($this->stagingRoot) && is_dir($this->stagingRoot)) {
            (new \App\Plugins\PluginStaging($this->stagingRoot))->cleanup(0);
            @rmdir($this->stagingRoot);
        }
        if (isset($this->pluginsRoot) && is_dir($this->pluginsRoot)) {
            $this->removeTree($this->pluginsRoot);
        }

        parent::tearDown();
    }

    private function removeTree(string $path): void
    {
        foreach (array_diff(scandir($path) ?: [], ['.', '..']) as $item) {
            $child = $path.DIRECTORY_SEPARATOR.$item;
            is_dir($child) ? $this->removeTree($child) : @unlink($child);
        }
        @rmdir($path);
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

    /** Verifies and installs a package through the page, and returns the report it produced. */
    private function installPackage(): array
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath)['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($this->admin)->post('/admin/plugins/packages/verify', [
            'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
        ])->assertSessionHasNoErrors();

        $report = session('package_report');

        $this->actingAs($this->admin)->post('/admin/plugins/packages/install', [
            'staging_id' => $report['staging_id'],
            'digest' => $report['digest'],
        ])->assertSessionHasNoErrors();

        return $report;
    }

    public function test_user_without_manage_permission_cannot_uninstall(): void
    {
        $viewer = $this->userWithRole('uninstall-plain', null);

        $this->actingAs($viewer)->delete('/admin/plugins/branch-tools/install')->assertForbidden();
    }

    public function test_uninstall_removes_files_and_keeps_the_records(): void
    {
        $report = $this->installPackage();
        $folder = $this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools';
        $this->assertDirectoryExists($folder);

        $this->actingAs($this->admin)
            ->delete('/admin/plugins/branch-tools/install')
            ->assertSessionHas('status', 'Uninstalled branch-tools. Its data and history are kept.')
            ->assertSessionHasNoErrors();

        // Files are removed from the plugins folder.
        $this->assertDirectoryDoesNotExist($folder);

        // Records are kept: identity, version, digest and intent stay; the state changes.
        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_UNINSTALLED_RETAINED, $plugin->technical_state);
        $this->assertSame(Plugin::INTENT_DISABLED, $plugin->administrative_intent);

        $version = PluginVersion::query()->where('plugin_id', $plugin->id)->firstOrFail();
        $this->assertSame(PluginVersion::STATE_UNINSTALLED_RETAINED, $version->registration_state);
        $this->assertSame($report['digest'], $version->package_digest);

        $event = AuditEvent::query()->where('event_key', 'plugin.uninstalled')->firstOrFail();
        $this->assertSame('plugin:branch-tools', $event->subject_ref);
    }

    public function test_uninstalled_plugin_stays_visible_on_the_page_without_a_folder(): void
    {
        $this->installPackage();
        $this->actingAs($this->admin)->delete('/admin/plugins/branch-tools/install');

        $this->actingAs($this->admin)->get('/admin/plugins')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Plugins/Index')
                ->has('plugins', 1)
                ->where('plugins.0.key', 'branch-tools')
                ->where('plugins.0.state', Plugin::STATE_UNINSTALLED_RETAINED)
                ->where('plugins.0.valid', false)
            );
    }

    public function test_enabled_plugin_must_be_disabled_before_uninstall(): void
    {
        $this->installPackage();
        $this->actingAs($this->admin)->patch('/admin/plugins/branch-tools/intent', ['intent' => 'enabled']);

        $this->actingAs($this->admin)
            ->delete('/admin/plugins/branch-tools/install')
            ->assertSessionHasErrors(['plugin' => 'Disable the plugin before uninstalling it.']);

        $this->assertDirectoryExists($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
        $this->assertSame(
            Plugin::STATE_INSTALLED_INACTIVE,
            Plugin::query()->where('plugin_key', 'branch-tools')->value('technical_state'),
        );
    }

    public function test_only_installed_plugins_can_be_uninstalled(): void
    {
        $this->actingAs($this->admin)
            ->delete('/admin/plugins/no-such-plugin/install')
            ->assertSessionHasErrors(['plugin' => 'Only installed plugins can be uninstalled.']);
    }

    public function test_retained_plugin_reinstall_with_a_rebuilt_package_is_refused(): void
    {
        // A rebuilt package has a new signature and digest, so it is not the retained package (LT-11).
        $this->installPackage();
        $this->actingAs($this->admin)->delete('/admin/plugins/branch-tools/install')->assertSessionHasNoErrors();

        $publicKey = PluginPackageBuilder::build($this->zipPath)['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($this->admin)->post('/admin/plugins/packages/verify', [
            'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
        ]);
        $report = session('package_report');

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $report['digest'],
            ])
            ->assertSessionHasErrors(['package' => 'This version was retained with a different package. Only the same package can be reinstalled.']);

        $this->assertDirectoryDoesNotExist($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
    }
}
