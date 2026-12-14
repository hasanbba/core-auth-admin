<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Authorization\AuthorizationGuard;
use App\Authorization\Authorizer;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use App\Roles\RoleCsvImport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Lists roles and edits a role's status and permission set. Every action requires
 * core.role.define, which is also the capability this page uses to protect itself.
 *
 * Guards: the protected Super Admin role must stay active and keep every permission;
 * protected permissions cannot be removed from any role; and at least one active role
 * must keep core.role.define, so the panel cannot lock itself out.
 *
 * Trash: "trash" soft-deletes a role. A trashed role grants nothing and cannot be
 * trashed while users still hold it. Permanent deletion is allowed only from the
 * Trash, requires the role key to be typed, and only when the role has no assignment
 * records (the assignment foreign keys restrict deletion, and history is kept).
 */
class RoleController extends Controller
{
    private const MANAGE_CAPABILITY = 'core.role.define';

    /** List columns the client may sort by, mapped to database columns. */
    private const SORTABLE = [
        'id' => 'id',
        'role_key' => 'role_key',
        'status' => 'status',
    ];

    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    private const BULK_ACTIONS = ['disable', 'enable', 'trash', 'restore'];

    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly Authorizer $authorizer,
    ) {
    }

    /**
     * Filters the Roles list. "trash" shows soft-deleted roles; "all" shows every role
     * except those in the Trash, matching the Users page.
     */
    public function index(Request $request): Response
    {
        $filters = $this->listFilters($request);
        $page = $this->filteredRoles($filters)->paginate($filters['per_page'])->withQueryString();

        return Inertia::render('Admin/Roles/Index', [
            'title' => 'Roles',
            'stats' => $this->roleStats(),
            'roles' => collect($page->items())->map(fn (Role $role) => $this->presentRole($role))->values(),
            'pagination' => [
                'current' => $page->currentPage(),
                'last' => $page->lastPage(),
                'total' => $page->total(),
                'from' => $page->firstItem() ?? 0,
                'to' => $page->lastItem() ?? 0,
            ],
            'filters' => $filters,
        ]);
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
    private function filteredRoles(array $filters): Builder
    {
        $query = Role::query()->withCount('permissions');

        match ($filters['status']) {
            'all' => null,
            'trash' => $query->onlyTrashed(),
            default => $query->where('status', $filters['status']),
        };

        if ($filters['q'] !== '') {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where('role_key', 'like', $like);
        }

        return $query->orderBy(self::SORTABLE[$filters['sort']], $filters['dir'])->orderBy('id');
    }

    /**
     * Role counts for the overview cards, independent of the current filters.
     * "total" excludes roles in the Trash, matching the "All" filter.
     *
     * @return array{total: int, active: int, protected: int, permissions: int, trash: int}
     */
    private function roleStats(): array
    {
        return [
            'total' => Role::query()->count(),
            'active' => Role::query()->where('status', Role::STATUS_ACTIVE)->count(),
            'protected' => Role::query()->where('protected_flag', true)->count(),
            'permissions' => Permission::query()->count(),
            'trash' => Role::onlyTrashed()->count(),
        ];
    }

    /** @return array{id: int, role_key: string, status: string, protected: bool, trashed: bool, permission_count: int, user_count: int} */
    private function presentRole(Role $role): array
    {
        return [
            'id' => $role->id,
            'role_key' => $role->role_key,
            'status' => $role->status,
            'protected' => (bool) $role->protected_flag,
            'trashed' => $role->trashed(),
            'permission_count' => $role->permissions_count,
            'user_count' => RoleAssignment::query()
                ->where('role_id', $role->id)
                ->where('status', RoleAssignment::STATUS_ACTIVE)
                ->distinct()
                ->count('user_id'),
        ];
    }

    /**
     * Downloads the roles matching the current list filters as CSV. The export is audited,
     * and spreadsheet formulas in text cells are neutralised by csvSafe().
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->listFilters($request);
        $rows = $this->filteredRoles($filters)->get()->map(fn (Role $role) => $this->presentRole($role));

        $this->audit->record($request->user(), 'role.exported', 'roles', context: ['rows' => $rows->count()]);

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'role_key', 'status', 'protected', 'trashed', 'permissions', 'users']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    (string) $row['id'],
                    self::csvSafe($row['role_key']),
                    $row['status'],
                    $row['protected'] ? 'yes' : 'no',
                    $row['trashed'] ? 'yes' : 'no',
                    (string) $row['permission_count'],
                    (string) $row['user_count'],
                ]);
            }
            fclose($out);
        }, 'roles.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Checks an uploaded roles CSV without writing anything. The rows that would be created are
     * kept in the session, so Import applies exactly what the administrator reviewed.
     */
    public function importPreview(Request $request, RoleCsvImport $importer, Authorizer $authorizer): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:512'],
        ], [
            'file.max' => 'The file must be 512 KB or smaller.',
            'file.mimes' => 'Choose a CSV file.',
        ]);

        $report = $importer->parse((string) file_get_contents($request->file('file')->getRealPath()));

        if ($report['error'] !== null) {
            $request->session()->forget('role_import_pending');

            return back()->with('role_import', ['error' => $report['error']]);
        }

        // Permission escalation (CORE-03): a row that grants a permission the importer does not hold
        // is shown as an error in the preview. apply() checks again under the guard lock.
        $actor = $request->user();
        $rows = array_map(function (array $row) use ($actor, $authorizer): array {
            if ($row['result'] !== 'create') {
                return $row;
            }

            foreach ($row['permissions'] as $capability) {
                if (! $authorizer->can($actor, $capability)) {
                    return array_merge($row, [
                        'result' => 'error',
                        'message' => 'You cannot grant the permission '.$capability.' because you do not hold it.',
                    ]);
                }
            }

            return $row;
        }, $report['rows']);

        $pending = array_values(array_filter($rows, fn (array $row) => $row['result'] === 'create'));
        $request->session()->put('role_import_pending', $pending);

        return back()->with('role_import', [
            'error' => null,
            'rows' => $rows,
            'counts' => [
                'create' => count($pending),
                'skip' => count(array_filter($rows, fn (array $row) => $row['result'] === 'skip')),
                'error' => count(array_filter($rows, fn (array $row) => $row['result'] === 'error')),
            ],
        ]);
    }

    /** Applies the rows reviewed in the last preview. A preview is used once, then discarded. */
    public function importApply(Request $request, RoleCsvImport $importer): RedirectResponse
    {
        $pending = $request->session()->pull('role_import_pending', []);

        if ($pending === []) {
            return redirect('/admin/roles')->with('role_import', [
                'error' => 'Nothing to import. Preview a CSV file first.',
            ]);
        }

        $result = $importer->apply($pending, $request->user(), $this->audit, $this->authorizer);

        return redirect('/admin/roles')->with('status', 'Imported '.$result['created'].' role(s); skipped '.$result['skipped'].' existing.');
    }

    /** Prefixes values that spreadsheet programs would read as formulas. */
    private static function csvSafe(string $value): string
    {
        return preg_match('/^[=+\\-@\\t\\r]/', $value) === 1 ? "'".$value : $value;
    }

    /** Form for a new, unprotected role. */
    public function create(): Response
    {
        return Inertia::render('Admin/Roles/Create', [
            'title' => 'New role',
            'permissions' => $this->permissionList(),
        ]);
    }

    /** Creates an unprotected role with the chosen permissions. Protection is never set from the form. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role_key' => ['required', 'string', 'regex:/^[a-z][a-z0-9_-]{2,63}$/', 'unique:roles,role_key'],
            'status' => ['required', 'in:'.Role::STATUS_ACTIVE.','.Role::STATUS_DISABLED],
            'permissions' => ['present', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ], [
            'role_key.regex' => 'Use 3–64 lowercase letters, digits, dashes or underscores, starting with a letter.',
        ]);

        $selected = array_map('intval', $data['permissions']);

        $this->assertProtectedPermissionsAllowed(false, $selected);

        // Permission escalation (CORE-03): a new role may carry only permissions the creator holds.
        // Checked under the guard lock; a refusal returns null and is audited after the transaction.
        $role = AuthorizationGuard::transaction(function () use ($request, $data, $selected): ?Role {
            AuthorizationGuard::lockAndBump();

            if (! $this->actorHoldsAll($request->user(), Permission::query()->whereIn('id', $selected)->pluck('capability_key'))) {
                return null;
            }

            $role = Role::query()->create([
                'role_key' => $data['role_key'],
                'status' => $data['status'],
                'protected_flag' => false,
            ]);
            $role->permissions()->sync($selected);

            return $role;
        });

        if ($role === null) {
            $this->audit->record($request->user(), 'authority.denied', 'role:'.$data['role_key'], context: [
                'reason' => 'permission_escalation',
            ]);

            throw ValidationException::withMessages([
                'permissions' => 'You cannot add a permission you do not hold.',
            ]);
        }

        $this->audit->record($request->user(), 'role.created', 'role:'.$role->role_key, context: [
            'status' => $data['status'],
            'permissions' => $selected,
        ]);

        return redirect('/admin/roles/'.$role->id)->with('status', 'Role created.');
    }

    /**
     * True when the actor holds every listed capability. Must be called inside the guard
     * transaction after lockAndBump() (CORE-03 over-grant denial).
     *
     * @param  iterable<string>  $capabilityKeys
     */
    private function actorHoldsAll(?User $actor, iterable $capabilityKeys): bool
    {
        return $actor !== null && $this->authorizer->holdsAll($actor, $capabilityKeys);
    }

    /**
     * A protected permission (DEC-060) can be held only by the protected Super Admin role.
     * General roles are refused here, so a form cannot grant protected access.
     *
     * @param  list<int>  $selected
     */
    private function assertProtectedPermissionsAllowed(bool $roleIsProtected, array $selected): void
    {
        if ($roleIsProtected || $selected === []) {
            return;
        }

        if (Permission::query()->whereIn('id', $selected)->where('protected_flag', true)->exists()) {
            throw ValidationException::withMessages([
                'permissions' => 'A protected permission can only be held by the protected Super Admin role.',
            ]);
        }
    }

    /** @return list<array{id: int, capability_key: string, protected: bool}> */
    private function permissionList(): array
    {
        return Permission::query()
            ->orderBy('capability_key')
            ->get(['id', 'capability_key', 'protected_flag'])
            ->map(fn (Permission $permission) => [
                'id' => $permission->id,
                'capability_key' => $permission->capability_key,
                'protected' => (bool) $permission->protected_flag,
            ])
            ->values()
            ->all();
    }

    public function edit(Role $role): Response
    {
        $permissions = Permission::query()
            ->orderBy('capability_key')
            ->get(['id', 'capability_key', 'protected_flag'])
            ->map(fn (Permission $permission) => [
                'id' => $permission->id,
                'capability_key' => $permission->capability_key,
                'protected' => (bool) $permission->protected_flag,
            ])
            ->values();

        return Inertia::render('Admin/Roles/Edit', [
            'title' => 'Edit role',
            'role' => [
                'id' => $role->id,
                'role_key' => $role->role_key,
                'status' => $role->status,
                'protected' => (bool) $role->protected_flag,
            ],
            'permissions' => $permissions,
            'selected' => $role->permissions()->pluck('permissions.id')->map(fn ($id) => (int) $id)->values(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.Role::STATUS_ACTIVE.','.Role::STATUS_DISABLED],
            'permissions' => ['present', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        $selected = array_map('intval', $data['permissions']);
        $current = $role->permissions()->pluck('permissions.id')->map(fn ($id) => (int) $id)->all();
        $added = array_values(array_diff($selected, $current));
        $removed = array_values(array_diff($current, $selected));
        $statusBefore = $role->status;

        $this->assertProtectedPermissionsAllowed((bool) $role->protected_flag, $selected);
        $this->assertProtectedRoleRules($role, $data['status'], $selected);

        if ($removed !== [] && Permission::query()->whereIn('id', $removed)->where('protected_flag', true)->exists()) {
            throw ValidationException::withMessages(['permissions' => 'A protected permission cannot be removed from a role.']);
        }

        // OD-006 (owner, 2026-12-15) and permission escalation (CORE-03) are checked under the guard
        // lock, with the current state read after the lock, so a concurrent grant or permission edit
        // cannot slip in between the check and the write.
        $denied = AuthorizationGuard::transaction(function () use ($request, $role, $data, $selected, &$added): ?string {
            AuthorizationGuard::lockAndBump();

            // Continuity (core.role.define) is checked after the lock, so a concurrent change is seen.
            $this->assertManageCapabilityRemains($role, $data['status'], $selected);

            $currentStatus = Role::query()->whereKey($role->id)->value('status');
            if ($data['status'] === Role::STATUS_DISABLED && $currentStatus === Role::STATUS_ACTIVE
                && RoleAssignment::query()->where('role_id', $role->id)->where('status', RoleAssignment::STATUS_ACTIVE)->exists()) {
                throw ValidationException::withMessages(['status' => 'Remove users from this role before disabling it.']);
            }

            $currentIds = $role->permissions()->pluck('permissions.id')->map(fn ($id) => (int) $id)->all();
            $added = array_values(array_diff($selected, $currentIds));

            if (! $this->actorHoldsAll($request->user(), Permission::query()->whereIn('id', $added)->pluck('capability_key'))) {
                return 'permission_escalation';
            }

            $role->update(['status' => $data['status']]);
            $role->permissions()->sync($selected);

            return null;
        });

        if ($denied !== null) {
            $this->audit->record($request->user(), 'authority.denied', 'role:'.$role->role_key, context: [
                'reason' => $denied,
            ]);

            throw ValidationException::withMessages([
                'permissions' => 'You cannot add a permission you do not hold.',
            ]);
        }

        $this->audit->record($request->user(), 'role.updated', 'role:'.$role->role_key, context: [
            'status_before' => $statusBefore,
            'status_after' => $data['status'],
            'permissions_added' => $added,
            'permissions_removed' => $removed,
        ]);

        return back()->with('status', 'Role saved.');
    }

    /**
     * Disables, enables, trashes or restores several roles at once. Protected roles are
     * never changed here. Trashing is refused while users still hold the role, and every
     * disable or trash must leave an active role that keeps core.role.define.
     */
    public function bulkStatus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer', 'distinct', 'exists:roles,id'],
            'action' => ['required', 'in:'.implode(',', self::BULK_ACTIONS)],
        ]);

        $action = $data['action'];
        $roles = Role::withTrashed()->whereIn('id', $data['ids'])->get();

        if ($roles->contains(fn (Role $role) => (bool) $role->protected_flag)) {
            throw ValidationException::withMessages(['ids' => 'The protected Super Admin role cannot be changed here.']);
        }

        $eligible = $roles->filter(fn (Role $role) => match ($action) {
            'disable' => ! $role->trashed() && $role->status === Role::STATUS_ACTIVE,
            'enable' => ! $role->trashed() && $role->status === Role::STATUS_DISABLED,
            'trash' => ! $role->trashed(),
            'restore' => $role->trashed(),
        })->values();

        if ($eligible->isEmpty()) {
            return back()->with('status', '0 role(s) updated.');
        }

        $actor = $request->user();

        AuthorizationGuard::transaction(function () use ($eligible, $action, $actor): void {
            AuthorizationGuard::lockAndBump();

            // Continuity (core.role.define) is checked after the lock, with the current state.
            if (in_array($action, ['disable', 'trash'], true)) {
                $this->assertManageCapabilityRemainsWithout($eligible);
            }

            // OD-006 (owner, 2026-12-15): a role with active users cannot be disabled or trashed.
            // Checked under the guard lock so a concurrent grant cannot add a user in between.
            if (in_array($action, ['disable', 'trash'], true)) {
                $assigned = RoleAssignment::query()
                    ->whereIn('role_id', $eligible->pluck('id'))
                    ->where('status', RoleAssignment::STATUS_ACTIVE)
                    ->distinct()
                    ->pluck('role_id');

                if ($assigned->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'ids' => $action === 'disable'
                            ? 'Remove users from these roles before disabling them.'
                            : 'Remove users from these roles before moving them to Trash.',
                    ]);
                }
            }

            foreach ($eligible as $role) {
                $before = ['status' => $role->status, 'trashed' => $role->trashed()];

                match ($action) {
                    'disable' => $role->update(['status' => Role::STATUS_DISABLED]),
                    'enable' => $role->update(['status' => Role::STATUS_ACTIVE]),
                    'trash' => $role->delete(),
                    'restore' => $role->restore(),
                };

                $event = ['disable' => 'disabled', 'enable' => 'enabled', 'trash' => 'trashed', 'restore' => 'restored'][$action];
                $this->audit->record($actor, 'role.'.$event, 'role:'.$role->role_key, context: [
                    'status_before' => $before['status'],
                    'status_after' => $role->status,
                    'trashed_before' => $before['trashed'],
                    'trashed_after' => $role->trashed(),
                ]);
            }
        });

        return back()->with('status', $eligible->count().' role(s) updated.');
    }

    /**
     * Permanently deletes a trashed role. The role key must be typed exactly. Permission
     * links are removed first; a role with any assignment record is kept.
     */
    public function purge(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'confirm' => ['required', 'string'],
        ]);

        if (! $role->trashed()) {
            throw ValidationException::withMessages(['role' => 'Move the role to Trash before deleting it permanently.']);
        }

        if ($data['confirm'] !== $role->role_key) {
            throw ValidationException::withMessages(['confirm' => 'Type the role key exactly to confirm.']);
        }

        if (RoleAssignment::query()->where('role_id', $role->id)->exists()) {
            throw ValidationException::withMessages([
                'role' => 'This role has assignment records, so it cannot be deleted permanently.',
            ]);
        }

        $key = $role->role_key;

        AuthorizationGuard::transaction(function () use ($role): void {
            AuthorizationGuard::lockAndBump();

            $role->permissions()->detach();
            $role->forceDelete();
        });

        $this->audit->record($request->user(), 'role.purged', 'role:'.$key);

        return redirect('/admin/roles')->with('status', 'Role deleted permanently.');
    }

    /** @param  list<int>  $selected */
    private function assertProtectedRoleRules(Role $role, string $status, array $selected): void
    {
        if (! $role->protected_flag) {
            return;
        }

        if ($status !== Role::STATUS_ACTIVE) {
            throw ValidationException::withMessages(['status' => 'The protected Super Admin role must stay active.']);
        }

        $allIds = Permission::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        if (array_diff($allIds, $selected) !== []) {
            throw ValidationException::withMessages(['permissions' => 'The protected Super Admin role must keep every permission.']);
        }
    }

    /** @param  list<int>  $selected */
    private function assertManageCapabilityRemains(Role $role, string $status, array $selected): void
    {
        $manageId = Permission::query()->where('capability_key', self::MANAGE_CAPABILITY)->value('id');

        $otherRoleKeepsIt = Role::query()
            ->where('id', '!=', $role->id)
            ->where('status', Role::STATUS_ACTIVE)
            ->whereHas('permissions', fn ($query) => $query->where('capability_key', self::MANAGE_CAPABILITY))
            ->exists();

        $thisRoleKeepsIt = $status === Role::STATUS_ACTIVE && $manageId !== null && in_array((int) $manageId, $selected, true);

        if (! $otherRoleKeepsIt && ! $thisRoleKeepsIt) {
            throw ValidationException::withMessages([
                'permissions' => 'At least one active role must keep the core.role.define permission.',
            ]);
        }
    }

    /**
     * Bulk variant: checks the whole batch at once, so two roles that are the only
     * remaining holders cannot be removed together. Only roles that hold core.role.define
     * matter here.
     *
     * @param  \Illuminate\Support\Collection<int, Role>  $leaving
     */
    private function assertManageCapabilityRemainsWithout($leaving): void
    {
        $leavingIds = $leaving->pluck('id')->all();

        $leavingHoldsIt = Role::withTrashed()
            ->whereIn('id', $leavingIds)
            ->whereHas('permissions', fn ($query) => $query->where('capability_key', self::MANAGE_CAPABILITY))
            ->exists();

        if (! $leavingHoldsIt) {
            return;
        }

        $remainingKeepsIt = Role::query()
            ->whereNotIn('id', $leavingIds)
            ->where('status', Role::STATUS_ACTIVE)
            ->whereHas('permissions', fn ($query) => $query->where('capability_key', self::MANAGE_CAPABILITY))
            ->exists();

        if (! $remainingKeepsIt) {
            throw ValidationException::withMessages([
                'ids' => 'At least one active role must keep the core.role.define permission.',
            ]);
        }
    }
}
