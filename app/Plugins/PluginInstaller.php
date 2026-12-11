<?php

namespace App\Plugins;

use App\Models\Plugin;
use App\Models\PluginVersion;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Installs a staged, verified package as inactive (LT-02) or reinstalls a
 * retained plugin as inactive (LT-11).
 *
 * Order: check the staged copy against its digest and the digest the admin
 * confirmed, extract and verify into a work folder inside staging, then in one
 * transaction lock the registry identity, check reinstall compatibility when the
 * plugin is retained, publish the work folder with one rename and record the
 * version. If the transaction fails, a folder published by this call is removed.
 * Nothing is activated, loaded or run.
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
     * @return array{key: string, version: string, digest: string, reinstalled: bool}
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

        $published = false;

        try {
            $reinstalled = DB::transaction(function () use ($report, $digest, $work, $target, &$published): bool {
                $plugin = Plugin::query()->where('plugin_key', $report['key'])->lockForUpdate()->first();

                if ($plugin !== null && $plugin->technical_state === Plugin::STATE_INSTALLED_INACTIVE) {
                    throw new PluginPackageException('This plugin is already installed.');
                }

                $isReinstall = $plugin !== null && $plugin->technical_state === Plugin::STATE_UNINSTALLED_RETAINED;

                if ($isReinstall) {
                    $this->checkReinstall($plugin, $report['version'], $digest);
                }

                if (! PluginFilesystem::renameFolder($work, $target)) {
                    throw new RuntimeException('The plugin could not be published.');
                }
                $published = true;

                $this->record($plugin, $report['key'], $report['version'], $digest);

                return $isReinstall;
            });
        } catch (Throwable $exception) {
            if ($published) {
                $this->removeTree($target);
            }

            throw $exception;
        }

        $this->staging->discard($stagingId);

        return [
            'key' => $report['key'],
            'version' => $report['version'],
            'digest' => $digest,
            'reinstalled' => $reinstalled,
        ];
    }

    /**
     * Reinstall rules (LT-11): the same version may come back only with the same
     * package digest, and that registration is reused. A newer version becomes a
     * new registration. An older version than any retained one is refused.
     *
     * @throws PluginPackageException
     */
    private function checkReinstall(Plugin $plugin, string $version, string $digest): void
    {
        $versions = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->get(['version_label', 'package_digest']);

        $same = $versions->firstWhere('version_label', $version);

        if ($same !== null) {
            if (! hash_equals((string) $same->package_digest, $digest)) {
                throw new PluginPackageException('This version was retained with a different package. Only the same package can be reinstalled.');
            }

            return;
        }

        foreach ($versions as $retained) {
            if (version_compare($retained->version_label, $version, '>')) {
                throw new PluginPackageException('A newer version of this plugin was installed before. Downgrades are not supported.');
            }
        }
    }

    /**
     * Writes the registry change. The caller runs this inside the transaction that
     * holds the plugin row lock.
     */
    private function record(?Plugin $plugin, string $key, string $version, string $digest): void
    {
        if ($plugin === null) {
            $plugin = Plugin::query()->create([
                'plugin_key' => $key,
                'technical_state' => Plugin::STATE_DISCOVERED,
                'applicability' => Plugin::APPLICABILITY_NOT_REQUIRED,
                'administrative_intent' => Plugin::INTENT_DISABLED,
            ]);
        }

        $existing = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->where('version_label', $version)
            ->first();

        if ($existing !== null) {
            $existing->update(['registration_state' => PluginVersion::STATE_INSTALLED_INACTIVE]);
        } else {
            PluginVersion::query()->create([
                'plugin_id' => $plugin->id,
                'version_label' => $version,
                'package_digest' => $digest,
                'registration_state' => PluginVersion::STATE_INSTALLED_INACTIVE,
            ]);
        }

        $plugin->update([
            'technical_state' => Plugin::STATE_INSTALLED_INACTIVE,
            'administrative_intent' => Plugin::INTENT_DISABLED,
        ]);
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
