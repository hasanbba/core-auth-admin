<?php

namespace App\Plugins;

use App\Models\Plugin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Throwable;

/**
 * Chooses the view for the public home page ("/").
 *
 * The first active plugin, in plugin-key order, that declares provides.home is used.
 * Its package is verified in full before its view is trusted, so an altered folder
 * falls back to the core welcome page. The plugin's backend code is not executed here.
 * Any failure, including an unreachable database, also falls back to the welcome page,
 * so the public site never fails because of a plugin.
 */
final class HomePageResolver
{
    /** Core view used when no active plugin provides a home page. */
    public const DEFAULT_VIEW = 'welcome';

    public function __construct(
        private readonly PluginPackageVerifier $verifier,
        private readonly string $pluginsRoot,
    ) {
    }

    /** Name of the Blade view to render for the home page. */
    public function view(): string
    {
        try {
            $keys = Plugin::query()
                ->where('technical_state', Plugin::STATE_ACTIVE)
                ->orderBy('plugin_key')
                ->pluck('plugin_key');

            foreach ($keys as $key) {
                $view = $this->homeViewFor((string) $key);

                if ($view !== null) {
                    return $view;
                }
            }
        } catch (Throwable) {
            Log::warning('Home page plugin lookup failed; the core page is shown.');
        }

        return self::DEFAULT_VIEW;
    }

    /** Registers the plugin's views namespace and returns the view name, or null when unusable. */
    private function homeViewFor(string $key): ?string
    {
        $folder = $this->pluginsRoot.DIRECTORY_SEPARATOR.$key;

        try {
            // Throws when the installed files no longer match their signed inventory.
            $this->verifier->verifyInstalled($folder);

            $manifest = json_decode((string) file_get_contents($folder.DIRECTORY_SEPARATOR.PluginDiscovery::MANIFEST_FILE), true);
            $path = is_array($manifest) ? ($manifest['provides']['home'] ?? null) : null;

            if (! is_string($path) || preg_match(PluginDiscovery::HOME_VIEW_PATTERN, $path, $match) !== 1) {
                return null;
            }

            $file = $folder.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path);
            if (! is_file($file)) {
                return null;
            }

            $namespace = 'psd-plugin-'.$key;
            View::addNamespace($namespace, dirname($file));
            $name = $namespace.'::'.$match[1];

            return View::exists($name) ? $name : null;
        } catch (Throwable) {
            Log::warning('A plugin home page was skipped because its package could not be verified.', ['plugin' => $key]);

            return null;
        }
    }
}
