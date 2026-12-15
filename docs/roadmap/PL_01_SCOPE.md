# PL-01 Scope Proposal: dynamic registry and compatibility graph

Status: PROPOSED, NOT APPROVED. This proposal does not authorize implementation. Owner approval of this scope is required first, and the task stays BLOCKED in docs/roadmap/TASK_REGISTER.md until its hard predecessors are accepted.

Written for: the project owner, to decide whether and how PL-01 starts. Acceptance remains owner-only.

## 1. Task identity and current position

- Task: PL-01, Implement dynamic registry and compatibility graph (Phase F, Registry; Core and Plugin MVP).
- Register status: BLOCKED.
- Hard dependencies from the register:
  - PL-D01: ACCEPTED (owner, 2026-12-15). Its manifest and PC-01 to PC-28 contracts are the input rules for this task.
  - PL-D03: BLOCKED. Review of DB-A01 to DB-A03 proposals. The registry needs database structures, so this is the main blocker.
  - V-CORE: ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (owner, 2026-12-15).
- Gate consumers named in the register: G-11, G-13.

## 2. Scope (what this proposal would specify)

Taken from the register entry and the PL-D01 contracts:

1. Owner-qualified plugin IDs: each registry entry is keyed by a stable, owner-qualified plugin ID (PC-02 registry discovery; PLUGIN_STRUCTURE_AND_MANIFEST.md, identity rules).
2. Validated generations: version, dependency and status values form a registry generation. A generation is created only from validated manifests (PC-01 result), never from a raw file scan.
3. Dependency and compatibility graph (PC-03 dependency resolver):
   - Required dependencies block the affected plugin work when unavailable.
   - Optional dependencies narrow only the applicable contribution when absent.
   - Cycles and conflicts reject the affected plugins and do not change unrelated state.
4. Retained references: a removed or disabled plugin keeps its references for audit and data retention, as the PL-D01 retention rules require.

## 3. Exclusions

- No static business plugin list. Plugins come only from validated registry data.
- No execution from file scans, and no package extraction or installation (PL-02 owns intake and staging).
- No lifecycle state transitions such as activate, deactivate, install or uninstall (PL-03 to PL-05 own those).
- No database table, column or migration until PL-D03 is accepted and a separate physical scope is approved. Migrations are written only as Laravel migrations and run only on approved targets.
- No dynamic frontend loading. DEC-014 POC stays blocked.
- No patches to Core files for plugin-specific behaviour.
- No change to protected security documents or to the accepted DES-01 record.
- No acceptance of PL-01 by the assistant. Acceptance is recorded only from the owner's words.

## 4. Proposed deliverables

1. A registry service design that reads only validated manifest results and writes generations in one transaction.
2. A dependency and compatibility graph resolver with explicit required, optional, cycle and conflict outcomes.
3. Feature tests on psd_test_db only, covering the positive and negative cases in section 5.
4. A review package: exact target, result, skipped checks, open decisions and redacted evidence.

## 5. Proposed acceptance criteria

1. Unavailable required dependencies block the affected work and nothing else.
2. An absent optional dependency narrows only the applicable contribution.
3. A graph cycle or a conflict rejects the affected plugins and leaves unrelated state unchanged.
4. Registry generations are created only from validated manifest results, never from raw file scans.
5. Each test runs against psd_test_db. The application database psd_db is not changed.
6. Owner accepts the review package explicitly. Until then PL-01 stays BLOCKED in the register.

## 6. Verification plan

- PHPUnit on psd_test_db with the project PHP wrapper (`.\scripts\php.ps1`), with the test configuration checked for DB_DATABASE before any run.
- Negative tests for each rejected condition in section 5.
- Before/after comparison of registry state for the conflict and cycle cases.
- No runtime test is claimed until it has been run and its result recorded.

## 7. Open questions for the owner

1. Start: should PL-01 wait for PL-D03 acceptance, which needs an owner decision on DB-A01 to DB-A03 first? Owner answer (2026-12-15): yes, PL-01 waits for PL-D03.
2. Schema: should the registry tables be drafted as a separate physical scope after PL-D03, with migrations written only then? (Recommended: yes.) Recommendation adopted for drafting (not an owner decision): yes.
3. Trust: is PL-02 (package trust, PL-D02) needed before PL-01, or is validated-manifest input from PL-D01 enough for PL-01? (Recommended: PL-D01 input is enough for the graph; PL-D02 stays with PL-02.) Recommendation adopted for drafting (not an owner decision): PL-D01 input is enough; PL-D02 stays with PL-02.
4. Scope of this proposal: include PC-02 discovery in PL-01, or limit PL-01 to PC-03 graph and generations? (Recommended: include PC-02 as the registry reader only, with no file scan.) Owner answer (2026-12-15): PC-02 as the registry reader only, with no file scan. Q2 and Q3 have no owner answer yet.

## 8. Recommended first step after approval

Decide PL-D03 first. Then approve a separate physical scope for the registry tables, and only after that approve PL-01 implementation with an exact target and test database.
