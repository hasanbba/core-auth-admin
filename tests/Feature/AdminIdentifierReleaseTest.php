<?php

namespace Tests\Feature;

use App\Models\AccountIdentifier;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * CORE-01 administrator release of a deactivated account's username and email (see
 * docs/roadmap/CORE_01_SCOPE.md). Runs only on MariaDB or MySQL, like AdminFeatureTest.
 */
class AdminIdentifierReleaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Requires a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_administrator_releases_a_deactivated_username_so_it_can_be_claimed_again(): void
    {
        $admin = $this->userWithRole('admin_rel', Role::SUPER_ADMIN);
        $target = $this->userWithUsername('retired_user', 'Retired_User');
        $target->update(['status' => User::STATUS_DEACTIVATED]);

        $this->actingAs($admin)
            ->post("/admin/users/{$target->id}/identifiers/release")
            ->assertRedirect();

        $row = DB::table('account_identifiers')->where('user_id', $target->id)->first();
        $this->assertSame(AccountIdentifier::STATUS_RELEASED, $row->status);
        $this->assertNull($row->reserved_value);
        $this->assertNotNull($row->released_at);
        $this->assertSame('retired_user', $row->canonical_value);

        $other = User::factory()->create();
        DB::table('account_identifiers')->insert([
            'user_id' => $other->id,
            'kind' => AccountIdentifier::KIND_USERNAME,
            'display_value' => 'Retired_User',
            'canonical_value' => 'retired_user',
            'reserved_value' => 'retired_user',
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);

        $this->assertSame(1, DB::table('account_identifiers')->where('user_id', $other->id)->count());
        $this->assertDatabaseHas('audit_events', ['event_key' => 'identifier.released', 'actor_user_id' => $admin->id]);
    }

    public function test_an_active_account_cannot_have_its_identifiers_released(): void
    {
        $admin = $this->userWithRole('admin_active', Role::SUPER_ADMIN);
        $active = $this->userWithUsername('still_active', 'Still_Active');

        $this->actingAs($admin)
            ->post("/admin/users/{$active->id}/identifiers/release")
            ->assertSessionHasErrors('user');

        $this->assertSame(
            AccountIdentifier::STATUS_ACTIVE,
            DB::table('account_identifiers')->where('user_id', $active->id)->value('status'),
        );
    }

    public function test_user_without_status_permission_cannot_release_identifiers(): void
    {
        $plain = $this->userWithRole('plain_rel', null);
        $target = $this->userWithUsername('target_rel', 'Target_Rel');
        $target->update(['status' => User::STATUS_DEACTIVATED]);

        $this->actingAs($plain)
            ->post("/admin/users/{$target->id}/identifiers/release")
            ->assertForbidden();

        $this->assertSame(
            AccountIdentifier::STATUS_ACTIVE,
            DB::table('account_identifiers')->where('user_id', $target->id)->value('status'),
        );
    }

    public function test_user_page_offers_release_only_to_a_permitted_administrator(): void
    {
        $admin = $this->userWithRole('admin_page', Role::SUPER_ADMIN);
        $plainAdmin = $this->userWithRole('no_status_page', null);
        $target = $this->userWithUsername('page_target', 'Page_Target');
        $target->update(['status' => User::STATUS_DEACTIVATED]);

        $this->actingAs($admin)
            ->get("/admin/users/{$target->id}")
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Users/Show')
                ->where('canReleaseIdentifiers', true)
                ->where('user.status', User::STATUS_DEACTIVATED));

        $this->actingAs($plainAdmin)
            ->get("/admin/users/{$target->id}")
            ->assertForbidden();
    }

    public function test_user_page_does_not_expose_the_password_hash(): void
    {
        $admin = $this->userWithRole('admin_proj', Role::SUPER_ADMIN);
        $target = $this->userWithUsername('proj_target', 'Proj_Target');
        DB::table('account_passwords')->insert([
            'user_id' => $target->id,
            'password_hash' => 'secret-hash-marker-9f3c',
            'changed_at' => now(),
            'must_change' => 0,
        ]);

        $this->actingAs($admin)
            ->get("/admin/users/{$target->id}")
            ->assertOk()
            ->assertDontSee('secret-hash-marker-9f3c')
            ->assertDontSee('password_hash');
    }

    public function test_user_list_does_not_expose_the_password_hash(): void
    {
        $admin = $this->userWithRole('admin_list', Role::SUPER_ADMIN);
        $target = $this->userWithUsername('list_target', 'List_Target');
        DB::table('account_passwords')->insert([
            'user_id' => $target->id,
            'password_hash' => 'secret-hash-marker-list-7a1d',
            'changed_at' => now(),
            'must_change' => 0,
        ]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertDontSee('secret-hash-marker-list-7a1d')
            ->assertDontSee('password_hash');
    }

    private function userWithRole(string $username, ?string $roleKey): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, 'correct-horse-1')->create();

        if ($roleKey !== null) {
            $role = Role::query()->where('role_key', $roleKey)->firstOrFail();
            $scope = \App\Models\ResourceScope::query()->firstOrFail();
            RoleAssignment::query()->updateOrCreate(
                ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => $scope->id],
                ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
            );
        }

        return $user;
    }

    private function userWithUsername(string $login, string $display): User
    {
        $user = User::factory()->create();
        DB::table('account_identifiers')->insert([
            'user_id' => $user->id,
            'kind' => AccountIdentifier::KIND_USERNAME,
            'display_value' => $display,
            'canonical_value' => mb_strtolower($login),
            'reserved_value' => mb_strtolower($login),
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);

        return $user;
    }
}
