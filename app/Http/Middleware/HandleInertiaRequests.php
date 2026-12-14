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

        // Only list the admin link to users who may open it; the route is still guarded.
        if ($request->user()?->can('core.user.read')) {
            $navigation[] = ['label' => 'Users', 'href' => route('admin.users.index', absolute: false)];
        }

        if ($request->user()?->can('core.role.define')) {
            $navigation[] = ['label' => 'Roles', 'href' => route('admin.roles.index', absolute: false)];
        }

        if ($request->user()?->can('core.settings.read')) {
            $navigation[] = ['label' => 'Settings', 'href' => route('admin.settings.index', absolute: false)];
            $navigation[] = ['label' => 'System health', 'href' => route('admin.health.index', absolute: false)];
        }

        if ($request->user()?->can('plugins.view')) {
            $navigation[] = ['label' => 'Plugins', 'href' => route('admin.plugins.index', absolute: false)];

            // The home-page entry is plugin-provided: it appears only while an active plugin
            // provides the home page, the same condition the Home page name screen uses.
            if ($this->homeResolver()->activeHome() !== null) {
                $navigation[] = ['label' => 'Home page name', 'href' => route('admin.plugins.home.edit', absolute: false)];
            }
        }

        if ($request->user()?->can('core.audit.read')) {
            $navigation[] = ['label' => 'Audit log', 'href' => route('admin.audit.index', absolute: false)];
        }

        return [
            ...parent::share($request),
            'navigation' => $navigation,
            // Identity is shared only for signed-in users, so guests receive no auth key.
            // Only the fields the header needs; never password or identifier material.
            ...($request->user() ? ['auth' => [
                'user' => [
                    'id' => $request->user()->id,
                    'display_name' => $request->user()->display_name,
                    'avatar_url' => \App\Avatars\AvatarStorage::url($request->user()->avatar_path),
                ],
            ]] : []),
            // Lazy: the setting is read only when the prop is rendered, so the
            // navigation stays free of database access (see PrivateAdministrationShellTest).
            'site' => fn () => [
                'name' => app(\App\Settings\SettingsRepository::class)->get('site.name', 'Core administration'),
            ],
            // Lazy like "site": the logo and favicon URLs are built only when a page renders them.
            'branding' => fn () => [
                'logoUrl' => \App\Branding\BrandingFiles::url(app(\App\Settings\SettingsRepository::class)->get('site.logo')),
                'faviconUrl' => \App\Branding\BrandingFiles::url(app(\App\Settings\SettingsRepository::class)->get('site.favicon')),
            ],
            // One-time success message from the last redirect (e.g. "User created.").
            'flash' => [
                'status' => $request->hasSession() ? $request->session()->get('status') : null,
                // Result of the last plugin package verification (see PluginController::verifyPackage).
                'package_report' => $request->hasSession() ? $request->session()->get('package_report') : null,
                // Result of the last roles CSV preview or import (see RoleController::importPreview).
                'role_import' => $request->hasSession() ? $request->session()->get('role_import') : null,
            ],
        ];
    }

    /** Same construction as PluginController::homeResolver(), so both screens agree on the active home plugin. */
    private function homeResolver(): \App\Plugins\HomePageResolver
    {
        return new \App\Plugins\HomePageResolver(
            new \App\Plugins\PluginPackageVerifier((array) config('psd.plugin_publishers', []), (array) config('psd.plugin_package')),
            (string) config('psd.plugins_path', base_path('plugins')),
        );
    }
}
