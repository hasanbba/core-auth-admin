<?php

namespace Tests\Feature;

use App\Authorization\AuthorizationGuard;
use PDOException;
use RuntimeException;
use Tests\TestCase;

/**
 * PHY-04 retry evidence (TX-02/03): AuthorizationGuard::transaction retries a deadlock or lock wait
 * timeout up to three attempts in total, and does not retry any other error.
 *
 * This test does not use RefreshDatabase. Its wrapper transaction would make the call nested, and
 * Laravel retries only a top-level transaction. The callbacks write nothing, so the test leaves no
 * data behind. The concurrency errors are simulated with the message Laravel recognises, not produced
 * by a real MariaDB deadlock; a real two-connection deadlock is still not covered.
 */
class AuthorizationGuardRetryTest extends TestCase
{
    public function test_a_simulated_deadlock_is_retried_and_the_second_attempt_result_is_returned(): void
    {
        $attempts = 0;

        $result = AuthorizationGuard::transaction(function () use (&$attempts): string {
            $attempts++;

            if ($attempts === 1) {
                throw new PDOException('SQLSTATE[40001]: Deadlock found when trying to get lock; try restarting transaction');
            }

            return 'committed';
        });

        $this->assertSame('committed', $result);
        $this->assertSame(2, $attempts);
    }

    public function test_a_simulated_lock_wait_timeout_is_retried(): void
    {
        $attempts = 0;

        $result = AuthorizationGuard::transaction(function () use (&$attempts): string {
            $attempts++;

            if ($attempts < 3) {
                throw new PDOException('Lock wait timeout exceeded; try restarting transaction');
            }

            return 'committed';
        });

        $this->assertSame('committed', $result);
        $this->assertSame(3, $attempts);
    }

    public function test_a_concurrency_error_stops_after_three_attempts_and_is_rethrown(): void
    {
        $attempts = 0;

        try {
            AuthorizationGuard::transaction(function () use (&$attempts): void {
                $attempts++;

                throw new PDOException('Deadlock found when trying to get lock; try restarting transaction');
            });
            $this->fail('The deadlock was not rethrown after the last attempt.');
        } catch (PDOException $e) {
            $this->assertStringContainsString('Deadlock found', $e->getMessage());
        }

        $this->assertSame(3, $attempts);
    }

    public function test_an_ordinary_error_is_not_retried(): void
    {
        $attempts = 0;

        try {
            AuthorizationGuard::transaction(function () use (&$attempts): void {
                $attempts++;

                throw new RuntimeException('ordinary failure');
            });
            $this->fail('The ordinary error was not rethrown.');
        } catch (RuntimeException $e) {
            $this->assertSame('ordinary failure', $e->getMessage());
        }

        $this->assertSame(1, $attempts);
    }
}
