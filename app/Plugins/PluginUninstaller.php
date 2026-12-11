<?php

namespace App\Plugins;

use App\Models\Plugin;
use App\Models\PluginVersion;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Uninstalls an installed plugin and keeps its data (LT-10, retained).
 *
 * Only installed-inactive plugins with intent disabled can be uninstalled. The
 * plugin folder is moved into a private trash folder first, so discovery stops
 * listing it in one step. The registry change is saved in a transaction. If that
 * fails, the folder is moved back. The trash is deleted only after success.
 * Version records, digests, intent and audit history are never deleted.
 */
final class PluginUninstaller
{
    public function __construct(
        private readonly string $pluginsRoot,
        private readonly string $trashRoot,
    ) {
    }

    /**
     * @return array{key: string, version: ?string}
     *
     * @throws PluginPackageException for conditions the administrator can fix
     * @throws RuntimeException when the filesystem fails
     */
    public function uninstallRetained(string $key): array
    {
        $plugin = Plugin::query()->where('plugin_key', $key)->first();

        if ($plugin === null || $plugin->technical_state !== Plugin::STATE_INSTALLED_INACTIVE) {
            throw new PluginPackageException('Only installed plugins can be uninstalled.');
        }

        if ($plugin->administrative_intent !== Plugin::INTENT_DISABLED) {
            throw new PluginPackageException('Disable the plugin before uninstalling it.');
        }

        $target = $this->pluginsRoot.DIRECTORY_SEPARATOR.$key;
        if (! is_dir($target)) {
            throw new PluginPackageException('The plugin folder is missing. Resolve it before uninstalling.');
        }

        $trash = $this->trashRoot.DIRECTORY_SEPARATOR.bin2hex(random_bytes(16));
        $trashedPlugin = $trash.DIRECTORY_SEPARATOR.'plugin';

        if (! mkdir($trash, 0700, true) || ! PluginFilesystem::renameFolder($target, $trashedPlugin)) {
            throw new RuntimeException('The plugin folder could not be moved.');
        }

        try {
            $version = $this->retain($plugin);
        } catch (Throwable $exception) {
            PluginFilesystem::renameFolder($trashedPlugin, $target);
            $this->removeTree($trash);

            throw $exception;
        }

        $this->removeTree($trash);

        return ['key' => $key, 'version' => $version];
    }

    private function retain(Plugin $plugin): ?string
    {
        return DB::transaction(function () use ($plugin): ?string {
            $latest = PluginVersion::query()
                ->where('plugin_id', $plugin->id)
                ->where('registration_state', PluginVersion::STATE_INSTALLED_INACTIVE)
                ->orderByDesc('id')
                ->first();

            PluginVersion::query()
                ->where('plugin_id', $plugin->id)
                ->where('registration_state', PluginVersion::STATE_INSTALLED_INACTIVE)
                ->update(['registration_state' => PluginVersion::STATE_UNINSTALLED_RETAINED]);

            $plugin->update(['technical_state' => Plugin::STATE_UNINSTALLED_RETAINED]);

            return $latest?->version_label;
        });
    }

    private function removeTree(string $path): void
    {
        if (is_link($path) || is_file($path)) {
            @unlink($path);

            return;
        }

        if (! is_dir($path)) {
            return;
        }

        foreach (array_diff(scandir($path) ?: [], ['.', '..']) as $item) {
            $this->removeTree($path.DIRECTORY_SEPARATOR.$item);
        }

        @rmdir($path);
    }
}
