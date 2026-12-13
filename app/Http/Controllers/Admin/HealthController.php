<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

/**
 * Read-only system health page for administrators.
 *
 * Each check reads configuration or the filesystem and reports a status. The page never
 * runs shell commands, never changes data, and never shows secrets, credentials, or
 * absolute server paths. Dependency advisories are not checked here because that needs
 * an external process; run `composer audit` from the project root instead.
 */
class HealthController extends Controller
{
    /** Lowest PHP version the framework requires; below it the check fails. */
    private const MINIMUM_PHP = '8.4.0';

    public function index(): Response
    {
        $checks = [
            $this->phpVersion(),
            $this->laravelVersion(),
            $this->appKey(),
            $this->debugMode(),
            $this->database(),
            $this->storageWritable(),
            $this->pluginsFolder(),
        ];

        $counts = [
            'pass' => count(array_filter($checks, fn (array $c) => $c['status'] === 'pass')),
            'warn' => count(array_filter($checks, fn (array $c) => $c['status'] === 'warn')),
            'fail' => count(array_filter($checks, fn (array $c) => $c['status'] === 'fail')),
        ];

        return Inertia::render('Admin/Health/Index', [
            'title' => 'System health',
            'checks' => $checks,
            'counts' => $counts,
            'checkedAt' => now()->toDateTimeString(),
        ]);
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function phpVersion(): array
    {
        $ok = version_compare(PHP_VERSION, self::MINIMUM_PHP, '>=');

        return $this->check('php', 'PHP version', $ok ? 'pass' : 'fail', 'PHP '.PHP_VERSION.'; minimum '.self::MINIMUM_PHP.'.');
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function laravelVersion(): array
    {
        return $this->check('laravel', 'Framework version', 'info', 'Laravel '.app()->version().'.');
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function appKey(): array
    {
        $set = (string) config('app.key') !== '';

        return $this->check(
            'app-key',
            'Application key',
            $set ? 'pass' : 'fail',
            $set ? 'An application key is configured.' : 'No application key is set. Encrypted and signed data is unsafe until one is generated.',
        );
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function debugMode(): array
    {
        $debug = (bool) config('app.debug');
        $production = app()->environment('production');

        if ($debug && $production) {
            return $this->check('debug', 'Debug mode', 'fail', 'Debug mode is on in production. Errors would expose internal details.');
        }

        return $this->check('debug', 'Debug mode', $debug ? 'warn' : 'pass', $debug ? 'Debug mode is on. Turn it off before going live.' : 'Debug mode is off.');
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function database(): array
    {
        try {
            DB::select('select 1');

            return $this->check('database', 'Database connection', 'pass', 'The database answers queries.');
        } catch (Throwable) {
            // The exception text may contain host or credential details, so it is not shown.
            return $this->check('database', 'Database connection', 'fail', 'The database could not be reached.');
        }
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function storageWritable(): array
    {
        $writable = is_dir(storage_path()) && is_writable(storage_path());

        return $this->check(
            'storage',
            'Storage folder',
            $writable ? 'pass' : 'fail',
            $writable ? 'The storage folder is writable.' : 'The storage folder is not writable. Uploads and logs will fail.',
        );
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function pluginsFolder(): array
    {
        $folder = (string) config('psd.plugins_path', base_path('plugins'));
        $readable = is_dir($folder) && is_readable($folder);

        return $this->check(
            'plugins',
            'Plugins folder',
            $readable ? 'pass' : 'warn',
            $readable ? 'The plugins folder can be read.' : 'The plugins folder is missing or unreadable. No plugin can load.',
        );
    }

    /** @return array{key: string, label: string, status: string, detail: string} */
    private function check(string $key, string $label, string $status, string $detail): array
    {
        return ['key' => $key, 'label' => $label, 'status' => $status, 'detail' => $detail];
    }
}
