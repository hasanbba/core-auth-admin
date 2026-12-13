<?php

namespace App\Http\Controllers\Account;

use App\Audit\AuditRecorder;
use App\Avatars\AvatarStorage;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The signed-in account's own profile. Only the profile picture can change here;
 * the account is always the one signed in, never a user id from the request.
 */
class ProfileController extends Controller
{
    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly AvatarStorage $avatars,
    ) {
    }

    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Account/Profile', [
            'title' => 'Profile',
            'profile' => [
                'display_name' => $user->display_name,
                'avatar_url' => AvatarStorage::url($user->avatar_path),
            ],
        ]);
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate(AvatarStorage::rules());

        $user = $request->user();
        $previous = $user->avatar_path;

        $filename = $this->avatars->store($request->file('file'), $user->id);

        $user->update(['avatar_path' => $filename]);
        $this->avatars->delete($previous);

        $this->audit->record($user, 'account.avatar_changed', 'user:'.$user->id, context: ['action' => 'uploaded']);

        return back()->with('status', 'Profile picture saved.');
    }

    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        $previous = $user->avatar_path;

        $user->update(['avatar_path' => null]);
        $this->avatars->delete($previous);

        $this->audit->record($user, 'account.avatar_changed', 'user:'.$user->id, context: ['action' => 'removed']);

        return back()->with('status', 'Profile picture removed.');
    }
}
