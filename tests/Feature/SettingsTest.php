<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\ResourceScope;
use App\Models\User;
use App\Settings\SettingsRepository;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Settings tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
        $this->seed(SettingsSeeder::class);
        Cache::flush();
    }

    private function superAdmin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('settings-boss', 'correct-horse-1')->create();

        RoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => Role::query()->where('role_key', Role::SUPER_ADMIN)->value('id'),
                'scope_id' => ResourceScope::query()->value('id'),
            ],
            ['status' => RoleAssignment::STATUS_ACTIVE, 'changed_at' => now()],
        );

        return $user;
    }

    private function validPayload(array $overrides = []): array
    {
        return ['settings' => array_merge([
            'site.name' => 'Core administration',
            'site.timezone' => 'UTC',
            'site.date_format' => 'Y-m-d H:i',
        ], $overrides)];
    }

    public function test_user_without_settings_permission_cannot_open_or_change_settings(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('settings-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)->get('/admin/settings')->assertForbidden();
        $this->actingAs($plain)->patch('/admin/settings', $this->validPayload(['site.name' => 'Hacked']))->assertForbidden();

        $this->assertSame('Core administration', app(SettingsRepository::class)->get('site.name'));
    }

    public function test_super_admin_sees_settings_page_with_definitions(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get('/admin/settings')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Settings/Index')
                ->where('canManage', true)
                ->has('settings', 8)
            );
    }

    public function test_updating_a_setting_saves_it_and_writes_audit(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload(['site.name' => 'Acme Portal', 'site.timezone' => 'Asia/Dhaka']))
            ->assertSessionHas('status', 'Settings saved.');

        $this->assertSame('Acme Portal', app(SettingsRepository::class)->get('site.name'));
        $this->assertSame('Asia/Dhaka', app(SettingsRepository::class)->get('site.timezone'));

        $event = AuditEvent::query()->where('event_key', 'settings.changed')->firstOrFail();
        $this->assertSame('success', $event->outcome);
        $this->assertStringContainsString('site.timezone', json_encode($event->context));
    }

    public function test_saving_unchanged_values_reports_no_changes_and_writes_no_audit(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload())
            ->assertSessionHas('status', 'No changes to save.');

        $this->assertSame(0, AuditEvent::query()->where('event_key', 'settings.changed')->count());
    }

    public function test_unknown_timezone_is_rejected_without_saving(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload(['site.timezone' => 'Mars/Olympus']))
            ->assertSessionHasErrors('site__timezone');

        $this->assertSame('UTC', app(SettingsRepository::class)->get('site.timezone'));
    }

    public function test_blank_site_name_is_rejected_and_the_saved_name_is_kept(): void
    {
        $admin = $this->superAdmin();
        $before = app(SettingsRepository::class)->get('site.name');

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload(['site.name' => '   ']))
            ->assertSessionHasErrors('site__name');

        $this->assertSame($before, app(SettingsRepository::class)->get('site.name'));
    }

    public function test_site_name_longer_than_limit_is_rejected(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload(['site.name' => str_repeat('a', 121)]))
            ->assertSessionHasErrors('site__name');
    }

    public function test_saved_date_format_is_used_by_formatter(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->validPayload(['site.timezone' => 'Asia/Dhaka', 'site.date_format' => 'd/m/Y H:i']));

        $formatted = app(SettingsRepository::class)->formatDateTime(
            new \DateTimeImmutable('2026-12-11 00:00:00', new \DateTimeZone('UTC'))
        );

        $this->assertSame('11/12/2026 06:00', $formatted);
    }
}
