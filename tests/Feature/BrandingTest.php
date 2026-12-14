<?php

namespace Tests\Feature;

use App\Branding\BrandingFiles;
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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * FR-CLIENT-002 (branding part): logo and favicon changes need core.settings.write on the server,
 * invalid uploads are refused with field-level feedback, every accepted change is audited, and only
 * the current file is served.
 *
 * Uploads are written to the real private branding directory, so every file this test stores is
 * recorded and removed in tearDown. Files that already existed are never touched.
 */
class BrandingTest extends TestCase
{
    use RefreshDatabase;

    /** A valid 1x1 PNG. */
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    /** @var list<string> */
    private array $storedFiles = [];

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Branding tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
        $this->seed(SettingsSeeder::class);
        Cache::flush();
    }

    protected function tearDown(): void
    {
        foreach ($this->storedFiles as $filename) {
            $path = BrandingFiles::path($filename);

            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_user_without_settings_permission_cannot_change_the_logo(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('branding-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)
            ->post('/admin/settings/branding/logo', ['file' => $this->png('logo.png')])
            ->assertForbidden();

        $this->assertNull(app(SettingsRepository::class)->get('site.logo'));
        $this->assertSame(0, AuditEvent::query()->where('event_key', 'settings.branding_changed')->count());
    }

    public function test_logo_upload_is_stored_audited_and_served(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->post('/admin/settings/branding/logo', ['file' => $this->png('logo.png')])
            ->assertSessionHas('status', 'Logo saved.');

        $filename = $this->rememberStored('site.logo');
        $this->assertMatchesRegularExpression(BrandingFiles::FILENAME_PATTERN, $filename);
        $this->assertFileExists(BrandingFiles::path($filename));

        $event = AuditEvent::query()->where('event_key', 'settings.branding_changed')->firstOrFail();
        $this->assertSame('success', $event->outcome);
        $this->assertSame(['asset' => 'logo', 'action' => 'uploaded'], $this->contextOf($event));

        $this->get('/branding/'.$filename)->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_replaced_logo_is_no_longer_served(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/admin/settings/branding/logo', ['file' => $this->png('first.png')]);
        $first = $this->rememberStored('site.logo');

        $this->actingAs($admin)->post('/admin/settings/branding/logo', ['file' => $this->png('second.png')]);
        $second = $this->rememberStored('site.logo');

        $this->assertNotSame($first, $second);
        $this->get('/branding/'.$first)->assertNotFound();
        $this->get('/branding/'.$second)->assertOk();
    }

    public function test_svg_logo_is_rejected_with_field_feedback(): void
    {
        $admin = $this->superAdmin();

        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        $this->actingAs($admin)
            ->post('/admin/settings/branding/logo', ['file' => $svg])
            ->assertSessionHasErrors('file');

        $this->assertNull(app(SettingsRepository::class)->get('site.logo'));
    }

    public function test_oversized_favicon_is_rejected(): void
    {
        $admin = $this->superAdmin();

        // The favicon limit is 512 KB. Trailing bytes keep the file a valid PNG and only exceed the size.
        $oversized = UploadedFile::fake()->createWithContent(
            'favicon.png',
            base64_decode(self::PNG_1X1).str_repeat("\0", 600 * 1024),
        );

        $this->actingAs($admin)
            ->post('/admin/settings/branding/favicon', ['file' => $oversized])
            ->assertSessionHasErrors('file');

        $this->assertNull(app(SettingsRepository::class)->get('site.favicon'));
    }

    public function test_removing_the_logo_clears_the_setting_stops_serving_it_and_is_audited(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/admin/settings/branding/logo', ['file' => $this->png('logo.png')]);
        $filename = $this->rememberStored('site.logo');

        $this->actingAs($admin)
            ->delete('/admin/settings/branding/logo')
            ->assertSessionHas('status', 'Logo removed.');

        $this->assertNull(app(SettingsRepository::class)->get('site.logo'));
        $this->get('/branding/'.$filename)->assertNotFound();

        $actions = AuditEvent::query()
            ->where('event_key', 'settings.branding_changed')
            ->get()
            ->map(fn (AuditEvent $event) => $this->contextOf($event)['action'] ?? null)
            ->all();

        $this->assertSame(['uploaded', 'removed'], $actions);
    }

    public function test_files_outside_the_current_branding_setting_are_not_served(): void
    {
        $this->get('/branding/secret.txt')->assertNotFound();
        $this->get('/branding/logo-0000000000000000.png')->assertNotFound();
    }

    /**
     * Audit context is stored as a JSON string.
     *
     * @return array<string, mixed>
     */
    private function contextOf(AuditEvent $event): array
    {
        return json_decode((string) $event->context, true, 512, JSON_THROW_ON_ERROR);
    }

    private function png(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(self::PNG_1X1));
    }

    /**
     * Records the generated file name stored in a setting so tearDown can remove it.
     */
    private function rememberStored(string $settingKey): string
    {
        $filename = (string) app(SettingsRepository::class)->get($settingKey);
        $this->storedFiles[] = $filename;

        return $filename;
    }

    private function superAdmin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('branding-boss', 'correct-horse-1')->create();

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
