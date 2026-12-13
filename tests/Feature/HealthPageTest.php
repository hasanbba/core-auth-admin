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

class HealthPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Health page tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_user_without_settings_permission_cannot_open_health_page(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('health-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)->get('/admin/health')->assertForbidden();
    }

    public function test_super_admin_sees_checks_without_secrets_or_paths(): void
    {
        /** @var User $admin */
        $admin = UserFactory::new()->withCredentials('health-boss', 'correct-horse-1')->create();

        RoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $admin->id,
                'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->value('id'),
                'scope_id' => ResourceScope::query()->value('id'),
            ],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );

        $response = $this->actingAs($admin)->get('/admin/health')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Health/Index')
                ->has('checks', 7)
                ->has('counts')
            );

        // The page must never expose the application key or the server's absolute paths.
        $body = $response->getContent();
        $key = (string) config('app.key');

        if ($key !== '') {
            $this->assertStringNotContainsString($key, $body);
        }

        $this->assertStringNotContainsString(base_path(), $body);
    }
}
