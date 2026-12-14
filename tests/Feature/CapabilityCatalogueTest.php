<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Phase 0 of the CAP-01 plan (docs/roadmap/CAP_01_IMPLEMENTATION_PLAN.md).
 *
 * These tests describe the target behaviour of the core.* capability catalogue
 * (DEC-059, DEC-060). Until the migration, seeder and code phases are authorized
 * and complete, the tests that use the new keys are expected to fail. The plugin
 * keys and the Super Admin continuity behaviour are existing behaviour and must pass.
 *
 * Requires the MariaDB test connection (see .env.psd-mariadb-test); skipped otherwise.
 */
class CapabilityCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private const CURRENT = 'correct-horse-1';

    protected function setUp(): void
    {
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Capability catalogue tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    /** Creates a user holding exactly the given capability keys through one active role. */
    private function userWithCapabilities(string $username, array $capabilityKeys): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, self::CURRENT)->create();

        $role = Role::query()->create([
            'role_key' => 'test_'.$username,
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $role->permissions()->attach(
            Permission::query()->whereIn('capability_key', $capabilityKeys)->pluck('id')->all()
        );

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }

    public function test_plugin_keys_are_unchanged_by_the_catalogue_move(): void
    {
        // DEC-060 decision 1: plugins.view and plugins.manage keep their names.
        $this->assertTrue(Permission::query()->where('capability_key', 'plugins.view')->exists());
        $this->assertTrue(Permission::query()->where('capability_key', 'plugins.manage')->exists());
    }

    public function test_the_core_catalogue_contains_the_accepted_identifiers(): void
    {
        $expected = [
            'core.user.read',
            'core.user.create',
            'core.user.update',
            'core.user.status.manage',
            'core.user.invite',
            'core.role.define',
            'core.role.assign',
            'core.settings.read',
            'core.settings.write',
            'core.settings.protected.write',
            'core.audit.read',
        ];

        foreach ($expected as $key) {
            $this->assertTrue(
                Permission::query()->where('capability_key', $key)->exists(),
                "Missing capability {$key}."
            );
        }
    }

    public function test_the_audit_capability_is_protected_and_limited_to_the_super_admin_role(): void
    {
        // DEC-060 decision 2: a general role cannot receive core.audit.read.
        $audit = Permission::query()->where('capability_key', 'core.audit.read')->firstOrFail();

        $this->assertSame(1, (int) $audit->protected_flag);

        $linkedRoleKeys = Role::query()
            ->whereHas('permissions', fn ($query) => $query->where('permissions.id', $audit->id))
            ->pluck('role_key')
            ->all();

        $this->assertSame([Role::SUPER_ADMIN], $linkedRoleKeys);
    }

    public function test_a_user_with_only_core_user_read_can_open_the_user_list_but_not_create(): void
    {
        // DEC-060 decision 3 and the split of users.manage: read and create are separate.
        $reader = $this->userWithCapabilities('reader', ['core.user.read']);

        $this->actingAs($reader)->get('/admin/users')->assertOk();
        $this->actingAs($reader)->get('/admin/users/create')->assertForbidden();
    }

    public function test_a_user_with_only_core_user_create_can_create_but_cannot_read_the_list(): void
    {
        $creator = $this->userWithCapabilities('creator', ['core.user.create']);

        $this->actingAs($creator)->get('/admin/users')->assertForbidden();
        $this->actingAs($creator)->get('/admin/users/create')->assertOk();
    }

    public function test_settings_read_does_not_grant_settings_write(): void
    {
        $viewer = $this->userWithCapabilities('viewer', ['core.settings.read']);

        $this->actingAs($viewer)->get('/admin/settings')->assertOk();
        $this->actingAs($viewer)
            ->patch('/admin/settings', ['app_name' => 'Changed'])
            ->assertForbidden();
    }

    public function test_the_last_active_super_admin_keeps_every_catalogue_key(): void
    {
        $superAdmin = UserFactory::new()->withCredentials('boss', self::CURRENT)->create();
        RoleAssignment::query()->create([
            'user_id' => $superAdmin->id,
            'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail()->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        $keys = Permission::query()
            ->where('status', Permission::STATUS_ACTIVE)
            ->pluck('capability_key')
            ->all();

        foreach ($keys as $key) {
            $this->assertTrue(
                $superAdmin->fresh()->can($key),
                "Super Admin is missing {$key}."
            );
        }
    }
}
