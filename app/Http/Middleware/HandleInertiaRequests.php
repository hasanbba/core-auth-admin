<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $withoutSsr = ['*'];

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'navigation' => [
                ['label' => 'Overview', 'href' => route('foundation.overview', absolute: false)],
                ['label' => 'Details', 'href' => route('foundation.details', absolute: false)],
                ['label' => 'Design system', 'href' => route('foundation.design-system', absolute: false)],
            ],
        ];
    }
}
