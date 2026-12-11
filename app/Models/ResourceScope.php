<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceScope extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISABLED = 'disabled';

    /** Provider and target of the single global scope used for core-wide roles. */
    public const GLOBAL_PROVIDER = 'core';
    public const GLOBAL_TYPE = 'global';
    public const GLOBAL_TARGET = '*';

    protected $table = 'resource_scopes';

    public $timestamps = false;

    protected $fillable = ['provider_key', 'scope_type', 'target_key', 'status'];
}
