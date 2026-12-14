<?php

namespace App\Http\Controllers\Auth;

use App\Audit\AuditRecorder;
use App\Auth\PasswordPolicy;
use App\Authorization\AuthorizationGuard;
use App\Http\Controllers\Controller;
use App\Mail\PasswordResetLink;
use App\Models\AccountIdentifier;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Self-service password reset for guests (email-based, one-time link).
 *
 * The request response is identical whether or not the email belongs to an
 * account, so the form cannot be used to discover registered addresses.
 * Only the SHA-256 hash of a token is stored. A used or expired token cannot
 * be used again, and a successful reset signs the account out everywhere.
 */
class PasswordResetController extends Controller
{
    /** Lifetime of an emailed reset link. */
    private const TOKEN_LIFETIME_MINUTES = 60;

    /** Reset requests allowed from one address within the window. */
    private const MAX_REQUESTS_PER_ADDRESS = 5;

    private const REQUEST_WINDOW_SECONDS = 900;

    /** Same message for known and unknown addresses. */
    private const REQUEST_NOTICE = 'If an account uses that email address, a password reset link has been sent.';

    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly PasswordPolicy $policy,
    ) {
    }

    public function requestForm(): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'title' => 'Forgot password',
        ]);
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
        ]);

        $rateKey = 'password-reset:'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateKey, self::MAX_REQUESTS_PER_ADDRESS)) {
            throw ValidationException::withMessages([
                'email' => 'Too many reset requests. Try again in a few minutes.',
            ]);
        }

        RateLimiter::hit($rateKey, self::REQUEST_WINDOW_SECONDS);

        $identifier = AccountIdentifier::query()
            ->where('kind', AccountIdentifier::KIND_EMAIL)
            ->where('reserved_value', AccountIdentifier::canonicalize($data['email']))
            ->where('status', AccountIdentifier::STATUS_ACTIVE)
            ->first();

        $user = $identifier?->user()->where('status', User::STATUS_ACTIVE)->first();

        if ($user !== null) {
            $token = bin2hex(random_bytes(32));
            $email = $identifier->display_value;

            // Runs after the response is sent (no queue worker needed). Known and unknown
            // addresses therefore return at the same speed, so the timing of the reply
            // does not reveal whether an account exists.
            defer(function () use ($user, $token, $email): void {
                DB::transaction(function () use ($user, $token): void {
                    PasswordResetToken::query()->where('user_id', $user->getKey())->delete();

                    PasswordResetToken::query()->create([
                        'user_id' => $user->getKey(),
                        'token_hash' => PasswordResetToken::hashToken($token),
                        'expires_at' => now()->addMinutes(self::TOKEN_LIFETIME_MINUTES),
                        'created_at' => now(),
                    ]);
                });

                Mail::to($email)->send(new PasswordResetLink(
                    route('password.reset', ['token' => $token]),
                    self::TOKEN_LIFETIME_MINUTES,
                ));

                $this->audit->record(null, 'password.reset_requested', 'user:'.$user->getKey());
            });
        }

        return back()->with('status', self::REQUEST_NOTICE);
    }

    public function show(string $token): Response
    {
        // The minimum depends on the account's level, so the page shows the rule for that account.
        $record = PasswordResetToken::query()
            ->where('token_hash', PasswordResetToken::hashToken($token))
            ->first();

        $user = $record === null ? null : User::query()->whereKey($record->user_id)->first();

        return Inertia::render('Auth/ResetPassword', [
            'title' => 'Reset password',
            'token' => $token,
            'minimumPassword' => $user === null
                ? PasswordPolicy::MINIMUM
                : $this->policy->minimumFor($user),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/'],
            'password' => ['required', 'string', 'max:'.PasswordPolicy::MAXIMUM, 'confirmed'],
        ]);

        $user = AuthorizationGuard::transaction(function () use ($data): ?User {
            $record = PasswordResetToken::query()
                ->where('token_hash', PasswordResetToken::hashToken($data['token']))
                ->lockForUpdate()
                ->first();

            if ($record === null || $record->expires_at->isPast()) {
                return null;
            }

            $user = User::query()
                ->whereKey($record->user_id)
                ->where('status', User::STATUS_ACTIVE)
                ->first();

            if ($user === null) {
                return null;
            }

            // Checked here because the minimum depends on the account. Throwing rolls back
            // the transaction, so the link remains usable for another attempt.
            $problem = PasswordPolicy::problemWith($data['password'], $this->policy->minimumFor($user));

            if ($problem !== null) {
                throw ValidationException::withMessages(['password' => $problem]);
            }

            AuthorizationGuard::lockAndBump();

            $user->setPassword($data['password']);

            // A reset link can be used once: remove every pending token for this account.
            PasswordResetToken::query()->where('user_id', $user->getKey())->delete();

            // Signs out every session, including any left open on another device.
            $user->revokeSessions();

            return $user;
        });

        if ($user === null) {
            throw ValidationException::withMessages([
                'token' => 'This reset link is invalid or has expired. Request a new one.',
            ]);
        }

        $this->audit->record(null, 'password.reset', 'user:'.$user->getKey(), context: [
            'all_sessions_revoked' => true,
        ]);

        return redirect()->route('login')->with('status', 'Your password has been reset. Sign in with the new password.');
    }
}
