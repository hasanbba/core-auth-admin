<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Http\Controllers\Controller;
use App\Models\Plugin;
use App\Plugins\PluginDiscovery;
use App\Plugins\PluginInstaller;
use App\Plugins\PluginPackageException;
use App\Plugins\PluginPackageVerifier;
use App\Plugins\PluginStaging;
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

        $intents = Plugin::query()
            ->whereIn('plugin_key', array_filter(array_column($entries, 'key')))
            ->pluck('administrative_intent', 'plugin_key');

        $plugins = array_map(function (array $entry) use ($intents): array {
            $entry['intent'] = $entry['key'] !== null
                ? ($intents[$entry['key']] ?? Plugin::INTENT_DISABLED)
                : null;

            return $entry;
        }, $entries);

        return Inertia::render('Admin/Plugins/Index', [
            'title' => 'Plugins',
            'plugins' => $plugins,
            'canManage' => $request->user()->can('plugins.manage'),
        ]);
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
        $installer = new PluginInstaller(
            new PluginPackageVerifier((array) config('psd.plugin_publishers', []), $limits),
            new PluginStaging((string) config('psd.staging_path')),
            (string) config('psd.plugins_path'),
        );

        try {
            $result = $installer->installInactive($validated['staging_id'], $validated['digest']);
        } catch (PluginPackageException $exception) {
            $this->audit->record(
                $request->user(),
                'plugin.install_rejected',
                'plugin:package',
                outcome: 'failure',
                context: ['reason' => $exception->getMessage()],
            );

            return back()->withErrors(['package' => $exception->getMessage()]);
        }

        $this->audit->record($request->user(), 'plugin.installed', 'plugin:'.$result['key'], context: [
            'version' => $result['version'],
            'digest' => $result['digest'],
            'state' => 'installed_inactive',
        ]);

        return back()->with('status', "Installed {$result['key']} {$result['version']} as inactive. Nothing was activated or run.");
    }

    private function discovery(): PluginDiscovery
    {
        return new PluginDiscovery((string) config('psd.plugins_path', base_path('plugins')));
    }
}
