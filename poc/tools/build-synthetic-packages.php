<?php

/*
 * Builds the two synthetic PoC plugin packages (DEC-014) from their compiled pages.
 * Run from the project root: .\scripts\php.ps1 poc/tools/build-synthetic-packages.php
 *
 * The publisher key is a local PoC key kept in poc/out (ignored by git). Only the
 * public key is printed, so it can be added to PSD_PLUGIN_PUBLISHERS.
 */

require __DIR__.'/../../vendor/autoload.php';

use Tests\Support\PluginPackageBuilder;

$out = __DIR__.'/../out';
if (! is_dir($out)) {
    mkdir($out, 0700, true);
}

$secretFile = $out.'/publisher.secret';
if (! is_file($secretFile)) {
    $pair = sodium_crypto_sign_keypair();
    file_put_contents($secretFile, base64_encode(sodium_crypto_sign_secretkey($pair)));
}

$secret = base64_decode(trim((string) file_get_contents($secretFile)), true);
$public = base64_encode(sodium_crypto_sign_publickey_from_secretkey($secret));

echo "PUBLIC_KEY {$public}\n";

$plugins = [
    ['key' => 'poc-synthetic-a', 'namespace' => 'PocSyntheticA', 'stem' => 'page-a', 'label' => 'A'],
    ['key' => 'poc-synthetic-b', 'namespace' => 'PocSyntheticB', 'stem' => 'page-b', 'label' => 'B'],
];

foreach ($plugins as $plugin) {
    $compiled = __DIR__.'/../frontend-plugin-'.strtolower($plugin['label']).'/dist/'.$plugin['stem'].'.js';
    if (! is_file($compiled)) {
        fwrite(STDERR, "Missing compiled page: {$compiled}. Build it first.\n");
        exit(1);
    }

    $entry = "<?php\n\nnamespace PSD\\Plugins\\{$plugin['namespace']};\n\nuse App\\Plugins\\PluginEntry;\n\n"
        ."final class Main implements PluginEntry\n{\n    public function handle(): array\n    {\n"
        ."        return ['ok' => true, 'plugin' => '{$plugin['key']}'];\n    }\n}\n";

    $zip = $out.'/'.$plugin['key'].'-1.0.0.zip';

    PluginPackageBuilder::build($zip, [
        'key' => $plugin['key'],
        'version' => '1.0.0',
        'publisher' => 'poc-synthetic',
        'secret' => $secret,
        'manifest' => [
            'name' => 'Synthetic plugin '.$plugin['label'],
            'description' => 'Synthetic PoC plugin for DEC-014 evaluation.',
            'backend_entry' => 'PSD\\Plugins\\'.$plugin['namespace'].'\\Main',
            'frontend_assets' => ['frontend/'.$plugin['stem'].'.js'],
        ],
        'files' => [
            'frontend/'.$plugin['stem'].'.js' => (string) file_get_contents($compiled),
            'src/Main.php' => $entry,
        ],
    ]);

    echo "PACKAGE {$zip}\n";
}
