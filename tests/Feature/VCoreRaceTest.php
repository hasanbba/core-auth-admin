<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\ResourceScope;
use App\Models\Role;
use App\Models\RoleAssignment;
use App\Models\User;
use Database\Factories\UserFactory;
use Database\Seeders\RbacSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

/**
 * V-CORE race proofs on two real MariaDB connections (approved scope: docs/roadmap/V_CORE_SCOPE.md).
 *
 * Like Core04ConcurrencyTest, this class does not use RefreshDatabase: the second connection must
 * see committed rows. Every row is created by the test and removed in tearDown. The class refuses
 * to run on any database other than psd_test_db, and it skips on any non-MariaDB driver.
 */
class VCoreRaceTest extends TestCase
{
    private const TEST_DATABASE = 'psd_test_db';

    private const SECOND_CONNECTION = 'psd_vcore_second';

    private ?string $primary = null;

    /** @var list<int> */
    private array $createdUserIds = [];

    private ?int $createdRoleId = null;

    /** @var list<string> */
    private array $createdIdentifierValues = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->primary = (string) config('database.default');
        $driver = config("database.connections.{$this->primary}.driver");

        if (! in_array($driver, ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('The V-CORE race proofs need a MariaDB or MySQL connection.');
        }

        if (config("database.connections.{$this->primary}.database") !== self::TEST_DATABASE) {
            throw new RuntimeException('Refused: the V-CORE race tests run only on the psd_test_db database.');
        }

        config(['database.connections.'.self::SECOND_CONNECTION => config("database.connections.{$this->primary}")]);

        (new RbacSeeder())->run();
    }

    protected function tearDown(): void
    {
        try {
            if ($this->primary !== null) {
                DB::setDefaultConnection($this->primary);

                if (DB::connection($this->primary)->transactionLevel() > 0) {
                    DB::connection($this->primary)->rollBack();
                }

                $this->removeCreatedRows();
            }
        } finally {
            DB::setDefaultConnection((string) $this->primary);
            DB::purge(self::SECOND_CONNECTION);
            parent::tearDown();
        }
    }

    /**
     * Revocation race: an uncommitted revocation must not affect the other session, and the first
     * decision after its commit must be denied.
     */
    public function test_revocation_is_invisible_before_commit_and_enforced_on_the_next_decision_after_commit(): void
    {
        $this->withoutExceptionHandling();

        $viewerRole = $this->makeRole(['core.user.read']);
        $viewer = $this->makeUserWithRole($viewerRole);
        $admin = $this->makeUserWithRole(Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail());

        // Connection one: the revocation runs inside an open transaction and holds the guard lock.
        DB::setDefaultConnection($this->primary);
        DB::connection($this->primary)->beginTransaction();

        try {
            $this->actingAs($admin)
                ->delete("/admin/users/{$viewer->id}/roles/{$viewerRole->id}")
                ->assertSessionHasNoErrors();

            $this->assertSame(1, DB::connection($this->primary)->transactionLevel(), 'The revocation must still be uncommitted.');

            // Connection two: it reads only committed data, so the viewer keeps access until the commit.
            DB::setDefaultConnection(self::SECOND_CONNECTION);
            $this->actingAs($viewer)->get('/admin/users')->assertOk();

            // Commit, then the next decision on connection two must be denied.
            DB::setDefaultConnection($this->primary);
            DB::connection($this->primary)->commit();

            // A denial is a 403 response only when exception handling is restored.
            $this->withExceptionHandling();
            DB::setDefaultConnection(self::SECOND_CONNECTION);
            $this->actingAs($viewer)->get('/admin/users')->assertForbidden();
        } finally {
            DB::setDefaultConnection($this->primary);

            if (DB::connection($this->primary)->transactionLevel() > 0) {
                DB::connection($this->primary)->rollBack();
            }
        }

        $this->assertSame(
            RoleAssignment::STATUS_REVOKED,
            RoleAssignment::query()
                ->where('user_id', $viewer->id)
                ->where('role_id', $viewerRole->id)
                ->value('status'),
        );
    }

    /**
     * Claim race: two simultaneous claims of one username. The unique key uq_ai_claim must let
     * exactly one committed row through; the competing insert must block, then fail.
     */
    public function test_two_simultaneous_claims_of_one_username_leave_exactly_one_row(): void
    {
        $first = UserFactory::new()->create();
        $second = UserFactory::new()->create();
        $this->createdUserIds[] = $first->id;
        $this->createdUserIds[] = $second->id;

        $value = 'vcore_claim_'.Str::lower(Str::random(10));
        $this->createdIdentifierValues[] = $value;

        DB::setDefaultConnection($this->primary);
        DB::connection($this->primary)->beginTransaction();

        try {
            $this->insertUsernameClaim($this->primary, $first->id, $value);

            DB::connection(self::SECOND_CONNECTION)->statement('SET SESSION innodb_lock_wait_timeout = 1');

            $blocked = false;

            try {
                $this->insertUsernameClaim(self::SECOND_CONNECTION, $second->id, $value);
            } catch (QueryException $exception) {
                $blocked = in_array((int) ($exception->errorInfo[1] ?? 0), [1205], true);
            }

            $this->assertTrue($blocked, 'The competing claim must wait on the uncommitted unique key.');

            DB::connection($this->primary)->commit();

            $duplicate = false;

            try {
                $this->insertUsernameClaim(self::SECOND_CONNECTION, $second->id, $value);
            } catch (QueryException $exception) {
                $duplicate = in_array((int) ($exception->errorInfo[1] ?? 0), [1062], true);
            }

            $this->assertTrue($duplicate, 'After the first claim commits, the second claim must fail as a duplicate.');
        } finally {
            DB::setDefaultConnection($this->primary);

            if (DB::connection($this->primary)->transactionLevel() > 0) {
                DB::connection($this->primary)->rollBack();
            }
        }

        $this->assertSame(
            1,
            DB::table('account_identifiers')->where('kind', 'username')->where('reserved_value', $value)->count(),
            'Exactly one username claim must be stored.',
        );
    }

    private function insertUsernameClaim(string $connection, int $userId, string $value): void
    {
        DB::connection($connection)->table('account_identifiers')->insert([
            'user_id' => $userId,
            'kind' => 'username',
            'display_value' => $value,
            'canonical_value' => $value,
            'reserved_value' => $value,
            'status' => 'active',
            'released_at' => null,
        ]);
    }

    private function makeRole(array $capabilityKeys): Role
    {
        $role = Role::query()->create([
            'role_key' => 'vcore_viewer_'.Str::lower(Str::random(8)),
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $this->createdRoleId = $role->id;

        $role->permissions()->attach(
            Permission::query()->whereIn('capability_key', $capabilityKeys)->pluck('id')->all(),
        );

        return $role;
    }

    private function makeUserWithRole(Role $role): User
    {
        $user = UserFactory::new()->create();
        $this->createdUserIds[] = $user->id;

        RoleAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'scope_id' => ResourceScope::query()->firstOrFail()->id,
            'status' => RoleAssignment::STATUS_ACTIVE,
            'changed_at' => now(),
        ]);

        return $user;
    }

    /**
     * Deletes only the rows this class created, in foreign-key order, and verifies that none remain.
     */
    private function removeCreatedRows(): void
    {
        if ($this->createdUserIds === [] && $this->createdRoleId === null && $this->createdIdentifierValues === []) {
            return;
        }

        $userIds = $this->createdUserIds;

        DB::transaction(function () use ($userIds): void {
            if ($userIds !== []) {
                DB::table('sessions')->whereIn('user_id', $userIds)->delete();
                DB::table('password_reset_tokens')->whereIn('user_id', $userIds)->delete();
                DB::table('account_passwords')->whereIn('user_id', $userIds)->delete();
                DB::table('account_identifiers')->whereIn('user_id', $userIds)->delete();
                DB::table('role_assignments')->whereIn('user_id', $userIds)->delete();
                DB::table('audit_events')->whereIn('actor_user_id', $userIds)->delete();
                DB::table('users')->whereIn('id', $userIds)->delete();
            }

            if ($this->createdRoleId !== null) {
                DB::table('role_permissions')->where('role_id', $this->createdRoleId)->delete();
                DB::table('roles')->where('id', $this->createdRoleId)->delete();
            }
        });

        if ($userIds !== [] && DB::table('users')->whereIn('id', $userIds)->count() !== 0) {
            throw new RuntimeException('Cleanup failed: test users remain in psd_test_db.');
        }

        $this->createdUserIds = [];
        $this->createdRoleId = null;
        $this->createdIdentifierValues = [];
    }
}
