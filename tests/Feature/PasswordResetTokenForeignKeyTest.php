<?php

namespace Tests\Feature;

use App\Models\PasswordResetToken;
use Database\Factories\UserFactory;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The reset-token foreign key is RESTRICT (approved schema rule): deleting a user who still
 * has reset tokens is refused by the database instead of silently removing the tokens.
 */
class PasswordResetTokenForeignKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_user_with_reset_tokens_is_refused_by_the_database(): void
    {
        $user = UserFactory::new()->create();
        PasswordResetToken::query()->create([
            'user_id' => $user->id,
            'token_hash' => str_repeat('a', 64),
            'expires_at' => now()->addHour(),
            'created_at' => now(),
        ]);

        $this->expectException(QueryException::class);

        try {
            DB::table('users')->where('id', $user->id)->delete();
        } finally {
            $this->assertSame(1, DB::table('password_reset_tokens')->where('user_id', $user->id)->count());
        }
    }
}