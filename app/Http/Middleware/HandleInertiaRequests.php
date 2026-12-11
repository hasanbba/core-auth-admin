<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $withoutSsr = ['*'];

    public function share(Request $request): array
    {
        $navigation = [];

        // Preview pages are listed only where the routes can answer, and only to users who may open them.
        if (RequirePrivateFrontendPreview::available($request) && $request->user()?->can('roles.manage')) {
            $navigation[] = ['label' => 'Overview', 'href' => route('foundation.overview', absolute: false)];
            $navigation[] = ['label' => 'Details', 'href' => route('foundation.details', absolute: false)];
            $navigation[] = ['label' => 'Design system', 'href' => route('foundation.design-system', absolute: false)];
        }

        // Only list the admin link to users who may open it; the route is still guarded.
        if ($request->user()?->can('users.view')) {
            $navigation[] = ['label' => 'Users', 'href' => route('admin.users.index', absolute: false)];
        }

        if ($request->user()) {
            $navigation[] = ['label' => 'Change password', 'href' => route('account.password.edit', absolute: false)];
        }

        if ($request->user()?->can('settings.view')) {
            $navigation[] = ['label' => 'Settings', 'href' => route('admin.settings.index', absolute: false)];
        }

        if ($request->user()?->can('plugins.view')) {
            $navigation[] = ['label' => 'Plugins', 'href' => route('admin.plugins.index', absolute: false)];
        }

        if ($request->user()?->can('audit.view')) {
            $navigation[] = ['label' => 'Audit log', 'href' => route('admin.audit.index', absolute: false)];
        }

        return [
            ...parent::share($request),
            'navigation' => $navigation,
            // Lazy: the setting is read only when the prop is rendered, so the
            // navigation stays free of database access (see PrivateAdministrationShellTest).
            'site' => fn () => [
                'name' => app(\App\Settings\SettingsRepository::class)->get('site.name', 'Core administration'),
            ],
            // One-time success message from the last redirect (e.g. "User created.").
            'flash' => [
                'status' => $request->hasSession() ? $request->session()->get('status') : null,
                // Result of the last plugin package verification (see PluginController::verifyPackage).
                'package_report' => $request->hasSession() ? $request->session()->get('package_report') : null,
            ],
        ];
    }
}
