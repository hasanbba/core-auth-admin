<?php

namespace App\Plugins;

use App\Models\Plugin;
use App\Models\PluginVersion;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Technical activation and deactivation of an installed plugin (LT-03, PoC).
 *
 * Activation needs an installed plugin, administrative intent enabled and files
 * that still match the signed inventory and the recorded version. Only then is the
 * backend entry loaded and the plugin marked active. Deactivation marks it installed
 * and inactive again, so ordinary requests stop reaching its entry. Neither
 * operation changes installed files, version records, intent or plugin data.
 */
final class PluginActivator
{
    public function __construct(
        private readonly PluginRuntime $runtime,
        private readonly PluginAssets $assets,
    ) {
    }

    /**
     * @return array{key: string, version: string}
     *
     * @throws PluginPackageException for conditions the administrator can fix
     */
    public function activate(string $key): array
    {
        $plugin = Plugin::query()->where('plugin_key', $key)->first();

        if ($plugin === null || $plugin->technical_state !== Plugin::STATE_INSTALLED_INACTIVE) {
            throw new PluginPackageException('Only installed plugins can be activated.');
        }

        if ($plugin->administrative_intent !== Plugin::INTENT_ENABLED) {
            throw new PluginPackageException('Enable the plugin before activating it.');
        }

        $recorded = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->where('registration_state', PluginVersion::STATE_INSTALLED_INACTIVE)
            ->value('version_label');

        if ($recorded === null) {
            throw new PluginPackageException('The installed version record is missing.');
        }

        $loaded = $this->runtime->load($key);

        if ($loaded['version'] !== $recorded) {
            throw new PluginPackageException('The installed files do not match the recorded version.');
        }

        $folder = $this->runtime->folderFor($key);

        try {
            return DB::transaction(function () use ($key, $loaded, $folder): array {
                $locked = Plugin::query()->where('plugin_key', $key)->lockForUpdate()->first();

                if ($locked === null
                    || $locked->technical_state !== Plugin::STATE_INSTALLED_INACTIVE
                    || $locked->administrative_intent !== Plugin::INTENT_ENABLED) {
                    throw new PluginPackageException('The plugin changed while it was being activated. Try again.');
                }

                // Frontend files are published before the state changes; a failure removes them again.
                $this->assets->publish($key, $loaded['version'], $folder, $loaded['frontend_assets'], $loaded['files']);

                $locked->update(['technical_state' => Plugin::STATE_ACTIVE]);

                return ['key' => $key, 'version' => $loaded['version']];
            });
        } catch (Throwable $exception) {
            $this->assets->removeVersion($key, $loaded['version']);

            throw $exception;
        }
    }

    /**
     * @return array{key: string}
     *
     * @throws PluginPackageException when the plugin is not active
     */
    public function deactivate(string $key): array
    {
        $result = DB::transaction(function () use ($key): array {
            $plugin = Plugin::query()->where('plugin_key', $key)->lockForUpdate()->first();

            if ($plugin === null || $plugin->technical_state !== Plugin::STATE_ACTIVE) {
                throw new PluginPackageException('Only active plugins can be deactivated.');
            }

            $plugin->update(['technical_state' => Plugin::STATE_INSTALLED_INACTIVE]);

            return ['key' => $key];
        });

        // Published frontend files go once the state is committed, so no request is served a removed file.
        $this->assets->remove($key);

        return $result;
    }
}
