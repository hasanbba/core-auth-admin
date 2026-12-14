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
 * CORE-04 (approved scope, 2026-12-15): the protected Super Admin role stays active and keeps every
 * permission; the last active Super Admin cannot be removed by any administration path; and a
 * client administrator cannot create protected authority. Concurrency is covered separately in
 * Core04ConcurrencyTest, which commits real data.
 */
class Core04AdministrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_protected_super_admin_role_cannot_be_disabled(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->patch("/admin/roles/{$superAdmin->id}", [
                'status' => Role::STATUS_DISABLED,
                'permissions' => $superAdmin->permissions()->pluck('permissions.id')->all(),
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame(Role::STATUS_ACTIVE, $superAdmin->fresh()->status);
    }

    public function test_protected_super_admin_role_cannot_lose_a_permission(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();
        $kept = $superAdmin->permissions()->pluck('permissions.id')->reject(fn ($id) => $id === Permission::query()->where('capability_key', 'core.user.read')->value('id'))->all();

        $this->actingAs($admin)
            ->patch("/admin/roles/{$superAdmin->id}", ['status' => Role::STATUS_ACTIVE, 'permissions' => $kept])
            ->assertSessionHasErrors('permissions');

        $this->assertTrue($superAdmin->fresh()->permissions()->where('capability_key', 'core.user.read')->exists());
    }

    public function test_protected_super_admin_role_cannot_be_trashed_in_bulk(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/roles/bulk-status', ['ids' => [$superAdmin->id], 'action' => 'trash'])
            ->assertSessionHasErrors('ids');

        $this->assertNull($superAdmin->fresh()->deleted_at);
    }

    public function test_last_active_super_admin_cannot_be_deactivated_in_bulk(): void
    {
        $manager = $this->userWithManagerRole();
        $lastAdmin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($manager)
            ->post('/admin/users/bulk-status', ['ids' => [$lastAdmin->id], 'action' => 'deactivate'])
            ->assertSessionHasErrors(['ids' => 'At least one active Super Admin must remain.']);

        $this->assertSame(User::STATUS_ACTIVE, $lastAdmin->fresh()->status);
    }

    public function test_last_active_super_admin_cannot_be_disabled_by_the_single_update(): void
    {
        $manager = $this->userWithManagerRole();
        $lastAdmin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($manager)
            ->patch("/admin/users/{$lastAdmin->id}", ['display_name' => 'Last Admin', 'status' => 'disabled'])
            ->assertSessionHasErrors(['status' => 'At least one active Super Admin must remain.']);

        $this->assertSame(User::STATUS_ACTIVE, $lastAdmin->fresh()->status);
    }

    public function test_last_super_admin_cannot_lose_the_role_by_revocation(): void
    {
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();
        // The manager must hold every Super Admin permission, otherwise the authority check
        // (over_revoke) refuses first and the continuity rule is never reached.
        $manager = $this->userWithManagerRole(withAssign: true, allPermissionsOf: $superAdmin);
        $lastAdmin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($manager)
            ->delete("/admin/users/{$lastAdmin->id}/roles/{$superAdmin->id}")
            ->assertSessionHasErrors(['role' => 'At least one active Super Admin must remain.']);

        $this->assertTrue(RoleAssignment::query()
            ->where('user_id', $lastAdmin->id)->where('role_id', $superAdmin->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)->exists());
    }

    public function test_one_of_two_super_admins_can_be_deactivated(): void
    {
        $manager = $this->userWithManagerRole();
        $first = $this->userWithRole(Role::SUPER_ADMIN);
        $second = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($manager)
            ->post('/admin/users/bulk-status', ['ids' => [$first->id], 'action' => 'deactivate'])
            ->assertSessionHasNoErrors();

        $this->assertSame(User::STATUS_DEACTIVATED, $first->fresh()->status);
        $this->assertSame(User::STATUS_ACTIVE, $second->fresh()->status);
    }

    public function test_a_client_administrator_cannot_create_a_role_with_a_protected_permission(): void
    {
        $clientAdmin = $this->userWithManagerRole(roleKey: 'client_admin', withDefine: true);
        $protected = Permission::query()->where('capability_key', 'core.settings.protected.write')->firstOrFail();

        $this->actingAs($clientAdmin)
            ->post('/admin/roles', [
                'role_key' => 'client_grab',
                'status' => Role::STATUS_ACTIVE,
                'permissions' => [$protected->id],
            ])
            ->assertSessionHasErrors('permissions');

        $this->assertFalse(Role::query()->where('role_key', 'client_grab')->exists());
    }

    /**
     * A user who manages accounts and roles, but is not a Super Admin.
     */
    private function userWithManagerRole(string $roleKey = 'user_manager', bool $withAssign = false, bool $withDefine = false, ?Role $allPermissionsOf = null): User
    {
        $keys = ['core.user.read', 'core.user.update', 'core.user.status.manage'];

        if ($withAssign) {
            $keys[] = 'core.role.assign';
        }

        if ($withDefine) {
            $keys[] = 'core.role.define';
        }

        $role = Role::query()->create(['role_key' => $roleKey, 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);

        $permissionIds = Permission::query()->whereIn('capability_key', $keys)->pluck('id')->all();

        if ($allPermissionsOf !== null) {
            $permissionIds = array_merge($permissionIds, $allPermissionsOf->permissions()->pluck('permissions.id')->all());
        }

        $role->permissions()->attach(array_unique($permissionIds));

        return $this->userWithRole($role);
    }

    private function userWithRole(Role|string $role): User
    {
        $user = UserFactory::new()->create();
        $role = $role instanceof Role ? $role : Role::query()->where('role_key', $role)->firstOrFail();

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }
}
