<?php

namespace App\Auth;

use App\Models\User;

/**
 * Password length and common-password rules (accepted: DEC-058).
 *
 * One minimum length applies to every account, whatever roles it holds. The
 * minimum is checked when a password is set. Passwords set before this rule
 * may be shorter; they keep working for sign-in.
 */
final class PasswordPolicy
{
    /** Applies to every account (DEC-058). */
    public const MINIMUM = 15;

    public const MAXIMUM = 128;

    /**
     * Frequently used passwords. Compared in lower case. Kept short on purpose; the
     * length rule does most of the work.
     */
    private const COMMON = [
        '123456789', '1234567890', '12345678', '11111111', '00000000', '123123123',
        'password', 'password1', 'password12', 'password123', 'passw0rd', 'p@ssw0rd',
        'qwerty', 'qwerty123', 'qwertyuiop', 'asdfghjk', 'zxcvbnm', 'qazwsx',
        'abc123', 'abcd1234', 'admin', 'admin1', 'admin123', 'admin1234', 'administrator',
        'letmein', 'welcome', 'welcome1', 'iloveyou', 'monkey', 'dragon', 'sunshine',
        'princess', 'football', 'baseball', 'master', 'shadow', 'superman', 'trustno1',
        'changeme', 'default', 'root', 'guest', 'test1234', 'login', 'system',
    ];

    /**
     * The minimum is the same for every account. The user argument is kept so
     * that callers stay stable if a per-account rule is approved later.
     */
    public function minimumFor(User $user): int
    {
        return self::MINIMUM;
    }

    public function minimumForNewAccount(): int
    {
        return self::MINIMUM;
    }

    /**
     * Returns the reason a password is not acceptable, or null when it is acceptable.
     * Length is counted in characters, not bytes.
     */
    public static function problemWith(string $password, int $minimum): ?string
    {
        if (mb_strlen($password, 'UTF-8') < $minimum) {
            return "Use at least {$minimum} characters.";
        }

        if (in_array(mb_strtolower($password, 'UTF-8'), self::COMMON, true)) {
            return 'This password is too common. Choose a less predictable one.';
        }

        return null;
    }
}
