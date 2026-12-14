<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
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
 * CORE-03 (approved scope, 2026-12-15): a role holder may assign or revoke only roles whose
 * permissions they already hold (over-grant denial). Direct user permission grants stay
 * disabled (OD-007), and a revocation from a session that lost the role takes effect on the
 * next request (no cached grant).
 */
class Core03RoleAuthorityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_a_role_holder_cannot_grant_a_role_with_permissions_they_do_not_hold(): void
    {
        $assigner = $this->userWithRole($this->makeRole('assigner', ['core.role.assign', 'core.user.read']));
        $target = UserFactory::new()->create();
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($assigner)
            ->post("/admin/users/{$target->id}/roles", ['role_id' => $superAdmin->id])
            ->assertSessionHasErrors(['role' => 'You cannot grant a role with permissions you do not hold.']);

        $this->assertFalse(RoleAssignment::query()
            ->where('user_id', $target->id)->where('role_id', $superAdmin->id)->exists());

        $denied = AuditEvent::query()->where('event_key', 'authority.denied')->latest('id')->firstOrFail();
        $this->assertSame($assigner->id, $denied->actor_user_id);
        $this->assertSame('over_grant', json_decode((string) $denied->context, true)['reason']);
    }

    public function test_a_role_holder_can_grant_a_role_whose_permissions_they_hold(): void
    {
        $assigner = $this->userWithRole($this->makeRole('assigner', ['core.role.assign', 'core.user.read']));
        $target = UserFactory::new()->create();
        $viewer = $this->makeRole('viewer', ['core.user.read']);

        $this->actingAs($assigner)
            ->post("/admin/users/{$target->id}/roles", ['role_id' => $viewer->id])
            ->assertSessionHasNoErrors();

        $this->assertTrue(RoleAssignment::query()
            ->where('user_id', $target->id)->where('role_id', $viewer->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)->exists());
    }

    public function test_a_role_holder_cannot_grant_a_role_that_includes_one_permission_they_lack(): void
    {
        $assigner = $this->userWithRole($this->makeRole('assigner', ['core.role.assign', 'core.user.read']));
        $target = UserFactory::new()->create();
        $mixed = $this->makeRole('mixed', ['core.user.read', 'core.user.update']);

        $this->actingAs($assigner)
            ->post("/admin/users/{$target->id}/roles", ['role_id' => $mixed->id])
            ->assertSessionHasErrors(['role' => 'You cannot grant a role with permissions you do not hold.']);

        $this->assertFalse(RoleAssignment::query()
            ->where('user_id', $target->id)->where('role_id', $mixed->id)->exists());
    }

    public function test_a_role_holder_cannot_revoke_a_role_with_permissions_they_do_not_hold(): void
    {
        $assigner = $this->userWithRole($this->makeRole('assigner', ['core.role.assign', 'core.user.read']));
        // A second active Super Admin keeps the continuity rule satisfied, so only the authority check can refuse.
        $this->userWithRole(Role::SUPER_ADMIN);
        $target = $this->userWithRole(Role::SUPER_ADMIN);
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($assigner)
            ->delete("/admin/users/{$target->id}/roles/{$superAdmin->id}")
            ->assertSessionHasErrors(['role' => 'You cannot revoke a role with permissions you do not hold.']);

        $this->assertTrue(RoleAssignment::query()
            ->where('user_id', $target->id)->where('role_id', $superAdmin->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)->exists());

        $denied = AuditEvent::query()->where('event_key', 'authority.denied')->latest('id')->firstOrFail();
        $this->assertSame('over_revoke', json_decode((string) $denied->context, true)['reason']);
    }

    public function test_there_is_no_route_for_a_direct_permission_grant_to_a_user(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $target = UserFactory::new()->create();

        $this->actingAs($admin)
            ->post("/admin/users/{$target->id}/permissions", ['permission_id' => 1])
            ->assertNotFound();
    }

    public function test_a_revoked_role_stops_granting_access_on_the_next_request(): void
    {
        $viewerRole = $this->makeRole('viewer', ['core.user.read']);
        $viewer = $this->userWithRole($viewerRole);
        $admin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($viewer)->get('/admin/users')->assertOk();

        $this->actingAs($admin)
            ->delete("/admin/users/{$viewer->id}/roles/{$viewerRole->id}")
            ->assertSessionHasNoErrors();

        $this->actingAs($viewer)->get('/admin/users')->assertForbidden();
    }

    public function test_a_role_with_active_users_cannot_be_disabled_by_the_single_update(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $viewerRole = $this->makeRole('viewer', ['core.user.read']);
        $this->userWithRole($viewerRole);

        $this->actingAs($admin)
            ->patch("/admin/roles/{$viewerRole->id}", [
                'status' => Role::STATUS_DISABLED,
                'permissions' => $viewerRole->permissions()->pluck('permissions.id')->all(),
            ])
            ->assertSessionHasErrors(['status' => 'Remove users from this role before disabling it.']);

        $this->assertSame(Role::STATUS_ACTIVE, $viewerRole->fresh()->status);
    }

    public function test_a_role_with_active_users_cannot_be_disabled_in_bulk(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $viewerRole = $this->makeRole('viewer', ['core.user.read']);
        $this->userWithRole($viewerRole);

        $this->actingAs($admin)
            ->post('/admin/roles/bulk-status', ['ids' => [$viewerRole->id], 'action' => 'disable'])
            ->assertSessionHasErrors(['ids' => 'Remove users from these roles before disabling them.']);

        $this->assertSame(Role::STATUS_ACTIVE, $viewerRole->fresh()->status);
    }

    public function test_a_role_without_users_can_still_be_disabled(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $unused = $this->makeRole('unused', ['core.user.read']);

        $this->actingAs($admin)
            ->post('/admin/roles/bulk-status', ['ids' => [$unused->id], 'action' => 'disable'])
            ->assertSessionHasNoErrors();

        $this->assertSame(Role::STATUS_DISABLED, $unused->fresh()->status);
    }

    public function test_a_role_editor_cannot_add_a_permission_they_do_not_hold(): void
    {
        $editor = $this->userWithRole($this->makeRole('editor_role', ['core.role.define', 'core.user.read']));
        $target = $this->makeRole('target_role', ['core.user.read']);
        $permissionIds = Permission::query()->whereIn('capability_key', ['core.user.read', 'core.user.update'])->pluck('id')->all();

        $this->actingAs($editor)
            ->patch("/admin/roles/{$target->id}", ['status' => Role::STATUS_ACTIVE, 'permissions' => $permissionIds])
            ->assertSessionHasErrors(['permissions' => 'You cannot add a permission you do not hold.']);

        $this->assertSame(['core.user.read'], $target->fresh()->permissions()->pluck('capability_key')->all());

        $denied = AuditEvent::query()->where('event_key', 'authority.denied')->latest('id')->firstOrFail();
        $this->assertSame('permission_escalation', json_decode((string) $denied->context, true)['reason']);
    }

    public function test_a_role_editor_can_add_a_permission_they_hold(): void
    {
        $editor = $this->userWithRole($this->makeRole('editor_role', ['core.role.define', 'core.user.read']));
        $target = $this->makeRole('target_role', []);
        $permissionIds = Permission::query()->whereIn('capability_key', ['core.user.read'])->pluck('id')->all();

        $this->actingAs($editor)
            ->patch("/admin/roles/{$target->id}", ['status' => Role::STATUS_ACTIVE, 'permissions' => $permissionIds])
            ->assertSessionHasNoErrors();

        $this->assertSame(['core.user.read'], $target->fresh()->permissions()->pluck('capability_key')->all());
    }

    public function test_a_role_creator_cannot_create_a_role_with_a_permission_they_do_not_hold(): void
    {
        $creator = $this->userWithRole($this->makeRole('creator_role', ['core.role.define', 'core.user.read']));
        $permissionIds = Permission::query()->whereIn('capability_key', ['core.user.update'])->pluck('id')->all();

        $this->actingAs($creator)
            ->post('/admin/roles', ['role_key' => 'sneaky_role', 'status' => Role::STATUS_ACTIVE, 'permissions' => $permissionIds])
            ->assertSessionHasErrors(['permissions' => 'You cannot add a permission you do not hold.']);

        $this->assertFalse(Role::query()->where('role_key', 'sneaky_role')->exists());
    }

    /**
     * @param  list<string>  $capabilityKeys
     */
    private function makeRole(string $roleKey, array $capabilityKeys): Role
    {
        $role = Role::query()->create(['role_key' => $roleKey, 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);
        $role->permissions()->attach(
            Permission::query()->whereIn('capability_key', $capabilityKeys)->pluck('id')->all(),
        );

        return $role;
    }

    private function userWithRole(Role|string|null $role): User
    {
        $user = UserFactory::new()->create();

        if ($role === null) {
            return $user;
        }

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
