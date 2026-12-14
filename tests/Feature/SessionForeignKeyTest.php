<?php

namespace Tests\Feature;

use Database\Factories\UserFactory;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The sessions to users foreign key is RESTRICT (approved schema rule, DEC-062): a user with a
 * session row cannot be deleted silently. Guest sessions (NULL user_id) remain allowed.
 */
class SessionForeignKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_user_with_a_session_is_refused_by_the_database(): void
    {
        $user = UserFactory::new()->create();
        DB::table('sessions')->insert([
            'id' => str_repeat('s', 40),
            'user_id' => $user->id,
            'payload' => '',
            'last_activity' => time(),
        ]);

        $this->expectException(QueryException::class);

        try {
            DB::table('users')->where('id', $user->id)->delete();
        } finally {
            $this->assertSame(1, DB::table('sessions')->where('user_id', $user->id)->count());
        }
    }

    public function test_a_guest_session_without_a_user_is_still_allowed(): void
    {
        DB::table('sessions')->insert([
            'id' => str_repeat('g', 40),
            'user_id' => null,
            'payload' => '',
            'last_activity' => time(),
        ]);

        $this->assertSame(1, DB::table('sessions')->whereNull('user_id')->count());
    }
}