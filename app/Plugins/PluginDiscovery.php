<?php

namespace App\Plugins;

/**
 * Read-only discovery of plugin manifests in a plugins root folder.
 *
 * Each plugin lives in its own folder that contains a plugin.json manifest.
 * Discovery only reads and validates files. It never installs, activates,
 * includes or executes plugin code, and it never writes to the database.
 *
 * Manifest contract (strict): the fields key, name, version, and the optional
 * description and backend_entry. The key must equal the folder name. Symbolic links
 * are ignored so a plugin folder cannot point at files outside the root.
 */
final class PluginDiscovery
{
    public const MANIFEST_FILE = 'plugin.json';

    public const MAX_MANIFEST_BYTES = 65536;

    private const KEY_PATTERN = '/^[a-z][a-z0-9-]{2,63}$/';

    private const VERSION_PATTERN = '/^\d+\.\d+\.\d+$/';

    private const NAME_MAX_LENGTH = 120;

    private const DESCRIPTION_MAX_LENGTH = 500;

    private const ALLOWED_FIELDS = ['key', 'name', 'version', 'description', 'backend_entry', 'frontend_assets', 'provides'];

    /** Contracts a plugin may provide. Only 'home' exists: the public home page view. */
    private const PROVIDABLE = ['home'];

    /** A provided view must be a Blade file in the plugin's views folder, for example views/home.blade.php. */
    public const HOME_VIEW_PATTERN = '/^views\/([a-z][a-z0-9_-]{0,63})\.blade\.php$/';

    private const ASSET_PATTERN = '/^frontend\/([A-Za-z0-9][A-Za-z0-9._-]{0,80}\.js)$/';

    private const MAX_FRONTEND_ASSETS = 20;

    private const CLASS_PATTERN = '/^[A-Za-z][A-Za-z0-9_]*(\\\\[A-Za-z][A-Za-z0-9_]*)*$/';

    /**
     * The PHP namespace that a plugin's backend entry class must live in. Derived from
     * the key, so one plugin cannot declare classes in another plugin's or Core's namespace.
     * Example: branch-tools => PSD\Plugins\BranchTools
     */
    public static function namespaceFor(string $key): string
    {
        $studly = implode('', array_map('ucfirst', explode('-', $key)));

        return 'PSD\\Plugins\\'.$studly;
    }

    public function __construct(private readonly string $root)
    {
    }

    /**
     * @return list<array{folder: string, key: ?string, name: ?string, version: ?string, description: ?string, valid: bool, errors: list<string>}>
     */
    public function discover(): array
    {
        if (! is_dir($this->root)) {
            return [];
        }

        $folders = array_values(array_diff(scandir($this->root) ?: [], ['.', '..']));
        sort($folders);

        $entries = [];
        foreach ($folders as $folder) {
            $directory = $this->root.DIRECTORY_SEPARATOR.$folder;
            $manifest = $directory.DIRECTORY_SEPARATOR.self::MANIFEST_FILE;

            if (is_link($directory) || ! is_dir($directory)) {
                continue;
            }

            if (is_link($manifest) || ! is_file($manifest)) {
                continue;
            }

            $entries[] = $this->inspect($folder, $manifest);
        }

        return $entries;
    }

    /**
     * @return array{folder: string, key: ?string, name: ?string, version: ?string, description: ?string, valid: bool, errors: list<string>}
     */
    private function inspect(string $folder, string $manifest): array
    {
        $entry = [
            'folder' => $folder,
            'key' => null,
            'name' => null,
            'version' => null,
            'description' => null,
            'valid' => false,
            'errors' => [],
        ];

        if ((int) filesize($manifest) > self::MAX_MANIFEST_BYTES) {
            $entry['errors'][] = 'The manifest is larger than 64 KB.';

            return $entry;
        }

        try {
            $data = json_decode((string) file_get_contents($manifest), true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $entry['errors'][] = 'The manifest is not valid JSON.';

            return $entry;
        }

        if (! is_array($data) || array_is_list($data)) {
            $entry['errors'][] = 'The manifest must be a JSON object.';

            return $entry;
        }

        $entry['errors'] = self::validate($folder, $data);
        $entry['valid'] = $entry['errors'] === [];

        foreach (['key', 'name', 'version', 'description'] as $field) {
            if (is_string($data[$field] ?? null)) {
                $entry[$field] = $data[$field];
            }
        }

        return $entry;
    }

    /**
     * Validates manifest data against the strict contract. Shared with package
     * verification so both paths enforce the same rules.
     *
     * @param  array<string, mixed>  $data
     * @return list<string>
     */
    public static function validate(string $folder, array $data): array
    {
        $errors = [];

        foreach (array_keys($data) as $field) {
            if (! in_array((string) $field, self::ALLOWED_FIELDS, true)) {
                $errors[] = 'Unknown field: '.(string) $field.'.';
            }
        }

        $key = $data['key'] ?? null;
        if (! is_string($key) || preg_match(self::KEY_PATTERN, $key) !== 1) {
            $errors[] = 'The key must be 3–64 lowercase letters, digits or dashes, starting with a letter.';
        } elseif ($key !== $folder) {
            $errors[] = 'The key must match the folder name.';
        }

        $name = $data['name'] ?? null;
        if (! is_string($name) || trim($name) === '' || mb_strlen($name) > self::NAME_MAX_LENGTH) {
            $errors[] = 'The name is required and must be at most 120 characters.';
        }

        $version = $data['version'] ?? null;
        if (! is_string($version) || preg_match(self::VERSION_PATTERN, $version) !== 1) {
            $errors[] = 'The version must use the form 1.2.3.';
        }

        if (array_key_exists('description', $data)) {
            $description = $data['description'];
            if (! is_string($description) || mb_strlen($description) > self::DESCRIPTION_MAX_LENGTH) {
                $errors[] = 'The description must be text of at most 500 characters.';
            }
        }

        // Optional. Compiled frontend files, each frontend/<name>.js. Names must be unique because
        // they are published flat into one versioned folder (see PluginAssets).
        if (array_key_exists('frontend_assets', $data)) {
            $assets = $data['frontend_assets'];
            $names = [];

            if (! is_array($assets) || ! array_is_list($assets) || count($assets) > self::MAX_FRONTEND_ASSETS) {
                $errors[] = 'The frontend assets must be a list of at most 20 files.';
            } else {
                foreach ($assets as $asset) {
                    if (! is_string($asset) || preg_match(self::ASSET_PATTERN, $asset, $match) !== 1) {
                        $errors[] = 'Each frontend asset must be frontend/<name>.js.';
                        break;
                    }

                    if (isset($names[$match[1]])) {
                        $errors[] = 'Frontend asset names must be unique.';
                        break;
                    }

                    $names[$match[1]] = true;
                }
            }
        }

        // Optional. Contracts the plugin supplies to Core. Only views a verified package provides are used.
        if (array_key_exists('provides', $data)) {
            $provides = $data['provides'];
            if (! is_array($provides) || array_is_list($provides)) {
                $errors[] = 'The provides field must be an object.';
            } else {
                foreach ($provides as $contract => $path) {
                    if (! in_array((string) $contract, self::PROVIDABLE, true)) {
                        $errors[] = 'Unknown provided contract: '.(string) $contract.'.';
                    } elseif ($contract === 'home' && (! is_string($path) || preg_match(self::HOME_VIEW_PATTERN, $path) !== 1)) {
                        $errors[] = 'The home view must be views/<name>.blade.php.';
                    }
                }
            }
        }

        // Optional. Names the class Core resolves when the plugin is activated (see PluginRuntime).
        if (array_key_exists('backend_entry', $data)) {
            $entry = $data['backend_entry'];
            $namespace = is_string($key) && preg_match(self::KEY_PATTERN, $key) === 1
                ? self::namespaceFor($key)
                : null;

            if (! is_string($entry) || preg_match(self::CLASS_PATTERN, $entry) !== 1) {
                $errors[] = 'The backend entry must be a fully qualified class name.';
            } elseif ($namespace === null || ! str_starts_with($entry, $namespace.'\\')) {
                $errors[] = 'The backend entry must be inside the plugin namespace.';
            }
        }

        return $errors;
    }
}
