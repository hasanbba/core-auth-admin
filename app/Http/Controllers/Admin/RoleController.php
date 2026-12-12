<?php

namespace App\Http\Controllers\Admin;

use App\Audit\AuditRecorder;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RoleAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lists roles and edits a role's status and permission set. Every action requires
 * roles.manage, which is also the capability this page uses to protect itself.
 *
 * Guards: the protected Super Admin role must stay active and keep every permission;
 * protected permissions cannot be removed from any role; and at least one active role
 * must keep roles.manage, so the panel cannot lock itself out.
 */
class RoleController extends Controller
{
    private const MANAGE_CAPABILITY = 'roles.manage';

    public function __construct(private readonly AuditRecorder $audit)
    {
    }

    public function index(): Response
    {
        $roles = Role::query()
            ->withCount('permissions')
            ->orderBy('id')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'role_key' => $role->role_key,
                'status' => $role->status,
                'protected' => (bool) $role->protected_flag,
                'permission_count' => $role->permissions_count,
                'user_count' => RoleAssignment::query()
                    ->where('role_id', $role->id)
                    ->where('status', RoleAssignment::STATUS_ACTIVE)
                    ->distinct()
                    ->count('user_id'),
            ])
            ->values();

        return Inertia::render('Admin/Roles/Index', [
            'title' => 'Roles',
            'stats' => [
                'total' => $roles->count(),
                'active' => $roles->where('status', Role::STATUS_ACTIVE)->count(),
                'protected' => $roles->where('protected', true)->count(),
                'permissions' => Permission::query()->count(),
            ],
            'roles' => $roles,
        ]);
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

        $role = DB::transaction(function () use ($data, $selected): Role {
            $role = Role::query()->create([
                'role_key' => $data['role_key'],
                'status' => $data['status'],
                'protected_flag' => false,
            ]);
            $role->permissions()->sync($selected);

            return $role;
        });

        $this->audit->record($request->user(), 'role.created', 'role:'.$role->role_key, context: [
            'status' => $data['status'],
            'permissions' => $selected,
        ]);

        return redirect('/admin/roles/'.$role->id)->with('status', 'Role created.');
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

        $this->assertProtectedRoleRules($role, $data['status'], $selected);

        if ($removed !== [] && Permission::query()->whereIn('id', $removed)->where('protected_flag', true)->exists()) {
            throw ValidationException::withMessages(['permissions' => 'A protected permission cannot be removed from a role.']);
        }

        $this->assertManageCapabilityRemains($role, $data['status'], $selected);

        DB::transaction(function () use ($role, $data, $selected): void {
            $role->update(['status' => $data['status']]);
            $role->permissions()->sync($selected);
        });

        $this->audit->record($request->user(), 'role.updated', 'role:'.$role->role_key, context: [
            'status_before' => $statusBefore,
            'status_after' => $data['status'],
            'permissions_added' => $added,
            'permissions_removed' => $removed,
        ]);

        return back()->with('status', 'Role saved.');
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
                'permissions' => 'At least one active role must keep the roles.manage permission.',
            ]);
        }
    }
}
