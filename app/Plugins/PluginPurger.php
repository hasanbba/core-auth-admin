<?php

namespace App\Plugins;

use App\Audit\AuditRecorder;
use App\Models\Permission;
use App\Models\Plugin;
use App\Models\PluginVersion;
use App\Models\SettingDefinition;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Permanently removes an uninstalled plugin's registry record and version history.
 *
 * Only a plugin in the uninstalled state can be purged, so no installed files are
 * touched here. The audit trail is kept: the purge itself is recorded before the rows
 * are removed, and audit events are never deleted. A plugin that owns permissions or
 * settings is refused, because that data needs its own removal path first.
 */
final class PluginPurger
{
    public function __construct(private readonly AuditRecorder $audit)
    {
    }

    /**
     * @return array{key: string, versions: int}
     *
     * @throws PluginPackageException when the plugin cannot be purged
     */
    public function purge(?User $actor, string $key): array
    {
        return DB::transaction(function () use ($actor, $key): array {
            $plugin = Plugin::query()->where('plugin_key', $key)->lockForUpdate()->first();

            if ($plugin === null) {
                throw new PluginPackageException('The plugin is not registered.');
            }

            if ($plugin->technical_state !== Plugin::STATE_UNINSTALLED_RETAINED) {
                throw new PluginPackageException('Only an uninstalled plugin can be deleted permanently. Uninstall it first.');
            }

            $ownsData = Permission::query()->where('plugin_id', $plugin->id)->exists()
                || SettingDefinition::query()->where('owner_plugin_id', $plugin->id)->exists();

            if ($ownsData) {
                throw new PluginPackageException('This plugin owns permissions or settings, so it cannot be deleted yet.');
            }

            $versions = PluginVersion::query()->where('plugin_id', $plugin->id)->count();

            $this->audit->record($actor, 'plugin.purged', 'plugin:'.$key, context: ['versions' => $versions]);

            PluginVersion::query()->where('plugin_id', $plugin->id)->delete();
            $plugin->delete();

            return ['key' => $key, 'versions' => $versions];
        });
    }
}
