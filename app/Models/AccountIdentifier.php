<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A username or email that a user can sign in with.
 * `reserved_value` holds the canonical value only while the claim is held,
 * so the unique index (kind, reserved_value) prevents duplicates.
 */
class AccountIdentifier extends Model
{
    public const KIND_USERNAME = 'username';
    public const KIND_EMAIL = 'email';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_RETIRED = 'retired';
    public const STATUS_RELEASED = 'released';

    protected $table = 'account_identifiers';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'kind',
        'display_value',
        'canonical_value',
        'reserved_value',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Canonical form used for lookups: trimmed and lower-cased.
     */
    public static function canonicalize(string $value): string
    {
        return mb_strtolower(trim($value), 'UTF-8');
    }
}
