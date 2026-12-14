<?php

namespace Tests\Feature;

use App\Authorization\Authorizer;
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
 * Roles Trash: soft delete, bulk status, and permanent deletion.
 *
 * Requires the MariaDB test connection (see .env.psd-mariadb-test); skipped otherwise.
 */
class RoleTrashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Role trash tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    private function admin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('trash-admin', 'correct-horse-1')->create();
        $this->grant($user, Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail());

        return $user;
    }

    private function grant(User $user, Role $role): void
    {
        RoleAssignment::query()->updateOrCreate(
            ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => ResourceScope::query()->firstOrFail()->id],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );
    }

    /** An unprotected role that grants core.user.read. */
    private function roleWithUsersView(string $key): Role
    {
        $role = Role::query()->create(['role_key' => $key, 'status' => Role::STATUS_ACTIVE, 'protected_flag' => false]);
        $role->permissions()->sync([Permission::query()->where('capability_key', 'core.user.read')->firstOrFail()->id]);

        return $role;
    }

    public function test_trashed_role_grants_no_capability(): void
    {
        $role = $this->roleWithUsersView('viewer_role');
        $holder = UserFactory::new()->withCredentials('holder', 'correct-horse-1')->create();
        $this->grant($holder, $role);

        $authorizer = app(Authorizer::class);
        $this->assertTrue($authorizer->can($holder, 'core.user.read'));

        $role->delete();

        $this->assertFalse($authorizer->can($holder, 'core.user.read'));
    }

    public function test_role_with_active_users_cannot_be_trashed(): void
    {
        $role = $this->roleWithUsersView('busy_role');
        $holder = UserFactory::new()->withCredentials('busy-holder', 'correct-horse-1')->create();
        $this->grant($holder, $role);

        $this->actingAs($this->admin())
            ->post('/admin/roles/bulk-status', ['ids' => [$role->id], 'action' => 'trash'])
            ->assertSessionHasErrors('ids');

        $this->assertNull(Role::query()->find($role->id)?->deleted_at);
        $this->assertSame(Role::query()->find($role->id)?->status, Role::STATUS_ACTIVE);
    }

    public function test_protected_super_admin_role_cannot_be_trashed(): void
    {
        $super = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($this->admin())
            ->post('/admin/roles/bulk-status', ['ids' => [$super->id], 'action' => 'trash'])
            ->assertSessionHasErrors('ids');

        $this->assertNull(Role::query()->find($super->id)?->deleted_at);
    }

    public function test_trash_then_restore_returns_role_to_previous_status(): void
    {
        $role = $this->roleWithUsersView('disabled_then_trashed');
        $role->update(['status' => Role::STATUS_DISABLED]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/roles/bulk-status', ['ids' => [$role->id], 'action' => 'trash'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull(Role::withTrashed()->find($role->id)?->deleted_at);

        $this->actingAs($admin)
            ->post('/admin/roles/bulk-status', ['ids' => [$role->id], 'action' => 'restore'])
            ->assertSessionHasNoErrors();

        $restored = Role::query()->find($role->id);
        $this->assertNotNull($restored);
        $this->assertNull($restored->deleted_at);
        $this->assertSame(Role::STATUS_DISABLED, $restored->status);
    }

    public function test_purge_requires_trash_and_the_typed_role_key(): void
    {
        $role = $this->roleWithUsersView('purge_me');
        $admin = $this->admin();

        // Not trashed yet: refused.
        $this->actingAs($admin)->delete("/admin/roles/{$role->id}/purge", ['confirm' => 'purge_me'])
            ->assertSessionHasErrors('role');

        $role->delete();

        // Wrong confirmation: refused, role kept.
        $this->actingAs($admin)->delete("/admin/roles/{$role->id}/purge", ['confirm' => 'wrong'])
            ->assertSessionHasErrors('confirm');
        $this->assertNotNull(Role::withTrashed()->find($role->id));

        // Correct confirmation: removed with its permission links.
        $this->actingAs($admin)->delete("/admin/roles/{$role->id}/purge", ['confirm' => 'purge_me'])
            ->assertRedirect('/admin/roles');
        $this->assertNull(Role::withTrashed()->find($role->id));
    }

    public function test_user_without_roles_manage_cannot_change_roles(): void
    {
        $plain = UserFactory::new()->withCredentials('plain-roles', 'correct-horse-1')->create();
        $role = $this->roleWithUsersView('guarded_role');

        $this->actingAs($plain)
            ->post('/admin/roles/bulk-status', ['ids' => [$role->id], 'action' => 'trash'])
            ->assertForbidden();
    }
}
