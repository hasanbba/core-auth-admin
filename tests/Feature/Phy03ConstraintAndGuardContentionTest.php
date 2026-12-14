<?php

namespace Tests\Feature;

use App\Authorization\AuthorizationGuard;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;
use Tests\TestCase;

/**
 * Behavioural checks for PHY-03 and PHY-04 (DEC-062): the database rejects a must-change
 * value other than 0 or 1, and a second connection cannot take the authorization guard
 * row while a security-bearing transaction holds it.
 */
class Phy03ConstraintAndGuardContentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_a_must_change_value_other_than_zero_or_one(): void
    {
        $user = \App\Models\User::factory()->create();
        DB::table('account_passwords')->insert([
            'user_id' => $user->id,
            'password_hash' => 'not-a-real-hash',
            'changed_at' => now(),
            'must_change' => 0,
        ]);

        $this->expectException(QueryException::class);

        DB::table('account_passwords')->where('user_id', $user->id)->update(['must_change' => 2]);
    }

    public function test_guarded_transaction_returns_the_callback_result_and_commits_the_bump(): void
    {
        $before = (int) DB::table('authorization_guard')->where('id', 1)->value('revision');

        $result = AuthorizationGuard::transaction(fn () => AuthorizationGuard::lockAndBump());

        $this->assertSame($before + 1, $result);
    }

    public function test_second_connection_cannot_lock_the_guard_row_while_a_transaction_holds_it(): void
    {
        $this->assertGreaterThanOrEqual(1, DB::transactionLevel());
        AuthorizationGuard::lockAndBump();

        $config = DB::connection()->getConfig();
        $pdo = new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s', $config['host'], $config['port'] ?? 3306, $config['database']),
            $config['username'],
            $config['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
        $pdo->exec('SET SESSION innodb_lock_wait_timeout = 1');

        $this->expectException(PDOException::class);

        try {
            $pdo->query('SELECT revision FROM authorization_guard WHERE id = 1 FOR UPDATE');
        } finally {
            unset($pdo);
        }
    }
}
