<?php

namespace App\Plugins;

use RuntimeException;
use ZipArchive;

/**
 * Verifies a plugin package and can extract its declared files into a new folder.
 *
 * Package layout (ZIP, all control files at the root):
 *   plugin.json      manifest, same contract as discovery
 *   inventory.json   plugin, version, publisher and a SHA-256 for every other file
 *   inventory.sig    base64 Ed25519 signature over the exact bytes of inventory.json
 *
 * Checks, in order: archive structure and limits, trusted publisher, signature,
 * manifest, inventory binding, and exact file set with matching hashes. verify()
 * reads the archive as streams and writes nothing. extractTo() writes only into the
 * destination folder it is given, and never runs package code.
 */
final class PluginPackageVerifier
{
    public const INVENTORY_FILE = 'inventory.json';

    public const SIGNATURE_FILE = 'inventory.sig';

    private const CONTROL_FILES = [self::INVENTORY_FILE, self::SIGNATURE_FILE];

    /** Reserved folder inside an installed plugin that holds its signed inventory copy. */
    public const CONTROL_FOLDER = '.psd';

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
        $zip = $this->open($zipPath);

        try {
            return $this->inspect($zip)[0];
        } finally {
            $zip->close();
        }
    }

    /**
     * Verifies the archive, then writes its declared files into $destination.
     * The destination must not exist yet. Every file is hashed while it is written.
     *
     * @return array{key: string, name: string, version: string, publisher: string, files: int, bytes: int}
     *
     * @throws PluginPackageException
     * @throws RuntimeException when files cannot be written
     */
    public function extractTo(string $zipPath, string $destination): array
    {
        $zip = $this->open($zipPath);

        try {
            [$report, $files] = $this->inspect($zip);

            foreach (array_keys($files) as $path) {
                if (in_array('migrations', array_map('strtolower', explode('/', (string) $path)), true)) {
                    throw new PluginPackageException('Packages with migrations are not supported yet.');
                }
            }

            $this->writeFiles($zip, $files, $destination);
            $this->writeControlCopies($zip, $destination);

            return $report;
        } finally {
            $zip->close();
        }
    }

    private function open(string $zipPath): ZipArchive
    {
        $zip = new ZipArchive();

        if (! is_file($zipPath) || $zip->open($zipPath, ZipArchive::RDONLY) !== true) {
            throw new PluginPackageException('The file is not a readable ZIP archive.');
        }

        return $zip;
    }

    /**
     * @return array{0: array{key: string, name: string, version: string, publisher: string, files: int, bytes: int}, 1: array<string, string>}
     */
    private function inspect(ZipArchive $zip): array
    {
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

        $report = [
            'key' => $manifest['key'],
            'name' => $manifest['name'],
            'version' => $manifest['version'],
            'publisher' => $inventory['publisher'],
            'files' => count($inventory['files']),
            'bytes' => $bytes,
        ];

        return [$report, $inventory['files']];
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

            $opsys = 0;
            $attributes = 0;
            $zip->getExternalAttributesIndex($index, $opsys, $attributes);
            if ($opsys === ZipArchive::OPSYS_UNIX && (($attributes >> 16) & 0170000) === 0120000) {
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
        $this->verifySignatureBytes($publisher, $inventoryBytes, $this->readControlFile($zip, self::SIGNATURE_FILE));
    }

    /**
     * Checks an Ed25519 signature over the exact inventory bytes against the trust store.
     * Shared by package verification and verification of installed folders.
     */
    private function verifySignatureBytes(string $publisher, string $inventoryBytes, string $signatureFile): void
    {
        $publicKey = $this->publishers[$publisher] ?? null;
        if (! is_string($publicKey)) {
            throw new PluginPackageException('The publisher is not in the trust store.');
        }

        $publicBytes = base64_decode($publicKey, true);
        if ($publicBytes === false || strlen($publicBytes) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            throw new PluginPackageException('The trusted publisher key is invalid.');
        }

        $signature = base64_decode(trim($signatureFile), true);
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

        if (array_map('strval', $actual) !== array_map('strval', $declared)) {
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
     * Writes the verified files into a new folder. Each file is created exclusively
     * and hashed as it is written, so a mismatch is caught before the folder is used.
     *
     * @param  array<string, string>  $files
     */
    private function writeFiles(ZipArchive $zip, array $files, string $destination): void
    {
        if (file_exists($destination)) {
            throw new RuntimeException('The extraction folder already exists.');
        }

        if (! mkdir($destination, 0700, true)) {
            throw new RuntimeException('The extraction folder could not be created.');
        }

        $budget = $this->limits['max_expanded_bytes'];

        foreach ($files as $path => $expectedHash) {
            $target = $destination.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, (string) $path);

            if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0700, true)) {
                throw new RuntimeException('The package could not be extracted.');
            }

            $input = $zip->getStream((string) $path);
            if ($input === false) {
                throw new PluginPackageException('The package could not be read.');
            }

            $output = fopen($target, 'xb');
            if ($output === false) {
                fclose($input);
                throw new RuntimeException('The package could not be extracted.');
            }

            $context = hash_init('sha256');
            $written = 0;

            try {
                while (! feof($input)) {
                    $chunk = fread($input, self::CHUNK_BYTES);
                    if ($chunk === false) {
                        throw new PluginPackageException('The package could not be read.');
                    }

                    $written += strlen($chunk);
                    if ($written > $budget) {
                        throw new PluginPackageException('The package expands beyond the allowed size.');
                    }

                    hash_update($context, $chunk);
                    if (fwrite($output, $chunk) !== strlen($chunk)) {
                        throw new RuntimeException('The package could not be extracted.');
                    }
                }
            } finally {
                fclose($input);
                fclose($output);
            }

            if (! hash_equals($expectedHash, hash_final($context))) {
                throw new PluginPackageException('A file does not match its inventory hash.');
            }

            $budget -= $written;
        }
    }

    /**
     * Keeps the signed inventory beside the extracted files so activation can
     * re-check them later. Stored in the reserved .psd folder, never in the plugin's own paths.
     */
    private function writeControlCopies(ZipArchive $zip, string $destination): void
    {
        $control = $destination.DIRECTORY_SEPARATOR.self::CONTROL_FOLDER;

        if (! mkdir($control, 0700, true)) {
            throw new RuntimeException('The package control files could not be stored.');
        }

        foreach (self::CONTROL_FILES as $name) {
            if (file_put_contents($control.DIRECTORY_SEPARATOR.$name, $this->readControlFile($zip, $name)) === false) {
                throw new RuntimeException('The package control files could not be stored.');
            }
        }
    }

    /**
     * Re-checks an installed plugin folder against the signed inventory kept with it.
     * The folder must hold exactly the inventoried files (the .psd folder excluded),
     * and each file must still match its hash. Used before technical activation.
     *
     * @return array{key: string, version: string, publisher: string, files: array<string, string>}
     *
     * @throws PluginPackageException when the folder cannot be trusted as installed
     */
    public function verifyInstalled(string $folder): array
    {
        $inventoryBytes = $this->readInstalledControl($folder, self::INVENTORY_FILE);
        $inventory = $this->decodeInventory($inventoryBytes);
        $this->verifySignatureBytes(
            $inventory['publisher'],
            $inventoryBytes,
            $this->readInstalledControl($folder, self::SIGNATURE_FILE),
        );

        $manifest = $this->decodeJson(
            (string) @file_get_contents($folder.DIRECTORY_SEPARATOR.PluginDiscovery::MANIFEST_FILE),
            'The installed manifest is not valid JSON.',
        );

        $errors = PluginDiscovery::validate(basename($folder), $manifest);
        if ($errors !== []) {
            throw new PluginPackageException('The installed manifest is invalid: '.$errors[0]);
        }

        if ($inventory['plugin'] !== $manifest['key'] || $inventory['version'] !== $manifest['version']) {
            throw new PluginPackageException('The installed files do not match their inventory.');
        }

        $actual = $this->installedFiles($folder);
        $declared = array_keys($inventory['files']);
        sort($declared);

        if ($actual !== $declared) {
            throw new PluginPackageException('The installed files do not match their inventory.');
        }

        foreach ($inventory['files'] as $path => $expectedHash) {
            $file = $folder.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, (string) $path);
            $hash = is_file($file) ? hash_file('sha256', $file) : false;

            if ($hash === false || ! hash_equals($expectedHash, $hash)) {
                throw new PluginPackageException('An installed file does not match its inventory hash.');
            }
        }

        return [
            'key' => $manifest['key'],
            'version' => $manifest['version'],
            'publisher' => $inventory['publisher'],
            'files' => $inventory['files'],
        ];
    }

    private function readInstalledControl(string $folder, string $name): string
    {
        $file = $folder.DIRECTORY_SEPARATOR.self::CONTROL_FOLDER.DIRECTORY_SEPARATOR.$name;

        if (is_link($file) || ! is_file($file) || filesize($file) > self::CONTROL_FILE_MAX_BYTES) {
            throw new PluginPackageException('The installed plugin has no usable inventory. Reinstall it from a signed package.');
        }

        $contents = file_get_contents($file);
        if ($contents === false) {
            throw new PluginPackageException('The installed plugin has no usable inventory. Reinstall it from a signed package.');
        }

        return $contents;
    }

    /**
     * Relative paths of every regular file in the plugin folder, excluding .psd. Symbolic links are refused.
     *
     * @return list<string>
     */
    private function installedFiles(string $folder): array
    {
        $paths = [];
        $root = rtrim($folder, DIRECTORY_SEPARATOR);
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::LEAVES_ONLY,
        );

        foreach ($iterator as $item) {
            if ($item->isLink()) {
                throw new PluginPackageException('The installed plugin contains a symbolic link.');
            }

            $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($item->getPathname(), strlen($root) + 1));
            if (str_starts_with($relative, self::CONTROL_FOLDER.'/')) {
                continue;
            }

            $paths[] = $relative;
        }

        sort($paths);

        return $paths;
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
