# SEC-01 Scope Proposal: refine threat and requirement control evidence

Status: SCOPE PROPOSAL ONLY. Not approved. Not authorized. No document, code, test or database change has been made for this proposal.

Written for: the project owner, to approve, change or reject this scope before any SEC-01 work starts.

## 1. Task identity

- Task: SEC-01, "Refine threat and requirement control evidence" (docs/roadmap/TASK_REGISTER.md, SEC-01 section).
- Classification: Correction; Phase D Core security foundation; Threat specification.
- Hard dependency: PRE-03 (ACCEPTED, owner, 2026-12-14). Verified in the task register.
- Task register status: BLOCKED, "unaccepted predecessors and applicable gates". Owner ruling on 2026-12-15: the task register status is correct. The decision-register entry that records SEC-01 as "accepted at task level on 2026-12-08" is treated as inconsistent and must be reconciled. This proposal does not change that ruling.
- Gate consumers: none listed in the task register.

## 2. Findings in scope

Source: docs/roadmap/CORE_DES_01_DECISION_REGISTER.md (rows SEC-REF, SEC-RISK, SEC-REQ) and docs/roadmap/PSD_009_VALIDATION_AND_IMPLEMENTATION_REPORT.md section 14.

| Finding | Summary | Scope of correction |
|---|---|---|
| STD-F01 | Architecture citations are not scenario-specific | Add scenario-specific architecture citations aligned to the control-test objective. Keep current standard IDs and historical status. |
| STD-F02 | Risk treatment and exposure conditions are incomplete | Preserve every treatment priority and risk entry. Add exposure conditions and the existing actor-specific residual. No classification downgrade. |
| STD-F03 | Requirement verification rows need individual specification | Specify the 148 verification rows individually. Review the two explicit referrals. Check exact links and test applicability. |

Document counts to verify (from the decision register): 142 threat rows for STD-F01; 148 verification rows and 2 referrals for STD-F03.

## 3. Exclusions

- No risk downgrade and no removal of a risk entry or treatment priority.
- No change to protected original security documents. The validation report records these as unchanged. Any change to a protected baseline needs an explicit owner review first (see open question 1).
- No runtime code, database schema, migration, plugin or configuration change.
- No change to Core, plugin or CRUD tasks. PL-D01, DES-01 and later tasks stay out of this scope.
- No risk acceptance on behalf of the owner.

## 4. Proposed deliverables

1. A correction record that maps each of the 142 threat rows to scenario-specific architecture citations, with current standard IDs preserved.
2. A risk correction record that keeps all treatment priorities and adds exposure conditions and residuals per actor.
3. A verification matrix with 148 individually specified rows and the two referrals reviewed with exact links.
4. An update to the decision register so its SEC-01 row-level status matches the task register.
5. An owner review package in docs/roadmap/ that lists evidence, open items and skipped checks.

## 5. Acceptance criteria (proposed)

1. All 142 threat rows have a scenario-specific architecture citation. Each citation is checked by an independent review.
2. No risk entry or treatment priority has been removed or lowered. A before and after comparison is recorded.
3. All 148 verification rows have a specification. Each of the two referrals has an owner-reviewed disposition.
4. Every link in the correction record resolves to an existing file or section. The check is recorded with its command and result.
5. The decision register and the task register agree on SEC-01 status.
6. Owner explicitly accepts the review package. Until then SEC-01 stays BLOCKED in the task register.

## 6. Verification plan

- Automated: a link and ID check over the correction records, with the command and exact output recorded.
- Count check: 142 threat rows, 148 verification rows, 2 referrals.
- Independent review of the citations and residuals. Reviewer identity to be named by the owner.
- Before and after comparison of priorities and risk entries.
- No runtime tests are expected, because no code changes. If any code change appears, the scope must be re-approved.

## 7. Open questions for the owner

1. Protected baseline: may the correction be written as a new correction layer that references the protected originals, or does the owner want the originals themselves edited after explicit review? The validation report says the originals stay unchanged.
2. Independent reviewer: who performs the review of the 142 citations and 148 rows?
3. Decision-register reconciliation: should the 2026-12-08 "accepted at task level" line be corrected in the same change, or in a separate documentation-only change?

## 8. Owner decision and defaults (2026-12-15)

- Owner approved this scope on 2026-12-15 ("অনুমোদন দিন").
- Owner did not answer open questions 1 to 3. Defaults applied until the owner decides otherwise:
  1. Protected originals stay unchanged. Corrections go in a new correction layer that references the originals.
  2. Independent reviewer: not named. Open.
  3. Decision-register reconciliation: a separate documentation-only change, made after the correction layer.

## 9. Read-only inventory (2026-12-15, before any change)

Measured with read-only searches over docs/security/. These counts do not yet match the decision-register figures.

- docs/security/SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md: 142 unique SV identifiers. No line containing "referral".
- docs/security/THREAT_SCENARIO_REGISTER.md: 127 unique TH-xxx-nnn identifiers by the pattern TH-[A-Z]+-[0-9]+.
- Decision register (CORE_DES_01_DECISION_REGISTER.md) states 148 verification rows and 2 referrals; the 142 threat rows figure comes from the same register.

Matrix header (read 2026-12-15): "140 mandatory scenarios and two historical-specific supplemental scenarios", which totals 142 and matches the SV count. The 148 figure therefore appears to be the decision-register figure that needs reconciliation.

Owner decision (2026-12-15): start from the 142 SV identifiers in the matrix file. The 148 and 2-referral figures are to be reconciled in the decision register, not assumed in the correction layer.

Open issue (resolved by the decision above, recorded for traceability): the 148 and 2 figures are not reproduced from the matrix file. Before work starts, the owner must confirm which file is the authoritative source for the 148 rows and the 2 referrals, or accept that the figures are reconciled in the correction layer. No correction was made in this step.

## 10. Batch status

- Batch 1 (S-001 to S-034): correction layer drafted in docs/security/SEC_01_CORRECTION_BATCH_1.md. 34 rows generated from the threat register and matrix. Citations, residuals and verification text are copied from the register, not newly authored. Independent review is pending. No protected original changed.
- Batch 2 (S-035 to S-142): correction layer drafted in docs/security/SEC_01_CORRECTION_BATCH_2.md. 108 rows generated from the threat register and matrix. Same status as batch 1: copied content, independent review pending. No protected original changed.
- Coverage: batch 1 (34) and batch 2 (108) together cover all 142 matrix scenarios.
- Decision register reconciliation: done in docs/roadmap/CORE_DES_01_DECISION_REGISTER.md (uncommitted). The three "accepted at task level on 2026-12-08" lines are withdrawn; the SEC-REQ row now states 142 scenario rows, and the 148 and two-referral figure is withdrawn pending reconciliation.
- Owner-fit (S-130, S-136, S-139): owner decision 2026-12-15, kept as copied with owner-fit notes. S-137 owner kept as copied.
- Citation substance: all 57 real IDs have a defining entry (title-level check). Full per-scenario substance review not done.
- Owner acceptance of SEC-01: ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15). Conditions: citation substance checked at title level only; owner-fit kept as copied with notes; 148 figure withdrawn pending reconciliation. Task register SEC-01 row and section updated to match.

## 11. Recommended first step after approval

Start with STD-F03, because it has the most rows (148) and the two referrals, and its output is a verification matrix that the other two findings can reference. Keep each finding as a separate reviewable change.
