<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Http\Controllers\Controller;
use App\Models\SettingDefinition;
use App\Settings\SettingsRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsRepository $settings,
        private readonly AuditRecorder $audit,
    ) {
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Index', [
            'title' => 'Settings',
            'settings' => $this->settings->definitions(),
            'canManage' => request()->user()->can('core.settings.write'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Image settings change only through BrandingController, so the general form never touches them.
        $definitions = collect($this->settings->definitions())
            ->reject(fn (array $definition): bool => $definition['kind'] === SettingDefinition::KIND_IMAGE)
            ->keyBy('key');

        $input = (array) $request->input('settings', []);

        // Validator treats dots as nested paths, so field names use "__" instead of ".".
        $fields = [];
        $rules = [];
        $kept = [];

        foreach ($definitions as $key => $definition) {
            // An optional setting that the request does not mention keeps its current value.
            if ($this->isOptional($definition) && ! array_key_exists($key, $input)) {
                $kept[] = $key;

                continue;
            }

            $field = $this->fieldName($key);
            $value = $input[$key] ?? null;

            // Blank text means "no value". Validator does not convert empty strings to null by itself.
            $fields[$field] = is_string($value) && trim($value) === '' ? null : $value;
            $rules[$field] = $this->ruleFor($definition);
        }

        $validated = Validator::make($fields, $rules)->validate();

        $values = [];
        foreach ($definitions->keys() as $key) {
            if (in_array($key, $kept, true)) {
                continue;
            }

            $values[$key] = $validated[$this->fieldName($key)];
        }

        $changes = $this->settings->save($values);

        if ($changes !== []) {
            $this->audit->record($request->user(), 'settings.changed', 'settings:global', context: [
                'keys' => implode(',', array_keys($changes)),
            ]);
        }

        return back()->with('status', $changes === [] ? 'No changes to save.' : 'Settings saved.');
    }

    private function fieldName(string $key): string
    {
        return str_replace('.', '__', $key);
    }

    /**
     * Rules come from the stored definition, so only known settings can be changed.
     *
     * @param  array<string, mixed>  $definition
     * @return array<int, mixed>
     */
    private function ruleFor(array $definition): array
    {
        $setting = $definition['rules'];

        return match ($definition['kind']) {
            'choice' => ['required', 'string', Rule::in(array_column($setting['options'] ?? [], 'value'))],
            'integer' => ['required', 'integer', 'min:'.($setting['min'] ?? 0), 'max:'.($setting['max'] ?? 2147483647)],
            default => $this->textRules($setting),
        };
    }

    /**
     * @param  array<string, mixed>  $setting
     * @return array<int, mixed>
     */
    private function textRules(array $setting): array
    {
        $rules = [
            $this->isOptional(['rules' => $setting]) ? 'nullable' : 'required',
            'string',
            'max:'.($setting['max'] ?? 255),
        ];

        if (($setting['format'] ?? null) === 'email') {
            $rules[] = 'email';
        }

        return $rules;
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function isOptional(array $definition): bool
    {
        return (bool) ($definition['rules']['optional'] ?? false);
    }
}
