# DES-01 Scope Proposal: approve Core physical database design

Status: ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15). Conditions and evidence are recorded in docs/roadmap/TASK_REGISTER.md (DES-01 row and section) and docs/database/DES_01_ACCEPTED_SCHEMA_RECORD.md. Originally a scope proposal; it did not change any migration, schema, database or code.

Written for: the project owner, to approve, change or reject this scope before any DES-01 work starts.

## 1. Task identity and current position

- Task: DES-01, "Approve Core physical database design" (docs/roadmap/TASK_REGISTER.md, DES-01 section).
- Hard dependency: PSD-012 (ACCEPTED, DEC-050, 2026-12-14). Predecessor acceptance no longer blocks DES-01.
- Gate consumer: G-07. G-07 is not recorded as satisfied.
- Current register status: BLOCKED, with the note that the status word is unchanged and DES-01 awaits the owner acceptance decision.
- The schema is not a blank design. DEC-062 (2026-12-14) records a review of implemented migrations against docs/database/CORE_PHYSICAL_SCHEMA_PROPOSAL.md (PHY-01 to PHY-06). Owner decisions in DEC-062 approved several deviations and applied three migrations to psd_db.
- DEC-057 requires that no migration beyond accepted scope proceeds until DES-01 is formally accepted. Several migrations ran between 11 and 14 December, after DEC-057. DEC-062 records this as a condition conflict.

So DES-01 is an owner acceptance of an implemented schema with open items, not a new design task.

## 2. Open items this scope must resolve

From DEC-062 and its independent review input (2026-12-14):

| Item | Status recorded in DEC-062 | What this scope must settle |
|---|---|---|
| PHY-01 baseline | RESOLVED by owner decision (2026-12-15): 18 tables and 92 columns. The original finding follows. FAIL: migrations derive 18 tables and 92 columns. The approved baseline is 15 tables and 71 columns (restated to 18 tables and 92 by DEC-062, but the review says the restatement is not recorded). | Owner decides: restate the baseline to 18 tables and 92 columns, or change the schema. Must be one or the other, recorded once. |
| PHY-02 ledger | PASS. Proposal cites Laravel 13.45.0; composer.lock pins 13.46.0. | Owner decides whether the citation is corrected or the pin is accepted. |
| PHY-03 integrity | PARTIAL: must_change had no CHECK (later removed default); sessions had no explicit charset (later utf8mb4_bin); password_reset_tokens timestamps lack precision 6; roles.deleted_at is a softDeletes column. | Verify each item on MariaDB. Decide whether the remaining items are accepted, fixed, or recorded as deviations. |
| PHY-04 guard | PARTIAL: guard row 1 now exists (2026_12_14_000004, verified read-only on psd_db). Guard lock used by role, user, password and CSV paths. Plugin lifecycle writes are not locked; deferred to PL-01 by owner decision 2026-12-14. | Verify lock behaviour and deadlock retry with evidence. Confirm the PL-01 deferral is recorded as an accepted limit. |
| PHY-05 sessions and reset tokens | FAIL on the deferral; DEC-062 superseded the deferral for sessions and password_reset_tokens only. | Owner confirms the superseding approvals stand. |
| PHY-06 scope | PARTIAL: no branch, licensing or CRUD tables; plugin_versions belongs to PL-01, which is not accepted. | Owner confirms that plugin_versions remains approved as required by implemented code and does not accept PL-01. |
| Not covered by DEC-062 | CAP-01 data migration 2026_12_14_000003; defaults removed; sessions.user_id foreign key added. | Confirm each is in the accepted boundary, or record it as a deviation. |
| Unverified from files | CHECK enforcement on MariaDB; actual collations; FK orphan rejection; live SESSION_DRIVER and DB_COLLATION; portability. | Verify on psd_test_db only. Never run destructive or DDL work on psd_db without separate approval. |

## 3. Exclusions

- No new migration, schema change, seed change or code change in this scope unless the owner explicitly approves that specific change.
- No DDL on psd_db. psd_app has no ALTER privilege, and the assistant never uses a migrator credential. Any owner-run DDL is recorded as owner action.
- No PL-01 acceptance. No plugin lifecycle lock implementation.
- No production or server change. Server work stays at upload time.
- No acceptance by the assistant. Acceptance is recorded only from the owner's words.

## 4. Proposed deliverables

1. A schema acceptance record in docs/roadmap/ that lists every table and column in the accepted boundary, with the 18-table and 92-column baseline as decided by the owner.
2. A deviation register: each deviation from the proposal, its owner decision, and its verification evidence.
3. Verification evidence on psd_test_db: CHECK and FK enforcement, index and collation checks, guard lock and retry checks. The command, the target database name and the exact result are recorded. No secrets printed.
4. A read-only check on psd_db (SELECT, SHOW, information_schema only) confirming the applied migrations and the guard row, with no values printed beyond identifiers and counts.
5. An owner review package listing what is accepted, what is deferred (PL-01, plugin lifecycle locks), and what remains open.

## 5. Acceptance criteria (proposed)

1. The baseline (table and column count) is decided once by the owner and used consistently across DEC-062, the proposal and the handoff.
2. Each PHY item has a recorded disposition: PASS, accepted deviation, or fixed. No PARTIAL or FAIL item remains without a decision.
3. Verification on psd_test_db confirms the integrity items that can only be checked at runtime.
4. The DEC-057 condition conflict is recorded as resolved by owner decision, with the migrations listed.
5. The owner explicitly accepts DES-01. Until then the task register keeps DES-01 open.

## 6. Verification plan

- Run tests and runtime checks only against psd_test_db. Confirm DB_DATABASE equals psd_test_db before any test command, using the project's approved environment loading method.
- Read-only checks on psd_db only, using the approved read-only queries.
- Record every command, target and result. Skipped checks are listed as skipped.

## 7. Open questions for the owner

1. Baseline: restate to 18 tables and 92 columns (matching the implemented migrations), or change the schema back to 15 and 71?
2. Laravel citation (PHY-02): correct the proposal citation to 13.46.0, or keep 13.45.0 as the proposal states?
3. PHY-03 items: accept the remaining items as deviations, or fix them before acceptance? (must_change CHECK, password_reset_tokens precision, roles.deleted_at type)
4. Independent reviewer: the DEC-062 review was an agent, and the assistant's earlier review is not independent. Who will do the independent review of the final acceptance record?
5. DEC-057 conflict: accept the migrations that ran after DEC-057 as a recorded exception, or require a separate decision for each?

## 8. Owner decisions (2026-12-15)

1. Baseline: 18 tables and 92 columns, matching the implemented migrations. The proposal is restated to this baseline.
2. PHY-02: the proposal citation is changed to Laravel 13.46.0, the version pinned in composer.lock.
3. PHY-03: fix the integrity items before acceptance (must_change CHECK, password_reset_tokens timestamp precision, roles.deleted_at type). Each fix needs its own migration proposal and owner approval before any migration is written.
4. Independent reviewer: an independent AI reviewer agent, per the owner's standing preference (see memory: reviewer-agent-standing-preference).
5. DEC-057 conflict: the migrations that ran between 11 and 14 December, before DES-01 acceptance, are recorded as a listed exception, not a rollback. Each is listed by filename in the acceptance record.

## 9. Recommended first step after approval

Start with the baseline decision (open question 1). It determines the wording of every other item, and the register and proposal currently disagree on it.
