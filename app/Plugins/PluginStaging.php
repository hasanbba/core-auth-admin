<?php

namespace App\Plugins;

use RuntimeException;

/**
 * Private staging for verified plugin packages.
 *
 * A staged package is a byte-for-byte copy of an archive that passed
 * verification, stored under its own random folder. Staging never touches the
 * live plugins folder, and nothing here extracts or runs package contents.
 * Each folder holds the archive, its digest and the time it was staged.
 * Staged folders are removed by the plugins:clean-staging command.
 */
final class PluginStaging
{
    public const PACKAGE_FILE = 'package.zip';

    public const META_FILE = 'meta.json';

    private const ID_PATTERN = '/^[0-9a-f]{32}$/';

    public function __construct(private readonly string $root)
    {
    }

    /**
     * Copies a verified archive into a new staging folder and returns its ID.
     *
     * @param  array<string, string>  $meta  identity fields to keep with the package (key, version, publisher)
     *
     * @throws PluginPackageException when the archive no longer matches the verified digest
     * @throws RuntimeException when the staging folder cannot be written
     */
    public function stage(string $zipPath, string $verifiedDigest, array $meta): string
    {
        if (! is_file($zipPath) || ! hash_equals($verifiedDigest, (string) hash_file('sha256', $zipPath))) {
            throw new PluginPackageException('The package changed after verification. Upload it again.');
        }

        $id = bin2hex(random_bytes(16));
        $directory = $this->directory($id);

        if (! mkdir($directory, 0700, true)) {
            throw new RuntimeException('The staging folder could not be created.');
        }

        $target = $directory.DIRECTORY_SEPARATOR.self::PACKAGE_FILE;

        if (! copy($zipPath, $target) || ! hash_equals($verifiedDigest, (string) hash_file('sha256', $target))) {
            $this->removeDirectory($directory);

            throw new RuntimeException('The package could not be staged.');
        }

        file_put_contents(
            $directory.DIRECTORY_SEPARATOR.self::META_FILE,
            json_encode($meta + ['digest' => $verifiedDigest, 'staged_at' => time()], JSON_THROW_ON_ERROR),
        );

        return $id;
    }

    /**
     * Removes staged folders older than the given age. Folders that do not look
     * like staging IDs are ignored, so unrelated files are never deleted.
     *
     * @return int number of folders removed
     */
    public function cleanup(int $maxAgeSeconds): int
    {
        if (! is_dir($this->root)) {
            return 0;
        }

        $cutoff = time() - $maxAgeSeconds;
        $removed = 0;

        foreach (glob($this->root.DIRECTORY_SEPARATOR.'*', GLOB_ONLYDIR) ?: [] as $directory) {
            if (preg_match(self::ID_PATTERN, basename($directory)) !== 1 || is_link($directory)) {
                continue;
            }

            if ($this->stagedAt($directory) <= $cutoff) {
                $this->removeDirectory($directory);
                $removed++;
            }
        }

        return $removed;
    }

    /**
     * Finds a staged package by ID. Returns null for unknown or malformed IDs.
     *
     * @return array{dir: string, zip: string, meta: array<string, mixed>}|null
     */
    public function locate(string $id): ?array
    {
        if (preg_match(self::ID_PATTERN, $id) !== 1) {
            return null;
        }

        $directory = $this->directory($id);
        $zip = $directory.DIRECTORY_SEPARATOR.self::PACKAGE_FILE;
        $meta = $directory.DIRECTORY_SEPARATOR.self::META_FILE;

        if (! is_file($zip) || ! is_file($meta)) {
            return null;
        }

        $data = json_decode((string) file_get_contents($meta), true);
        if (! is_array($data) || ! is_string($data['digest'] ?? null) || ! is_string($data['key'] ?? null)) {
            return null;
        }

        return ['dir' => $directory, 'zip' => $zip, 'meta' => $data];
    }

    /** Removes one staged folder and everything in it, such as a failed extraction. */
    public function discard(string $id): void
    {
        if (preg_match(self::ID_PATTERN, $id) === 1 && is_dir($this->directory($id))) {
            $this->removeTree($this->directory($id));
        }
    }

    private function directory(string $id): string
    {
        return $this->root.DIRECTORY_SEPARATOR.$id;
    }

    private function stagedAt(string $directory): int
    {
        $meta = @file_get_contents($directory.DIRECTORY_SEPARATOR.self::META_FILE);
        $data = $meta === false ? null : json_decode($meta, true);

        return is_array($data) && is_int($data['staged_at'] ?? null) ? $data['staged_at'] : 0;
    }

    private function removeDirectory(string $directory): void
    {
        $this->removeTree($directory);
    }

    /** Recursively deletes a folder. Symbolic links are removed, never followed. */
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
