<?php

namespace App\Http\Controllers\Account;

use App\Audit\AuditRecorder;
use App\Avatars\AvatarStorage;
use App\Http\Controllers\Controller;
use App\Models\AccountIdentifier;
use App\Models\RoleAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The signed-in account's own profile.
 *
 * The display name and profile picture can be changed here. Username, email,
 * roles and status are shown read-only: login identifiers and access are changed
 * only by an administrator. The account is always the one signed in, never a
 * user id from the request.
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

        $identifiers = $user->identifiers()
            ->where('status', AccountIdentifier::STATUS_ACTIVE)
            ->get();

        $roles = RoleAssignment::query()
            ->where('user_id', $user->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)
            ->whereHas('role')
            ->with('role:id,role_key')
            ->get()
            ->map(fn (RoleAssignment $assignment) => $assignment->role->role_key)
            ->values();

        return Inertia::render('Account/Profile', [
            'title' => 'Profile',
            'profile' => [
                'display_name' => $user->display_name,
                'username' => $identifiers->firstWhere('kind', AccountIdentifier::KIND_USERNAME)?->display_value,
                'email' => $identifiers->firstWhere('kind', AccountIdentifier::KIND_EMAIL)?->display_value,
                'roles' => $roles,
                'status' => $user->status,
                'avatar_url' => AvatarStorage::url($user->avatar_path),
            ],
        ]);
    }

    public function updateName(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:160'],
        ]);

        $user = $request->user();
        $name = trim($validated['display_name']);

        if ($name === '') {
            return back()->withErrors(['display_name' => 'Enter a name.']);
        }

        if ($name === $user->display_name) {
            return back()->with('status', 'No change.');
        }

        $before = $user->display_name;
        $user->update(['display_name' => $name]);

        $this->audit->record($user, 'account.name_changed', 'user:'.$user->id, context: [
            'from' => $before,
            'to' => $name,
        ]);

        return back()->with('status', 'Name saved.');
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
