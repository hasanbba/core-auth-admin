<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A role. Soft-deleted roles are in the Trash: ordinary queries exclude them, and
 * they grant no capability. Raw joins on the roles table must add whereNull('deleted_at').
 */
class Role extends Model
{
    use SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISABLED = 'disabled';

    /** Key of the protected role that always holds every capability. */
    public const SUPER_ADMIN = 'super_admin';

    protected $table = 'roles';

    public $timestamps = false;

    protected $fillable = ['role_key', 'status', 'protected_flag'];

    protected $casts = [
        'protected_flag' => 'boolean',
    ];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(RoleAssignment::class, 'role_id');
    }
}
