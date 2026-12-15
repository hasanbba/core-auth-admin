# PL-03 Scope Proposal: installation, activation and contribution withdrawal

Status: PROPOSED, NOT APPROVED. This proposal does not authorize implementation. Owner approval of this scope is required first, and the task stays BLOCKED in docs/roadmap/TASK_REGISTER.md until its hard predecessors are accepted.

Written for: the project owner, to decide whether and how PL-03 starts. Acceptance remains owner-only.

## 1. Task identity and current position

- Task: PL-03, Implement installation, activation and contribution withdrawal (Phase F, Lifecycle baseline; Core and Plugin MVP).
- Register status: BLOCKED.
- Hard dependency from the register: PL-02 (BLOCKED).
- Chain behind PL-02 (all BLOCKED): PL-01 (dynamic registry), PL-D02 (package trust and revocation policy). PL-01 depends on PL-D03, which is also BLOCKED (see docs/roadmap/PL_D03_REVIEW.md).
- Accepted and relevant: PRE-02 (interim control), PL-D01 (contract specification, accepted 2026-12-15).
- Review findings assigned to this task: F-01 (corrected technical and commercial eligibility, retained) and F-02 (corrected lifecycle diagram semantics, retained), from docs/roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md.
- Requirements: FR-PLUGIN-004; BR-005. Contract: PC-04 (lifecycle authority).

## 2. Scope (what this proposal would specify)

1. Installation as inactive: a validated, staged package becomes an installed plugin in the inactive state (lifecycle transition LT-02 in ARCHITECTURE_AND_DECISION_TRACEABILITY.md).
2. Technical activation: an installed plugin becomes active (LT-03). Activation is coordinated through PC-04 and checks the PL-01 dependency graph.
3. Deactivation: an active plugin returns to installed inactive (LT-04). Deactivation denies the next stale route or job and retains the plugin's data.
4. Separate eligibility dimensions (F-01): technical state (installed, active, inactive) and ordinary eligibility (whether licensed operations may run) are recorded separately. Neither changes the other.
5. Lifecycle semantics (F-02): the state diagram is restated as the corrected semantics, and each transition has its own audit record.
6. Migration coordination at install: see open question 2. The default proposal is that PL-03 does not run plugin migrations.

## 3. Exclusions

- No plugin update, rollback or recovery. Those belong to PL-04.
- No uninstall, reinstall or purge. Those belong to PL-05. Ordinary deactivation retains data.
- No required future licence mechanism for technical activation. Ordinary licensed operations stay blocked until the licence verification task (LIC-V) is implemented.
- No contribution integration beyond withdrawal. Route, menu, setting and other contribution wiring belongs to PL-06.
- No dynamic frontend loading. DEC-014 stays blocked.
- No package execution, extraction or trust decision. Those belong to PL-02 and PL-D02.
- No database table, column or migration until PL-D03 and a separate physical scope are approved.
- No acceptance of PL-03 by the assistant. Acceptance is recorded only from the owner's words.

## 4. Proposed deliverables

1. A lifecycle service that applies the transitions LT-02, LT-03 and LT-04 through PC-04, each in one transaction with an audit record.
2. Separate technical and ordinary eligibility records, with tests that show neither changes the other.
3. Deactivation behaviour that denies the next stale route or job and keeps data.
4. Feature tests on psd_test_db only, covering the criteria in section 5.
5. A review package: exact target, result, skipped checks, open decisions and redacted evidence.

## 5. Proposed acceptance criteria

From the register entry, with the owner's review findings added:

1. Technical and ordinary states are separate (F-01).
2. Deactivation denies the next stale route or job and retains the plugin's data.
3. Each transition is audited, and the lifecycle semantics match the corrected diagram (F-02).
4. Installing a plugin does not activate it.
5. Each test runs against psd_test_db. The application database psd_db is not changed.
6. Owner accepts the review package explicitly. Until then PL-03 stays BLOCKED in the register.

## 6. Verification plan

- PHPUnit on psd_test_db with the project PHP wrapper (`.\scripts\php.ps1`), with the test configuration checked for DB_DATABASE before any run.
- Negative tests for: activation of a missing required dependency, deactivation with a stale route or job, and a transition from an invalid state.
- Before and after comparison of plugin state and retained data for each transition.
- No runtime test is claimed until it has been run and its result recorded.

## 7. Open questions for the owner

1. Ordinary eligibility without a licence mechanism: while LIC-V is not implemented, should ordinary operations of an active plugin be allowed, or blocked by default? (Recommended: blocked by default, because the register says ordinary licensed operations stay blocked until LIC-V.) Owner answer (2026-12-15): blocked by default.
2. Migrations at install: should PL-03 run plugin migrations at all? Owner answer (2026-12-15): no. PL-03 installs and activates without running migrations, and a plugin that needs a migration is not activated until PL-04 exists.
3. Stale route and job denial: which mechanism denies the next stale request or job after deactivation? (Recommended: a validated state check at dispatch, not a cache flush, so the rule is testable.) Recommendation adopted for drafting (not an owner decision): a dispatch-time state check.
4. Lifecycle diagram: confirm the corrected semantics for F-02 before implementation starts. Recommendation adopted for drafting (not an owner decision): review the diagram once before implementation.

## 8. Recommended first step after approval

Approve PL-02 first. PL-03 cannot start until PL-02 is accepted, and PL-02 cannot start until PL-01 and PL-D02 are accepted.
