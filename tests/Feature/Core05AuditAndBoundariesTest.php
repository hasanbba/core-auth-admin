<?php

namespace Tests\Feature;

use App\Audit\AuditRecorder;
use App\Models\AuditEvent;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * CORE-05 (approved scope, 2026-12-15): audit context allow-list and redaction, attributable events,
 * production-mode error responses, and server-side denial of the audit read route.
 */
class Core05AuditAndBoundariesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Checked before parent::setUp(), because RefreshDatabase migrates there.
        if (! in_array(getenv('DB_CONNECTION'), ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('Audit tests require a MariaDB/MySQL connection (see .env.psd-mariadb-test).');
        }

        parent::setUp();

        $this->seed(RbacSeeder::class);
    }

    public function test_an_unlisted_event_key_is_rejected_and_nothing_is_stored(): void
    {
        $before = AuditEvent::query()->count();

        $this->expectException(InvalidArgumentException::class);

        try {
            app(AuditRecorder::class)->record(null, 'made.up.event', 'user:1');
        } finally {
            $this->assertSame($before, AuditEvent::query()->count());
        }
    }

    public function test_one_unlisted_context_key_rejects_the_whole_event(): void
    {
        $before = AuditEvent::query()->count();

        $this->expectException(InvalidArgumentException::class);

        try {
            app(AuditRecorder::class)->record(null, 'user.updated', 'user:1', context: [
                'status_before' => 'active',
                'status_after' => 'disabled',
                'unreviewed_field' => 'value',
            ]);
        } finally {
            $this->assertSame($before, AuditEvent::query()->count());
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function secretKeys(): iterable
    {
        yield 'password' => ['password'];
        yield 'password hash' => ['password_hash'];
        yield 'reset token' => ['reset_token'];
        yield 'secret' => ['client_secret'];
        yield 'credential' => ['credential'];
    }

    #[DataProvider('secretKeys')]
    public function test_a_secret_named_key_is_never_stored_even_on_a_listed_event(string $key): void
    {
        $before = AuditEvent::query()->count();

        $this->expectException(InvalidArgumentException::class);

        try {
            app(AuditRecorder::class)->record(null, 'user.updated', 'user:1', context: [
                'status_before' => 'active',
                $key => 'top-secret-value',
            ]);
        } finally {
            $this->assertSame($before, AuditEvent::query()->count());
            $this->assertFalse(AuditEvent::query()->where('context', 'like', '%top-secret-value%')->exists());
        }
    }

    public function test_a_flag_named_like_a_password_is_still_allowed(): void
    {
        $admin = $this->superAdmin();

        app(AuditRecorder::class)->record($admin, 'role.assigned', 'user:1', context: [
            'role_key' => 'support',
            'protected_role' => false,
            'password_change_required' => true,
            'guard_revision' => 4,
        ]);

        $this->assertSame(1, AuditEvent::query()->where('event_key', 'role.assigned')->count());
    }

    public function test_a_recorded_security_event_carries_actor_subject_outcome_and_correlation_key(): void
    {
        $admin = $this->superAdmin();

        app(AuditRecorder::class)->record($admin, 'user.updated', 'user:42', context: [
            'status_before' => 'active',
            'status_after' => 'disabled',
        ]);

        $event = AuditEvent::query()->where('event_key', 'user.updated')->firstOrFail();

        $this->assertSame($admin->id, (int) $event->actor_user_id);
        $this->assertSame('user:42', $event->subject_ref);
        $this->assertSame('success', $event->outcome);
        $this->assertNotEmpty($event->correlation_key);
    }

    public function test_an_unauthorized_user_cannot_read_the_audit_log(): void
    {
        /** @var User $plain */
        $plain = UserFactory::new()->withCredentials('audit-plain', 'correct-horse-1')->create();

        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();
    }

    public function test_a_guest_is_sent_to_sign_in_before_the_audit_log(): void
    {
        $this->get('/admin/audit')->assertRedirect(route('login'));
    }

    public function test_production_mode_error_response_contains_no_stack_trace_or_internal_path(): void
    {
        config(['app.debug' => false]);

        Route::get('/core05-probe', function (): void {
            throw new \RuntimeException('internal detail at C:\\newserver\\projects\\psd\\app\\Secret.php');
        });

        $response = $this->get('/core05-probe');

        $response->assertStatus(500);

        $body = (string) $response->getContent();

        $this->assertStringNotContainsString('RuntimeException', $body);
        $this->assertStringNotContainsString('Stack trace', $body);
        $this->assertStringNotContainsString('internal detail', $body);
        $this->assertStringNotContainsString('C:\\newserver', $body);
        $this->assertStringNotContainsString('Secret.php', $body);
    }

    private function superAdmin(): User
    {
        /** @var User $user */
        $user = UserFactory::new()->withCredentials('audit-boss', 'correct-horse-1')->create();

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
