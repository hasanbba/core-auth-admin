<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * G-11 evidence: a role assignment grants access only inside its own resource scope.
 *
 * The test creates a second, non-global scope and assigns a role there. The assignment must not
 * grant the same capability in the global scope. Approved for G-11 by the owner (2026-12-15).
 */
class CrossScopeAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        (new RbacSeeder())->run();
    }

    public function test_a_role_assigned_in_a_non_global_scope_does_not_grant_access_in_the_global_scope(): void
    {
        $scopeB = ResourceScope::query()->create([
            'provider_key' => 'test-provider',
            'scope_type' => 'branch',
            'target_key' => 'branch-'.Str::lower(Str::random(6)),
            'status' => ResourceScope::STATUS_ACTIVE,
        ]);

        $role = Role::query()->create([
            'role_key' => 'scoped_viewer_'.Str::lower(Str::random(6)),
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $role->permissions()->attach(
            Permission::query()->where('capability_key', 'core.user.read')->pluck('id')->all(),
        );

        $user = UserFactory::new()->create();
        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => $scopeB->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        // The assignment is in scope B only. The global administration area must refuse it.
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_the_same_role_in_the_global_scope_grants_access(): void
    {
        $role = Role::query()->create([
            'role_key' => 'global_viewer_'.Str::lower(Str::random(6)),
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $role->permissions()->attach(
            Permission::query()->where('capability_key', 'core.user.read')->pluck('id')->all(),
        );

        $user = UserFactory::new()->create();
        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => ResourceScope::query()->where('scope_type', ResourceScope::GLOBAL_TYPE)->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        $this->actingAs($user)->get('/admin/users')->assertOk();
    }
}
