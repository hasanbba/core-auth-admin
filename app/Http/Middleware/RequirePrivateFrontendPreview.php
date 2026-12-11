<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePrivateFrontendPreview
{
    /**
     * Whether this request may see the private preview pages at all.
     *
     * Shared with the navigation builder so that links are never offered where the
     * routes would answer 404. It uses the socket peer and the process environment,
     * bypassing proxy headers and .env.
     */
    public static function available(Request $request): bool
    {
        return PHP_SAPI === 'cli-server'
            && $request->server->get('REMOTE_ADDR') === '127.0.0.1'
            && app()->environment('local')
            && getenv('PSD_PRIVATE_FRONTEND_PREVIEW', true) === '1';
    }

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(self::available($request), 404);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
