<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Branding\BrandingFiles;
use App\Http\Controllers\Controller;
use App\Settings\SettingsRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Uploads, removes and serves the logo and favicon.
 *
 * Changes require core.settings.write on the server. The public show action only
 * answers for the current logo or favicon, so login pages can display them
 * without exposing any other stored file.
 */
class BrandingController extends Controller
{
    public function __construct(
        private readonly SettingsRepository $settings,
        private readonly AuditRecorder $audit,
        private readonly BrandingFiles $files,
    ) {
    }

    public function update(Request $request, string $asset): RedirectResponse
    {
        $key = $this->keyFor($asset);

        $request->validate(BrandingFiles::rulesFor($asset));

        $previous = $this->settings->get($key);
        $filename = $this->files->store($request->file('file'), $asset);

        $this->settings->save([$key => $filename]);
        $this->files->delete($previous);

        $this->audit->record($request->user(), 'settings.branding_changed', 'settings:'.$key, context: [
            'asset' => $asset,
            'action' => 'uploaded',
        ]);

        return back()->with('status', ucfirst($asset).' saved.');
    }

    public function destroy(Request $request, string $asset): RedirectResponse
    {
        $key = $this->keyFor($asset);

        $previous = $this->settings->get($key);

        $this->settings->save([$key => null]);
        $this->files->delete($previous);

        $this->audit->record($request->user(), 'settings.branding_changed', 'settings:'.$key, context: [
            'asset' => $asset,
            'action' => 'removed',
        ]);

        return back()->with('status', ucfirst($asset).' removed.');
    }

    /** Serves the current logo or favicon. Any other stored or requested name is a 404. */
    public function show(string $filename): BinaryFileResponse
    {
        abort_if(preg_match(BrandingFiles::FILENAME_PATTERN, $filename) !== 1, 404);

        $current = [$this->settings->get('site.logo'), $this->settings->get('site.favicon')];

        abort_unless(in_array($filename, $current, true), 404);

        $path = BrandingFiles::path($filename);

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => BrandingFiles::contentTypeFor($filename),
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function keyFor(string $asset): string
    {
        return BrandingFiles::ASSETS[$asset] ?? abort(404);
    }
}
