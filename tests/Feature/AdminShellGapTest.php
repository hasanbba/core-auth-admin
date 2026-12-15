<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Plugin;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * UI-02 gap evidence (owner review 2026-12-15, docs/roadmap/UI02_REVIEW_PACKAGE.md).
 *
 * Gap 1: the shared navigation lists only the links the user may open, and each hidden link's route
 * still refuses the user on the server. Gap 2: with no business plugin active, the Core administration
 * shell and its pages keep working.
 */
class AdminShellGapTest extends TestCase
{
    use RefreshDatabase;

    private const LINKS = [
        'Users' => ['capability' => 'core.user.read', 'path' => '/admin/users'],
        'Roles' => ['capability' => 'core.role.define', 'path' => '/admin/roles'],
        'Settings' => ['capability' => 'core.settings.read', 'path' => '/admin/settings'],
        'System health' => ['capability' => 'core.settings.read', 'path' => '/admin/health'],
        'Plugins' => ['capability' => 'plugins.view', 'path' => '/admin/plugins'],
        'Audit log' => ['capability' => 'core.audit.read', 'path' => '/admin/audit'],
    ];

    private ?string $pluginsRoot = null;

    protected function setUp(): void
    {
        parent::setUp();

        (new RbacSeeder())->run();
    }

    public function test_navigation_lists_only_the_links_the_user_may_open(): void
    {
        $user = $this->userWithCapabilities(['core.user.read']);

        $this->actingAs($user)->get('/dashboard')->assertInertia(fn ($page) => $page
            ->has('navigation', 1)
            ->where('navigation.0.label', 'Users')
            ->where('navigation.0.href', '/admin/users'));
    }

    public function test_a_hidden_link_is_still_refused_on_the_server(): void
    {
        $user = $this->userWithCapabilities(['core.user.read']);

        foreach (self::LINKS as $link) {
            if ($link['capability'] === 'core.user.read') {
                continue;
            }

            $this->actingAs($user)->get($link['path'])->assertForbidden();
        }
    }

    public function test_an_administrator_sees_every_admin_link(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);

        // Six admin links with no business plugin active; "Home page name" appears only with an active home plugin.
        $this->actingAs($admin)->get('/dashboard')->assertInertia(fn ($page) => $page
            ->has('navigation', 6));
    }

    public function test_core_shell_pages_work_with_no_business_plugin_active(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                // The home-page entry appears only while an active plugin provides the home page.
                ->where('navigation', fn ($items) => ! collect($items)->pluck('label')->contains('Home page name')));

        foreach (['/admin/users', '/admin/roles', '/admin/settings', '/admin/health', '/admin/plugins', '/admin/audit'] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    /**
     * Gap 2, transition: a home plugin that was active and then deactivated through the real route
     * must leave the Core shell and its pages working, with the home-page entry removed.
     */
    public function test_shell_keeps_working_after_the_home_plugin_is_deactivated(): void
    {
        $this->pluginsRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-shell-plugins-'.bin2hex(random_bytes(6));
        $this->copyDirectory(base_path('plugins'.DIRECTORY_SEPARATOR.'home-name-animation'), $this->pluginsRoot.DIRECTORY_SEPARATOR.'home-name-animation');
        config(['psd.plugins_path' => $this->pluginsRoot]);

        Plugin::query()->create([
            'plugin_key' => 'home-name-animation',
            'display_name' => 'Home name animation',
            'technical_state' => Plugin::STATE_ACTIVE,
            'applicability' => Plugin::APPLICABILITY_NOT_REQUIRED,
            'administrative_intent' => Plugin::INTENT_ENABLED,
        ]);

        $admin = $this->userWithRole(Role::SUPER_ADMIN);

        // While the home plugin is active, its entry is listed.
        $this->actingAs($admin)->get('/dashboard')->assertInertia(fn ($page) => $page
            ->where('navigation', fn ($items) => collect($items)->pluck('label')->contains('Home page name')));

        $this->actingAs($admin)
            ->delete('/admin/plugins/home-name-animation/activation')
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertInertia(fn ($page) => $page
            ->where('navigation', fn ($items) => ! collect($items)->pluck('label')->contains('Home page name')));

        foreach (['/admin/users', '/admin/roles', '/admin/settings', '/admin/health', '/admin/plugins', '/admin/audit'] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }

        $this->assertSame(
            Plugin::STATE_INSTALLED_INACTIVE,
            Plugin::query()->where('plugin_key', 'home-name-animation')->value('technical_state'),
        );
    }

    private function copyDirectory(string $from, string $to): void
    {
        mkdir($to, 0777, true);

        foreach (array_diff(scandir($from) ?: [], ['.', '..']) as $item) {
            $source = $from.DIRECTORY_SEPARATOR.$item;
            $target = $to.DIRECTORY_SEPARATOR.$item;

            is_dir($source) ? $this->copyDirectory($source, $target) : copy($source, $target);
        }
    }

    protected function tearDown(): void
    {
        if ($this->pluginsRoot !== null && is_dir($this->pluginsRoot)) {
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

    /**
     * @param  list<string>  $capabilityKeys
     */
    private function userWithCapabilities(array $capabilityKeys): User
    {
        $role = Role::query()->create([
            'role_key' => 'shell_gap_'.Str::lower(Str::random(8)),
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $role->permissions()->attach(
            Permission::query()->whereIn('capability_key', $capabilityKeys)->pluck('id')->all(),
        );

        return $this->assignRole($role);
    }

    private function userWithRole(string $roleKey): User
    {
        return $this->assignRole(Role::query()->where('role_key', $roleKey)->firstOrFail());
    }

    private function assignRole(Role $role): User
    {
        $user = UserFactory::new()->create();

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => ResourceScope::query()->where('scope_type', ResourceScope::GLOBAL_TYPE)->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }
}
