<?php

namespace App\Http\Controllers\Account;

use App\Audit\AuditRecorder;
use App\Auth\PasswordPolicy;
use App\Authorization\AuthorizationGuard;
use App\Http\Controllers\Controller;
use App\Rules\PasswordStrength;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lets a signed-in user change their own password.
 */
class PasswordController extends Controller
{
    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly PasswordPolicy $policy,
    ) {
    }

    public function edit(Request $request): Response
    {
        return Inertia::render('Account/Password', [
            'title' => 'Change password',
            'minimumPassword' => $this->policy->minimumFor($request->user()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'max:1024'],
            'password' => [
                'required',
                'string',
                'max:'.PasswordPolicy::MAXIMUM,
                'confirmed',
                'different:current_password',
                new PasswordStrength($this->policy->minimumFor($request->user())),
            ],
        ], [
            'password.different' => 'The new password must be different from the current one.',
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], (string) $user->getAuthPassword())) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        AuthorizationGuard::transaction(function () use ($user, $data, $request): void {
            AuthorizationGuard::lockAndBump();

            $user->setPassword($data['password']);

            // Other devices are signed out; this one stays signed in.
            $user->revokeSessions($request->session()->getId());
        });

        $this->audit->record($user, 'password.changed', 'user:'.$user->id, context: [
            'other_sessions_revoked' => true,
        ]);

        return redirect()->route('account.password.edit')->with('status', 'Your password has been changed.');
    }
}
