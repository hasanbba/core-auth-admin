<?php

namespace App\Plugins;

use App\Models\Plugin;
use App\Models\PluginVersion;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Installs a staged, verified package as inactive (LT-02).
 *
 * Order: check the staged copy against its digest and the digest the admin
 * confirmed, extract and verify into a work folder inside staging, publish that
 * folder into the plugins folder with one rename, then record the version.
 * If recording fails, the published folder is removed. Nothing is activated,
 * loaded or run.
 */
final class PluginInstaller
{
    public function __construct(
        private readonly PluginPackageVerifier $verifier,
        private readonly PluginStaging $staging,
        private readonly string $pluginsRoot,
    ) {
    }

    /**
     * @return array{key: string, version: string, digest: string}
     *
     * @throws PluginPackageException for problems the administrator can fix
     * @throws RuntimeException when the filesystem or database fails
     */
    public function installInactive(string $stagingId, string $confirmedDigest): array
    {
        $staged = $this->staging->locate($stagingId);
        if ($staged === null) {
            throw new PluginPackageException('The staged package was not found. Upload it again.');
        }

        $digest = $staged['meta']['digest'];

        if (! hash_equals($digest, $confirmedDigest)) {
            throw new PluginPackageException('The confirmed digest does not match the staged package. Review it again.');
        }

        if (! hash_equals($digest, (string) hash_file('sha256', $staged['zip']))) {
            throw new PluginPackageException('The staged package has changed. Upload it again.');
        }

        $key = $staged['meta']['key'];
        $target = $this->pluginsRoot.DIRECTORY_SEPARATOR.$key;

        if (Plugin::query()->where('plugin_key', $key)->value('technical_state') === Plugin::STATE_UNINSTALLED_RETAINED) {
            throw new PluginPackageException('Reinstalling a retained plugin is not supported yet.');
        }

        if (file_exists($target)) {
            throw new PluginPackageException('A plugin folder with this key already exists.');
        }

        $work = $staged['dir'].DIRECTORY_SEPARATOR.'install';
        $report = $this->verifier->extractTo($staged['zip'], $work);

        if ($report['key'] !== $key) {
            throw new PluginPackageException('The package identity changed. Upload it again.');
        }

        if (! is_dir($this->pluginsRoot) && ! mkdir($this->pluginsRoot, 0755, true)) {
            throw new RuntimeException('The plugins folder could not be created.');
        }

        if (! rename($work, $target)) {
            throw new RuntimeException('The plugin could not be published.');
        }

        try {
            $this->record($report['key'], $report['version'], $digest);
        } catch (Throwable $exception) {
            $this->removeTree($target);

            throw $exception;
        }

        $this->staging->discard($stagingId);

        return ['key' => $report['key'], 'version' => $report['version'], 'digest' => $digest];
    }

    private function record(string $key, string $version, string $digest): void
    {
        DB::transaction(function () use ($key, $version, $digest): void {
            $plugin = Plugin::query()->firstOrCreate(
                ['plugin_key' => $key],
                [
                    'technical_state' => Plugin::STATE_DISCOVERED,
                    'applicability' => Plugin::APPLICABILITY_NOT_REQUIRED,
                    'administrative_intent' => Plugin::INTENT_DISABLED,
                ],
            );

            PluginVersion::query()->create([
                'plugin_id' => $plugin->id,
                'version_label' => $version,
                'package_digest' => $digest,
                'registration_state' => PluginVersion::STATE_INSTALLED_INACTIVE,
            ]);

            $plugin->update([
                'technical_state' => Plugin::STATE_INSTALLED_INACTIVE,
                'administrative_intent' => Plugin::INTENT_DISABLED,
            ]);
        });
    }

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
