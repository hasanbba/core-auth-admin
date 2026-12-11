<?php

namespace Tests\Feature;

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
 * Published plugin frontend files (DEC-014 build-level follow-up): published on
 * activation, served only while the plugin is active, removed on deactivation.
 */
class PluginAssetTest extends TestCase
{
    use RefreshDatabase;

    private const PAGE_SOURCE = "/* synthetic plugin page */\nexport default {};\n";

    private string $pluginsRoot;

    private string $stagingRoot;

    private string $assetsRoot;

    private string $zipPath;

    private User $admin;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Plugin asset tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $suffix = bin2hex(random_bytes(6));
        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-assets-plugins-'.$suffix;
        $this->stagingRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-assets-staging-'.$suffix;
        $this->assetsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-assets-published-'.$suffix;
        mkdir($this->stagingRoot);
        config([
            'psd.plugins_path' => $this->pluginsRoot,
            'psd.staging_path' => $this->stagingRoot,
            'psd.plugin_assets_path' => $this->assetsRoot,
        ]);

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-assets-zip-');

        $this->seed(RbacSeeder::class);
        $this->admin = $this->userWithRole('assets-boss', Role::SUPER_ADMIN);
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
        foreach ([$this->pluginsRoot ?? null, $this->assetsRoot ?? null] as $root) {
            if ($root !== null && is_dir($root)) {
                $this->removeTree($root);
            }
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

    /** Builds a package with one declared frontend file, trusts its publisher and installs it. */
    private function installPlugin(array $manifest = []): void
    {
        // Activation needs a backend entry; the entry is a trivial class in the plugin namespace.
        $manifest += [
            'backend_entry' => 'PSD\\Plugins\\BranchTools\\Main',
            'frontend_assets' => ['frontend/page.js'],
        ];

        $publicKey = PluginPackageBuilder::build($this->zipPath, [
            'manifest' => $manifest,
            'files' => [
                'frontend/page.js' => self::PAGE_SOURCE,
                'src/Main.php' => "<?php\n\nnamespace PSD\\Plugins\\BranchTools;\n\nuse App\\Plugins\\PluginEntry;\n\nfinal class Main implements PluginEntry\n{\n    public function handle(): array\n    {\n        return ['ok' => true];\n    }\n}\n",
            ],
        ])['publicKey'];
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

    private function enableAndActivate(): void
    {
        $this->actingAs($this->admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => Plugin::INTENT_ENABLED])
            ->assertSessionHasNoErrors();
        $this->actingAs($this->admin)
            ->post('/admin/plugins/branch-tools/activation')
            ->assertSessionHasNoErrors();
    }

    private function publishedFile(string $version = '1.0.0', string $name = 'page.js'): string
    {
        return $this->assetsRoot.DIRECTORY_SEPARATOR.'branch-tools'.DIRECTORY_SEPARATOR.$version.DIRECTORY_SEPARATOR.$name;
    }

    public function test_activation_publishes_only_the_declared_file_into_a_versioned_folder(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $this->assertFileExists($this->publishedFile());
        $this->assertSame(self::PAGE_SOURCE, file_get_contents($this->publishedFile()));
        $this->assertFileExists(dirname($this->publishedFile()).DIRECTORY_SEPARATOR.'assets.json');
        $this->assertFileDoesNotExist(dirname($this->publishedFile()).DIRECTORY_SEPARATOR.'plugin.json');
    }

    public function test_plugins_page_lists_pages_only_for_an_active_enabled_plugin(): void
    {
        $this->installPlugin();

        $this->actingAs($this->admin)
            ->get('/admin/plugins')
            ->assertInertia(fn ($page) => $page
                ->where('plugins.0.pages', [])
            );

        $this->enableAndActivate();

        $this->actingAs($this->admin)
            ->get('/admin/plugins')
            ->assertInertia(fn ($page) => $page
                ->where('plugins.0.pages', ['page'])
            );

        $this->actingAs($this->admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => Plugin::INTENT_DISABLED])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->get('/admin/plugins')
            ->assertInertia(fn ($page) => $page
                ->where('plugins.0.pages', [])
            );
    }

    public function test_active_plugin_serves_its_asset_with_immutable_caching(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $response = $this->actingAs($this->admin)->get('/plugin-assets/branch-tools/1.0.0/page.js');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/javascript; charset=UTF-8');
        // Laravel orders the directives itself, so check each one rather than the exact string.
        $cacheControl = (string) $response->headers->get('Cache-Control');
        foreach (['public', 'max-age=31536000', 'immutable'] as $directive) {
            $this->assertStringContainsString($directive, $cacheControl);
        }
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame(self::PAGE_SOURCE, $response->streamedContent());
    }

    public function test_installed_but_not_active_plugin_serves_nothing(): void
    {
        $this->installPlugin();
        $this->actingAs($this->admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => Plugin::INTENT_ENABLED]);

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/page.js')
            ->assertNotFound();
    }

    public function test_deactivation_removes_the_published_files_and_stops_serving(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $this->actingAs($this->admin)
            ->delete('/admin/plugins/branch-tools/activation')
            ->assertSessionHasNoErrors();

        $this->assertDirectoryDoesNotExist($this->assetsRoot.DIRECTORY_SEPARATOR.'branch-tools');
        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/page.js')
            ->assertNotFound();
    }

    public function test_disabling_an_active_plugin_stops_serving_its_asset(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $this->actingAs($this->admin)
            ->patch('/admin/plugins/branch-tools/intent', ['intent' => Plugin::INTENT_DISABLED])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/page.js')
            ->assertNotFound();
    }

    public function test_a_version_other_than_the_active_one_is_not_served(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/9.9.9/page.js')
            ->assertNotFound();
    }

    public function test_a_file_that_was_not_declared_is_not_served(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        // A stray file dropped into the published folder is not in its recorded list.
        file_put_contents(dirname($this->publishedFile()).DIRECTORY_SEPARATOR.'stray.js', 'x');

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/stray.js')
            ->assertNotFound();
    }

    public function test_an_altered_published_file_is_not_served(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        file_put_contents($this->publishedFile(), '/* altered */');

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/page.js')
            ->assertNotFound();
    }

    public function test_a_path_outside_the_asset_pattern_does_not_match_the_route(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();

        $this->actingAs($this->admin)
            ->get('/plugin-assets/branch-tools/1.0.0/..%2F..%2Fsecret.js')
            ->assertNotFound();
    }

    public function test_user_without_plugin_view_cannot_fetch_an_asset(): void
    {
        $this->installPlugin();
        $this->enableAndActivate();
        $plain = $this->userWithRole('assets-plain', null);

        $this->actingAs($plain)
            ->get('/plugin-assets/branch-tools/1.0.0/page.js')
            ->assertForbidden();
    }

    public function test_manifest_with_an_unsafe_asset_path_is_refused_at_verification(): void
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, [
            'manifest' => ['frontend_assets' => ['frontend/../evil.js']],
        ])['publicKey'];
        config(['psd.plugin_publishers' => ['acme' => $publicKey]]);

        $this->actingAs($this->admin)
            ->post('/admin/plugins/packages/verify', [
                'package' => new UploadedFile($this->zipPath, 'pkg.zip', 'application/zip', null, true),
            ])
            ->assertSessionHasErrors(['package' => 'The manifest is invalid: Each frontend asset must be frontend/<name>.js.']);
    }
}
