<?php

namespace App\Plugins;

/**
 * Read-only discovery of plugin manifests in a plugins root folder.
 *
 * Each plugin lives in its own folder that contains a plugin.json manifest.
 * Discovery only reads and validates files. It never installs, activates,
 * includes or executes plugin code, and it never writes to the database.
 *
 * Manifest contract (strict): exactly the fields key, name, version and an
 * optional description. The key must equal the folder name. Symbolic links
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

    private const ALLOWED_FIELDS = ['key', 'name', 'version', 'description'];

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

        return $errors;
    }
}
