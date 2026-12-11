<?php

namespace App\Plugins;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

/**
 * Builds a signed plugin package from a source folder.
 *
 * The package is a zip whose root holds the plugin files, plus inventory.json (every
 * file's SHA-256, plus plugin, publisher and version) and inventory.sig (an Ed25519
 * signature over the exact inventory bytes). Verification is done by
 * PluginPackageVerifier, so a package that passes here passes upload.
 *
 * Only the publisher's secret key signs. Keep it out of the repository.
 */
final class PluginPackager
{
    public const INVENTORY_FILE = PluginPackageVerifier::INVENTORY_FILE;

    public const SIGNATURE_FILE = PluginPackageVerifier::SIGNATURE_FILE;

    public function __construct(private readonly PluginPackageVerifier $verifier)
    {
    }

    /**
     * @param  string  $folder  plugin source folder containing plugin.json
     * @param  string  $publisher  publisher name, as listed in PSD_PLUGIN_PUBLISHERS
     * @param  string  $secretKey  base64 Ed25519 secret key (libsodium 64-byte form)
     * @param  string  $outputDirectory  folder that receives <key>-<version>.zip
     * @return string path of the verified zip
     *
     * @throws RuntimeException when the source, key or output is unusable, or the result fails verification
     */
    public function package(string $folder, string $publisher, string $secretKey, string $outputDirectory): string
    {
        $folder = rtrim($folder, DIRECTORY_SEPARATOR);
        $manifestPath = $folder.DIRECTORY_SEPARATOR.PluginDiscovery::MANIFEST_FILE;

        if (! is_file($manifestPath)) {
            throw new RuntimeException('The plugin folder has no plugin.json.');
        }

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        if (! is_array($manifest)) {
            throw new RuntimeException('plugin.json is not valid JSON.');
        }

        $errors = PluginDiscovery::validate(basename($folder), $manifest);
        if ($errors !== []) {
            throw new RuntimeException('plugin.json is invalid: '.implode(' ', $errors));
        }

        $secret = base64_decode($secretKey, true);
        if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            throw new RuntimeException('The signing key is not a valid Ed25519 secret key.');
        }

        $files = $this->inventoryFiles($folder);
        ksort($files);

        $inventory = json_encode([
            'files' => $files,
            'plugin' => $manifest['key'],
            'publisher' => $publisher,
            'version' => $manifest['version'],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        if ($inventory === false) {
            throw new RuntimeException('The inventory could not be encoded.');
        }

        $signature = base64_encode(sodium_crypto_sign_detached($inventory, $secret));

        if (! is_dir($outputDirectory) && ! mkdir($outputDirectory, 0775, true)) {
            throw new RuntimeException('The output folder could not be created.');
        }

        $zipPath = rtrim($outputDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$manifest['key'].'-'.$manifest['version'].'.zip';
        $this->writeZip($zipPath, $folder, $files, $inventory, $signature);

        try {
            $this->verifier->verify($zipPath);
        } catch (\Throwable $exception) {
            @unlink($zipPath);

            throw new RuntimeException('The package failed verification: '.$exception->getMessage(), 0, $exception);
        }

        return $zipPath;
    }

    /**
     * SHA-256 of every file under the folder, keyed by its relative path with forward slashes.
     *
     * @return array<string, string>
     */
    private function inventoryFiles(string $folder): array
    {
        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($folder) + 1));
            $files[$relative] = hash_file('sha256', $file->getPathname());
        }

        return $files;
    }

    /** @param  array<string, string>  $files */
    private function writeZip(string $zipPath, string $folder, array $files, string $inventory, string $signature): void
    {
        if (is_file($zipPath)) {
            unlink($zipPath);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('The package could not be created.');
        }

        foreach (array_keys($files) as $relative) {
            $zip->addFile($folder.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative), $relative);
        }

        $zip->addFromString(self::INVENTORY_FILE, $inventory);
        $zip->addFromString(self::SIGNATURE_FILE, $signature);
        $zip->close();
    }
}
