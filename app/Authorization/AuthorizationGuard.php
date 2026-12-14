<?php

namespace App\Authorization;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Installation-wide serialization of security-bearing writes (DEC-029, PHY-04).
 *
 * The fixed authorization_guard row is locked and its revision incremented inside the write's
 * transaction. Concurrent security changes therefore queue behind one another. A missing row or a
 * call outside a transaction refuses the write (fail closed).
 */
final class AuthorizationGuard
{
    private const ROW_ID = 1;

    /**
     * Locks the guard row, increments its revision, and returns the new revision.
     *
     * @throws RuntimeException when called outside a transaction or when the row is missing
     */
    public static function lockAndBump(): int
    {
        if (DB::transactionLevel() < 1) {
            throw new RuntimeException('The authorization guard must be locked inside a transaction.');
        }

        $revision = DB::table('authorization_guard')
            ->where('id', self::ROW_ID)
            ->lockForUpdate()
            ->value('revision');

        if ($revision === null) {
            throw new RuntimeException('The authorization guard row is missing; the security-bearing write is refused.');
        }

        $next = (int) $revision + 1;

        DB::table('authorization_guard')->where('id', self::ROW_ID)->update(['revision' => $next]);

        return $next;
    }
}