<?php

namespace Tests\Feature;

use App\Models\AccountIdentifier;
use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Admin feature tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    private function userWithRole(string $username, ?string $roleKey): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, 'correct-horse-1')->create();

        if ($roleKey !== null) {
            $this->grant($user, $roleKey);
        }

        return $user;
    }

    private function grant(User $user, string $roleKey): void
    {
        $role = Role::query()->where('role_key', $roleKey)->firstOrFail();
        $scope = \App\Models\ResourceScope::query()->firstOrFail();

        RoleAssignment::query()->updateOrCreate(
            ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => $scope->id],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );
    }

    public function test_user_without_permission_cannot_open_user_list(): void
    {
        $plain = $this->userWithRole('plain', null);

        $this->actingAs($plain)->get('/admin/users')->assertForbidden();
        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();
    }

    public function test_super_admin_can_open_user_list_and_audit(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/audit')->assertOk();
    }

    public function test_creating_a_user_writes_audit_and_returns_to_profile(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        $response = $this->actingAs($admin)->post('/admin/users', [
            'display_name' => 'New Person',
            'username' => 'newperson',
            'email' => 'newperson@example.test',
            'password' => 'a-long-password-1',
        ]);

        $created = AccountIdentifier::query()
            ->where('kind', AccountIdentifier::KIND_USERNAME)
            ->where('reserved_value', 'newperson')
            ->firstOrFail();

        $response->assertRedirect(route('admin.users.show', $created->user_id, absolute: false));
        $this->assertDatabaseHas('audit_events', ['event_key' => 'user.created', 'actor_user_id' => $admin->id]);
    }

    public function test_duplicate_username_is_rejected(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $this->userWithRole('taken', null);

        $this->actingAs($admin)->post('/admin/users', [
            'display_name' => 'Copy',
            'username' => 'TAKEN',
            'password' => 'a-long-password-1',
        ])->assertSessionHasErrors('username');
    }

    public function test_admin_cannot_revoke_own_super_admin_role(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $role = Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}/roles/{$role->id}")
            ->assertSessionHasErrors('role');

        $this->assertTrue(RoleAssignment::query()
            ->where('user_id', $admin->id)
            ->where('role_id', $role->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)
            ->exists());
    }

    public function test_user_changes_own_password_with_correct_current_password(): void
    {
        $user = $this->userWithRole('mover', null);

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'wrong-current-1',
            'password' => 'brand-new-pass-1',
            'password_confirmation' => 'brand-new-pass-1',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'correct-horse-1',
            'password' => 'brand-new-pass-1',
            'password_confirmation' => 'brand-new-pass-1',
        ])->assertRedirect(route('account.password.edit', absolute: false));

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('brand-new-pass-1', $user->fresh()->getAuthPassword()));
        $this->assertDatabaseHas('audit_events', ['event_key' => 'password.changed', 'actor_user_id' => $user->id]);
    }

    public function test_admin_reset_sets_password_for_another_user_but_not_for_self(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $target = $this->userWithRole('target', null);

        $this->actingAs($admin)->put("/admin/users/{$target->id}/password", [
            'password' => 'reset-pass-12345',
            'password_confirmation' => 'reset-pass-12345',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('reset-pass-12345', $target->fresh()->getAuthPassword()));
        $this->assertDatabaseHas('audit_events', ['event_key' => 'password.reset', 'actor_user_id' => $admin->id]);

        $this->actingAs($admin)->put("/admin/users/{$admin->id}/password", [
            'password' => 'self-reset-pass-1',
            'password_confirmation' => 'self-reset-pass-1',
        ])->assertSessionHasErrors('password');
    }

    public function test_user_with_forced_change_is_sent_to_password_page_until_changed(): void
    {
        $user = $this->userWithRole('forced', null);
        $user->setPassword('temporary-pass-1', mustChange: true);

        $this->actingAs($user->fresh())->get('/dashboard')
            ->assertRedirect(route('account.password.edit', absolute: false));

        $this->actingAs($user->fresh())->put('/account/password', [
            'current_password' => 'temporary-pass-1',
            'password' => 'permanent-pass-1',
            'password_confirmation' => 'permanent-pass-1',
        ])->assertRedirect(route('account.password.edit', absolute: false));

        $this->assertFalse($user->fresh()->mustChangePassword());
        $this->actingAs($user->fresh())->get('/dashboard')->assertOk();
    }

    public function test_self_password_change_signs_out_other_sessions(): void
    {
        $user = $this->userWithRole('tidy', null);

        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            'id' => 'other-device-session',
            'user_id' => $user->id,
            'payload' => 'x',
            'last_activity' => time(),
        ]);

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'correct-horse-1',
            'password' => 'another-pass-123',
            'password_confirmation' => 'another-pass-123',
        ]);

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device-session']);
    }

    public function test_admin_reset_signs_out_target_and_forces_change(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $target = $this->userWithRole('locked', null);

        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            'id' => 'target-session',
            'user_id' => $target->id,
            'payload' => 'x',
            'last_activity' => time(),
        ]);

        $this->actingAs($admin)->put("/admin/users/{$target->id}/password", [
            'password' => 'reset-pass-12345',
            'password_confirmation' => 'reset-pass-12345',
        ]);

        $this->assertDatabaseMissing('sessions', ['id' => 'target-session']);
        $this->assertTrue($target->fresh()->mustChangePassword());
    }

    public function test_dashboard_reports_user_counts_and_hides_activity_without_audit_permission(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $this->userWithRole('second', null);
        $disabled = $this->userWithRole('gone', null);
        $disabled->update(['status' => 'disabled']);

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Dashboard')
                ->where('stats.total', 3)
                ->where('stats.active', 2)
                ->where('stats.disabled', 1)
                ->where('canViewAudit', true));

        $plain = $this->userWithRole('plainuser', null);

        $this->actingAs($plain)->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('canViewAudit', false)
                ->where('recent', []));
    }

    public function test_audit_filter_returns_only_matching_events(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        AuditEvent::query()->create([
            'actor_user_id' => $admin->id,
            'actor_ref' => 'user:'.$admin->id,
            'subject_ref' => 'user:1',
            'event_key' => 'role.revoked',
            'outcome' => 'success',
            'correlation_key' => 'test-correlation',
            'occurred_at' => now(),
            'context' => '{}',
        ]);

        $this->actingAs($admin)
            ->get('/admin/audit?event=role.revoked')
            ->assertOk()
            ->assertSee('role.revoked', false);
    }
}
