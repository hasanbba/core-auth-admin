<?php

namespace App\Plugins;

use Throwable;

/**
 * Loads a plugin's backend entry class after its installed files are verified.
 *
 * Plugin code is loaded only through this class, and only for an active plugin.
 * The autoloader is limited to the plugin's own namespace and its src folder.
 * Loaded classes stay loaded for the rest of the PHP process; deactivation stops
 * new requests from reaching them, it does not unload them.
 */
final class PluginRuntime
{
    /** Autoloaders already registered in this process, keyed by namespace and folder. */
    private static array $registered = [];

    public function __construct(
        private readonly PluginPackageVerifier $verifier,
        private readonly string $pluginsRoot,
    ) {
    }

    /** Installed folder of a plugin key under the plugins root. */
    public function folderFor(string $key): string
    {
        return $this->pluginsRoot.DIRECTORY_SEPARATOR.$key;
    }

    /**
     * @return array{entry: PluginEntry, version: string, files: array<string, string>, frontend_assets: list<string>}
     *
     * @throws PluginPackageException when the plugin cannot be trusted or loaded
     */
    public function load(string $key): array
    {
        $folder = $this->pluginsRoot.DIRECTORY_SEPARATOR.$key;

        if (! is_dir($folder)) {
            throw new PluginPackageException('The plugin folder is missing.');
        }

        $report = $this->verifier->verifyInstalled($folder);

        $manifest = json_decode((string) file_get_contents($folder.DIRECTORY_SEPARATOR.PluginDiscovery::MANIFEST_FILE), true);
        $class = is_array($manifest) ? ($manifest['backend_entry'] ?? null) : null;

        if (! is_string($class)) {
            throw new PluginPackageException('The plugin declares no backend entry.');
        }

        $this->registerAutoloader($key, $folder);

        try {
            if (! class_exists($class) || ! is_a($class, PluginEntry::class, true)) {
                throw new PluginPackageException('The backend entry does not implement the plugin entry contract.');
            }

            $entry = new $class();
        } catch (PluginPackageException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw new PluginPackageException('The backend entry could not be loaded.');
        }

        $assets = is_array($manifest['frontend_assets'] ?? null) ? $manifest['frontend_assets'] : [];

        return [
            'entry' => $entry,
            'version' => $report['version'],
            'files' => $report['files'],
            'frontend_assets' => $assets,
        ];
    }

    private function registerAutoloader(string $key, string $folder): void
    {
        $prefix = PluginDiscovery::namespaceFor($key).'\\';
        $source = $folder.DIRECTORY_SEPARATOR.'src';
        $id = $prefix.'|'.$folder;

        if (isset(self::$registered[$id])) {
            return;
        }

        self::$registered[$id] = true;

        spl_autoload_register(function (string $class) use ($prefix, $source): void {
            if (! str_starts_with($class, $prefix)) {
                return;
            }

            $file = $source.DIRECTORY_SEPARATOR.str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix))).'.php';

            if (is_file($file) && ! is_link($file)) {
                require $file;
            }
        });
    }
}
