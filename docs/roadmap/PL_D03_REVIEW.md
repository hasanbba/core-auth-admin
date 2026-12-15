# PL-D03 Review: DB-A01 to DB-A03 proposals

Status: DISPOSITION RECORDED BY OWNER (2026-12-15): DB-A01, DB-A02 and DB-A03 are deferred. The owner recorded the defer; this review is the evidence for it, not a separate acceptance.

Written for: the project owner, to record accept, defer or reject for DB-A01 to DB-A03 under PL-D03.

## 1. What the register requires

From docs/roadmap/TASK_REGISTER.md (PL-D03):

- Scope: evaluate existing operations, audit and version metadata first for checkpoints, provenance and reconciliation.
- Exclusion: no amendment is approved by inclusion. Each one needs a separate physical scope.
- Positive validation: the owner records accept, defer or reject with evidence, and no unreviewed schema expansion happens.
- Acceptance: owner records the disposition with evidence.

## 2. What the repository contains

- DB-A01, DB-A02 and DB-A03 appear only by name in the register, the database documents and the owner decision sheet.
- The full text of each proposal is not in the repository. docs/roadmap/DATABASE_IMPLEMENTATION_PLAN.md line 5 describes the three only by topic:
  - DB-A01: lifecycle checkpoint.
  - DB-A02: provenance and snapshots.
  - DB-A03: reconciliation.
- docs/roadmap/OWNER_DECISION_SHEET.md, section D4, records each proposal as "Defer (owner, 2026-12-12)". The recommendation there says to defer any proposal that adds a table or column until existing audit and version metadata are shown to be insufficient.
- No written evaluation of existing metadata against the three topics exists in the repository. This review supplies that evaluation below.

## 3. Evaluation of existing metadata (first, as PL-D03 requires)

Source: docs/database/CORE_PHYSICAL_SCHEMA_PROPOSAL.md (proposed physical schema, 18 baseline tables for the accepted DES-01 record; the other tables are proposed and gated).

| Topic | Existing proposed structure | Gate or status | Assessment |
|---|---|---|---|
| Checkpoints (DB-A01) | `maintenance_operations`: conditional update, backup and restore evidence including recovery outcome | OPS-02, conditional after OPS-01; excluded until authorized | Covers part of the checkpoint need for updates and restores. Lifecycle checkpoints for plugin state changes are not covered by it. |
| Checkpoints (DB-A01) | `plugin_migration_history`: independently recorded plugin migration attempts with provenance | PL-04; excluded until authorized | Covers migration checkpoints for plugins once PL-04 is authorized. |
| Provenance and snapshots (DB-A02) | `plugin_versions`: registered package versions and provenance | PL-01; excluded until authorized | Covers package provenance. Snapshot of the registry state is not covered. |
| Provenance (DB-A02) | `audit_events`: restricted append-oriented evidence of attributable outcomes | DB-01 step 15; part of the accepted baseline direction | Covers attributable evidence. It is not a snapshot store. |
| Reconciliation (DB-A03) | No dedicated structure. `audit_events` and `migration_ledger` (framework) record outcomes but do not compare states | — | Reconciliation between registry, migration state and package state is not covered. This is the gap a DB-A03 proposal would address. |

Conclusion of the evaluation: the existing proposed tables cover most of the provenance need and part of the checkpoint need. They do not cover registry snapshots or reconciliation. The reconciliation gap is real, but it cannot be judged in full without the proposal text, which is not in the repository.

## 4. Gaps and risks

1. The proposal texts are missing. The owner cannot compare the proposals against the evaluation above. Either the texts must be supplied, or the owner records defer for the topics only.
2. The existing gated tables are not yet authorized. Relying on them for checkpoints and provenance depends on PL-01, PL-04 and OPS-02 being authorized first. Deferring DB-A01 to DB-A03 therefore makes those tasks the next place where the gap appears.
3. The reconciliation gap has no owner. Nothing in the register assigns DB-A03's reconciliation to a task.

## 5. Options for the owner

1. Record defer for DB-A01, DB-A02 and DB-A03 as the PL-D03 disposition. Reason: existing proposed tables cover most of the need, and PL-D03 requires that to be checked first. (Recommended.)
2. Supply the full text of each proposal and ask for a separate review of each. Reason: the gap analysis in section 3 cannot be completed without it.
3. Reject one or more proposals. Reason: a proposal that duplicates an existing table should be rejected rather than deferred.

## 6. Next step

If the owner chooses option 1, record the defer in docs/roadmap/OWNER_DECISION_SHEET.md and in the PL-D03 section of the register, with a link to this review. PL-D03 then waits for the owner's acceptance. If option 2 is chosen, the proposal texts must be added to the repository first.
