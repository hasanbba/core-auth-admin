<?php

namespace App\Console\Commands;

use App\Plugins\PluginPackager;
use App\Plugins\PluginPackageVerifier;
use Illuminate\Console\Command;
use RuntimeException;

/**
 * Signs a plugin source folder into an installable zip.
 *
 * The secret key is read from a file outside the repository. The signature is checked
 * against PSD_PLUGIN_PUBLISHERS, so the publisher must be listed there.
 */
class PluginSignCommand extends Command
{
    protected $signature = 'plugin:sign
        {folder : Plugin source folder that contains plugin.json}
        {--publisher= : Publisher name, as listed in PSD_PLUGIN_PUBLISHERS}
        {--key= : Path to the file holding the base64 Ed25519 secret key}
        {--out= : Output folder (default: the parent of the plugin folder)}';

    protected $description = 'Sign a plugin folder into a verified installable zip';

    public function handle(): int
    {
        $publisher = (string) $this->option('publisher');
        $keyPath = (string) $this->option('key');
        $folder = realpath((string) $this->argument('folder'));

        if ($publisher === '' || $keyPath === '' || $folder === false || ! is_dir($folder)) {
            $this->error('Provide an existing folder, --publisher and --key.');

            return self::FAILURE;
        }

        if (! is_file($keyPath)) {
            $this->error('The key file was not found.');

            return self::FAILURE;
        }

        $out = (string) $this->option('out') ?: dirname($folder);

        $verifier = new PluginPackageVerifier(
            (array) config('psd.plugin_publishers', []),
            (array) config('psd.plugin_package'),
        );

        try {
            $zip = (new PluginPackager($verifier))->package(
                $folder,
                $publisher,
                (string) file_get_contents($keyPath),
                $out,
            );
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Signed and verified: '.$zip);

        return self::SUCCESS;
    }
}
