<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Auth\PasswordPolicy;
use App\Authorization\AuthorizationGuard;
use App\Authorization\Authorizer;
use App\Avatars\AvatarStorage;
use App\Http\Controllers\Controller;
use App\Models\AccountIdentifier;
use App\Models\AccountPassword;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use App\Rules\PasswordStrength;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly PasswordPolicy $policy,
        private readonly Authorizer $authorizer,
    ) {
    }

    /** Allowed page sizes for the Users list. */
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    /** Sort keys the list accepts, mapped to real columns. */
    private const SORTABLE = ['name' => 'display_name', 'status' => 'status', 'id' => 'id'];

    /**
     * Filters the Users list. "trash" shows soft-deleted accounts (status deactivated);
     * "all" shows every account except those in the trash.
     */
    public function index(Request $request): Response
    {
        $filters = $this->listFilters($request);
        $page = $this->filteredUsers($filters)->paginate($filters['per_page'])->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'title' => 'Users',
            'stats' => $this->userStats(),
            'users' => collect($page->items())->map(fn (User $user) => $this->presentUser($user))->values(),
            'pagination' => [
                'current' => $page->currentPage(),
                'last' => $page->lastPage(),
                'total' => $page->total(),
                'from' => $page->firstItem() ?? 0,
                'to' => $page->lastItem() ?? 0,
            ],
            'filters' => $filters,
            'canManage' => $request->user()->can('core.user.update'),
            'currentUserId' => $request->user()->id,
        ]);
    }

    /** Downloads the filtered list as CSV. Password material is never included. */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->listFilters($request);
        $rows = $this->filteredUsers($filters)->get()->map(fn (User $user) => $this->presentUser($user));

        $this->audit->record($request->user(), 'user.exported', 'users', context: ['rows' => $rows->count()]);

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'name', 'username', 'email', 'status']);
            foreach ($rows as $row) {
                fputcsv($out, array_map(self::csvSafe(...), [
                    (string) $row['id'],
                    $row['display_name'],
                    $row['username'] ?? '',
                    $row['email'] ?? '',
                    $row['status'],
                ]));
            }
            fclose($out);
        }, 'users.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Soft-deletes (deactivate) or restores selected accounts. Deactivation keeps the
     * account and its history; only deactivated accounts can be restored from the trash.
     */
    public function bulkStatus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer', 'distinct', 'exists:users,id'],
            'action' => ['required', 'in:deactivate,restore'],
        ]);

        $changed = $this->applyBulkStatus(
            $request->user(),
            $data['ids'],
            $data['action'] === 'deactivate',
        );

        return back()->with('status', $changed.' account(s) updated.');
    }

    /**
     * Releases the username and email claims of a deactivated account so that they can be
     * claimed again. Only an administrator with core.user.status.manage can call this, and
     * only for a deactivated account. The canonical value is kept as history; the reserved
     * value is cleared, which the unique claim key allows for NULL.
     */
    public function releaseIdentifiers(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        $released = AuthorizationGuard::transaction(function () use ($actor, $user): int {
            AuthorizationGuard::lockAndBump();

            $locked = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== User::STATUS_DEACTIVATED) {
                throw ValidationException::withMessages([
                    'user' => 'Only a deactivated account can release its username and email.',
                ]);
            }

            $count = AccountIdentifier::query()
                ->where('user_id', $locked->id)
                ->where('status', AccountIdentifier::STATUS_ACTIVE)
                ->update([
                    'status' => AccountIdentifier::STATUS_RELEASED,
                    'reserved_value' => null,
                    'released_at' => now(),
                ]);

            $this->audit->record($actor, 'identifier.released', 'user:'.$locked->id, context: [
                'released' => $count,
            ]);

            return $count;
        });

        return back()->with('status', $released.' identifier(s) released.');
    }

    /**
     * Applies a bulk deactivation or restore in one transaction. The Super Admin
     * continuity check reads the locked set of active Super Admins, so concurrent
     * requests that would remove the last ones are serialized and one of them fails.
     *
     * @param  array<int, int>  $ids
     */
    private function applyBulkStatus(User $actor, array $ids, bool $deactivating): int
    {
        return AuthorizationGuard::transaction(function () use ($actor, $ids, $deactivating): int {
            AuthorizationGuard::lockAndBump();

            $users = User::query()->whereIn('id', $ids)->get();

            if ($deactivating) {
                if ($users->contains(fn (User $user) => $actor->is($user))) {
                    throw ValidationException::withMessages(['ids' => 'You cannot deactivate your own account.']);
                }

                $removingIds = $users->filter(fn (User $user) => $this->isActiveSuperAdmin($user))->pluck('id')->all();
                $this->assertSuperAdminRemains($removingIds, 'ids');
            }

            $target = $deactivating ? User::STATUS_DEACTIVATED : User::STATUS_ACTIVE;
            $changed = 0;

            foreach ($users as $user) {
                $eligible = $deactivating
                    ? $user->status !== User::STATUS_DEACTIVATED
                    : $user->status === User::STATUS_DEACTIVATED;
                if (! $eligible) {
                    continue;
                }

                $before = $user->status;
                $user->update(['status' => $target]);
                $this->audit->record(
                    $actor,
                    $deactivating ? 'user.deactivated' : 'user.restored',
                    'user:'.$user->id,
                    context: ['status_before' => $before, 'status_after' => $target],
                );
                $changed++;
            }

            return $changed;
        });
    }

    /** @return array{q: string, status: string, sort: string, dir: string, per_page: int} */
    private function listFilters(Request $request): array
    {
        $status = (string) $request->query('status', 'all');
        $sort = (string) $request->query('sort', 'id');
        $perPage = (int) $request->query('per_page', 10);

        return [
            'q' => mb_substr(trim((string) $request->query('q', '')), 0, 120),
            'status' => in_array($status, ['all', 'active', 'disabled', 'trash'], true) ? $status : 'all',
            'sort' => array_key_exists($sort, self::SORTABLE) ? $sort : 'id',
            'dir' => $request->query('dir') === 'asc' ? 'asc' : 'desc',
            'per_page' => in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : 10,
        ];
    }

    /** @param array{q: string, status: string, sort: string, dir: string, per_page: int} $filters */
    private function filteredUsers(array $filters): Builder
    {
        $query = User::query()->with(['identifiers' => fn ($q) => $q
            ->whereIn('kind', [AccountIdentifier::KIND_USERNAME, AccountIdentifier::KIND_EMAIL])
            ->where('status', AccountIdentifier::STATUS_ACTIVE)]);

        match ($filters['status']) {
            'all' => $query->where('status', '!=', User::STATUS_DEACTIVATED),
            'trash' => $query->where('status', User::STATUS_DEACTIVATED),
            default => $query->where('status', $filters['status']),
        };

        if ($filters['q'] !== '') {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(function (Builder $where) use ($like): void {
                $where->where('display_name', 'like', $like)
                    ->orWhereHas('identifiers', fn ($i) => $i
                        ->where('status', AccountIdentifier::STATUS_ACTIVE)
                        ->where('display_value', 'like', $like));
            });
        }

        return $query->orderBy(self::SORTABLE[$filters['sort']], $filters['dir'])->orderBy('id');
    }

    /**
     * Account counts for the overview cards, independent of the current filters.
     * "total" excludes accounts in the trash, matching the "All" filter.
     *
     * @return array{total: int, active: int, disabled: int, trash: int}
     */
    private function userStats(): array
    {
        $counts = User::query()
            ->selectRaw("SUM(status != ?) AS total", [User::STATUS_DEACTIVATED])
            ->selectRaw("SUM(status = ?) AS active", [User::STATUS_ACTIVE])
            ->selectRaw("SUM(status = 'disabled') AS disabled")
            ->selectRaw("SUM(status = ?) AS trash", [User::STATUS_DEACTIVATED])
            ->first();

        return [
            'total' => (int) ($counts->total ?? 0),
            'active' => (int) ($counts->active ?? 0),
            'disabled' => (int) ($counts->disabled ?? 0),
            'trash' => (int) ($counts->trash ?? 0),
        ];
    }

    /** @return array{id: int, display_name: string, status: string, username: ?string, email: ?string} */
    private function presentUser(User $user): array
    {
        return [
            'id' => $user->id,
            'display_name' => $user->display_name,
            'status' => $user->status,
            'username' => $user->identifiers->firstWhere('kind', AccountIdentifier::KIND_USERNAME)?->display_value,
            'email' => $user->identifiers->firstWhere('kind', AccountIdentifier::KIND_EMAIL)?->display_value,
            'avatar_url' => AvatarStorage::url($user->avatar_path),
        ];
    }

    /** Neutralises spreadsheet formula prefixes so exported cells are never executed. */
    private static function csvSafe(string $value): string
    {
        return preg_match('/^[=+\\-@\\t\\r]/', $value) === 1 ? "'".$value : $value;
    }

    private function isActiveSuperAdmin(User $user): bool
    {
        return RoleAssignment::query()
            ->join('roles', 'roles.id', '=', 'role_assignments.role_id')
            ->where('role_assignments.user_id', $user->id)
            ->where('roles.role_key', Role::SUPER_ADMIN)
            ->where('role_assignments.status', RoleAssignment::STATUS_ACTIVE)
            ->where('users.status', User::STATUS_ACTIVE)
            ->join('users', 'users.id', '=', 'role_assignments.user_id')
            ->exists();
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
            'username' => ['required', 'string', 'min:3', 'max:32', 'regex:/^[A-Za-z0-9._-]+$/'],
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
                'avatar_url' => AvatarStorage::url($user->avatar_path),
                'identifiers' => $user->identifiers->map(fn ($i) => [
                    'kind' => $i->kind,
                    'value' => $i->display_value,
                ])->values(),
            ],
            'roles' => Role::query()->where('status', Role::STATUS_ACTIVE)->orderBy('role_key')
                ->get(['id', 'role_key']),
            'assignments' => $assignments,
            'statuses' => [User::STATUS_ACTIVE, 'disabled'],
            'canManage' => $request->user()->can('core.user.update'),
            'canManageRoles' => $request->user()->can('core.role.assign'),
            'canReleaseIdentifiers' => $request->user()->can('core.user.status.manage'),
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

        // Disabling an active Super Admin goes through the same locked continuity check as bulk changes.
        AuthorizationGuard::transaction(function () use ($user, $data): void {
            AuthorizationGuard::lockAndBump();

            if ($data['status'] !== User::STATUS_ACTIVE && $this->isActiveSuperAdmin($user)) {
                $this->assertSuperAdminRemains([$user->id], 'status');
            }

            $user->update($data);
        });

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
        AuthorizationGuard::transaction(function () use ($user, $data): void {
            AuthorizationGuard::lockAndBump();

            $user->setPassword($data['password'], mustChange: true);
            $user->revokeSessions();
        });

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

        // Self-grant is refused for every role (CAP-02: no self escalation). The attempt is audited.
        if ($request->user()->is($user)) {
            $this->audit->record($request->user(), 'authority.denied', 'user:'.$user->id, context: [
                'role_key' => $role->role_key,
                'reason' => 'self_grant',
            ]);

            throw ValidationException::withMessages([
                'role' => 'You cannot grant a role to your own account.',
            ]);
        }

        $scope = $this->globalScope();

        $before = $this->policy->minimumFor($user);

        // The over-grant check runs under the guard lock, so a concurrent permission edit cannot
        // slip in between the check and the assignment.
        $guardRevision = AuthorizationGuard::transaction(function () use ($request, $user, $role, $scope): ?int {
            $revision = AuthorizationGuard::lockAndBump();

            if (! $this->actorHoldsRolePermissions($request->user(), $role)) {
                return null;
            }

            RoleAssignment::query()->updateOrCreate(
                ['user_id' => $user->id, 'role_id' => $role->id, 'scope_id' => $scope->id],
                ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
            );

            return $revision;
        });

        if ($guardRevision === null) {
            $this->refuseOverReach($request, $user, $role, 'over_grant');
        }

        // A higher password minimum applies now. The current password was set under the old
        // minimum, so the user must choose a new one at next sign-in.
        $raisesMinimum = $this->policy->minimumFor($user) > $before;

        if ($raisesMinimum) {
            AccountPassword::query()->where('user_id', $user->id)->update(['must_change' => true]);
        }

        $this->audit->record($request->user(), 'role.assigned', 'user:'.$user->id, context: [
            'role_key' => $role->role_key,
            'protected_role' => (bool) $role->protected_flag,
            'password_change_required' => $raisesMinimum,
            'guard_revision' => $guardRevision,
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

        // Self-changes to role assignments are refused for every role (CAP-02). Audited as a denial.
        if ($request->user()->is($user)) {
            $this->audit->record($request->user(), 'authority.denied', 'user:'.$user->id, context: [
                'role_key' => $role->role_key,
                'reason' => 'self_revoke',
            ]);

            throw ValidationException::withMessages([
                'role' => 'You cannot revoke a role from your own account.',
            ]);
        }

        $denied = AuthorizationGuard::transaction(function () use ($request, $user, $role, $assignment): bool {
            AuthorizationGuard::lockAndBump();

            if (! $this->actorHoldsRolePermissions($request->user(), $role)) {
                return true;
            }

            // Keep at least one active Super Admin so the system cannot be locked out.
            if ($role->role_key === Role::SUPER_ADMIN) {
                $this->assertSuperAdminRemains([$user->id], 'role');
            }

            $assignment->update(['status' => RoleAssignment::STATUS_REVOKED, 'changed_at' => now()]);

            return false;
        });

        if ($denied) {
            $this->refuseOverReach($request, $user, $role, 'over_revoke');
        }

        $this->audit->record($request->user(), 'role.revoked', 'user:'.$user->id, context: [
            'role_key' => $role->role_key,
        ]);

        return back()->with('status', "Role '{$role->role_key}' revoked.");
    }

    /**
     * Over-grant denial (CORE-03): an administrator may grant or revoke a role only when they hold
     * every permission that role carries. Must be called inside the guard transaction after
     * lockAndBump(), so the permission read is serialized with permission edits.
     */
    private function actorHoldsRolePermissions(?User $actor, Role $role): bool
    {
        return $actor !== null
            && $this->authorizer->holdsAll($actor, $role->permissions()->pluck('capability_key'));
    }

    /**
     * Records a refused over-grant or over-revoke as authority.denied and stops the request.
     * Called after the transaction, so the audit row is not rolled back with a failed write.
     *
     * @param  'over_grant'|'over_revoke'  $reason
     */
    private function refuseOverReach(Request $request, User $user, Role $role, string $reason): never
    {
        $this->audit->record($request->user(), 'authority.denied', 'user:'.$user->id, context: [
            'role_key' => $role->role_key,
            'reason' => $reason,
        ]);

        throw ValidationException::withMessages([
            'role' => $reason === 'over_grant'
                ? 'You cannot grant a role with permissions you do not hold.'
                : 'You cannot revoke a role with permissions you do not hold.',
        ]);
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

    /**
     * Returns the IDs of all active Super Admins, locking their user rows.
     *
     * Must run inside a DB transaction: the row locks serialize concurrent
     * changes so two requests cannot both remove the last active Super Admin.
     *
     * @return array<int, int>
     */
    private function lockedActiveSuperAdminIds(): array
    {
        return RoleAssignment::query()
            ->join('roles', 'roles.id', '=', 'role_assignments.role_id')
            ->join('users', 'users.id', '=', 'role_assignments.user_id')
            ->where('roles.role_key', Role::SUPER_ADMIN)
            ->where('role_assignments.status', RoleAssignment::STATUS_ACTIVE)
            ->where('users.status', User::STATUS_ACTIVE)
            ->select('users.id')
            ->lockForUpdate()
            ->pluck('users.id')
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Rejects a change that would leave no active Super Admin.
     *
     * Call only inside a DB transaction. $removingIds are the user IDs whose
     * active Super Admin status would end because of the pending change.
     *
     * @param  array<int, int>  $removingIds
     *
     * @throws ValidationException
     */
    private function assertSuperAdminRemains(array $removingIds, string $field): void
    {
        $remaining = array_diff($this->lockedActiveSuperAdminIds(), $removingIds);

        if ($remaining === []) {
            throw ValidationException::withMessages([
                $field => 'At least one active Super Admin must remain.',
            ]);
        }
    }
}
