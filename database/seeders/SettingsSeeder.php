<?php

namespace Database\Seeders;

use App\Models\SettingDefinition;
use Illuminate\Database\Seeder;

/**
 * Core setting definitions. Safe to run repeatedly; existing values are kept.
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            'site.name' => [
                'kind' => SettingDefinition::KIND_STRING,
                'rules' => [
                    'label' => 'Site name',
                    'help' => 'Shown in the administration header and page titles.',
                    'default' => 'Core administration',
                    'max' => 120,
                    'required' => true,
                ],
            ],
            'site.timezone' => [
                'kind' => SettingDefinition::KIND_CHOICE,
                'rules' => [
                    'label' => 'Time zone',
                    'help' => 'Used when showing dates in the administration panel.',
                    'default' => 'UTC',
                    'options' => [
                        ['value' => 'UTC', 'label' => 'UTC'],
                        ['value' => 'Asia/Dhaka', 'label' => 'Asia/Dhaka'],
                        ['value' => 'Europe/London', 'label' => 'Europe/London'],
                        ['value' => 'America/New_York', 'label' => 'America/New_York'],
                    ],
                ],
            ],
            'site.date_format' => [
                'kind' => SettingDefinition::KIND_CHOICE,
                'rules' => [
                    'label' => 'Date format',
                    'help' => 'How dates are shown in lists and activity.',
                    'default' => 'Y-m-d H:i',
                    'options' => [
                        ['value' => 'Y-m-d H:i', 'label' => '2026-12-11 21:40'],
                        ['value' => 'd/m/Y H:i', 'label' => '11/12/2026 21:40'],
                        ['value' => 'M j, Y g:i A', 'label' => 'Dec 11, 2026 9:40 PM'],
                    ],
                ],
            ],
            // Organization profile (FR-CLIENT-001). Stored as settings, so each installation holds its own profile.
            // Optional: blank clears the value, and a request that omits the field keeps the current value.
            'org.name' => [
                'kind' => SettingDefinition::KIND_STRING,
                'rules' => [
                    'label' => 'Organization name',
                    'help' => 'The legal or public name of the organization that runs this installation.',
                    'default' => null,
                    'max' => 120,
                    'optional' => true,
                ],
            ],
            'org.address' => [
                'kind' => SettingDefinition::KIND_STRING,
                'rules' => [
                    'label' => 'Organization address',
                    'help' => 'Postal address shown on the organization profile.',
                    'default' => null,
                    'max' => 255,
                    'optional' => true,
                ],
            ],
            'site.contact_email' => [
                'kind' => SettingDefinition::KIND_STRING,
                'rules' => [
                    'label' => 'Contact email',
                    'help' => 'Where users are directed to reach the administrators. Leave blank if not used.',
                    'default' => null,
                    'max' => 190,
                    'format' => 'email',
                    'optional' => true,
                ],
            ],
            'site.logo' => [
                'kind' => SettingDefinition::KIND_IMAGE,
                'rules' => [
                    'label' => 'Logo',
                    'help' => 'Shown in the administration header. PNG, JPG or WebP, up to 1 MB.',
                    'default' => null,
                    'max_kilobytes' => 1024,
                ],
            ],
            'site.favicon' => [
                'kind' => SettingDefinition::KIND_IMAGE,
                'rules' => [
                    'label' => 'Favicon',
                    'help' => 'Shown in the browser tab. PNG, WebP or ICO, up to 512 KB.',
                    'default' => null,
                    'max_kilobytes' => 512,
                ],
            ],
        ];

        foreach ($definitions as $key => $definition) {
            SettingDefinition::query()->updateOrCreate(
                ['setting_key' => $key],
                [
                    'value_kind' => $definition['kind'],
                    'rules' => json_encode($definition['rules'], JSON_THROW_ON_ERROR),
                    'owner_plugin_id' => null,
                ],
            );
        }
    }
}
