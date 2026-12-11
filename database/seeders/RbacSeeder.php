<?php

namespace Database\Seeders;

use App\Models\AccountIdentifier;
use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the core capability catalogue, the protected Super Admin role and the
 * global scope. Safe to run repeatedly.
 */
class RbacSeeder extends Seeder
{
    /** Core capabilities. Plugins add their own later. */
    public const CAPABILITIES = [
        'users.view',
        'users.manage',
        'roles.manage',
        'audit.view',
        'settings.view',
        'settings.manage',
        'plugins.view',
        'plugins.manage',
    ];

    public function run(): void
    {
        $permissions = collect(self::CAPABILITIES)->map(
            fn (string $key) => Permission::query()->firstOrCreate(
                ['capability_key' => $key],
                ['plugin_id' => null, 'protected_flag' => 0, 'status' => Permission::STATUS_ACTIVE],
            ),
        );

        $role = Role::query()->firstOrCreate(
            ['role_key' => Role::SUPER_ADMIN],
            ['status' => Role::STATUS_ACTIVE, 'protected_flag' => 1],
        );

        $role->permissions()->syncWithoutDetaching($permissions->pluck('id')->all());

        $scope = ResourceScope::query()->firstOrCreate(
            [
                'provider_key' => ResourceScope::GLOBAL_PROVIDER,
                'scope_type' => ResourceScope::GLOBAL_TYPE,
                'target_key' => ResourceScope::GLOBAL_TARGET,
            ],
            ['status' => ResourceScope::STATUS_ACTIVE],
        );

        $username = AccountIdentifier::canonicalize(env('PSD_ADMIN_USERNAME', 'admin'));

        $admin = User::query()->whereHas('identifiers', fn ($q) => $q
            ->where('kind', AccountIdentifier::KIND_USERNAME)
            ->where('reserved_value', $username))->first();

        if ($admin) {
            RoleAssignment::query()->firstOrCreate(
                ['user_id' => $admin->id, 'role_id' => $role->id, 'scope_id' => $scope->id],
                ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
            );
        }
    }
}
