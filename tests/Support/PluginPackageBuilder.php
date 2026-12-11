<?php

namespace Tests\Support;

use ZipArchive;

/**
 * Builds plugin packages for tests. Each option changes one thing, so a test
 * shows exactly which rule rejects the package.
 */
final class PluginPackageBuilder
{
    /**
     * Writes a package to $zipPath and returns the base64 public key of the signer.
     *
     * Options:
     *  - key, version, publisher: identity written to the manifest and inventory
     *  - manifest: extra manifest fields, such as backend_entry
     *  - files: extra files, declared in the inventory and included in the archive; replaces a default of the same path
     *  - zipOverrides: content written to the archive that differs from the inventory hash
     *  - undeclared: files added to the archive but not listed in the inventory
     *  - secret: sign with this Ed25519 secret key instead of the publisher's own key
     *  - symlink: add a symbolic-link entry
     *
     * @param  array<string, mixed>  $options
     * @return array{publicKey: string}
     */
    public static function build(string $zipPath, array $options = []): array
    {
        $key = $options['key'] ?? 'branch-tools';
        $version = $options['version'] ?? '1.0.0';
        $publisher = $options['publisher'] ?? 'acme';

        $pair = sodium_crypto_sign_keypair();
        $secret = $options['secret'] ?? sodium_crypto_sign_secretkey($pair);
        $public = sodium_crypto_sign_publickey($pair);

        // Extra manifest fields override the defaults, so a test can set its own name.
        $manifest = array_merge(['key' => $key, 'name' => 'Branch tools', 'version' => $version], $options['manifest'] ?? []);

        // array_merge, so a test can replace a default file such as src/Main.php.
        $files = array_merge([
            'plugin.json' => json_encode($manifest),
            'src/Main.php' => '<?php // declared',
        ], $options['files'] ?? []);

        $inventoryFiles = [];
        foreach ($files as $path => $contents) {
            $inventoryFiles[$path] = hash('sha256', $contents);
        }

        $inventory = json_encode([
            'plugin' => $key,
            'version' => $version,
            'publisher' => $publisher,
            'files' => $inventoryFiles,
        ], JSON_UNESCAPED_SLASHES);

        $signature = base64_encode(sodium_crypto_sign_detached($inventory, $secret));

        $zipFiles = $files;
        foreach ($options['zipOverrides'] ?? [] as $path => $contents) {
            $zipFiles[$path] = $contents;
        }

        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($zipFiles as $path => $contents) {
            $zip->addFromString($path, $contents);
        }

        foreach ($options['undeclared'] ?? [] as $path => $contents) {
            $zip->addFromString($path, $contents);
        }

        if (! empty($options['symlink'])) {
            $zip->addFromString('link.php', 'target');
            $zip->setExternalAttributesName('link.php', ZipArchive::OPSYS_UNIX, 0120777 << 16);
        }

        $zip->addFromString('inventory.json', $inventory);
        $zip->addFromString('inventory.sig', $signature);
        $zip->close();

        return ['publicKey' => base64_encode($public)];
    }
}
