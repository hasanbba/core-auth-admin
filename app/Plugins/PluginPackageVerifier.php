<?php

namespace App\Plugins;

use ZipArchive;

/**
 * Verifies a plugin package without installing, extracting or running it.
 *
 * Package layout (ZIP, all control files at the root):
 *   plugin.json      manifest, same contract as discovery
 *   inventory.json   plugin, version, publisher and a SHA-256 for every other file
 *   inventory.sig    base64 Ed25519 signature over the exact bytes of inventory.json
 *
 * Checks, in order: archive structure and limits, trusted publisher, signature,
 * manifest, inventory binding, and exact file set with matching hashes. Files are
 * read from the archive as streams; nothing is written to disk and nothing is run.
 * A verified package is still not trusted for execution, and nothing here installs it.
 */
final class PluginPackageVerifier
{
    public const INVENTORY_FILE = 'inventory.json';

    public const SIGNATURE_FILE = 'inventory.sig';

    private const CONTROL_FILES = [self::INVENTORY_FILE, self::SIGNATURE_FILE];

    private const CONTROL_FILE_MAX_BYTES = 65536;

    private const INVENTORY_FIELDS = ['files', 'plugin', 'publisher', 'version'];

    private const BLOCKED_EXTENSIONS = ['exe', 'dll', 'so', 'sh', 'bat', 'cmd', 'ps1', 'phar'];

    private const HASH_PATTERN = '/^[0-9a-f]{64}$/';

    private const CHUNK_BYTES = 65536;

    /**
     * @param  array<string, string>  $publishers  publisher ID => base64 Ed25519 public key
     * @param  array{max_files: int, max_expanded_bytes: int, max_depth: int}  $limits
     */
    public function __construct(private readonly array $publishers, private readonly array $limits)
    {
    }

    /**
     * @return array{key: string, name: string, version: string, publisher: string, files: int, bytes: int}
     *
     * @throws PluginPackageException
     */
    public function verify(string $zipPath): array
    {
        $zip = new ZipArchive();

        if (! is_file($zipPath) || $zip->open($zipPath, ZipArchive::RDONLY) !== true) {
            throw new PluginPackageException('The file is not a readable ZIP archive.');
        }

        try {
            $this->scanEntries($zip);

            $inventoryBytes = $this->readControlFile($zip, self::INVENTORY_FILE);
            $inventory = $this->decodeInventory($inventoryBytes);
            $this->verifySignature($zip, $inventory['publisher'], $inventoryBytes);

            $manifest = $this->decodeJson(
                $this->readControlFile($zip, PluginDiscovery::MANIFEST_FILE),
                'The manifest is not valid JSON.',
            );

            $folder = is_string($manifest['key'] ?? null) ? $manifest['key'] : '';
            $errors = PluginDiscovery::validate($folder, $manifest);
            if ($errors !== []) {
                throw new PluginPackageException('The manifest is invalid: '.$errors[0]);
            }

            if ($inventory['plugin'] !== $manifest['key'] || $inventory['version'] !== $manifest['version']) {
                throw new PluginPackageException('The inventory does not match the manifest.');
            }

            $bytes = $this->verifyFiles($zip, $inventory['files']);

            return [
                'key' => $manifest['key'],
                'name' => $manifest['name'],
                'version' => $manifest['version'],
                'publisher' => $inventory['publisher'],
                'files' => count($inventory['files']),
                'bytes' => $bytes,
            ];
        } finally {
            $zip->close();
        }
    }

    /**
     * Rejects unsafe entries and enforces count and size limits from archive metadata.
     */
    private function scanEntries(ZipArchive $zip): void
    {
        $seen = [];
        $files = 0;
        $bytes = 0;

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if ($name === false) {
                throw new PluginPackageException('The package contains an unreadable entry name.');
            }

            $isDirectory = str_ends_with($name, '/');
            $path = $isDirectory ? rtrim($name, '/') : $name;

            if (! $this->isSafePath($path)) {
                throw new PluginPackageException('The package contains a path that is not allowed.');
            }

            if (substr_count($path, '/') + 1 > $this->limits['max_depth']) {
                throw new PluginPackageException('The package is nested too deeply.');
            }

            $lower = strtolower($path);
            if (isset($seen[$lower])) {
                throw new PluginPackageException('The package contains duplicate or conflicting paths.');
            }
            $seen[$lower] = true;

            $opsys = null;
            $attributes = null;
            $zip->getExternalAttributesIndex($index, $opsys, $attributes);
            if ($opsys === ZipArchive::OPSYS_UNIX && ((($attributes >> 16) & 0170000) === 0120000)) {
                throw new PluginPackageException('The package contains a symbolic link.');
            }

            if ($isDirectory) {
                continue;
            }

            if (in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::BLOCKED_EXTENSIONS, true)) {
                throw new PluginPackageException('The package contains a file type that is not allowed.');
            }

            $files++;
            $bytes += (int) ($zip->statIndex($index)['size'] ?? 0);

            if ($files > $this->limits['max_files']) {
                throw new PluginPackageException('The package contains too many files.');
            }

            if ($bytes > $this->limits['max_expanded_bytes']) {
                throw new PluginPackageException('The package expands beyond the allowed size.');
            }
        }
    }

    private function isSafePath(string $path): bool
    {
        if ($path === '' || str_contains($path, '\\') || str_contains($path, ':') || str_contains($path, "\0")) {
            return false;
        }

        if (str_starts_with($path, '/')) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }

    private function readControlFile(ZipArchive $zip, string $name): string
    {
        $stat = $zip->statName($name);
        if ($stat === false) {
            throw new PluginPackageException("The package is missing {$name}.");
        }

        if ((int) $stat['size'] > self::CONTROL_FILE_MAX_BYTES) {
            throw new PluginPackageException("The {$name} file is too large.");
        }

        $contents = $zip->getFromName($name);
        if ($contents === false) {
            throw new PluginPackageException("The package is missing {$name}.");
        }

        return $contents;
    }

    /**
     * @return array{files: array<string, string>, plugin: string, publisher: string, version: string}
     */
    private function decodeInventory(string $bytes): array
    {
        $data = $this->decodeJson($bytes, 'The inventory is not valid JSON.');

        $keys = array_keys($data);
        sort($keys);
        if ($keys !== self::INVENTORY_FIELDS) {
            throw new PluginPackageException('The inventory has unexpected fields.');
        }

        if (! is_string($data['plugin']) || ! is_string($data['publisher']) || ! is_string($data['version'])) {
            throw new PluginPackageException('The inventory has invalid identity fields.');
        }

        if (! is_array($data['files']) || $data['files'] === [] || array_is_list($data['files'])) {
            throw new PluginPackageException('The inventory must list files.');
        }

        $files = [];
        foreach ($data['files'] as $path => $hash) {
            $path = (string) $path;

            if (! $this->isSafePath($path) || in_array($path, self::CONTROL_FILES, true)) {
                throw new PluginPackageException('The inventory lists a path that is not allowed.');
            }

            if (! is_string($hash) || preg_match(self::HASH_PATTERN, $hash) !== 1) {
                throw new PluginPackageException('The inventory has an invalid file hash.');
            }

            $files[$path] = $hash;
        }

        if (! array_key_exists(PluginDiscovery::MANIFEST_FILE, $files)) {
            throw new PluginPackageException('The inventory must include the manifest.');
        }

        return [
            'files' => $files,
            'plugin' => $data['plugin'],
            'publisher' => $data['publisher'],
            'version' => $data['version'],
        ];
    }

    private function verifySignature(ZipArchive $zip, string $publisher, string $inventoryBytes): void
    {
        $publicKey = $this->publishers[$publisher] ?? null;
        if (! is_string($publicKey)) {
            throw new PluginPackageException('The publisher is not in the trust store.');
        }

        $publicBytes = base64_decode($publicKey, true);
        if ($publicBytes === false || strlen($publicBytes) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            throw new PluginPackageException('The trusted publisher key is invalid.');
        }

        $signature = base64_decode(trim($this->readControlFile($zip, self::SIGNATURE_FILE)), true);
        if ($signature === false || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            throw new PluginPackageException('The inventory signature is invalid.');
        }

        try {
            $valid = sodium_crypto_sign_verify_detached($signature, $inventoryBytes, $publicBytes);
        } catch (\SodiumException) {
            $valid = false;
        }

        if (! $valid) {
            throw new PluginPackageException('The inventory signature is invalid.');
        }
    }

    /**
     * Checks that the archive holds exactly the inventoried files and that each hash matches.
     *
     * @param  array<string, string>  $inventory
     * @return int total bytes read
     */
    private function verifyFiles(ZipArchive $zip, array $inventory): int
    {
        $actual = [];
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = (string) $zip->getNameIndex($index);
            if (str_ends_with($name, '/') || in_array($name, self::CONTROL_FILES, true)) {
                continue;
            }
            $actual[] = $name;
        }

        $declared = array_keys($inventory);
        sort($actual);
        sort($declared);

        if ($actual !== $declared) {
            throw new PluginPackageException('The package contents do not match its inventory.');
        }

        $total = 0;
        foreach ($inventory as $path => $expectedHash) {
            [$hash, $size] = $this->hashEntry($zip, (string) $path, $this->limits['max_expanded_bytes'] - $total);

            if (! hash_equals($expectedHash, $hash)) {
                throw new PluginPackageException('A file does not match its inventory hash.');
            }

            $total += $size;
        }

        return $total;
    }

    /**
     * @return array{0: string, 1: int} hex SHA-256 and byte count
     */
    private function hashEntry(ZipArchive $zip, string $name, int $budget): array
    {
        $stream = $zip->getStream($name);
        if ($stream === false) {
            throw new PluginPackageException('The package could not be read.');
        }

        $context = hash_init('sha256');
        $size = 0;

        try {
            while (! feof($stream)) {
                $chunk = fread($stream, self::CHUNK_BYTES);
                if ($chunk === false) {
                    throw new PluginPackageException('The package could not be read.');
                }

                $size += strlen($chunk);
                if ($size > $budget) {
                    throw new PluginPackageException('The package expands beyond the allowed size.');
                }

                hash_update($context, $chunk);
            }
        } finally {
            fclose($stream);
        }

        return [hash_final($context), $size];
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJson(string $bytes, string $message): array
    {
        try {
            $data = json_decode($bytes, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new PluginPackageException($message);
        }

        if (! is_array($data) || array_is_list($data)) {
            throw new PluginPackageException($message);
        }

        return $data;
    }
}
