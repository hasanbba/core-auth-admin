<?php

namespace App\Auth;

use App\Authorization\Authorizer;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;

/**
 * Minimum password length by account level, and the common-password check.
 *
 * The level is the highest one the account holds: Super Admin, then any account
 * with an administrative capability, then everyone else. Policy is evaluated at
 * the time a password is set. When an account gains a higher level, its
 * password is marked for change at the next sign-in (see UserController).
 */
final class PasswordPolicy
{
    public const SUPER_ADMIN_MINIMUM = 15;

    public const ADMINISTRATOR_MINIMUM = 12;

    public const STANDARD_MINIMUM = 8;

    public const MAXIMUM = 128;

    /** Holding any of these makes an account an administrator for password purposes. */
    private const ADMINISTRATIVE_CAPABILITIES = [
        'users.manage',
        'roles.manage',
        'settings.manage',
        'plugins.manage',
    ];

    /**
     * Frequently used passwords. Compared in lower case. Kept short on purpose; the
     * length rules do most of the work.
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

    public function __construct(private readonly Authorizer $authorizer)
    {
    }

    public function minimumFor(User $user): int
    {
        if ($this->isSuperAdmin($user)) {
            return self::SUPER_ADMIN_MINIMUM;
        }

        foreach (self::ADMINISTRATIVE_CAPABILITIES as $capability) {
            if ($this->authorizer->can($user, $capability)) {
                return self::ADMINISTRATOR_MINIMUM;
            }
        }

        return self::STANDARD_MINIMUM;
    }

    /** A new account has no roles yet, so the standard minimum applies at creation. */
    public function minimumForNewAccount(): int
    {
        return self::STANDARD_MINIMUM;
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

    private function isSuperAdmin(User $user): bool
    {
        return RoleAssignment::query()
            ->join('roles', 'roles.id', '=', 'role_assignments.role_id')
            ->where('role_assignments.user_id', $user->getKey())
            ->where('role_assignments.status', RoleAssignment::STATUS_ACTIVE)
            ->where('roles.status', Role::STATUS_ACTIVE)
            ->whereNull('roles.deleted_at')
            ->where('roles.role_key', Role::SUPER_ADMIN)
            ->exists();
    }
}
