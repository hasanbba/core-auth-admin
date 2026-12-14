<?php

namespace App\Authorization;

use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Decides whether a user holds a capability. A user has the capability when an
 * active assignment links them to an active role that grants an active
 * permission within an active scope.
 */
class Authorizer
{
    /**
     * True only when the user holds every listed capability. Used for over-grant denial (CORE-03):
     * an administrator may assign a role, or add a permission to a role, only when they hold it.
     *
     * @param  iterable<string>  $capabilityKeys
     */
    public function holdsAll(User $user, iterable $capabilityKeys): bool
    {
        foreach ($capabilityKeys as $capability) {
            if (! $this->can($user, $capability)) {
                return false;
            }
        }

        return true;
    }

    public function can(User $user, string $capability): bool
    {
        return DB::table('role_assignments as ra')
            ->join('roles as r', 'r.id', '=', 'ra.role_id')
            ->join('resource_scopes as s', 's.id', '=', 'ra.scope_id')
            ->join('role_permissions as rp', 'rp.role_id', '=', 'r.id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('ra.user_id', $user->getKey())
            ->where('ra.status', RoleAssignment::STATUS_ACTIVE)
            ->where('r.status', Role::STATUS_ACTIVE)
            ->whereNull('r.deleted_at')
            ->where('s.status', ResourceScope::STATUS_ACTIVE)
            ->where('p.status', Permission::STATUS_ACTIVE)
            ->where('p.capability_key', $capability)
            ->exists();
    }
}
