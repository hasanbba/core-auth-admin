<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    protected $table = 'audit_events';

    public $timestamps = false;

    protected $fillable = [
        'actor_user_id',
        'actor_ref',
        'subject_ref',
        'event_key',
        'outcome',
        'correlation_key',
        'occurred_at',
        'context',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];
}
