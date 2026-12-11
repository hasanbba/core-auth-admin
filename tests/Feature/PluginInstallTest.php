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

class PluginInstallTest extends TestCase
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
            $this->markTestSkipped('Plugin install tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-install-plugins-'.bin2hex(random_bytes(6));
        $this->stagingRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-install-staging-'.bin2hex(random_bytes(6));
        mkdir($this->stagingRoot);
        config(['psd.plugins_path' => $this->pluginsRoot, 'psd.staging_path' => $this->stagingRoot]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-install-zip-');

        $this->seed(RbacSeeder::class);
        $this->admin = $this->userWithRole('install-boss', Role::SUPER_ADMIN);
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

    /** Builds a package, trusts its publisher, verifies it through the page, and returns the report. */
    private function verifiedReport(array $options = []): array
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, $options)['publicKey'];
        config(['psd.plugin_publishers' => [($options['publisher'] ?? 'acme') => $publicKey]]);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/verify', [
                'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
            ])
            ->assertSessionHasNoErrors();

        return session('package_report');
    }

    public function test_user_without_manage_permission_cannot_install(): void
    {
        $viewer = $this->userWithRole('install-plain', null);

        $this->actingAs($viewer)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => str_repeat('a', 32),
                'digest' => str_repeat('b', 64),
            ])
            ->assertForbidden();
    }

    public function test_verified_package_installs_inactive_and_records_the_version(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $report['digest'],
            ])
            ->assertSessionHas('status', 'Installed branch-tools 1.0.0 as inactive. Nothing was activated or run.')
            ->assertSessionHasNoErrors();

        // Files are in place; the control files are not copied into the plugin folder.
        $folder = $this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools';
        $this->assertFileExists($folder.DIRECTORY_SEPARATOR.'plugin.json');
        $this->assertFileExists($folder.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Main.php');
        $this->assertFileDoesNotExist($folder.DIRECTORY_SEPARATOR.'inventory.json');

        // Registry: plugin identity is installed-inactive with intent disabled, and the version is recorded.
        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $plugin->technical_state);
        $this->assertSame(Plugin::INTENT_DISABLED, $plugin->administrative_intent);

        $version = PluginVersion::query()->where('plugin_id', $plugin->id)->firstOrFail();
        $this->assertSame('1.0.0', $version->version_label);
        $this->assertSame($report['digest'], $version->package_digest);
        $this->assertSame(PluginVersion::STATE_INSTALLED_INACTIVE, $version->registration_state);

        // The staged copy is removed once it has been installed.
        $this->assertDirectoryDoesNotExist($this->stagingRoot.DIRECTORY_SEPARATOR.$report['staging_id']);

        $this->assertSame(1, AuditEvent::query()->where('event_key', 'plugin.installed')->count());
    }

    public function test_confirmed_digest_must_match_the_staged_package(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => str_repeat('c', 64),
            ])
            ->assertSessionHasErrors(['package' => 'The confirmed digest does not match the staged package. Review it again.']);

        $this->assertDirectoryDoesNotExist($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
        $this->assertSame(0, PluginVersion::query()->count());
    }

    public function test_existing_plugin_folder_is_never_overwritten(): void
    {
        $report = $this->verifiedReport();
        mkdir($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools', 0755, true);
        file_put_contents($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools'.DIRECTORY_SEPARATOR.'keep.txt', 'mine');

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $report['digest'],
            ])
            ->assertSessionHasErrors(['package' => 'A plugin folder with this key already exists.']);

        $this->assertFileExists($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools'.DIRECTORY_SEPARATOR.'keep.txt');
        @unlink($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools'.DIRECTORY_SEPARATOR.'keep.txt');
        @rmdir($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
    }

    public function test_package_with_migrations_is_not_installed_yet(): void
    {
        $report = $this->verifiedReport([
            'files' => ['migrations/001_create_things.php' => '<?php // migration'],
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $report['digest'],
            ])
            ->assertSessionHasErrors(['package' => 'Packages with migrations are not supported yet.']);

        $this->assertDirectoryDoesNotExist($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
        $this->assertSame(0, PluginVersion::query()->count());
    }

    public function test_unknown_staging_id_is_refused(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => str_repeat('d', 32),
                'digest' => str_repeat('e', 64),
            ])
            ->assertSessionHasErrors(['package' => 'The staged package was not found. Upload it again.']);
    }
}
