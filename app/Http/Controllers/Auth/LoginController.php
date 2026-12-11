<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    /** Failed attempts allowed per account and address before sign-in is paused. */
    private const MAX_ATTEMPTS_PER_ACCOUNT = 5;

    /** Failed attempts allowed from one address across all accounts. */
    private const MAX_ATTEMPTS_PER_ADDRESS = 30;

    /** How long a failed attempt counts towards the limit. */
    private const LOCKOUT_SECONDS = 900;

    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'title' => 'Sign in',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:254'],
            'password' => ['required', 'string', 'max:1024'],
        ]);

        $accountKey = 'login:'.Str::transliterate(Str::lower(trim($credentials['login']))).'|'.$request->ip();
        $addressKey = 'login-ip:'.$request->ip();

        // Per account and per address, so guessing one account or spraying many are both slowed down.
        if (RateLimiter::tooManyAttempts($accountKey, self::MAX_ATTEMPTS_PER_ACCOUNT)
            || RateLimiter::tooManyAttempts($addressKey, self::MAX_ATTEMPTS_PER_ADDRESS)) {
            $seconds = max(
                RateLimiter::availableIn($accountKey),
                RateLimiter::availableIn($addressKey),
            );

            throw ValidationException::withMessages([
                'login' => "Too many sign-in attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $remember = false;

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($accountKey, self::LOCKOUT_SECONDS);
            RateLimiter::hit($addressKey, self::LOCKOUT_SECONDS);

            throw ValidationException::withMessages([
                'login' => 'The username, email or password is incorrect.',
            ]);
        }

        RateLimiter::clear($accountKey);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
