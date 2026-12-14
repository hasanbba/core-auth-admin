<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use App\Settings\SettingsRepository;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * FR-CLIENT-001 (organization profile, stored as settings): the administrator changes the name and
 * address of this installation, blank clears them, a request that omits them keeps them, long values
 * are refused with field-level feedback, and each accepted change is audited.
 *
 * The profile lives in the installation's own settings, so it is read and changed only through this
 * installation. No other installation's data is reachable from these routes.
 */
class OrganizationProfileSettingTest extends TestCase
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

    public function test_a_user_without_settings_permission_cannot_change_the_profile(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('org-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)
            ->patch('/admin/settings', $this->payload(['org.name' => 'Hacked Org']))
            ->assertForbidden();

        $this->assertNull(app(SettingsRepository::class)->get('org.name'));
    }

    public function test_profile_name_and_address_are_saved_and_audited(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload([
                'org.name' => 'Acme Ltd',
                'org.address' => '12 Main Road, Dhaka',
            ]))
            ->assertSessionHas('status', 'Settings saved.');

        $this->assertSame('Acme Ltd', app(SettingsRepository::class)->get('org.name'));
        $this->assertSame('12 Main Road, Dhaka', app(SettingsRepository::class)->get('org.address'));

        $event = AuditEvent::query()->where('event_key', 'settings.changed')->firstOrFail();
        $this->assertSame('success', $event->outcome);
        $this->assertStringContainsString('org.name', (string) $event->context);
    }

    public function test_a_name_longer_than_the_limit_is_rejected_without_saving(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['org.name' => str_repeat('a', 121)]))
            ->assertSessionHasErrors('org__name');

        $this->assertNull(app(SettingsRepository::class)->get('org.name'));
    }

    public function test_blank_fields_clear_the_saved_profile(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->patch('/admin/settings', $this->payload(['org.name' => 'Acme Ltd', 'org.address' => 'Dhaka']));
        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['org.name' => '  ', 'org.address' => '']))
            ->assertSessionHasNoErrors();

        $this->assertNull(app(SettingsRepository::class)->get('org.name'));
        $this->assertNull(app(SettingsRepository::class)->get('org.address'));
    }

    public function test_a_request_that_omits_the_profile_keeps_the_saved_values(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->patch('/admin/settings', $this->payload(['org.name' => 'Acme Ltd']));

        $this->actingAs($admin)->patch('/admin/settings', $this->payload())->assertSessionHasNoErrors();

        $this->assertSame('Acme Ltd', app(SettingsRepository::class)->get('org.name'));
    }

    /**
     * Required general settings are always sent; the profile fields vary per test.
     *
     * @param  array<string, string>  $overrides
     * @return array{settings: array<string, string>}
     */
    private function payload(array $overrides = []): array
    {
        return ['settings' => array_merge([
            'site.name' => 'Core administration',
            'site.timezone' => 'UTC',
            'site.date_format' => 'Y-m-d H:i',
        ], $overrides)];
    }

    private function superAdmin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('org-boss', 'correct-horse-1')->create();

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
}
