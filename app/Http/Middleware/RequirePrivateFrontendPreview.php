<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePrivateFrontendPreview
{
    public function handle(Request $request, Closure $next): Response
    {
        // Use the actual socket peer and the local process environment, bypassing proxy headers and .env.
        abort_unless(
            PHP_SAPI === 'cli-server'
            && $request->server->get('REMOTE_ADDR') === '127.0.0.1'
            && app()->environment('local')
            && getenv('PSD_PRIVATE_FRONTEND_PREVIEW', true) === '1',
            404,
        );

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
