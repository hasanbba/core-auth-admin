<?php

namespace Tests\Feature;

use App\Mail\PasswordResetLink;
use App\Models\AccountIdentifier;
use App\Models\PasswordResetToken;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Self-service password reset. The emailed link is the only place a token
 * exists in clear text; the database holds its SHA-256 hash.
 */
class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const OLD_PASSWORD = 'correct-horse-1';
    private const NEW_PASSWORD = 'a-new-long-passphrase';

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Password reset tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        // Rate-limit counters live in the cache; start every test from zero.
        Cache::flush();

        // The reset mail and token are deferred until after the response in production.
        // Run them immediately here so the assertions can see them.
        $this->withoutDefer();
    }

    private function makeUser(string $username = 'alice'): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials($username, self::OLD_PASSWORD)->create();

        return $user;
    }

    /**
     * Requests a reset for the given email and returns the token from the sent mail.
     */
    private function requestTokenFor(string $email): string
    {
        Mail::fake();

        $this->post('/forgot-password', ['email' => $email])
            ->assertSessionHas('status');

        $url = '';
        Mail::assertSent(PasswordResetLink::class, function (PasswordResetLink $mail) use (&$url): bool {
            $url = $mail->resetUrl;

            return true;
        });

        $this->assertMatchesRegularExpression('#/reset-password/[a-f0-9]{64}$#', $url);

        return substr($url, strrpos($url, '/') + 1);
    }

    public function test_reset_page_is_shown_to_guests(): void
    {
        $this->get('/forgot-password')->assertOk();
        $this->get('/reset-password/'.str_repeat('a', 64))->assertOk();
    }

    public function test_known_email_stores_only_the_hash_and_sends_a_link(): void
    {
        $user = $this->makeUser('alice');

        $token = $this->requestTokenFor('alice@example.test');

        $this->assertDatabaseHas('password_reset_tokens', [
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
        ]);
        $this->assertDatabaseMissing('password_reset_tokens', ['token_hash' => $token]);
    }

    public function test_unknown_email_gets_the_same_response_and_no_mail(): void
    {
        $this->makeUser('alice');
        Mail::fake();

        $this->post('/forgot-password', ['email' => 'nobody@example.test'])
            ->assertSessionHas('status', 'If an account uses that email address, a password reset link has been sent.');

        Mail::assertNothingSent();
        $this->assertSame(0, PasswordResetToken::query()->count());
    }

    public function test_known_and_unknown_email_return_the_same_notice(): void
    {
        $this->makeUser('alice');

        $known = $this->post('/forgot-password', ['email' => 'alice@example.test'])->getSession()->get('status');
        $unknown = $this->post('/forgot-password', ['email' => 'nobody@example.test'])->getSession()->get('status');

        $this->assertSame($known, $unknown);
    }

    public function test_a_new_request_replaces_the_earlier_token(): void
    {
        $user = $this->makeUser('alice');

        $first = $this->requestTokenFor('alice@example.test');
        $second = $this->requestTokenFor('alice@example.test');

        $this->assertNotSame($first, $second);
        $this->assertSame(1, PasswordResetToken::query()->where('user_id', $user->id)->count());
        $this->post('/reset-password', [
            'token' => $first,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertSessionHasErrors('token');
    }

    public function test_valid_token_sets_a_new_password_and_signs_out_other_sessions(): void
    {
        $user = $this->makeUser('alice');
        DB::table('sessions')->insert([
            'id' => 'other-device-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => 'x',
            'last_activity' => time(),
        ]);

        $token = $this->requestTokenFor('alice@example.test');

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertRedirect(route('login'));

        $this->assertSame(0, DB::table('sessions')->where('user_id', $user->id)->count());
        $this->assertSame(0, PasswordResetToken::query()->where('user_id', $user->id)->count());

        $this->post('/login', ['login' => 'alice', 'password' => self::NEW_PASSWORD])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_old_password_no_longer_signs_in_after_reset(): void
    {
        $this->makeUser('alice');
        $token = $this->requestTokenFor('alice@example.test');

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ]);

        $this->post('/login', ['login' => 'alice', 'password' => self::OLD_PASSWORD])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_a_used_link_cannot_be_used_again(): void
    {
        $this->makeUser('alice');
        $token = $this->requestTokenFor('alice@example.test');

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertRedirect(route('login'));

        $this->post('/reset-password', [
            'token' => $token,
            'password' => 'yet-another-passphrase',
            'password_confirmation' => 'yet-another-passphrase',
        ])->assertSessionHasErrors('token');
    }

    public function test_an_expired_link_is_rejected(): void
    {
        $user = $this->makeUser('alice');
        $token = $this->requestTokenFor('alice@example.test');

        PasswordResetToken::query()->where('user_id', $user->id)->update(['expires_at' => now()->subMinute()]);

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertSessionHasErrors('token');

        $this->post('/login', ['login' => 'alice', 'password' => self::OLD_PASSWORD])->assertRedirect('/dashboard');
    }

    public function test_a_new_reset_token_lasts_thirty_minutes(): void
    {
        $user = $this->makeUser('carol');
        $this->requestTokenFor('carol@example.test');

        $expiresAt = PasswordResetToken::query()->where('user_id', $user->id)->value('expires_at');

        $this->assertTrue(
            $expiresAt->between(now()->addMinutes(29), now()->addMinutes(31)),
            'Reset token expiry must be about 30 minutes from issue (ID-04).',
        );
    }

    public function test_an_unknown_token_is_rejected(): void
    {
        $this->post('/reset-password', [
            'token' => str_repeat('b', 64),
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertSessionHasErrors('token');
    }

    public function test_a_disabled_account_cannot_reset_through_an_old_link(): void
    {
        $user = $this->makeUser('alice');
        $token = $this->requestTokenFor('alice@example.test');

        $user->update(['status' => 'disabled']);

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertSessionHasErrors('token');
    }

    public function test_a_short_or_mismatched_password_is_rejected_and_the_link_stays_usable(): void
    {
        $this->makeUser('alice');
        $token = $this->requestTokenFor('alice@example.test');

        $this->post('/reset-password', [
            'token' => $token,
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');

        $this->post('/reset-password', [
            'token' => $token,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => 'does-not-match-here',
        ])->assertSessionHasErrors('password');

        $this->assertSame(1, PasswordResetToken::query()->count());
    }

    public function test_reset_requests_are_rate_limited_per_address(): void
    {
        $this->makeUser('alice');
        Mail::fake();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/forgot-password', ['email' => 'alice@example.test']);
        }

        $this->post('/forgot-password', ['email' => 'alice@example.test'])
            ->assertSessionHasErrors('email');
    }

    public function test_an_inactive_identifier_does_not_receive_a_link(): void
    {
        $user = $this->makeUser('alice');
        AccountIdentifier::query()
            ->where('user_id', $user->id)
            ->where('kind', AccountIdentifier::KIND_EMAIL)
            ->update(['status' => AccountIdentifier::STATUS_RETIRED]);
        Mail::fake();

        $this->post('/forgot-password', ['email' => 'alice@example.test']);

        Mail::assertNothingSent();
    }
}
