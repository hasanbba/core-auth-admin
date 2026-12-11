<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Auth\PasswordPolicy;
use App\Http\Controllers\Controller;
use App\Models\AccountIdentifier;
use App\Models\AccountPassword;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use App\Rules\PasswordStrength;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly PasswordPolicy $policy,
    ) {
    }

    public function index(): Response
    {
        $users = User::query()
            ->with(['identifiers' => fn ($q) => $q
                ->where('kind', AccountIdentifier::KIND_USERNAME)
                ->where('status', AccountIdentifier::STATUS_ACTIVE)])
            ->orderBy('id')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'display_name' => $user->display_name,
                'status' => $user->status,
                'username' => $user->identifiers->first()?->display_value,
            ]);

        return Inertia::render('Admin/Users/Index', [
            'title' => 'Users',
            'users' => $users,
            'canManage' => request()->user()->can('users.manage'),
            'currentUserId' => request()->user()->id,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Users/Create', [
            'title' => 'New user',
            'minimumPassword' => $this->policy->minimumForNewAccount(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:160'],
            'username' => ['required', 'string', 'min:3', 'max:64', 'regex:/^[A-Za-z0-9._-]+$/'],
            'email' => ['nullable', 'email', 'max:254'],
            'password' => [
                'required',
                'string',
                'max:'.PasswordPolicy::MAXIMUM,
                new PasswordStrength($this->policy->minimumForNewAccount()),
            ],
        ]);

        $username = AccountIdentifier::canonicalize($data['username']);
        $email = filled($data['email'] ?? null) ? AccountIdentifier::canonicalize($data['email']) : null;

        $this->assertIdentifierFree(AccountIdentifier::KIND_USERNAME, $username, 'username');

        if ($email !== null) {
            $this->assertIdentifierFree(AccountIdentifier::KIND_EMAIL, $email, 'email');
        }

        try {
            $user = DB::transaction(function () use ($data, $username, $email): User {
                $user = User::query()->create([
                    'display_name' => $data['display_name'],
                    'status' => User::STATUS_ACTIVE,
                    'created_at' => now(),
                ]);

                $this->attachIdentifier($user, AccountIdentifier::KIND_USERNAME, $data['username'], $username);

                if ($email !== null) {
                    $this->attachIdentifier($user, AccountIdentifier::KIND_EMAIL, $data['email'], $email);
                }

                AccountPassword::query()->create([
                    'user_id' => $user->id,
                    'password_hash' => Hash::make($data['password']),
                    'changed_at' => now(),
                    'must_change' => true,
                ]);

                return $user;
            });
        } catch (QueryException $e) {
            // Database unique index is the final guard against a race between the check and the insert.
            throw ValidationException::withMessages([
                'username' => 'That username or email is already in use.',
            ]);
        }

        $this->audit->record($request->user(), 'user.created', 'user:'.$user->id, context: [
            'username' => $username,
        ]);

        return redirect()->route('admin.users.show', $user)->with('status', 'User created.');
    }

    public function show(Request $request, User $user): Response
    {
        $user->load(['identifiers' => fn ($q) => $q->where('status', AccountIdentifier::STATUS_ACTIVE)]);

        $assignments = RoleAssignment::query()
            ->where('user_id', $user->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)
            ->with('role')
            ->get()
            ->map(fn (RoleAssignment $a) => ['role_id' => $a->role_id, 'role_key' => $a->role->role_key]);

        return Inertia::render('Admin/Users/Show', [
            'title' => $user->display_name,
            'user' => [
                'id' => $user->id,
                'display_name' => $user->display_name,
                'status' => $user->status,
                'identifiers' => $user->identifiers->map(fn ($i) => [
                    'kind' => $i->kind,
                    'value' => $i->display_value,
                ])->values(),
            ],
            'roles' => Role::query()->where('status', Role::STATUS_ACTIVE)->orderBy('role_key')
                ->get(['id', 'role_key']),
            'assignments' => $assignments,
            'statuses' => [User::STATUS_ACTIVE, 'disabled'],
            'canManage' => $request->user()->can('users.manage'),
            'canManageRoles' => $request->user()->can('roles.manage'),
            'minimumPassword' => $this->policy->minimumFor($user),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:160'],
            'status' => ['required', 'in:active,disabled'],
        ]);

        if ($request->user()->is($user) && $data['status'] !== User::STATUS_ACTIVE) {
            throw ValidationException::withMessages(['status' => 'You cannot disable your own account.']);
        }

        $before = ['display_name' => $user->display_name, 'status' => $user->status];

        $user->update($data);

        $this->audit->record($request->user(), 'user.updated', 'user:'.$user->id, context: [
            'status_before' => $before['status'],
            'status_after' => $user->status,
        ]);

        return back()->with('status', 'User updated.');
    }

    /**
     * An administrator sets a new password for another user. The admin never
     * sees the old one. Changing one's own password goes through /account/password.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            throw ValidationException::withMessages([
                'password' => 'To change your own password, use Change password instead.',
            ]);
        }

        $data = $request->validate([
            'password' => [
                'required',
                'string',
                'max:'.PasswordPolicy::MAXIMUM,
                'confirmed',
                new PasswordStrength($this->policy->minimumFor($user)),
            ],
        ]);

        // The user must choose their own password at next sign-in, and every
        // existing session for the account is signed out.
        $user->setPassword($data['password'], mustChange: true);
        $user->revokeSessions();

        $this->audit->record($request->user(), 'password.reset', 'user:'.$user->id, context: [
            'sessions_revoked' => true,
        ]);

        return back()->with('status', 'Password has been reset.');
    }

    public function grantRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $role = Role::query()->findOrFail($data['role_id']);
        $scope = $this->globalScope();

        $before = $this->policy->minimumFor($user);

        RoleAssignment::query()->updateOrCreate(
            ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => $scope->id],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );

        // A higher password minimum applies now. The current password was set under the old
        // minimum, so the user must choose a new one at next sign-in.
        $raisesMinimum = $this->policy->minimumFor($user) > $before;

        if ($raisesMinimum) {
            AccountPassword::query()->where('user_id', $user->id)->update(['must_change' => true]);
        }

        $this->audit->record($request->user(), 'role.assigned', 'user:'.$user->id, context: [
            'role_key' => $role->role_key,
            'password_change_required' => $raisesMinimum,
        ]);

        return back()->with('status', "Role '{$role->role_key}' assigned.");
    }

    public function revokeRole(Request $request, User $user, Role $role): RedirectResponse
    {
        $scope = $this->globalScope();

        $assignment = RoleAssignment::query()
            ->where('user_id', $user->id)
            ->where('role_id', $role->id)
            ->where('scope_id', $scope->id)
            ->where('status', RoleAssignment::STATUS_ACTIVE)
            ->first();

        if ($assignment === null) {
            return back();
        }

        // Keep at least one active Super Admin so the system cannot be locked out.
        if ($role->role_key === Role::SUPER_ADMIN && $this->activeSuperAdminCount() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'The last active Super Admin cannot be revoked.',
            ]);
        }

        if ($request->user()->is($user) && $role->role_key === Role::SUPER_ADMIN) {
            throw ValidationException::withMessages([
                'role' => 'You cannot revoke your own Super Admin role.',
            ]);
        }

        $assignment->update(['status' => RoleAssignment::STATUS_REVOKED, 'changed_at' => now()]);

        $this->audit->record($request->user(), 'role.revoked', 'user:'.$user->id, context: [
            'role_key' => $role->role_key,
        ]);

        return back()->with('status', "Role '{$role->role_key}' revoked.");
    }

    private function assertIdentifierFree(string $kind, string $canonical, string $field): void
    {
        $taken = AccountIdentifier::query()
            ->where('kind', $kind)
            ->where('reserved_value', $canonical)
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                $field => ucfirst($field).' is already in use.',
            ]);
        }
    }

    private function attachIdentifier(User $user, string $kind, string $display, string $canonical): void
    {
        AccountIdentifier::query()->create([
            'user_id' => $user->id,
            'kind' => $kind,
            'display_value' => $display,
            'canonical_value' => $canonical,
            'reserved_value' => $canonical,
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);
    }

    private function globalScope(): ResourceScope
    {
        return ResourceScope::query()->firstOrFail();
    }

    private function activeSuperAdminCount(): int
    {
        return RoleAssignment::query()
            ->join('roles', 'roles.id', '=', 'role_assignments.role_id')
            ->join('users', 'users.id', '=', 'role_assignments.user_id')
            ->where('roles.role_key', Role::SUPER_ADMIN)
            ->where('role_assignments.status', RoleAssignment::STATUS_ACTIVE)
            ->where('users.status', User::STATUS_ACTIVE)
            ->count();
    }
}
