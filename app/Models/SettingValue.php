<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingValue extends Model
{
    protected $table = 'setting_values';

    public $timestamps = false;

    protected $fillable = ['definition_id', 'context_key', 'value', 'changed_at'];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function definition(): BelongsTo
    {
        return $this->belongsTo(SettingDefinition::class, 'definition_id');
    }
}
