<?php

namespace App\Plugins;

use RuntimeException;

/**
 * Publishes a plugin's declared compiled frontend files into private storage, one
 * versioned folder per installed version, and resolves them for the asset route.
 *
 * Layout: <root>/<key>/<version>/<name>.js plus assets.json (name => SHA-256).
 * The root sits outside the public document root. Publishing copies only the
 * files listed in the manifest, and each copy must match its inventory hash.
 * Serving re-checks the hash of the stored file, so an altered copy is not served.
 */
final class PluginAssets
{
    private const MANIFEST = 'assets.json';

    public function __construct(private readonly string $root)
    {
    }

    /**
     * @param  list<string>  $declared  manifest paths, each frontend/<name>.js
     * @param  array<string, string>  $inventory  inventory path => SHA-256 from the verified folder
     *
     * @throws PluginPackageException when a declared file is missing or changed
     * @throws RuntimeException when the files cannot be written
     */
    public function publish(string $key, string $version, string $pluginFolder, array $declared, array $inventory): void
    {
        $target = $this->directory($key, $version);
        PluginFilesystem::removeTree($target);

        if ($declared === []) {
            return;
        }

        if (! is_dir($target) && ! mkdir($target, 0700, true)) {
            throw new RuntimeException('The plugin asset folder could not be created.');
        }

        $published = [];
        foreach ($declared as $path) {
            $name = basename($path);
            $source = $pluginFolder.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path);
            $hash = is_file($source) ? hash_file('sha256', $source) : false;

            if ($hash === false || ! isset($inventory[$path]) || ! hash_equals($inventory[$path], $hash)) {
                PluginFilesystem::removeTree($target);

                throw new PluginPackageException('A declared frontend asset is missing or changed.');
            }

            if (! copy($source, $target.DIRECTORY_SEPARATOR.$name)) {
                PluginFilesystem::removeTree($target);

                throw new RuntimeException('A frontend asset could not be published.');
            }

            $published[$name] = $hash;
        }

        if (file_put_contents($target.DIRECTORY_SEPARATOR.self::MANIFEST, json_encode($published, JSON_THROW_ON_ERROR)) === false) {
            PluginFilesystem::removeTree($target);

            throw new RuntimeException('The frontend asset list could not be written.');
        }
    }

    public function removeVersion(string $key, string $version): void
    {
        PluginFilesystem::removeTree($this->directory($key, $version));
    }

    /** Removes every published version of a plugin. */
    public function remove(string $key): void
    {
        PluginFilesystem::removeTree($this->root.DIRECTORY_SEPARATOR.$key);
    }

    /**
     * Page names (file names without .js) published for this version, or an empty list.
     *
     * @return list<string>
     */
    public function pageNames(string $key, string $version): array
    {
        $list = $this->readList($this->directory($key, $version));

        return $list === null ? [] : array_values(array_map(
            fn (string $name): string => substr($name, 0, -3),
            array_keys($list),
        ));
    }

    /**
     * Path of a published file that is listed for this version and still matches its
     * recorded hash, or null when it must not be served.
     */
    public function resolve(string $key, string $version, string $name): ?string
    {
        $target = $this->directory($key, $version);
        $list = $this->readList($target);

        if ($list === null || ! isset($list[$name])) {
            return null;
        }

        $file = $target.DIRECTORY_SEPARATOR.$name;
        $hash = is_file($file) ? hash_file('sha256', $file) : false;

        if ($hash === false || ! hash_equals($list[$name], $hash)) {
            return null;
        }

        return $file;
    }

    private function directory(string $key, string $version): string
    {
        return $this->root.DIRECTORY_SEPARATOR.$key.DIRECTORY_SEPARATOR.$version;
    }

    /** @return array<string, string>|null */
    private function readList(string $directory): ?array
    {
        $file = $directory.DIRECTORY_SEPARATOR.self::MANIFEST;

        if (! is_file($file) || is_link($file)) {
            return null;
        }

        $data = json_decode((string) file_get_contents($file), true);

        return is_array($data) ? $data : null;
    }
}
