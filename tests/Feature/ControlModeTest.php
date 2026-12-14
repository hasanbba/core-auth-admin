<?php

namespace Tests\Feature;

use App\Authorization\ControlMode;
use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

/**
 * CAP-02 slice 1: SINGLE_CONTROL is the only enforced control mode, and no account may grant
 * itself a role. Dual control, approval storage and WebAuthn assurance are out of scope here.
 */
class ControlModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_single_control_is_accepted_and_is_the_default(): void
    {
        $this->assertSame('single', config('authority.control_mode'));
        ControlMode::assertSupported(ControlMode::SINGLE);
        ControlMode::assertSupported(ControlMode::configured());
        $this->addToAssertionCount(1);
    }

    public function test_dual_control_is_refused_until_it_is_implemented(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Control mode dual is not implemented');

        ControlMode::assertSupported(ControlMode::DUAL);
    }

    public function test_unknown_control_mode_is_refused(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unknown control mode [majority]');

        ControlMode::assertSupported('majority');
    }

    public function test_an_administrator_cannot_grant_a_role_to_their_own_account(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $helpdesk = Role::query()->create(['role_key' => 'helpdesk', 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);

        $this->actingAs($admin)
            ->post("/admin/users/{$admin->id}/roles", ['role_id' => $helpdesk->id])
            ->assertSessionHasErrors(['role' => 'You cannot grant a role to your own account.']);

        $this->assertFalse(RoleAssignment::query()
            ->where('user_id', $admin->id)->where('role_id', $helpdesk->id)->exists());

        $denied = AuditEvent::query()->where('event_key', 'authority.denied')->latest('id')->firstOrFail();
        $this->assertSame($admin->id, $denied->actor_user_id);
        $this->assertSame('self_grant', json_decode((string) $denied->context, true)['reason']);
    }

    public function test_a_self_grant_of_super_admin_is_refused_too(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/users/{$admin->id}/roles", ['role_id' => $superAdmin->id])
            ->assertSessionHasErrors('role');

        $this->assertSame(1, RoleAssignment::query()
            ->where('user_id', $admin->id)->where('role_id', $superAdmin->id)->count());
    }

    public function test_an_administrator_cannot_revoke_an_ordinary_role_from_their_own_account(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $helpdesk = Role::query()->create(['role_key' => 'helpdesk', 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);
        RoleAssignment::query()->create([
            'user_id' => $admin->id,
            'role_id' => $helpdesk->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}/roles/{$helpdesk->id}")
            ->assertSessionHasErrors(['role' => 'You cannot revoke a role from your own account.']);

        $this->assertTrue(RoleAssignment::query()
            ->where('user_id', $admin->id)->where('role_id', $helpdesk->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)->exists());

        $denied = AuditEvent::query()->where('event_key', 'authority.denied')->latest('id')->firstOrFail();
        $this->assertSame('self_revoke', json_decode((string) $denied->context, true)['reason']);
    }
    public function test_granting_a_protected_role_to_another_account_is_audited_as_protected(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);
        $other = UserFactory::new()->create();
        $superAdmin = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/users/{$other->id}/roles", ['role_id' => $superAdmin->id])
            ->assertSessionHasNoErrors();

        $context = json_decode((string) AuditEvent::query()->where('event_key', 'role.assigned')
            ->latest('id')->firstOrFail()->context, true);
        $this->assertTrue($context['protected_role']);
    }

    private function userWithRole(?string $roleKey): User
    {
        $user = UserFactory::new()->create();

        if ($roleKey !== null) {
            RoleAssignment::query()->create([
                'user_id' => $user->id,
                'role_id' => Role::query()->where('role_key', $roleKey)->firstOrFail()->id,
                'scope_id' => ResourceScope::query()->firstOrFail()->id,
                'status' => RoleAssignment::STATUS_ACTIVE,
                'changed_at' => now(),
            ]);
        }

        return $user;
    }
}