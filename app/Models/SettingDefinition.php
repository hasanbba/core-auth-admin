<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SettingDefinition extends Model
{
    public const KIND_STRING = 'string';
    public const KIND_CHOICE = 'choice';
    public const KIND_INTEGER = 'integer';

    protected $table = 'setting_definitions';

    public $timestamps = false;

    protected $fillable = ['setting_key', 'value_kind', 'rules', 'owner_plugin_id'];

    /** @return array<string, mixed> */
    public function rulesArray(): array
    {
        return json_decode((string) $this->rules, true, 512, JSON_THROW_ON_ERROR) ?? [];
    }

    public function values(): HasMany
    {
        return $this->hasMany(SettingValue::class, 'definition_id');
    }
}
