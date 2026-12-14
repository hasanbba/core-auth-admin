<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * CORE-02 validation (proposal in docs/roadmap/CORE_02_SCOPE.md): session revocation and
 * CSRF protection on a state-changing request.
 */
class Core02RequestSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_revoke_sessions_keeps_only_the_given_session(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        foreach ([['kept-session', $user->id], ['stale-session', $user->id], ['foreign-session', $other->id]] as [$id, $owner]) {
            DB::table('sessions')->insert([
                'id' => $id,
                'user_id' => $owner,
                'payload' => 'x',
                'last_activity' => time(),
            ]);
        }

        $user->revokeSessions('kept-session');

        $remaining = DB::table('sessions')->orderBy('id')->pluck('id')->all();
        $this->assertSame(['foreign-session', 'kept-session'], $remaining);
    }

    public function test_revoke_sessions_without_a_keep_id_removes_all_of_the_users_sessions(): void
    {
        $user = User::factory()->create();
        DB::table('sessions')->insert([
            ['id' => 'one', 'user_id' => $user->id, 'payload' => 'x', 'last_activity' => time()],
            ['id' => 'two', 'user_id' => $user->id, 'payload' => 'x', 'last_activity' => time()],
        ]);

        $user->revokeSessions();

        $this->assertSame(0, DB::table('sessions')->where('user_id', $user->id)->count());
    }

    public function test_state_changing_request_without_a_csrf_token_is_refused(): void
    {
        // The framework skips request-forgery checks while running unit tests. Switch the
        // environment for this single request so the real middleware is exercised.
        $previous = $this->app['env'];
        $this->app->instance('env', 'local');

        try {
            $this->post('/login', ['login' => 'nobody', 'password' => 'not-a-password'])
                ->assertStatus(419);
        } finally {
            $this->app->instance('env', $previous);
        }
    }
}
