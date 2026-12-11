<?php

namespace Tests\Feature;

use App\Auth\PasswordPolicy;
use App\Models\AccountPassword;
use App\Models\AuditEvent;
use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Minimum length by account level (15 Super Admin, 12 administrator, 8 standard),
 * the common-password check, and the forced change after a role raises the minimum.
 */
class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    private const CURRENT = 'correct-horse-1';

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Password policy tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        Cache::flush();
        $this->seed(RbacSeeder::class);
    }

    private function userWithRole(string $username, ?string $roleKey): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, self::CURRENT)->create();

        if ($roleKey !== null) {
            $this->grant($user, Role::query()->where('role_key', $roleKey)->firstOrFail());
        }

        return $user;
    }

    private function grant(User $user, Role $role): void
    {
        RoleAssignment::query()->updateOrCreate(
            ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => ResourceScope::query()->firstOrFail()->id],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );
    }

    /** A role that carries only the users.manage capability, so it counts as an administrator. */
    private function administratorRole(): Role
    {
        $role = Role::query()->create([
            'role_key' => 'helpdesk',
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $role->permissions()->attach(Permission::query()->where('capability_key', 'users.manage')->firstOrFail()->id);

        return $role;
    }

    public function test_minimum_depends_on_the_highest_level_the_account_holds(): void
    {
        $policy = app(PasswordPolicy::class);

        $standard = $this->userWithRole('plain', null);
        $administrator = $this->userWithRole('ops', null);
        $this->grant($administrator, $this->administratorRole());
        $superAdmin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        $this->assertSame(PasswordPolicy::STANDARD_MINIMUM, $policy->minimumFor($standard));
        $this->assertSame(PasswordPolicy::ADMINISTRATOR_MINIMUM, $policy->minimumFor($administrator));
        $this->assertSame(PasswordPolicy::SUPER_ADMIN_MINIMUM, $policy->minimumFor($superAdmin));
    }

    public function test_common_passwords_are_refused_at_any_length_allowed(): void
    {
        $this->assertNotNull(PasswordPolicy::problemWith('password123', 8));
        $this->assertNotNull(PasswordPolicy::problemWith('PASSWORD', 8));
        $this->assertNull(PasswordPolicy::problemWith('a-long-unusual-phrase', 8));
    }

    public function test_length_is_counted_in_characters_not_bytes(): void
    {
        // Nine characters (seven Bengali letters and two digits) are more than nine bytes.
        $this->assertNull(PasswordPolicy::problemWith('আমারনাম১২', 8));
        $this->assertNotNull(PasswordPolicy::problemWith('আমার', 8));
    }

    public function test_a_standard_user_can_set_an_eight_character_password(): void
    {
        $user = $this->userWithRole('plain', null);

        $this->actingAs($user)
            ->put('/account/password', [
                'current_password' => self::CURRENT,
                'password' => 'a-ok-pass',
                'password_confirmation' => 'a-ok-pass',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_super_admin_password_must_be_at_least_fifteen_characters(): void
    {
        $superAdmin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $fourteen = str_repeat('x', 13).'y';

        $this->actingAs($superAdmin)
            ->put('/account/password', [
                'current_password' => self::CURRENT,
                'password' => $fourteen,
                'password_confirmation' => $fourteen,
            ])
            ->assertSessionHasErrors(['password' => 'Use at least 15 characters.']);

        $fifteen = str_repeat('x', 14).'y';

        $this->actingAs($superAdmin)
            ->put('/account/password', [
                'current_password' => self::CURRENT,
                'password' => $fifteen,
                'password_confirmation' => $fifteen,
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_administrator_password_is_refused_when_too_short_or_common(): void
    {
        $administrator = $this->userWithRole('ops', null);
        $this->grant($administrator, $this->administratorRole());

        $this->actingAs($administrator)
            ->put('/account/password', [
                'current_password' => self::CURRENT,
                'password' => 'short-one1',
                'password_confirmation' => 'short-one1',
            ])
            ->assertSessionHasErrors('password');

        // A common password is refused even when it is long enough.
        $this->actingAs($administrator)
            ->put('/account/password', [
                'current_password' => self::CURRENT,
                'password' => 'PASSWORD123',
                'password_confirmation' => 'PASSWORD123',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_admin_created_user_gets_the_standard_minimum(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        $this->actingAs($admin)
            ->post('/admin/users', [
                'display_name' => 'New Person',
                'username' => 'newperson',
                'email' => '',
                'password' => 'seven77',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($admin)
            ->post('/admin/users', [
                'display_name' => 'New Person',
                'username' => 'newperson',
                'email' => '',
                'password' => 'eight888',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_granting_a_higher_level_role_requires_a_password_change(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $user = $this->userWithRole('plain', null);
        $this->assertFalse($user->mustChangePassword());

        $this->actingAs($admin)
            ->post("/admin/users/{$user->id}/roles", ['role_id' => $this->administratorRole()->id])
            ->assertSessionHasNoErrors();

        $this->assertTrue($user->fresh()->mustChangePassword());
        $context = json_decode((string) AuditEvent::query()->where('event_key', 'role.assigned')->latest('id')
            ->firstOrFail()->context, true);
        $this->assertTrue($context['password_change_required']);
    }

    public function test_granting_a_role_that_does_not_raise_the_minimum_does_not_force_a_change(): void
    {
        $admin = $this->userWithRole('boss', Role::SUPER_ADMIN);
        $user = $this->userWithRole('ops', null);
        $this->grant($user, $this->administratorRole());
        $this->assertFalse($user->mustChangePassword());

        $second = Role::query()->create(['role_key' => 'second', 'status' => Role::STATUS_ACTIVE, 'protected_flag' => 0]);

        $this->actingAs($admin)
            ->post("/admin/users/{$user->id}/roles", ['role_id' => $second->id])
            ->assertSessionHasNoErrors();

        $this->assertFalse(AccountPassword::query()->where('user_id', $user->id)->firstOrFail()->must_change);
    }

    public function test_reset_link_for_super_admin_needs_fifteen_characters(): void
    {
        $superAdmin = $this->userWithRole('boss', Role::SUPER_ADMIN);

        \Illuminate\Support\Facades\Mail::fake();
        $this->withoutDefer();
        $this->post('/forgot-password', ['email' => 'boss@example.test']);

        $url = '';
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\PasswordResetLink::class, function ($mail) use (&$url): bool {
            $url = $mail->resetUrl;

            return true;
        });
        $token = substr($url, strrpos($url, '/') + 1);

        $this->get('/reset-password/'.$token)
            ->assertInertia(fn ($page) => $page->where('minimumPassword', PasswordPolicy::SUPER_ADMIN_MINIMUM));

        $this->post('/reset-password', [
            'token' => $token,
            'password' => 'fourteen-char1',
            'password_confirmation' => 'fourteen-char1',
        ])->assertSessionHasErrors('password');

        $this->assertNotNull($superAdmin);
    }
}
