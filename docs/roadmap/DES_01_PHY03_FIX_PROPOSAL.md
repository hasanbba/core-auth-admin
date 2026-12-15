# DES-01 PHY-03 Fix Proposal (proposal only; no migration written)

Status: PROPOSAL ONLY. Not approved. No migration, schema change or database command has been run for this proposal.

Written for: the project owner, to approve or change each fix before a migration is written. Per the owner's decision (2026-12-15), each fix needs its own migration proposal and explicit approval.

## 1. Context

- Source: docs/database/CORE_PHYSICAL_SCHEMA_PROPOSAL.md, PHY-03 (integrity and types). Review input in docs/DECISION_REGISTER.md, DEC-062.
- Owner decision (2026-12-15): fix PHY-03 items before DES-01 acceptance.
- The proposal states that timestamp fields are UTC DATETIME(6).

## 2. Items and proposed fixes

| # | Item | Current state (from DEC-062 review input) | Proposed fix | Risk and checks |
|---|---|---|---|---|
| 1 | `account_passwords.must_change` has no CHECK | Boolean column, no CHECK; the DEFAULT was removed on 2026-12-14 | Add `CHECK (must_change IN (0, 1))` | MariaDB enforces CHECK from 10.2.1. Check existing rows contain only 0 or 1 before the change. Insert paths already set the value explicitly. |
| 2 | `password_reset_tokens` timestamps lack precision 6 | Timestamps are not DATETIME(6) | Change the timestamp columns to DATETIME(6) | Changes the column type on a table that holds tokens. Verify the table is empty or has only expired rows, and take a test restore point first. |
| 3 | `roles.deleted_at` is a softDeletes column | Laravel softDeletes creates a TIMESTAMP with no precision, not DATETIME(6) | Change to DATETIME(6), or record as a deviation if the owner accepts Laravel's default | Changing the type affects the trash and restore code path. Run the role trash and restore tests on psd_test_db. |

## 3. Options the owner must choose from

For each item (owner decision per item):
- Option A: approve the fix as a migration (recommended for items 1 and 2).
- Option B: record the item as an accepted deviation with the reason.

Recommendation: item 1 and item 2 fix; item 3 decided after checking whether the trash and restore tests pass with DATETIME(6).

## 4. Verification plan (after approval only)

- Write each migration separately, with a reversible down method.
- Run on psd_test_db only. Confirm DB_DATABASE is psd_test_db before any command.
- Read-only checks on psd_db afterwards (information_schema only).
- The owner runs DDL on psd_db, because psd_app has no ALTER privilege. The assistant does not use a migrator credential.

## 5. Not verified in this proposal

- The current actual column types on psd_test_db and psd_db were not read in this step. The table above relies on the DEC-062 review input.
- Whether MariaDB enforces the CHECK in the installed version has not been run.

## 6. Owner decisions (2026-12-15)

1. Fix 1 (must_change CHECK): approved as a fix.
2. Fix 2 (password_reset_tokens DATETIME(6)): approved as a fix.
3. Fix 3 (roles.deleted_at): revised on 2026-12-15 after the conflict was raised. Owner keeps DATETIME(6), as migration 2026_12_14_000009 already applies. Not a deviation; treated as fixed.

Fixes 1 and 2 are applied on psd_test_db first and verified. psd_db needs owner-run DDL, because psd_app has no ALTER privilege.

## 6a. Status found on 2026-12-15 (read-only check)

- Fixes 1 and 2 already exist as migrations before this proposal: 2026_12_14_000008 (named CHECK on must_change; DATETIME(6) on password_reset_tokens) and 2026_12_14_000010 (must_change as TINYINT UNSIGNED with the CHECK kept).
- Fix 3 conflicts with the owner decision. Migration 2026_12_14_000009 already converts roles.deleted_at to DATETIME(6). The owner recorded fix 3 as an accepted deviation (Laravel default kept). The code does not match that decision.
- `php artisan migrate:status` on psd_test_db (read-only) shows migrations 000005 to 000010 as "Ran".
- psd_db status for 000008 to 000010 was not checked in this step. psd_db DDL is owner-run.
- Not verified: the actual column types after the migrations (no information_schema read in this step), and whether the CHECK constraint is enforced in the installed MariaDB version.

## 6b. Read-only verification (2026-12-15)

Method: metadata only, through information_schema and the migrations ledger. No write, no migration, no value printed. Scripts in the session scratchpad, not in the repository.

- psd_test_db and psd_db have identical metadata for the checked columns:
  - account_passwords.must_change: tinyint(3) unsigned, NOT NULL. CHECK ck_account_passwords_must_change: `must_change` in (0,1). Fix 1 present.
  - password_reset_tokens.expires_at and created_at: datetime(6), NOT NULL. Fix 2 present.
  - roles.deleted_at: datetime(6), NULL allowed. Fix 3 present (owner-revised).
  - sessions.id: varchar(255), ascii_bin. sessions.last_activity: bigint. sessions.user_id: bigint unsigned, NULL allowed (guest rows).
- Migration ledger: psd_db has 2026_12_14_000001 to 000010 (batches 8 to 16). psd_test_db has the same ten (batch 1). Owner-run DDL on psd_db is therefore recorded as applied.
- Not verified: runtime CHECK enforcement (no test inserted an invalid value); PHY-04 lock behaviour; PHY-05 and PHY-06 items; collation and charset of every table.

## 6c. PHY-04 lock check (2026-12-15)

Command: `.\scripts\php.ps1 vendor\bin\phpunit --configuration <scratch config>` on psd_test_db (DB_DATABASE checked as psd_test_db first), files Phy03ConstraintAndGuardContentionTest, AuthorizationGuardTest, VCoreRaceTest, Core04ConcurrencyTest.

- Result: 11 tests, 31 assertions, all passed. No skip reported.
- Covered by passing tests:
  - Runtime CHECK: an invalid must_change value is rejected (Phy03ConstraintAndGuardContentionTest).
  - Guard lock contention: a second connection cannot lock the guard row while a transaction holds it.
  - Guard row exists with revision 1; a missing guard row refuses the write; a locked bump commits inside a transaction.
  - Role grant and user status changes advance the guard revision.
  - Race tests for revocation and claim, and last-administrator concurrency (VCoreRaceTest, Core04ConcurrencyTest).
- Retry (added 2026-12-15): tests/Feature/AuthorizationGuardRetryTest.php, 4 tests, 8 assertions, all passed on psd_test_db. A simulated deadlock or lock-wait error is retried and the second attempt's result is returned; a lock-wait timeout is retried; three attempts are made, then the error is rethrown; an ordinary error is not retried. Full suite on psd_test_db: 289 of 289 passed.
- Still not covered: a real MariaDB deadlock or lock-wait between two connections. The retry tests use the error message that Laravel recognises, so they prove the retry logic, not the database's behaviour under a real deadlock. The test does not use RefreshDatabase, because Laravel retries only a top-level transaction.
- Not covered by design: plugin lifecycle writes are not guarded; owner deferred them to PL-01 on 2026-12-14.

## 6d. PHY-05 check (2026-12-15)

Requirement (proposal PHY-05): no session, invitation, reset or MFA tables in DB-01 unless approved. DEC-062 approved sessions and password_reset_tokens (owner, 2026-12-14) and superseded the deferral for those two tables only.

- Table list (read-only, psd_db and psd_test_db): 18 tables on each, identical sets. Identity-support tables matching invitation, MFA, OTP, recovery or two-factor: none.
- Approved tables present: sessions and password_reset_tokens, on both databases.
- Session driver: SESSION_DRIVER=database in the dev environment file (value only, no secret). config/session.php default is database.
- Tests on psd_test_db: LoginTest, PasswordResetTest, PasswordResetTokenForeignKeyTest, SessionForeignKeyTest, DeactivatedSessionTest, PasswordPolicyTest. 43 tests, 170 assertions, all passed, no skip reported.
- Not verified: MFA and invitation designs do not exist, so their absence is verified only by the table list. The PHY-05 requirement that dedicated identity support design precedes CORE-02 enablement is an owner-process item, not checked here.

## 6e. PHY-06 check (2026-12-15)

Requirement (proposal PHY-06): zero changes to deferred additions, late-bound taxonomy, plugin, branch and licensing owner tables, and cross-owner contract. PL-D03 reviews future registry migrations and separate DB-A proposals.

- Migration files create 17 tables (users, account_identifiers, account_passwords, roles, plugins, permissions, role_permissions, resource_scopes, role_assignments, authorization_guard, admin_delegations, setting_definitions, setting_values, audit_events, sessions, plugin_versions, password_reset_tokens). The database table list adds `migrations`, giving 18 on each database.
- Branch, licensing and CRUD tables: none present, none created by any migration. Pass.
- plugin_versions: a plugin owner table not in the approved baseline. DEC-062 (owner, 2026-12-14) approved it as required by implemented plugin code and states that this does not accept PL-01. Recorded as an approved exception, not a pass against PHY-06.
- Plugins columns administrative_intent and display_name: added after the approval; DEC-062 approved them as an exception for implemented plugin code.
- Not verified: PL-D03 review of future registry migrations has not been done (PL-D03 is BLOCKED in the register). The cross-owner contract and late-bound taxonomy were not checked beyond the table list.

Result: PARTIAL. Pass for branch, licensing and CRUD. Plugin tables are an owner-approved exception awaiting PL-D03 and PL-01.

## 7. Open items for the owner (superseded by section 6)

1. Approve or decline fix 1, fix 2, and fix 3 (Option A or B each).
2. Confirm that the password_reset_tokens table has no unexpired rows before fix 2 runs on psd_db.
