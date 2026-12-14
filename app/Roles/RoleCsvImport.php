<?php

namespace App\Roles;

use App\Audit\AuditRecorder;
use App\Authorization\AuthorizationGuard;
use App\Authorization\Authorizer;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Parses and applies a roles CSV file.
 *
 * Format: a header row "role_key,status,permissions", then one role per row. Permissions is a
 * semicolon-separated list of capability keys (e.g. "core.user.read;core.role.define"); it may be empty.
 *
 * Rules, applied in preview and again at import time:
 * - A key that already exists (including trashed roles) is skipped, never updated.
 * - A key listed twice in the file is an error on its second occurrence.
 * - Unknown capability keys are an error; a file can never grant a permission that does not exist.
 * - Protected capability keys are an error; only the protected Super Admin role may hold them (DEC-060).
 * - Imported roles are never protected. Protection is set only by the system, never by a file.
 * - At most MAX_ROWS rows per file.
 *
 * Preview is read-only. Only apply() writes, inside one transaction, and records one audit event.
 */
final class RoleCsvImport
{
    public const MAX_ROWS = 100;

    /** @var list<string> */
    public const HEADER = ['role_key', 'status', 'permissions'];

    /**
     * Earlier capability keys and their replacements (DEC-059, DEC-060). A file that
     * still uses one is refused with the replacement named; nothing is converted silently.
     */
    public const REPLACED_KEYS = [
        'users.view' => 'core.user.read',
        'users.manage' => 'core.user.create, core.user.update, core.user.status.manage, core.user.invite',
        'roles.manage' => 'core.role.define, core.role.assign',
        'audit.view' => 'core.audit.read (protected; cannot be granted by file)',
        'settings.view' => 'core.settings.read',
        'settings.manage' => 'core.settings.write',
    ];

    /** Same key rule as RoleController::store(), so an imported key is always a valid key. */
    private const ROLE_KEY_PATTERN = '/^[a-z][a-z0-9_-]{2,63}$/';

    /**
     * Reads the file contents and reports what each row would do. Writes nothing.
     *
     * @return array{error: ?string, rows: list<array{line: int, role_key: string, status: string, permissions: list<string>, result: string, message: string}>}
     */
    public function parse(string $contents): array
    {
        // Excel and some editors prepend a byte-order mark; strip it so the header still matches.
        $contents = preg_replace('/^\xEF\xBB\xBF/', '', $contents) ?? $contents;

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $contents);
        rewind($stream);

        $header = fgetcsv($stream);

        if ($header === false || $header === [null]) {
            fclose($stream);

            return ['error' => 'The file is empty.', 'rows' => []];
        }

        $header = array_map(fn ($value) => strtolower(trim((string) $value)), $header);

        if ($header !== self::HEADER) {
            fclose($stream);

            return ['error' => 'The first row must be exactly: role_key,status,permissions.', 'rows' => []];
        }

        $lines = [];
        $lineNumber = 1;

        while (($data = fgetcsv($stream)) !== false) {
            $lineNumber++;

            if ($data === [null]) {
                continue; // blank line
            }

            if (count($lines) >= self::MAX_ROWS) {
                fclose($stream);

                return ['error' => 'A file may contain at most '.self::MAX_ROWS.' rows.', 'rows' => []];
            }

            $lines[] = [$lineNumber, array_map(fn ($value) => trim((string) $value), array_pad(array_slice($data, 0, 3), 3, ''))];
        }

        fclose($stream);

        $existingKeys = Role::query()->withTrashed()->pluck('role_key')->flip()->all();
        $knownCapabilities = Permission::query()->pluck('capability_key')->flip()->all();
        $protectedCapabilities = Permission::query()->where('protected_flag', true)->pluck('capability_key')->flip()->all();

        $seenInFile = [];
        $rows = [];

        foreach ($lines as [$line, [$roleKey, $status, $permissionText]]) {
            $status = $status === '' ? Role::STATUS_ACTIVE : strtolower($status);
            $permissions = $permissionText === ''
                ? []
                : array_values(array_filter(array_map('trim', explode(';', $permissionText)), fn ($key) => $key !== ''));

            [$result, $message] = $this->judge($roleKey, $status, $permissions, $existingKeys, $knownCapabilities, $protectedCapabilities, $seenInFile);

            $rows[] = [
                'line' => $line,
                'role_key' => $roleKey,
                'status' => $status,
                'permissions' => $permissions,
                'result' => $result,
                'message' => $message,
            ];
        }

        return ['error' => null, 'rows' => $rows];
    }

    /**
     * Creates the roles that preview marked as "create". Keys that appeared since the preview
     * are skipped, and every permission is looked up again, so a stale preview cannot grant more.
     *
     * @param  list<array{line: int, role_key: string, status: string, permissions: list<string>}>  $pending
     * @return array{created: int, skipped: int}
     */
    public function apply(array $pending, ?User $actor, AuditRecorder $audit, ?Authorizer $authorizer = null): array
    {
        $authorizer ??= app(Authorizer::class);
        $created = 0;
        $skipped = 0;
        $denied = false;

        AuthorizationGuard::transaction(function () use ($pending, $actor, $audit, $authorizer, &$created, &$skipped, &$denied): void {
            // A retry re-runs this closure, so the counters start again from zero for each attempt.
            $created = 0;
            $skipped = 0;
            $denied = false;
            AuthorizationGuard::lockAndBump();

            // Permission escalation (CORE-03), checked under the guard lock: a file cannot grant
            // a permission the importer does not hold. Nothing is written when any row fails.
            foreach ($pending as $row) {
                if ($actor === null || ! $authorizer->holdsAll($actor, $row['permissions'])) {
                    $denied = true;

                    return;
                }
            }

            foreach ($pending as $row) {
                if (Role::query()->withTrashed()->where('role_key', $row['role_key'])->exists()) {
                    $skipped++;

                    continue;
                }

                $role = Role::query()->create([
                    'role_key' => $row['role_key'],
                    'status' => $row['status'],
                    'protected_flag' => false,
                ]);

                $role->permissions()->sync(
                    Permission::query()->whereIn('capability_key', $row['permissions'])->pluck('id')->all(),
                );

                $created++;
            }

            $audit->record($actor, 'role.imported', 'roles', context: [
                'created' => $created,
                'skipped' => $skipped,
            ]);
        });

        if ($denied) {
            $audit->record($actor, 'authority.denied', 'roles', context: [
                'reason' => 'permission_escalation',
            ]);

            throw ValidationException::withMessages([
                'file' => 'The file grants a permission you do not hold. Nothing was imported.',
            ]);
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    /**
     * @param  list<string>  $permissions
     * @param  array<string, int>  $existingKeys
     * @param  array<string, int>  $knownCapabilities
     * @param  array<string, true>  $seenInFile
     * @return array{0: string, 1: string}
     */
    private function judge(string $roleKey, string $status, array $permissions, array $existingKeys, array $knownCapabilities, array $protectedCapabilities, array &$seenInFile): array
    {
        if (preg_match(self::ROLE_KEY_PATTERN, $roleKey) !== 1) {
            return ['error', 'Invalid role key. Use 3–64 lowercase letters, digits, dashes or underscores, starting with a letter.'];
        }

        if (! in_array($status, [Role::STATUS_ACTIVE, Role::STATUS_DISABLED], true)) {
            return ['error', 'Status must be active or disabled.'];
        }

        foreach ($permissions as $capability) {
            if (! isset($knownCapabilities[$capability])) {
                if (isset(self::REPLACED_KEYS[$capability])) {
                    return ['error', 'Permission '.$capability.' has been replaced. Use: '.self::REPLACED_KEYS[$capability].'.'];
                }

                return ['error', 'Unknown permission: '.$capability.'.'];
            }

            if (isset($protectedCapabilities[$capability])) {
                return ['error', 'Protected permission cannot be granted by file: '.$capability.'.'];
            }
        }

        if (isset($seenInFile[$roleKey])) {
            return ['error', 'This key appears more than once in the file.'];
        }

        $seenInFile[$roleKey] = true;

        if (isset($existingKeys[$roleKey])) {
            return ['skip', 'A role with this key already exists; it is not changed.'];
        }

        return ['create', 'Will be created.'];
    }
}
