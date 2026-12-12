<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Http\Controllers\Controller;
use App\Models\Plugin;
use App\Models\PluginVersion;
use App\Plugins\PluginActivator;
use App\Plugins\PluginAssets;
use App\Plugins\HomePageResolver;
use App\Plugins\PluginDiscovery;
use App\Plugins\PluginInstaller;
use App\Plugins\PluginRuntime;
use App\Plugins\PluginUninstaller;
use App\Plugins\PluginPackageException;
use App\Plugins\PluginPackageVerifier;
use App\Plugins\PluginPurger;
use App\Plugins\PluginStaging;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lists plugin manifests found on disk and records administrative intent.
 *
 * Recording intent never installs, activates, includes or executes plugin
 * code. Only manifests that pass validation can have their intent changed.
 */
class PluginController extends Controller
{
    public function __construct(private readonly AuditRecorder $audit)
    {
    }

    public function index(Request $request): Response
    {
        $entries = $this->discovery()->discover();
        $keys = array_values(array_filter(array_column($entries, 'key')));

        $rows = Plugin::query()->whereIn('plugin_key', $keys)->get()->keyBy('plugin_key');

        $plugins = array_map(function (array $entry) use ($rows): array {
            $row = $entry['key'] !== null ? $rows->get($entry['key']) : null;

            $entry['intent'] = $row?->administrative_intent ?? ($entry['key'] !== null ? Plugin::INTENT_DISABLED : null);
            $entry['state'] = $row?->technical_state;
            $entry['pages'] = [];

            // Only an active, enabled plugin with a verified version offers page links.
            if ($entry['key'] !== null && $entry['state'] === Plugin::STATE_ACTIVE
                && $entry['intent'] === Plugin::INTENT_ENABLED && $entry['version'] !== null) {
                $entry['pages'] = $this->pluginAssets()->pageNames($entry['key'], $entry['version']);
            }

            return $entry;
        }, $entries);

        // Uninstalled plugins have no folder, so discovery does not list them. Show them so their state stays visible.
        $retained = Plugin::query()
            ->where('technical_state', Plugin::STATE_UNINSTALLED_RETAINED)
            ->whereNotIn('plugin_key', $keys)
            ->get();

        foreach ($retained as $row) {
            $plugins[] = [
                'folder' => $row->plugin_key,
                'key' => $row->plugin_key,
                'name' => null,
                'version' => null,
                'description' => null,
                'valid' => false,
                'errors' => ['Uninstalled. Files were removed; data and history are kept.'],
                'intent' => $row->administrative_intent,
                'state' => $row->technical_state,
            ];
        }

        return Inertia::render('Admin/Plugins/Index', [
            'title' => 'Plugins',
            'plugins' => $plugins,
            'stats' => $this->pluginStats($plugins),
            'canManage' => $request->user()->can('plugins.manage'),
        ]);
    }

    /**
     * Counts for the summary cards, taken from the same list the table shows.
     *
     * @param  array<int, array<string, mixed>>  $plugins
     * @return array{total: int, valid: int, active: int, retained: int}
     */
    private function pluginStats(array $plugins): array
    {
        return [
            'total' => count($plugins),
            'valid' => count(array_filter($plugins, fn (array $plugin): bool => $plugin['valid'])),
            'active' => count(array_filter($plugins, fn (array $plugin): bool => $plugin['state'] === Plugin::STATE_ACTIVE)),
            'retained' => count(array_filter($plugins, fn (array $plugin): bool => $plugin['state'] === Plugin::STATE_UNINSTALLED_RETAINED)),
        ];
    }

    public function updateIntent(Request $request, string $pluginKey): RedirectResponse
    {
        $entry = collect($this->discovery()->discover())
            ->first(fn (array $entry): bool => $entry['valid'] && $entry['key'] === $pluginKey);

        abort_if($entry === null, 404);

        $validated = $request->validate([
            'intent' => ['required', 'string', Rule::in([Plugin::INTENT_ENABLED, Plugin::INTENT_DISABLED])],
        ]);

        $plugin = Plugin::query()->firstOrCreate(
            ['plugin_key' => $pluginKey],
            [
                'technical_state' => Plugin::STATE_DISCOVERED,
                'applicability' => Plugin::APPLICABILITY_NOT_REQUIRED,
                'administrative_intent' => Plugin::INTENT_DISABLED,
            ],
        );

        $before = $plugin->administrative_intent;
        $after = $validated['intent'];

        if ($before === $after) {
            return back()->with('status', 'No change.');
        }

        $plugin->update(['administrative_intent' => $after]);

        $this->audit->record($request->user(), 'plugin.intent_changed', 'plugin:'.$pluginKey, context: [
            'from' => $before,
            'to' => $after,
        ]);

        // Disabling withdraws an active plugin at once, so its entry stops answering.
        if ($after === Plugin::INTENT_DISABLED && $plugin->technical_state === Plugin::STATE_ACTIVE) {
            $this->activator()->deactivate($pluginKey);
            $this->audit->record($request->user(), 'plugin.deactivated', 'plugin:'.$pluginKey, context: [
                'reason' => 'intent_disabled',
                'state' => 'installed_inactive',
            ]);

            return back()->with('status', 'Intent recorded and the plugin was deactivated. Nothing was installed or run.');
        }

        return back()->with('status', 'Intent recorded. Nothing was installed, activated or run.');
    }

    /**
     * Verifies an uploaded package and reports the result. Nothing is stored,
     * extracted to the plugins folder, installed or run.
     */
    public function verifyPackage(Request $request): RedirectResponse
    {
        $limits = config('psd.plugin_package');

        $request->validate([
            'package' => ['required', 'file', 'mimes:zip', 'max:'.(int) $limits['max_upload_kilobytes']],
        ]);

        $verifier = new PluginPackageVerifier(
            (array) config('psd.plugin_publishers', []),
            $limits,
        );

        try {
            $report = $verifier->verify($request->file('package')->getRealPath());
        } catch (PluginPackageException $exception) {
            $this->audit->record(
                $request->user(),
                'plugin.package_rejected',
                'plugin:package',
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['package' => $exception->getMessage()]);
        }

        // The digest identifies this exact archive. A later install must match it before anything is written.
        $report['digest'] = hash_file('sha256', $request->file('package')->getRealPath());

        // Keep a private copy of the verified archive for a later install. Nothing is extracted or published here.
        $report['staging_id'] = (new PluginStaging((string) config('psd.staging_path')))->stage(
            $request->file('package')->getRealPath(),
            $report['digest'],
            ['key' => $report['key'], 'version' => $report['version'], 'publisher' => $report['publisher']],
        );

        $this->audit->record($request->user(), 'plugin.package_verified', 'plugin:'.$report['key'], context: [
            'version' => $report['version'],
            'publisher' => $report['publisher'],
            'files' => (string) $report['files'],
            'digest' => $report['digest'],
            'staging_id' => $report['staging_id'],
        ]);

        return back()->with('package_report', $report);
    }

    /**
     * Installs a staged package as inactive. The administrator must confirm the
     * digest shown in the verification report, which must match the staged copy.
     */
    public function installPackage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'staging_id' => ['required', 'string', 'regex:/^[0-9a-f]{32}$/'],
            'digest' => ['required', 'string', 'regex:/^[0-9a-f]{64}$/'],
        ]);

        $limits = config('psd.plugin_package');
        $staging = new PluginStaging((string) config('psd.staging_path'));
        $installer = new PluginInstaller(
            new PluginPackageVerifier((array) config('psd.plugin_publishers', []), $limits),
            $staging,
            (string) config('psd.plugins_path'),
        );

        try {
            $result = $installer->installInactive($validated['staging_id'], $validated['digest']);
        } catch (PluginPackageException $exception) {
            $stagedKey = $staging->locate($validated['staging_id'])['meta']['key'] ?? null;
            $retained = $stagedKey !== null
                && Plugin::query()->where('plugin_key', $stagedKey)->value('technical_state') === Plugin::STATE_UNINSTALLED_RETAINED;

            $this->audit->record(
                $request->user(),
                $retained ? 'plugin.reinstall_rejected' : 'plugin.install_rejected',
                $stagedKey !== null ? 'plugin:'.$stagedKey : 'plugin:package',
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['package' => $exception->getMessage()]);
        }

        $this->audit->record(
            $request->user(),
            $result['reinstalled'] ? 'plugin.reinstalled' : 'plugin.installed',
            'plugin:'.$result['key'],
            context: [
                'version' => $result['version'],
                'digest' => $result['digest'],
                'state' => 'installed_inactive',
            ],
        );

        $verb = $result['reinstalled'] ? 'Reinstalled' : 'Installed';

        return back()->with('status', "{$verb} {$result['key']} {$result['version']} as inactive. Nothing was activated or run.");
    }

    /**
     * Uninstalls an installed, disabled plugin. Its files are removed; its
     * version record, digest, intent and audit history are kept.
     */
    public function uninstall(Request $request, string $pluginKey): RedirectResponse
    {
        $uninstaller = new PluginUninstaller(
            (string) config('psd.plugins_path'),
            (string) config('psd.staging_path'),
        );

        try {
            $result = $uninstaller->uninstallRetained($pluginKey);
        } catch (PluginPackageException $exception) {
            $this->audit->record(
                $request->user(),
                'plugin.uninstall_rejected',
                'plugin:'.$pluginKey,
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['plugin' => $exception->getMessage()]);
        }

        $this->audit->record($request->user(), 'plugin.uninstalled', 'plugin:'.$pluginKey, context: [
            'version' => (string) $result['version'],
            'state' => 'uninstalled_retained',
        ]);

        return back()->with('status', "Uninstalled {$pluginKey}. Its data and history are kept.");
    }

    /**
     * Technically activates an installed plugin whose intent is enabled (LT-03 PoC).
     * Nothing runs until the runtime route is called.
     */
    public function activate(Request $request, string $pluginKey): RedirectResponse
    {
        try {
            $result = $this->activator()->activate($pluginKey);
        } catch (PluginPackageException $exception) {
            $this->audit->record(
                $request->user(),
                'plugin.activation_rejected',
                'plugin:'.$pluginKey,
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['plugin' => $exception->getMessage()]);
        }

        $this->audit->record($request->user(), 'plugin.activated', 'plugin:'.$pluginKey, context: [
            'version' => $result['version'],
            'state' => 'active',
        ]);

        return back()->with('status', "Activated {$pluginKey} {$result['version']}. Its runtime entry now answers.");
    }

    /** Withdraws technical activation. Files, data, intent and history are kept. */
    public function deactivate(Request $request, string $pluginKey): RedirectResponse
    {
        try {
            $this->activator()->deactivate($pluginKey);
        } catch (PluginPackageException $exception) {
            $this->audit->record(
                $request->user(),
                'plugin.deactivation_rejected',
                'plugin:'.$pluginKey,
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['plugin' => $exception->getMessage()]);
        }

        $this->audit->record($request->user(), 'plugin.deactivated', 'plugin:'.$pluginKey, context: [
            'reason' => 'requested',
            'state' => 'installed_inactive',
        ]);

        return back()->with('status', "Deactivated {$pluginKey}. Its runtime entry no longer answers.");
    }

    /**
     * Proof-of-concept runtime entry. Answers only for an active, enabled plugin whose
     * files still verify. Anything else is a 404, so inactive code is never reached.
     */
    public function runtime(string $pluginKey): JsonResponse
    {
        $plugin = Plugin::query()->where('plugin_key', $pluginKey)->first();

        abort_if(
            $plugin === null
                || $plugin->technical_state !== Plugin::STATE_ACTIVE
                || $plugin->administrative_intent !== Plugin::INTENT_ENABLED,
            404,
        );

        try {
            $loaded = $this->pluginRuntime()->load($pluginKey);
        } catch (PluginPackageException $exception) {
            return response()->json(['message' => $exception->getMessage()], 409);
        }

        return response()->json([
            'plugin' => $pluginKey,
            'version' => $loaded['version'],
            'result' => $loaded['entry']->handle(),
        ]);
    }

    /**
     * Serves a published frontend file of an active plugin. Only the active version's
     * declared files are served, and each is checked against its recorded hash.
     */
    public function asset(string $pluginKey, string $version, string $file): BinaryFileResponse
    {
        $plugin = Plugin::query()->where('plugin_key', $pluginKey)->first();

        abort_if(
            $plugin === null
                || $plugin->technical_state !== Plugin::STATE_ACTIVE
                || $plugin->administrative_intent !== Plugin::INTENT_ENABLED,
            404,
        );

        $recorded = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->where('registration_state', PluginVersion::STATE_INSTALLED_INACTIVE)
            ->value('version_label');

        abort_if($recorded !== $version, 404);

        $path = $this->pluginAssets()->resolve($pluginKey, $version, $file);
        abort_if($path === null, 404);

        return response()->file($path, [
            'Content-Type' => 'text/javascript; charset=UTF-8',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Renders an active plugin's page through Inertia (PoC). The component name carries the
     * owner, version and published file, so the browser can load exactly that module. Eligibility
     * is decided here on the server, and the asset route checks the same published file again.
     */
    public function page(string $pluginKey, string $page): Response
    {
        $plugin = Plugin::query()->where('plugin_key', $pluginKey)->first();

        abort_if(
            $plugin === null
                || $plugin->technical_state !== Plugin::STATE_ACTIVE
                || $plugin->administrative_intent !== Plugin::INTENT_ENABLED,
            404,
        );

        $version = PluginVersion::query()
            ->where('plugin_id', $plugin->id)
            ->where('registration_state', PluginVersion::STATE_INSTALLED_INACTIVE)
            ->value('version_label');

        abort_if($version === null || $this->pluginAssets()->resolve($pluginKey, $version, $page.'.js') === null, 404);

        return Inertia::render("Plugin/{$pluginKey}/{$version}/{$page}", [
            'title' => "Plugin page: {$pluginKey}",
        ]);
    }

    private function activator(): PluginActivator
    {
        return new PluginActivator($this->pluginRuntime(), $this->pluginAssets());
    }

    private function pluginAssets(): PluginAssets
    {
        return new PluginAssets((string) config('psd.plugin_assets_path'));
    }

    /**
     * Permanently deletes an uninstalled plugin and its version history. The request must
     * repeat the plugin key, so a stray click cannot delete it.
     */
    public function purge(Request $request, string $pluginKey): RedirectResponse
    {
        $request->validate([
            'confirm' => ['required', 'string', 'in:'.$pluginKey],
        ], [
            'confirm.in' => 'Type the plugin key exactly to confirm.',
        ]);

        try {
            $result = (new PluginPurger($this->audit))->purge($request->user(), $pluginKey);
        } catch (PluginPackageException $exception) {
            return back()->withErrors(['purge' => $exception->getMessage()]);
        }

        return back()->with('status', 'Deleted '.$result['key'].' permanently with '.$result['versions'].' version record(s). Audit records are kept.');
    }

    /**
     * Form for the display name of the plugin that provides the home page. Only the name
     * is editable here; the plugin package and its files are not changed.
     */
    public function homeName(): Response
    {
        $home = $this->homeResolver()->activeHome();

        return Inertia::render('Admin/Plugins/HomeName', [
            'title' => 'Home page name',
            'home' => $home === null ? null : [
                'key' => $home['key'],
                'manifest_name' => $home['name'],
                'display_name' => $home['display_name'],
            ],
        ]);
    }

    /** Saves the home page display name for the active home-providing plugin. */
    public function updateHomeName(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:120'],
        ]);

        $home = $this->homeResolver()->activeHome();

        if ($home === null) {
            return back()->withErrors(['display_name' => 'No active plugin provides a home page.']);
        }

        $name = trim($data['display_name']);

        if ($name === '') {
            return back()->withErrors(['display_name' => 'Enter a name.']);
        }

        Plugin::query()->where('plugin_key', $home['key'])->update(['display_name' => $name]);

        $this->audit->record($request->user(), 'plugin.home_name_changed', 'plugin:'.$home['key'], context: [
            'display_name' => $name,
        ]);

        return back()->with('status', 'Home page name saved.');
    }

    private function homeResolver(): HomePageResolver
    {
        return new HomePageResolver(
            new PluginPackageVerifier((array) config('psd.plugin_publishers', []), (array) config('psd.plugin_package')),
            (string) config('psd.plugins_path', base_path('plugins')),
        );
    }

    private function pluginRuntime(): PluginRuntime
    {
        return new PluginRuntime(
            new PluginPackageVerifier((array) config('psd.plugin_publishers', []), config('psd.plugin_package')),
            (string) config('psd.plugins_path', base_path('plugins')),
        );
    }

    private function discovery(): PluginDiscovery
    {
        return new PluginDiscovery((string) config('psd.plugins_path', base_path('plugins')));
    }
}
