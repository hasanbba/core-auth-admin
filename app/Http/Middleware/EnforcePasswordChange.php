<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * While the signed-in user must change their password, every page except the
 * change-password page and sign-out redirects there.
 */
class EnforcePasswordChange
{
    private const ALLOWED_ROUTES = [
        'account.password.edit',
        'account.password.update',
        'logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->mustChangePassword() && ! in_array($request->route()?->getName(), self::ALLOWED_ROUTES, true)) {
            return redirect()->route('account.password.edit')
                ->with('status', 'You must change your password before continuing.');
        }

        return $next($request);
    }
}
