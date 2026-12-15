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

## 6. Open items for the owner

1. Approve or decline fix 1, fix 2, and fix 3 (Option A or B each).
2. Confirm that the password_reset_tokens table has no unexpired rows before fix 2 runs on psd_db.
