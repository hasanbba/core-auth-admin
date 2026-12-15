# PL-02 Scope Proposal: trusted package staging and controlled bootstrap

Status: SCOPE APPROVED BY OWNER (2026-12-15) with Q1-Q4 recommendations adopted. This approves the scope only. It does not authorize implementation and does not unblock PL-02.
Previous status: PROPOSED, NOT APPROVED. This proposal does not authorize implementation. Owner approval of this scope is required first, and the task stays BLOCKED in docs/roadmap/TASK_REGISTER.md until its hard predecessors are accepted.

Written for: the project owner, to decide whether and how PL-02 starts. Acceptance remains owner-only.

## 1. Task identity and current position

- Task: PL-02, Implement trusted package staging and controlled bootstrap (Phase F, Intake and bootstrap; Core and Plugin MVP).
- Register status: BLOCKED.
- Hard dependencies from the register:
  - PL-01: BLOCKED. Registry and compatibility graph (proposal in docs/roadmap/PL_01_SCOPE.md; waits for PL-D03).
  - PL-D02: BLOCKED. Package trust and revocation policy. No proposal text exists in the repository yet.
  - PRE-02: ACCEPTED as an interim control (DEC-049; KI-010 open).
- Related decisions: DEC-030 (registry-driven verified distribution and bootstrap). Standards: STD-PLG-004 (publisher trust and artifact identity before activation), STD-PLG-005 (archive inspection in private staging), STD-PLG-006 (trusted PHP process authority).
- Requirements: FR-SEC-003, FR-PLUGIN-002, FR-PLUGIN-003; BR-008.
- Contracts: PC-01 (package validation, specified in docs/architecture/plugins/PLUGIN_MANIFEST_AND_CONTRACT_SPEC.md, accepted 2026-12-15) is the validation rule set this task implements.
- Owner input already recorded: docs/roadmap/OWNER_DECISION_SHEET.md, D1 (2026-12-12): rotation once a year, 30-day overlap, issuer holds the private key, and an emergency revocation list that clients check. This is input to PL-D02; it is not a complete trust policy.

## 2. Scope (what this proposal would specify)

1. Digest-bound preview: a package is shown to the owner only with the digest it will be installed under. Changing the artifact changes the digest and invalidates the preview.
2. Private archive validation: the archive is checked in a private staging area before anything is published. It is checked against the declared file inventory (PC-01 and STD-PLG-005). Traversal, links, duplicates, case collisions, undeclared files and unexpected executables fail the validation.
3. Trusted registration: a package that passes validation is registered in PL-01 as a candidate, and is not active.
4. Compatible process startup: the bootstrap step starts the plugin only through the Core extension contracts (PC-01 to PC-28), and only if the publisher trust evidence is valid (STD-PLG-004).
5. Stale process control: a process that was started under an earlier digest or state cannot dispatch after the registration changes.

## 3. Exclusions

- No untrusted code, scripts or arbitrary file writes. A package never runs code during validation (PC-01 mechanism constraint).
- No activation. Technical activation belongs to PL-03.
- No update or recovery. Those belong to PL-04.
- No uninstall or purge. Those belong to PL-05.
- No trust policy decision. PL-D02 owns the publisher and revocation policy. PL-02 implements the policy only after PL-D02 is accepted.
- No dynamic frontend loading. DEC-014 stays blocked.
- No database table, column or migration until PL-D03 and a separate physical scope are approved.
- No acceptance of PL-02 by the assistant. Acceptance is recorded only from the owner's words.

## 4. Proposed deliverables

1. A staging service that runs PC-01 validation in private staging and produces a digest-bound result, or a structured rejection.
2. A bootstrap step that registers a validated package as a candidate through PL-01, with no activation.
3. Feature tests on psd_test_db only, covering the criteria in section 5.
4. A review package: exact target, result, skipped checks, open decisions and redacted evidence.

## 5. Proposed acceptance criteria

From the register entry:

1. Negative archive inventory and trust classes fail before publication.
2. A changed artifact fails the digest check before publication.
3. A stale process cannot dispatch after the registration changes.
4. The live plugin root is untouched by a failed validation.
5. Each test runs against psd_test_db. The application database psd_db is not changed.
6. Owner accepts the review package explicitly. Until then PL-02 stays BLOCKED in the register.

## 6. Verification plan

- PHPUnit on psd_test_db with the project PHP wrapper (`.\scripts\php.ps1`), with the test configuration checked for DB_DATABASE before any run.
- Negative tests for each trust and inventory class, traversal, link, duplicate, case-collision, undeclared-file and changed-digest cases, using the fixtures named in PLUGIN_MANIFEST_AND_CONTRACT_SPEC.md (T01 to T17).
- Before and after comparison of the live plugin root and the registry for each failure.
- No runtime test is claimed until it has been run and its result recorded.

## 7. Open questions for the owner

1. PL-D02 first: should the publisher trust and revocation policy be written and accepted before PL-02 starts? Answer: yes. PL-02 cannot enforce a trust rule that is not decided, and the D1 key rotation answer is a start, not a complete policy. This answer is the assistant's recommendation as adopted in this scope; it is not an owner decision, and it unlocks nothing until the owner accepts the scope.
2. Trust anchor: which key or list is the trust anchor for publisher evidence in the first release? Answer: a signed publisher list issued and held by the issuer, with the emergency revocation list from D1 that clients check. The exact key format, verification path and list update rule are decided inside PL-D02. This answer is the assistant's recommendation as adopted in this scope; it is not an owner decision.
3. Unsigned packages in the first release: should an unsigned package be rejected, or allowed with an owner warning? Answer: rejected. PLUGIN_PACKAGE_SECURITY.md line 7 requires authenticated identity for publisher trust, and STD-PLG-004 states that a digest alone does not establish authenticity. An unsigned package carries no authenticated identity, so it cannot pass. The signature format and key distribution remain pending and are decided inside PL-D02. This answer is the assistant's recommendation as adopted in this scope; it is not an owner decision.
4. Scope of PL-02: include the digest-bound preview in the first release, or only the validation and candidate registration? Answer: include the preview. The register scope for PL-02 already names "digest-bound preview", PLUGIN_PACKAGE_SECURITY.md shows the staging-to-preview-and-approval flow, and STD-PLG-004 and the lifecycle security standard require approval to be bound to the target, digest and plan and rechecked before publication. This answer is the assistant's recommendation as adopted in this scope; it is not an owner decision.

## 8. Recommended first step after approval

Decide PL-D02 first. PL-02 also needs PL-01 accepted, and PL-01 needs PL-D03. The order is PL-D03, then PL-01, then PL-D02, then PL-02.
