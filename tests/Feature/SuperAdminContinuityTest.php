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
 * DES-03 continuity: at least one active Super Admin must remain, whichever
 * administration path changes an account or its role.
 */
class SuperAdminContinuityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Super Admin continuity tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    private function grant(User $user, string $roleKey): void
    {
        RoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => Role::query()->where('role_key', $roleKey)->value('id'),
                'scope_id' => ResourceScope::query()->value('id'),
            ],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );
    }

    /** A user who can manage users but is not a Super Admin. */
    private function userManager(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('continuity-manager', 'correct-horse-1')->create();

        $role = Role::query()->create([
            'role_key' => 'continuity-user-manager',
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => false,
        ]);
        $role->permissions()->sync(Permission::query()->whereIn('capability_key', ['core.user.update', 'core.user.status.manage'])->pluck('id')->all());

        $this->grant($user, 'continuity-user-manager');

        return $user;
    }

    private function superAdmin(string $username): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, 'correct-horse-1')->create();
        $this->grant($user, Role::SUPER_ADMIN);

        return $user;
    }

    public function test_user_manager_cannot_disable_the_last_active_super_admin(): void
    {
        $manager = $this->userManager();
        $lastAdmin = $this->superAdmin('continuity-last-admin');

        $this->actingAs($manager)
            ->patch('/admin/users/'.$lastAdmin->id, [
                'display_name' => $lastAdmin->display_name,
                'status' => 'disabled',
            ])
            ->assertSessionHasErrors(['status' => 'At least one active Super Admin must remain.']);

        $this->assertSame(User::STATUS_ACTIVE, $lastAdmin->fresh()->status);
    }

    public function test_one_of_two_super_admins_can_be_disabled_by_a_user_manager(): void
    {
        $manager = $this->userManager();
        $first = $this->superAdmin('continuity-first-admin');
        $second = $this->superAdmin('continuity-second-admin');

        $this->actingAs($manager)
            ->patch('/admin/users/'.$second->id, [
                'display_name' => $second->display_name,
                'status' => 'disabled',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame('disabled', $second->fresh()->status);
        $this->assertSame(User::STATUS_ACTIVE, $first->fresh()->status);
    }
}
