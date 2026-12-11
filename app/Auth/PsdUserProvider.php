<?php

namespace App\Auth;

use App\Models\AccountIdentifier;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Resolves users through account_identifiers (username or email) and checks
 * passwords against account_passwords. Only active identifiers and active
 * users can authenticate.
 */
class PsdUserProvider implements UserProvider
{
    public function retrieveById($identifier): ?Authenticatable
    {
        return User::query()
            ->whereKey($identifier)
            ->where('status', User::STATUS_ACTIVE)
            ->first();
    }

    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        // Remember-me tokens are not used by this application.
        return null;
    }

    public function updateRememberToken(Authenticatable $user, $token): void
    {
        // Remember-me tokens are not used by this application.
    }

    /**
     * Expects credentials shaped as ['login' => '...', 'password' => '...'].
     * The login value is treated as an email when it contains '@'.
     */
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $login = trim((string) ($credentials['login'] ?? ''));

        if ($login === '') {
            return null;
        }

        $kind = Str::contains($login, '@') ? AccountIdentifier::KIND_EMAIL : AccountIdentifier::KIND_USERNAME;
        $canonical = AccountIdentifier::canonicalize($login);

        $identifier = AccountIdentifier::query()
            ->where('kind', $kind)
            ->where('reserved_value', $canonical)
            ->where('status', AccountIdentifier::STATUS_ACTIVE)
            ->first();

        return $identifier?->user()->where('status', User::STATUS_ACTIVE)->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $hash = $user->getAuthPassword();
        $plain = (string) ($credentials['password'] ?? '');

        if ($hash === null || $plain === '') {
            // Run a hash check anyway so that unknown and known accounts take similar time.
            Hash::check($plain, Hash::make('timing-equalizer'));

            return false;
        }

        return Hash::check($plain, $hash);
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // Rehashing on login can be added when hashing policy changes.
    }
}
