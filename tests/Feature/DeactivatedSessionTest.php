<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Revocation of an open session when an account is deactivated (CORE-03 open gap).
 *
 * The status is changed directly in the database, without any session-revocation call, so this
 * proves the user provider alone ends the session. The auth guard is reset between requests so
 * each request resolves the user again, as a real browser request would.
 */
class DeactivatedSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        // The migrations use MariaDB-specific SQL, so these tests need a MariaDB connection.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Session tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        Cache::flush();
    }

    public function test_an_open_session_ends_on_the_next_request_after_deactivation(): void
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('session-check', 'correct-horse-1')->create();

        $this->post('/login', ['login' => 'session-check', 'password' => 'correct-horse-1'])
            ->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk();

        User::query()->whereKey($user->id)->update(['status' => User::STATUS_DEACTIVATED]);

        // A new request resolves the user again; the deactivated account must not be authenticated.
        app('auth')->forgetGuards();

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
