<?php

namespace Tests\Feature;

use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PluginsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Plugin page tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_user_without_plugins_permission_cannot_open_plugin_list(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('plugins-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)->get('/admin/plugins')->assertForbidden();
    }

    public function test_super_admin_sees_read_only_plugin_list(): void
    {
        /** @var User $admin */
        $admin = UserFactory::new()->withCredentials('plugins-boss', 'correct-horse-1')->create();

        RoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $admin->id,
                'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->value('id'),
                'scope_id' => ResourceScope::query()->value('id'),
            ],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );

        $this->actingAs($admin)->get('/admin/plugins')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Plugins/Index')
                ->has('plugins')
            );
    }
}
