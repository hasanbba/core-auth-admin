<?php

namespace App\Settings;

use App\Models\SettingDefinition;
use App\Models\SettingValue;
use Illuminate\Support\Facades\Cache;

/**
 * Reads and writes core settings. A stored value overrides the definition's
 * default. Only the global context is used for now.
 */
class SettingsRepository
{
    public const GLOBAL_CONTEXT = 'global';

    private const CACHE_KEY = 'settings:global';

    /**
     * @return array<string, mixed> key => effective value
     */
    public function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $values = [];

            foreach (SettingDefinition::query()->get() as $definition) {
                $values[$definition->setting_key] = $this->effectiveValue($definition);
            }

            return $values;
        });
    }

    public function get(string $key, mixed $fallback = null): mixed
    {
        return $this->all()[$key] ?? $fallback;
    }

    /**
     * @param  array<string, mixed>  $values  key => new value (already validated)
     * @return array<string, array{before: mixed, after: mixed}> changed keys only
     */
    public function save(array $values): array
    {
        $changes = [];

        foreach ($values as $key => $value) {
            $definition = SettingDefinition::query()->where('setting_key', $key)->firstOrFail();
            $before = $this->effectiveValue($definition);

            if ($before === $value) {
                continue;
            }

            SettingValue::query()->updateOrCreate(
                ['definition_id' => $definition->id, 'context_key' => self::GLOBAL_CONTEXT],
                ['value' => json_encode($value, JSON_THROW_ON_ERROR), 'changed_at' => now()],
            );

            $changes[$key] = ['before' => $before, 'after' => $value];
        }

        Cache::forget(self::CACHE_KEY);

        return $changes;
    }

    /**
     * Formats a timestamp with the configured time zone and date format.
     */
    public function formatDateTime(?\DateTimeInterface $at): ?string
    {
        if ($at === null) {
            return null;
        }

        $timezone = (string) $this->get('site.timezone', 'UTC');
        $format = (string) $this->get('site.date_format', 'Y-m-d H:i');

        return \Carbon\CarbonImmutable::instance($at)->setTimezone($timezone)->format($format);
    }

    /**
     * @return array<string, mixed>
     */
    public function definitions(): array
    {
        return SettingDefinition::query()->orderBy('setting_key')->get()->map(fn (SettingDefinition $d) => [
            'key' => $d->setting_key,
            'kind' => $d->value_kind,
            'rules' => $d->rulesArray(),
            'value' => $this->effectiveValue($d),
        ])->values()->all();
    }

    private function effectiveValue(SettingDefinition $definition): mixed
    {
        $stored = SettingValue::query()
            ->where('definition_id', $definition->id)
            ->where('context_key', self::GLOBAL_CONTEXT)
            ->value('value');

        if ($stored !== null) {
            return json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
        }

        return $definition->rulesArray()['default'] ?? null;
    }
}
