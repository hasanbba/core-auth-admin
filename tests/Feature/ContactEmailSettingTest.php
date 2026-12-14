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
 * FR-CLIENT-002 (contact setting): the optional contact email is validated, blank clears it, a
 * request that omits it keeps the current value, and each accepted change is audited.
 */
class ContactEmailSettingTest extends TestCase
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

    public function test_a_valid_contact_email_is_saved_and_audited(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['site.contact_email' => 'support@example.com']))
            ->assertSessionHas('status', 'Settings saved.');

        $this->assertSame('support@example.com', app(SettingsRepository::class)->get('site.contact_email'));

        $event = AuditEvent::query()->where('event_key', 'settings.changed')->firstOrFail();
        $this->assertStringContainsString('site.contact_email', (string) $event->context);
    }

    public function test_an_invalid_contact_email_is_rejected_with_field_feedback(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['site.contact_email' => 'not-an-email']))
            ->assertSessionHasErrors('site__contact_email');

        $this->assertNull(app(SettingsRepository::class)->get('site.contact_email'));
    }

    public function test_a_contact_email_longer_than_the_limit_is_rejected(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['site.contact_email' => str_repeat('a', 180).'@example.com']))
            ->assertSessionHasErrors('site__contact_email');
    }

    public function test_blank_contact_email_clears_the_saved_value(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->patch('/admin/settings', $this->payload(['site.contact_email' => 'support@example.com']));
        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['site.contact_email' => '   ']))
            ->assertSessionHasNoErrors();

        $this->assertNull(app(SettingsRepository::class)->get('site.contact_email'));
    }

    public function test_a_request_that_omits_the_contact_email_keeps_the_saved_value(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->patch('/admin/settings', $this->payload(['site.contact_email' => 'support@example.com']));

        $payload = $this->payload();
        unset($payload['settings']['site.contact_email']);

        $this->actingAs($admin)->patch('/admin/settings', $payload)->assertSessionHasNoErrors();

        $this->assertSame('support@example.com', app(SettingsRepository::class)->get('site.contact_email'));
    }

    public function test_an_unchanged_contact_email_writes_no_audit(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->patch('/admin/settings', $this->payload(['site.contact_email' => 'support@example.com']));
        $before = AuditEvent::query()->where('event_key', 'settings.changed')->count();

        $this->actingAs($admin)
            ->patch('/admin/settings', $this->payload(['site.contact_email' => 'support@example.com']))
            ->assertSessionHas('status', 'No changes to save.');

        $this->assertSame($before, AuditEvent::query()->where('event_key', 'settings.changed')->count());
    }

    /**
     * Required general settings are always sent, so only the contact field varies between tests.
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
        $user = UserFactory::new()->withCredentials('contact-boss', 'correct-horse-1')->create();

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
