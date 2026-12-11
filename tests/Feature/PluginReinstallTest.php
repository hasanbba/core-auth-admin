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

/**
 * Reinstall of a retained plugin (LT-11): trust, identity, version compatibility,
 * and an inactive result. Nothing is activated.
 */
class PluginReinstallTest extends TestCase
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
            $this->markTestSkipped('Plugin reinstall tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-reinstall-plugins-'.bin2hex(random_bytes(6));
        $this->stagingRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-reinstall-staging-'.bin2hex(random_bytes(6));
        mkdir($this->stagingRoot);
        config(['psd.plugins_path' => $this->pluginsRoot, 'psd.staging_path' => $this->stagingRoot]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-reinstall-zip-');

        $this->seed(RbacSeeder::class);
        $this->admin = $this->userWithRole('reinstall-boss', Role::SUPER_ADMIN);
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

    /** Builds the package at the shared zip path and trusts its publisher. */
    private function buildPackage(array $options = []): void
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, $options)['publicKey'];
        config(['psd.plugin_publishers' => [($options['publisher'] ?? 'acme') => $publicKey]]);
    }

    /** Uploads the shared zip to the verify page and returns the report. */
    private function verifyPackage(): array
    {
        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/verify', [
                'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
            ])
            ->assertSessionHasNoErrors();

        return session('package_report');
    }

    /** Verifies the shared zip and installs it; returns the install response. */
    private function installPackage(?string $digestOverride = null)
    {
        $report = $this->verifyPackage();

        return $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $digestOverride ?? $report['digest'],
            ]);
    }

    private function uninstall(string $key = 'branch-tools'): void
    {
        $this->actingAs($this->admin)
            ->delete('/admin/plugins/'.$key.'/install')
            ->assertSessionHasNoErrors();
    }

    private function installedVersion(string $version): void
    {
        $this->buildPackage(['version' => $version]);
        $this->installPackage()->assertSessionHasNoErrors();
    }

    public function test_same_version_and_same_package_reinstalls_inactive_and_reuses_the_version_record(): void
    {
        $this->installedVersion('1.0.0');
        $this->uninstall();

        $this->installPackage()
            ->assertSessionHas('status', 'Reinstalled branch-tools 1.0.0 as inactive. Nothing was activated or run.')
            ->assertSessionHasNoErrors();

        $this->assertFileExists($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools'.DIRECTORY_SEPARATOR.'plugin.json');

        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $plugin->technical_state);
        $this->assertSame(Plugin::INTENT_DISABLED, $plugin->administrative_intent);

        // The retained record is reused, not duplicated (UNIQUE plugin_id + version_label).
        $versions = PluginVersion::query()->where('plugin_id', $plugin->id)->get();
        $this->assertCount(1, $versions);
        $this->assertSame(PluginVersion::STATE_INSTALLED_INACTIVE, $versions[0]->registration_state);

        $this->assertSame(1, AuditEvent::query()->where('event_key', 'plugin.reinstalled')->count());
        $this->assertSame(0, AuditEvent::query()->where('event_key', 'plugin.reinstall_rejected')->count());
    }

    public function test_same_version_with_a_different_package_is_refused(): void
    {
        $this->installedVersion('1.0.0');
        $this->uninstall();

        // Same version label, different content, so a different digest.
        $this->buildPackage([
            'version' => '1.0.0',
            'files' => ['src/Extra.php' => '<?php // changed'],
        ]);
        $this->installPackage()->assertSessionHasErrors([
            'package' => 'This version was retained with a different package. Only the same package can be reinstalled.',
        ]);

        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_UNINSTALLED_RETAINED, $plugin->technical_state);
        $this->assertDirectoryDoesNotExist($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
        $this->assertSame(1, AuditEvent::query()->where('event_key', 'plugin.reinstall_rejected')->count());
    }

    public function test_newer_version_is_installed_as_a_new_record_and_the_old_one_stays_retained(): void
    {
        $this->installedVersion('1.0.0');
        $this->uninstall();
        $this->installedVersion('1.1.0');

        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $plugin->technical_state);

        $states = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->orderBy('version_label')
            ->pluck('registration_state', 'version_label')
            ->all();

        $this->assertSame([
            '1.0.0' => PluginVersion::STATE_UNINSTALLED_RETAINED,
            '1.1.0' => PluginVersion::STATE_INSTALLED_INACTIVE,
        ], $states);
    }

    public function test_older_version_than_a_retained_one_is_refused_as_a_downgrade(): void
    {
        $this->installedVersion('1.1.0');
        $this->uninstall();

        $this->buildPackage(['version' => '1.0.0']);
        $this->installPackage()->assertSessionHasErrors([
            'package' => 'A newer version of this plugin was installed before. Downgrades are not supported.',
        ]);

        $plugin = Plugin::query()->where('plugin_key', 'branch-tools')->firstOrFail();
        $this->assertSame(Plugin::STATE_UNINSTALLED_RETAINED, $plugin->technical_state);
        $this->assertSame(1, PluginVersion::query()->where('plugin_id', $plugin->id)->count());
        $this->assertDirectoryDoesNotExist($this->pluginsRoot.DIRECTORY_SEPARATOR.'branch-tools');
    }

    public function test_package_with_migrations_is_still_refused_on_reinstall(): void
    {
        $this->installedVersion('1.0.0');
        $this->uninstall();

        $this->buildPackage([
            'version' => '1.0.0',
            'files' => ['migrations/001_create_things.php' => '<?php // migration'],
        ]);
        $this->installPackage()->assertSessionHasErrors([
            'package' => 'Packages with migrations are not supported yet.',
        ]);

        $this->assertSame(
            Plugin::STATE_UNINSTALLED_RETAINED,
            Plugin::query()->where('plugin_key', 'branch-tools')->value('technical_state'),
        );
    }

    public function test_reinstall_with_a_wrong_confirmed_digest_is_refused(): void
    {
        $this->installedVersion('1.0.0');
        $this->uninstall();

        $this->installPackage(str_repeat('f', 64))->assertSessionHasErrors([
            'package' => 'The confirmed digest does not match the staged package. Review it again.',
        ]);

        $this->assertSame(
            Plugin::STATE_UNINSTALLED_RETAINED,
            Plugin::query()->where('plugin_key', 'branch-tools')->value('technical_state'),
        );
    }
}
