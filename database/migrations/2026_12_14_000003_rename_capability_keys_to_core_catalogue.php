<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Phase 1 of the CAP-01 plan (docs/roadmap/CAP_01_IMPLEMENTATION_PLAN.md).
 *
 * Moves the earlier capability keys to the core.* catalogue (DEC-059, DEC-060).
 * One-to-one keys are renamed in place, so their role links and delegations keep
 * working. The three split keys (users.manage, roles.manage, settings.manage)
 * copy their role links and delegations to each replacement identifier, and the
 * old key is then removed. Protected identifiers are attached only to the
 * protected Super Admin role.
 *
 * The migration refuses to run when core.audit.read is held by a general role or
 * delegated, because the accepted rule forbids that. The owner must resolve such
 * rows first. down() restores the earlier keys and links.
 *
 * Note: the application code still uses the earlier keys until Phase 3. Run this
 * migration only on a database where the code change ships with it.
 */
return new class extends Migration
{
    /** One-to-one renames: earlier key => core.* identifier. */
    private const RENAMES = [
        'users.view' => 'core.user.read',
        'settings.view' => 'core.settings.read',
        'audit.view' => 'core.audit.read',
    ];

    /** Split keys: earlier key => identifiers that replace it for ordinary roles. */
    private const SPLITS = [
        'users.manage' => ['core.user.create', 'core.user.update', 'core.user.status.manage', 'core.user.invite'],
        'roles.manage' => ['core.role.define', 'core.role.assign'],
        'settings.manage' => ['core.settings.write'],
    ];

    /** Replacement identifier => earlier key it came from (used by down()). */
    private const ORIGIN = [
        'core.user.create' => 'users.manage',
        'core.user.update' => 'users.manage',
        'core.user.status.manage' => 'users.manage',
        'core.user.invite' => 'users.manage',
        'core.role.define' => 'roles.manage',
        'core.role.assign' => 'roles.manage',
        'core.settings.write' => 'settings.manage',
        'core.settings.protected.write' => 'settings.manage',
    ];

    /** Protected identifiers. Only the protected Super Admin role may hold them. */
    private const PROTECTED = ['core.audit.read', 'core.settings.protected.write'];

    /** Every core identifier this migration introduces. */
    private const NEW_KEYS = [
        'core.user.read',
        'core.user.create',
        'core.user.update',
        'core.user.status.manage',
        'core.user.invite',
        'core.role.define',
        'core.role.assign',
        'core.settings.read',
        'core.settings.write',
        'core.settings.protected.write',
        'core.audit.read',
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            foreach (self::RENAMES as $old => $new) {
                $this->renameKey($old, $new);
            }

            $this->refuseGeneralProtectedHolders();

            foreach (self::NEW_KEYS as $key) {
                $this->ensurePermission($key, in_array($key, self::PROTECTED, true));
            }

            foreach (self::SPLITS as $old => $targets) {
                $this->splitKey($old, $targets);
            }

            $this->linkProtectedSuperAdmin();
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            foreach (array_unique(array_values(self::ORIGIN)) as $old) {
                $this->ensurePermission($old, false);
            }

            foreach (self::ORIGIN as $new => $old) {
                $this->restoreSplitKey($new, $old);
            }

            foreach (self::RENAMES as $old => $new) {
                $this->restoreRename($old, $new);
            }
        });
    }

    private function permissionId(string $key): ?int
    {
        $id = DB::table('permissions')->where('capability_key', $key)->value('id');

        return $id === null ? null : (int) $id;
    }

    private function renameKey(string $old, string $new): void
    {
        $oldId = $this->permissionId($old);

        if ($oldId === null) {
            return;
        }

        if ($this->permissionId($new) !== null) {
            throw new RuntimeException("Cannot rename {$old}: {$new} already exists.");
        }

        DB::table('permissions')->where('id', $oldId)->update([
            'capability_key' => $new,
            'protected_flag' => in_array($new, self::PROTECTED, true) ? 1 : 0,
        ]);
    }

    private function refuseGeneralProtectedHolders(): void
    {
        $auditId = $this->permissionId('core.audit.read');

        if ($auditId === null) {
            return;
        }

        $generalHolders = DB::table('role_permissions')
            ->join('roles', 'roles.id', '=', 'role_permissions.role_id')
            ->where('role_permissions.permission_id', $auditId)
            ->where('roles.protected_flag', 0)
            ->count();

        $delegations = DB::table('admin_delegations')->where('permission_id', $auditId)->count();

        if ($generalHolders > 0 || $delegations > 0) {
            throw new RuntimeException(
                'core.audit.read is held by a general role or delegated. Resolve these rows before this migration (DEC-060).'
            );
        }
    }

    private function ensurePermission(string $key, bool $protected): void
    {
        DB::table('permissions')->insertOrIgnore([
            'capability_key' => $key,
            'plugin_id' => null,
            'protected_flag' => $protected ? 1 : 0,
            'status' => 'active',
        ]);
    }

    /**
     * Copies role links and delegations from an earlier key to each replacement,
     * then removes the earlier key. Protected replacements never receive delegations.
     *
     * @param  list<string>  $targets
     */
    private function splitKey(string $old, array $targets): void
    {
        $oldId = $this->permissionId($old);

        if ($oldId === null) {
            return;
        }

        $holders = DB::table('role_permissions')->where('permission_id', $oldId)->pluck('role_id');
        $delegations = DB::table('admin_delegations')
            ->where('permission_id', $oldId)
            ->get(['actor_user_id', 'scope_id', 'status']);

        foreach ($targets as $target) {
            $targetId = $this->permissionId($target);

            foreach ($holders as $roleId) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $roleId,
                    'permission_id' => $targetId,
                ]);
            }

            foreach ($delegations as $delegation) {
                DB::table('admin_delegations')->insertOrIgnore([
                    'actor_user_id' => $delegation->actor_user_id,
                    'permission_id' => $targetId,
                    'scope_id' => $delegation->scope_id,
                    'status' => $delegation->status,
                ]);
            }
        }

        DB::table('role_permissions')->where('permission_id', $oldId)->delete();
        DB::table('admin_delegations')->where('permission_id', $oldId)->delete();
        DB::table('permissions')->where('id', $oldId)->delete();
    }

    private function linkProtectedSuperAdmin(): void
    {
        $superAdminId = DB::table('roles')
            ->where('role_key', 'super_admin')
            ->where('protected_flag', 1)
            ->value('id');

        if ($superAdminId === null) {
            return;
        }

        $ids = DB::table('permissions')->whereIn('capability_key', self::NEW_KEYS)->pluck('id');

        foreach ($ids as $permissionId) {
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $superAdminId,
                'permission_id' => $permissionId,
            ]);
        }
    }

    /** Copies links and delegations from a replacement back to its earlier key, then removes the replacement. */
    private function restoreSplitKey(string $new, string $old): void
    {
        $newId = $this->permissionId($new);
        $oldId = $this->permissionId($old);

        if ($newId === null || $oldId === null) {
            return;
        }

        $holders = DB::table('role_permissions')->where('permission_id', $newId)->pluck('role_id');
        $delegations = DB::table('admin_delegations')
            ->where('permission_id', $newId)
            ->get(['actor_user_id', 'scope_id', 'status']);

        foreach ($holders as $roleId) {
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $roleId,
                'permission_id' => $oldId,
            ]);
        }

        foreach ($delegations as $delegation) {
            DB::table('admin_delegations')->insertOrIgnore([
                'actor_user_id' => $delegation->actor_user_id,
                'permission_id' => $oldId,
                'scope_id' => $delegation->scope_id,
                'status' => $delegation->status,
            ]);
        }

        DB::table('role_permissions')->where('permission_id', $newId)->delete();
        DB::table('admin_delegations')->where('permission_id', $newId)->delete();
        DB::table('permissions')->where('id', $newId)->delete();
    }

    private function restoreRename(string $old, string $new): void
    {
        $newId = $this->permissionId($new);

        if ($newId === null) {
            return;
        }

        DB::table('permissions')->where('id', $newId)->update([
            'capability_key' => $old,
            'protected_flag' => 0,
        ]);
    }
};
