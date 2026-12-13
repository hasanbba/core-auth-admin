<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Account owner. Login identifiers and password hashes live in their own
 * tables (account_identifiers, account_passwords) so that uniqueness and
 * credential data are enforced at the database level.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = ['display_name', 'status', 'created_at', 'avatar_path'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public const STATUS_ACTIVE = 'active';

    /** Soft-deleted ("Trash") accounts. Kept in the database and restorable from the Users list. */
    public const STATUS_DEACTIVATED = 'deactivated';

    protected static function booted(): void
    {
        // The users table has created_at but no updated_at, and it has no default value.
        static::creating(function (User $user): void {
            $user->created_at ??= now();
        });
    }

    public function identifiers(): HasMany
    {
        return $this->hasMany(AccountIdentifier::class, 'user_id');
    }

    public function password(): HasOne
    {
        return $this->hasOne(AccountPassword::class, 'user_id');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Stores a new password hash. Callers must check the password policy first.
     * $mustChange = true forces the user to choose a new password at next sign-in.
     */
    public function setPassword(string $plainPassword, bool $mustChange = false): void
    {
        AccountPassword::query()->updateOrCreate(
            ['user_id' => $this->getKey()],
            [
                'password_hash' => Hash::make($plainPassword),
                'changed_at' => now(),
                'must_change' => $mustChange,
            ],
        );

        $this->unsetRelation('password');
    }

    public function mustChangePassword(): bool
    {
        return (bool) $this->password?->must_change;
    }

    /**
     * Signs the user out everywhere except, optionally, the given session.
     */
    public function revokeSessions(?string $keepSessionId = null): void
    {
        DB::table('sessions')
            ->where('user_id', $this->getKey())
            ->when($keepSessionId !== null, fn ($q) => $q->where('id', '!=', $keepSessionId))
            ->delete();
    }

    /**
     * Laravel asks for the stored hash through this accessor. The hash is
     * kept in account_passwords, so it is read from that relation.
     */
    public function getAuthPassword(): ?string
    {
        return $this->password?->password_hash;
    }
}
