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
use Illuminate\Http\UploadedFile;
use Tests\Support\PluginPackageBuilder;
use Tests\TestCase;

/**
 * Technical activation (LT-03 proof of concept): the backend entry loads only for an
 * active, enabled plugin whose installed files still verify, and deactivation stops it.
 */
class PluginActivationTest extends TestCase
{
    use RefreshDatabase;

    private const ENTRY_CLASS = 'PSD\\Plugins\\BranchTools\\Main';

    private string $pluginsRoot;

    private string $stagingRoot;

    private string $zipPath;

    private User $admin;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Plugin activation tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-activation-plugins-'.bin2hex(random_bytes(6));
        $this->stagingRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-activation-staging-'.bin2hex(random_bytes(6));
        mkdir($this->stagingRoot);
        config(['psd.plugins_path' => $this->pluginsRoot, 'psd.staging_path' => $this->stagingRoot]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-activation-zip-');

        $this->seed(RbacSeeder::class);
        $this->admin = $this->userWithRole('activation-boss', Role::SUPER_ADMIN);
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

    private function entrySource(string $class = self::ENTRY_CLASS, bool $implementsContract = true): string
    {
        $short = substr($class, strrpos($class, '\\') + 1);
        $implements = $implementsContract ? ' implements PluginEntry' : '';
        $use = $implementsContract ? "use App\\Plugins\\PluginEntry;\n\n" : '';

        return "<?php\n\nnamespace PSD\\Plugins\\BranchTools;\n\n{$use}final class {$short}{$implements}\n{\n"
            ."    public function handle(): array\n    {\n        return ['pong' => true];\n    }\n}\n";
    }

    /** Builds the package with a backend entry, trusts its publisher and installs it through the page. */
    private function installPlugin(array $options = []): void
    {
        $options += [
            'manifest' => ['backend_entry' => self::ENTRY_CLASS],
            'files' => ['src/Main.php' => $this->entrySource()],
        ];

        $publicKey = PluginPackageBuilder::build($this->zipPath, $options)['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/verify', [
                'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
            ])
            ->assertSessionHasNoErrors();

        $report = session('package_report');

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/install', [
                'staging_id' => $report['staging_id'],
                'digest' => $report['digest'],
            ])
            ->assertSessionHasNoErrors();
    }

    private function setIntent(string $intent): void
    {
        $this->actingAs($this->admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => $intent])
            ->assertSessionHasNoErrors();
    }

    private function state(): string
    {
        return (string) Plugin::query()->where('plugin_key', 'branch-tools')->value('technical_state');
    }

    private function activate(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasNoErrors();
    }

    private function runtime(): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($this->admin)->getJson('/admin/plugins/branch-tools/runtime');
    }

    public function test_activation_needs_intent_enabled_first(): void
    {
        $this->installPlugin();

        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasErrors(['plugin' => 'Enable the plugin before activating it.']);

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
        $this->runtime()->assertNotFound();
    }

    public function test_enabled_plugin_activates_and_its_entry_answers(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);

        $this->activate();

        $this->assertSame(Plugin::STATE_ACTIVE, $this->state());
        $this->assertSame(1, AuditEvent::query()->where('event_key', 'plugin.activated')->count());

        $this->runtime()
            ->assertOk()
            ->assertExactJson(['plugin' => 'branch-tools', 'version' => '1.0.0', 'result' => ['pong' => true]]);
    }

    public function test_disabling_an_active_plugin_withdraws_it_at_once(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);
        $this->activate();

        $this->setIntent(Plugin::INTENT_DISABLED);

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
        $this->runtime()->assertNotFound();

        $event = AuditEvent::query()->where('event_key', 'plugin.deactivated')->firstOrFail();
        $this->assertStringContainsString('intent_disabled', (string) $event->context);
    }

    public function test_explicit_deactivation_returns_to_installed_inactive(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);
        $this->activate();

        $this->actingAs($this->admin)
            ->delete('/admin/plugins/branch-tools/activation')
            ->assertSessionHasNoErrors();

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
        $this->runtime()->assertNotFound();
    }

    public function test_plugin_that_is_not_active_is_not_reachable_through_the_runtime(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);

        $this->runtime()->assertNotFound();
    }

    public function test_file_changed_before_activation_blocks_it(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);

        file_put_contents($this->pluginsRoot.'/branch-tools/src/Main.php', '<?php // tampered');

        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasErrors(['plugin' => 'An installed file does not match its inventory hash.']);

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
    }

    public function test_file_changed_after_activation_is_refused_at_runtime(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);
        $this->activate();

        file_put_contents($this->pluginsRoot.'/branch-tools/src/Main.php', '<?php // tampered');

        $this->runtime()
            ->assertStatus(409)
            ->assertJson(['message' => 'An installed file does not match its inventory hash.']);
    }

    public function test_plugin_without_a_backend_entry_cannot_be_activated(): void
    {
        $this->installPlugin(['manifest' => [], 'files' => []]);
        $this->setIntent(Plugin::INTENT_ENABLED);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasErrors(['plugin' => 'The plugin declares no backend entry.']);
    }

    public function test_entry_outside_the_plugin_namespace_is_rejected_at_install(): void
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, [
            'manifest' => ['backend_entry' => 'App\\Models\\User'],
        ])['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        // The manifest is checked during verification, so the package never reaches staging.
        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/verify', [
                'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
            ])
            ->assertSessionHasErrors(['package' => 'The manifest is invalid: The backend entry must be inside the plugin namespace.']);

        $this->assertDirectoryDoesNotExist($this->pluginsRoot.'/branch-tools');
    }

    public function test_entry_that_does_not_implement_the_contract_cannot_be_activated(): void
    {
        $class = 'PSD\\Plugins\\BranchTools\\Plain';
        $this->installPlugin([
            'manifest' => ['backend_entry' => $class],
            'files' => ['src/Plain.php' => $this->entrySource($class, implementsContract: false)],
        ]);
        $this->setIntent(Plugin::INTENT_ENABLED);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasErrors(['plugin' => 'The backend entry does not implement the plugin entry contract.']);

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
    }

    public function test_user_without_manage_permission_cannot_activate(): void
    {
        $this->installPlugin();
        $this->setIntent(Plugin::INTENT_ENABLED);
        $viewer = $this->userWithRole('activation-plain', null);

        $this->actingAs($viewer)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertForbidden();

        $this->assertSame(Plugin::STATE_INSTALLED_INACTIVE, $this->state());
    }
}
