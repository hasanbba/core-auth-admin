<?php

/*
 * Installs a synthetic PoC package through the same services the Plugins page uses:
 * verify, stage, then install as inactive with the digest it reports. Browser-side upload
 * is not available in this session, so the upload step is replaced by this script.
 * Enable and activate are still done from the Plugins page.
 *
 * Usage (project root): .\scripts\php.ps1 poc/tools/install-synthetic.php poc/out/poc-synthetic-a-1.0.0.zip
 */

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Plugins\PluginInstaller;
use App\Plugins\PluginPackageVerifier;
use App\Plugins\PluginStaging;

$zipPath = $argv[1] ?? null;
if ($zipPath === null || ! is_file($zipPath)) {
    fwrite(STDERR, "Give the path to a package zip.\n");
    exit(1);
}

$limits = config('psd.plugin_package');
$verifier = new PluginPackageVerifier((array) config('psd.plugin_publishers', []), $limits);
$staging = new PluginStaging((string) config('psd.staging_path'));

$report = $verifier->verify($zipPath);
$digest = hash_file('sha256', $zipPath);
$stagedId = $staging->stage($zipPath, $digest, [
    'key' => $report['key'],
    'version' => $report['version'],
    'publisher' => $report['publisher'],
]);

$installer = new PluginInstaller($verifier, $staging, (string) config('psd.plugins_path'));
$result = $installer->installInactive($stagedId, $digest);

echo 'INSTALLED '.$result['key'].' '.$result['version'].' reinstalled='.($result['reinstalled'] ? 'yes' : 'no')."\n";
