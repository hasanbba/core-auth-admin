<?php

namespace Tests\Feature;

use App\Authorization\AuthorizationGuard;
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
 * CORE-04 concurrency proof: two competing removals of the last two active Super Admins.
 *
 * This class deliberately does not use RefreshDatabase. The two connections must see committed
 * data, so the test commits its own rows and removes them in tearDown. It refuses to run on any
 * database other than psd_test_db, and it refuses when the test database already holds an active
 * Super Admin, because such a row would hide a continuity violation.
 *
 * Two connections are needed for the proof. The first holds the authorization guard lock; the
 * second must block on it. Only after the first commits may the second request succeed or refuse.
 */
class Core04ConcurrencyTest extends TestCase
{
    private const TEST_DATABASE = 'psd_test_db';

    private const SECOND_CONNECTION = 'psd_concurrency_second';

    private ?string $primary = null;

    /** @var list<int> */
    private array $createdUserIds = [];

    private ?int $createdRoleId = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->primary = (string) config('database.default');
        $driver = config("database.connections.{$this->primary}.driver");

        if (! in_array($driver, ['mariadb', 'mysql'], true)) {
            $this->markTestSkipped('The concurrency proof needs a MariaDB or MySQL connection.');
        }

        if (config("database.connections.{$this->primary}.database") !== self::TEST_DATABASE) {
            throw new RuntimeException('Refused: the concurrency test runs only on the psd_test_db database.');
        }

        config(['database.connections.'.self::SECOND_CONNECTION => config("database.connections.{$this->primary}")]);

        // The catalogue must be committed for both connections. The seeder is idempotent.
        (new RbacSeeder())->run();

        if ($this->activeSuperAdminCount() > 0) {
            throw new RuntimeException('Refused: psd_test_db already holds an active Super Admin; the concurrency test would be unreliable.');
        }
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
            DB::purge(self::SECOND_CONNECTION);
            parent::tearDown();
        }
    }

    public function test_concurrent_removals_of_the_last_two_super_admins_leave_one(): void
    {
        $this->withoutExceptionHandling();

        $first = $this->makeSuperAdmin();
        $second = $this->makeSuperAdmin();
        $actor = $this->makeUserManager();

        // Connection one: the first removal takes the guard lock and deactivates the first Super Admin.
        DB::setDefaultConnection($this->primary);
        DB::connection($this->primary)->beginTransaction();

        try {
            AuthorizationGuard::lockAndBump();
            User::query()->whereKey($first->id)->update(['status' => User::STATUS_DEACTIVATED]);

            // Preconditions: connection one holds an open transaction; connection two is a separate session.
            $this->assertSame(1, DB::connection($this->primary)->transactionLevel(), 'Connection one must hold the open transaction.');

            // Connection two: the competing request must wait on the guard lock and fail on timeout.
            DB::setDefaultConnection(self::SECOND_CONNECTION);
            DB::connection(self::SECOND_CONNECTION)->statement('SET SESSION innodb_lock_wait_timeout = 1');

            $blocked = false;

            try {
                $this->actingAs($actor)->post('/admin/users/bulk-status', [
                    'ids' => [$second->id],
                    'action' => 'deactivate',
                ]);
            } catch (QueryException $exception) {
                $blocked = in_array((int) ($exception->errorInfo[1] ?? 0), [1205, 1213], true);
            }

            $this->assertTrue($blocked, 'The competing removal must block on the authorization guard lock.');
            $this->assertSame(User::STATUS_ACTIVE, User::query()->whereKey($second->id)->value('status'));

            // Commit the first removal, then retry the competing removal on connection two.
            DB::setDefaultConnection($this->primary);
            DB::connection($this->primary)->commit();

            // A refusal is a validation response only when exception handling is restored.
            $this->withExceptionHandling();
            DB::setDefaultConnection(self::SECOND_CONNECTION);
            $this->actingAs($actor)
                ->post('/admin/users/bulk-status', ['ids' => [$second->id], 'action' => 'deactivate'])
                ->assertSessionHasErrors(['ids' => 'At least one active Super Admin must remain.']);
        } finally {
            DB::setDefaultConnection($this->primary);

            if (DB::connection($this->primary)->transactionLevel() > 0) {
                DB::connection($this->primary)->rollBack();
            }
        }

        DB::setDefaultConnection($this->primary);

        $this->assertSame(User::STATUS_DEACTIVATED, User::query()->whereKey($first->id)->value('status'));
        $this->assertSame(User::STATUS_ACTIVE, User::query()->whereKey($second->id)->value('status'));
        $this->assertSame(1, $this->activeSuperAdminCount(), 'Exactly one active Super Admin must remain.');
    }

    /**
     * Counts active Super Admin assignments for active users on the primary connection.
     */
    private function activeSuperAdminCount(): int
    {
        DB::setDefaultConnection($this->primary);

        return RoleAssignment::query()
            ->join('roles', 'roles.id', '=', 'role_assignments.role_id')
            ->join('users', 'users.id', '=', 'role_assignments.user_id')
            ->where('roles.role_key', Role::SUPER_ADMIN)
            ->where('role_assignments.status', RoleAssignment::STATUS_ACTIVE)
            ->where('users.status', User::STATUS_ACTIVE)
            ->count();
    }

    private function makeSuperAdmin(): User
    {
        return $this->makeUserWithRole(Role::query()->where('role_key', Role::SUPER_ADMIN)->firstOrFail());
    }

    /**
     * An actor who may bulk-change account status but does not hold any Super Admin permission.
     */
    private function makeUserManager(): User
    {
        $role = Role::query()->create([
            'role_key' => 'core04_actor_'.Str::lower(Str::random(8)),
            'status' => Role::STATUS_ACTIVE,
            'protected_flag' => 0,
        ]);
        $this->createdRoleId = $role->id;

        $role->permissions()->attach(
            Permission::query()->whereIn('capability_key', ['core.user.read', 'core.user.status.manage'])->pluck('id')->all(),
        );

        return $this->makeUserWithRole($role);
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
     * Deletes only the rows this test created, in foreign-key order, and verifies that none remain.
     */
    private function removeCreatedRows(): void
    {
        if ($this->createdUserIds === [] && $this->createdRoleId === null) {
            return;
        }

        $userIds = $this->createdUserIds;

        DB::transaction(function () use ($userIds): void {
            DB::table('sessions')->whereIn('user_id', $userIds)->delete();
            DB::table('password_reset_tokens')->whereIn('user_id', $userIds)->delete();
            DB::table('account_passwords')->whereIn('user_id', $userIds)->delete();
            DB::table('account_identifiers')->whereIn('user_id', $userIds)->delete();
            DB::table('role_assignments')->whereIn('user_id', $userIds)->delete();
            DB::table('audit_events')->whereIn('actor_user_id', $userIds)->delete();
            DB::table('users')->whereIn('id', $userIds)->delete();

            if ($this->createdRoleId !== null) {
                DB::table('role_permissions')->where('role_id', $this->createdRoleId)->delete();
                DB::table('roles')->where('id', $this->createdRoleId)->delete();
            }
        });

        $remaining = DB::table('users')->whereIn('id', $userIds)->count();

        if ($remaining !== 0) {
            throw new RuntimeException('Cleanup failed: test users remain in psd_test_db.');
        }

        $this->createdUserIds = [];
        $this->createdRoleId = null;
    }
}
