<?php

namespace Tests\Feature;

use App\Models\AccountIdentifier;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        // The migrations use MariaDB-specific SQL, so these tests need a MariaDB connection.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Login tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        // Rate-limit counters live in the cache; start every test from zero.
        \Illuminate\Support\Facades\Cache::flush();
    }

    public function test_repeated_failures_pause_sign_in_even_with_correct_password(): void
    {
        $this->makeUser('alice');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['login' => 'alice', 'password' => 'wrong-password']);
        }

        $this->post('/login', ['login' => 'alice', 'password' => 'correct-horse-1'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_sign_out_returns_to_login_with_a_status_message(): void
    {
        $user = $this->makeUser('bob');

        $this->actingAs($user)->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'You have been signed out.');
    }

    public function test_legacy_bcrypt_hash_is_upgraded_to_argon2id_on_successful_sign_in(): void
    {
        $user = $this->makeUser('alice');
        $this->storeLegacyBcryptHash($user, 'correct-horse-1');

        $this->post('/login', ['login' => 'alice', 'password' => 'correct-horse-1'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $stored = $user->fresh()->getAuthPassword();
        $this->assertStringStartsWith('$argon2id$', $stored);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('correct-horse-1', $stored));
    }

    public function test_failed_sign_in_leaves_a_legacy_bcrypt_hash_unchanged(): void
    {
        $user = $this->makeUser('alice');
        $this->storeLegacyBcryptHash($user, 'correct-horse-1');

        $this->post('/login', ['login' => 'alice', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertStringStartsWith('$2y$', $user->fresh()->getAuthPassword());
    }

    private function storeLegacyBcryptHash(User $user, string $password): void
    {
        \App\Models\AccountPassword::query()
            ->whereKey($user->id)
            ->update(['password_hash' => password_hash($password, PASSWORD_BCRYPT)]);
    }

    private function makeUser(string $username = 'alice', string $password = 'correct-horse-1'): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, $password)->create();

        return $user;
    }

    public function test_login_page_is_shown_to_guests(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_user_can_sign_in_with_username(): void
    {
        $user = $this->makeUser('alice');

        $this->post('/login', ['login' => 'alice', 'password' => 'correct-horse-1'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_sign_in_with_email_in_any_case(): void
    {
        $user = $this->makeUser('alice');

        $this->post('/login', ['login' => '  ALICE@example.test ', 'password' => 'correct-horse-1'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeUser('alice');

        $this->post('/login', ['login' => 'alice', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_unknown_login_is_rejected(): void
    {
        $this->post('/login', ['login' => 'nobody', 'password' => 'whatever-123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_disabled_user_cannot_sign_in(): void
    {
        $user = $this->makeUser('alice');
        $user->update(['status' => 'disabled']);

        $this->post('/login', ['login' => 'alice', 'password' => 'correct-horse-1'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_retired_identifier_cannot_sign_in(): void
    {
        $user = $this->makeUser('alice');
        AccountIdentifier::query()
            ->where('user_id', $user->id)
            ->where('kind', AccountIdentifier::KIND_USERNAME)
            // Retired keeps the claim (reserved_value) but is no longer usable for sign-in.
            ->update(['status' => AccountIdentifier::STATUS_RETIRED]);

        $this->post('/login', ['login' => 'alice', 'password' => 'correct-horse-1'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_see_dashboard_and_sign_out(): void
    {
        $user = $this->makeUser('alice');

        $this->actingAs($user)->get('/dashboard')->assertOk();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_duplicate_username_is_blocked_by_database(): void
    {
        $this->makeUser('alice');

        $this->expectException(\Illuminate\Database\QueryException::class);
        $this->makeUser('ALICE');
    }
}
