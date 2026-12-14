<?php

namespace Tests\Feature;

use App\Authorization\AuthorizationGuard;
use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

/**
 * Authorization guard (DEC-029, PHY-04): the fixed row exists, revisions advance inside transactions,
 * and a security-bearing write (role grant) advances the revision. Concurrency is not tested here.
 */
class AuthorizationGuardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_the_guard_row_exists_with_revision_one_after_migration(): void
    {
        $this->assertSame(1, (int) DB::table('authorization_guard')->where('id', 1)->value('revision'));
    }

    public function test_lock_and_bump_increments_the_revision_inside_a_transaction(): void
    {
        $first = DB::transaction(fn () => AuthorizationGuard::lockAndBump());
        $second = DB::transaction(fn () => AuthorizationGuard::lockAndBump());

        $this->assertSame(2, $first);
        $this->assertSame(3, $second);
    }

    public function test_a_missing_guard_row_refuses_the_write(): void
    {
        DB::table('authorization_guard')->where('id', 1)->delete();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('authorization guard row is missing');

        DB::transaction(fn () => AuthorizationGuard::lockAndBump());
    }

    public function test_granting_a_role_advances_the_guard_revision_and_is_audited(): void
    {
        $admin = $this->superAdmin();
        $user = UserFactory::new()->create();
        $helpdesk = Role::query()->create(['role_key' => 'helpdesk', 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);
        $before = (int) DB::table('authorization_guard')->where('id', 1)->value('revision');

        $this->actingAs($admin)
            ->post("/admin/users/{$user->id}/roles", ['role_id' => $helpdesk->id])
            ->assertSessionHasNoErrors();

        $after = (int) DB::table('authorization_guard')->where('id', 1)->value('revision');
        $this->assertSame($before + 1, $after);

        $context = json_decode((string) AuditEvent::query()->where('event_key', 'role.assigned')
            ->latest('id')->firstOrFail()->context, true);
        $this->assertSame($after, $context['guard_revision']);
    }

    public function test_changing_a_user_status_advances_the_guard_revision(): void
    {
        $admin = $this->superAdmin();
        $other = UserFactory::new()->create();
        $before = (int) DB::table('authorization_guard')->where('id', 1)->value('revision');

        $this->actingAs($admin)
            ->patch("/admin/users/{$other->id}", ['display_name' => 'Other Person', 'status' => 'disabled'])
            ->assertSessionHasNoErrors();

        $this->assertSame($before + 1, (int) DB::table('authorization_guard')->where('id', 1)->value('revision'));
    }
    private function superAdmin(): User
    {
        $user = UserFactory::new()->create();

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail()->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }
}