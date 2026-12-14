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
use RuntimeException;
use Tests\TestCase;

/**
 * AUDIT-DENIAL proof (approved scope: docs/roadmap/AUDIT_DENIAL_SCOPE.md).
 *
 * A route-level refusal of an authenticated user is recorded as authority.denied with the route
 * name and required capability. Repeats by the same actor on the same route within one minute are
 * collapsed into one row whose count grows. Guests have no actor and are not recorded.
 */
class AuditDenialTest extends TestCase
{
    use RefreshDatabase;

    private const ROUTE = 'admin.audit.index';

    protected function setUp(): void
    {
        parent::setUp();

        (new RbacSeeder())->run();
    }

    public function test_a_refused_request_is_recorded_once_with_route_and_capability(): void
    {
        $plain = UserFactory::new()->create();

        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();

        $rows = $this->denialRows($plain);

        $this->assertCount(1, $rows);
        $context = json_decode((string) $rows->first()->context, true);
        $this->assertSame('route_forbidden', $context['reason']);
        $this->assertSame(self::ROUTE, $context['route']);
        $this->assertSame('core.audit.read', $context['capability']);
        $this->assertSame(1, $context['count']);
        $this->assertSame('route:'.self::ROUTE, $rows->first()->subject_ref);
        $this->assertSame('denied', $rows->first()->outcome);
    }

    public function test_repeated_refusals_within_one_minute_collapse_into_one_row_with_a_count(): void
    {
        $plain = UserFactory::new()->create();

        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($plain)->get('/admin/audit')->assertForbidden();
        }

        $rows = $this->denialRows($plain);

        $this->assertCount(1, $rows);
        $this->assertSame(3, json_decode((string) $rows->first()->context, true)['count']);
    }

    public function test_a_refusal_after_the_one_minute_window_starts_a_new_row(): void
    {
        $plain = UserFactory::new()->create();

        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();
        $this->travel(61)->seconds();
        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();

        $this->assertCount(2, $this->denialRows($plain));
    }

    public function test_an_allowed_request_writes_no_denial_row(): void
    {
        $admin = $this->userWithRole(Role::SUPER_ADMIN);

        $this->actingAs($admin)->get('/admin/audit')->assertOk();

        $this->assertCount(0, $this->denialRows($admin));
    }

    public function test_a_guest_is_redirected_and_no_denial_row_is_written(): void
    {
        $this->get('/admin/audit')->assertRedirect(route('login'));

        $this->assertSame(0, AuditEvent::query()->where('event_key', 'authority.denied')->count());
    }

    public function test_a_failed_denial_write_still_returns_forbidden_without_internal_detail(): void
    {
        $this->app->instance(AuditRecorder::class, new class extends AuditRecorder {
            public function record(?User $actor, string $eventKey, string $subjectRef, string $outcome = 'success', array $context = [], ?string $correlationKey = null): void
            {
                throw new RuntimeException('database unavailable at C:\\newserver\\secret');
            }
        });

        $plain = UserFactory::new()->create();

        $response = $this->actingAs($plain)->get('/admin/audit');

        $response->assertForbidden();
        $this->assertStringNotContainsString('database unavailable', (string) $response->getContent());
        $this->assertStringNotContainsString('C:\\newserver', (string) $response->getContent());
    }

    public function test_the_stored_denial_context_holds_only_allow_listed_names(): void
    {
        $plain = UserFactory::new()->create();

        $this->actingAs($plain)->get('/admin/audit')->assertForbidden();

        $context = json_decode((string) $this->denialRows($plain)->first()->context, true);

        $this->assertEqualsCanonicalizing(['reason', 'route', 'capability', 'count'], array_keys($context));
        $this->assertStringNotContainsString('password', (string) $this->denialRows($plain)->first()->context);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, AuditEvent>
     */
    private function denialRows(User $actor)
    {
        return AuditEvent::query()
            ->where('event_key', 'authority.denied')
            ->where('actor_user_id', $actor->getKey())
            ->get();
    }

    private function userWithRole(string $roleKey): User
    {
        $user = UserFactory::new()->create();

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::query()->where('role_key', $roleKey)->firstOrFail()->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }
}
