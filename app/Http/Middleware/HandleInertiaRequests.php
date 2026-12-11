<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $withoutSsr = ['*'];

    public function share(Request $request): array
    {
        $navigation = [
            ['label' => 'Overview', 'href' => route('foundation.overview', absolute: false)],
            ['label' => 'Details', 'href' => route('foundation.details', absolute: false)],
            ['label' => 'Design system', 'href' => route('foundation.design-system', absolute: false)],
        ];

        // Only list the admin link to users who may open it; the route is still guarded.
        if ($request->user()?->can('users.view')) {
            $navigation[] = ['label' => 'Users', 'href' => route('admin.users.index', absolute: false)];
        }

        if ($request->user()) {
            $navigation[] = ['label' => 'Change password', 'href' => route('account.password.edit', absolute: false)];
        }

        if ($request->user()?->can('audit.view')) {
            $navigation[] = ['label' => 'Audit log', 'href' => route('admin.audit.index', absolute: false)];
        }

        return [
            ...parent::share($request),
            'navigation' => $navigation,
            // One-time success message from the last redirect (e.g. "User created.").
            'flash' => [
                'status' => $request->hasSession() ? $request->session()->get('status') : null,
            ],
        ];
    }
}
