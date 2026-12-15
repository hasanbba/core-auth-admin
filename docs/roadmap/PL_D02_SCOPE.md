# PL-D02 Scope Proposal: package trust and revocation policy

Status: PROPOSED, NOT APPROVED. This proposal records owner answers to the decisions in section 3 and reviewer findings, but it does not accept PL-D02 and does not authorize key creation, signing, trust-store changes, or any implementation. Explicit owner acceptance of this proposal is still required. Until then PL-D02 stays BLOCKED in docs/roadmap/TASK_REGISTER.md.

Written for: the project owner, to accept or change the publisher trust and revocation policy that PL-02 must enforce.

## 1. Task identity and current position

- Task: PL-D02, "Approve package trust and revocation policy" (docs/roadmap/TASK_REGISTER.md, PL-D02 section). Scope includes publisher identities, evidence, withdrawal, private staging, safe limits and execution policy.
- Classification: Decision; Phase F plugin and extension infrastructure; publisher trust. Proposed release: Core and Plugin MVP.
- Hard dependency: SEC-01. Register status: SEC-01 is shown as ACCEPTED WITH CONDITIONS (TASK_REGISTER.md line 31). The owner chose BLOCKED for this conflict on 2026-12-15, but the register has not yet been changed to match. Other documents that still say "ACCEPTED WITH CONDITIONS" (reported by review, for example CORE_DES_01_DECISION_REGISTER.md) are a source conflict. This proposal does not correct them; a separate owner-approved task must do so.
- Open requirement decision: OD-018, "Plugin publisher trust policy" (docs/OPEN_REQUIREMENTS_DECISIONS.md). OD-024 covers numeric archive and capacity limits only.
- Blocks: PL-02, PLAN-PV and POC-PREP (docs/roadmap/TASK_DEPENDENCY_MATRIX.md).
- Owner input already recorded in docs/roadmap/OWNER_DECISION_SHEET.md:
  - D1 (owner answer 2026-12-12): "Rotate once a year, with a 30-day overlap after rotation. The issuer holds the private key, not the client. A compromised key is revoked through an emergency revocation list that clients check. Plugin publisher keys and license signing keys are separate."
  - D3 (owner answer 2026-12-12): "Use an explicit allowlist of trusted publishers. Each publisher holds its own private key. Withdrawal disables the publisher, deactivates its installed plugins, and writes an audit record. Keep Ed25519."
- Current sources: docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md and docs/standards/PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md (STD-PLG-004).

## 2. Problem statement

FR-PLUGIN-002 (docs/SRS.md) requires that invalid integrity, unsupported compatibility, missing dependency and policy-untrusted publisher each block the operation (installation or update) with an audit-safe reason. STD-PLG-004 requires publisher trust and artifact identity to be verified before activation, and requires tests for rejected unknown, changed and revoked publisher evidence. A digest alone does not establish who published a package. A valid signature does not establish that the code is harmless.

## 3. Decisions

Each item shows the source first. Items marked "Owner answer" are recorded from the owner's chat decision on 2026-12-15 and take effect when this proposal is accepted.

1. Trust model. Owner answer (D3): an explicit allowlist of trusted publishers. Issuer signing of the allowlist, the publisher-to-key binding and the revocation list is the owner's chosen two-tier model in item 2 (2026-12-15).
2. Key ownership (two tiers). Owner answer (2026-12-15): publishers sign packages with their own keys (D3). The issuer signs the publisher allowlist, the publisher-key bindings and the revocation list (D1). This reconciles the two D1 and D3 answers, which both describe a key held by a different party. Clients hold only public verification material. Private keys are never stored in client installations or databases.
3. Key separation. Owner answer (D1): plugin publisher keys and license signing keys are separate. License verification is outside PL-D02 (LIC-D, STD-LIC-004).
4. Rotation. Owner answer (D1): rotate once a year, with a 30-day overlap after rotation. Recommendation for the overlap meaning: during the overlap, both the old key and the new key verify. Decision needed: who may rotate (recommendation: a named issuer role only, with an audit record).
5. Signature algorithm. Owner answer (D3): keep Ed25519. Recommendation: the signed envelope carries a versioned algorithm identifier, so a change of algorithm requires a new trust-policy version. Decision needed: confirm the identifier format.
6. Signed content. Recommendation: the publisher signature covers the publisher identifier, key identifier, package identifier, version, package digest and declared file inventory. Unsigned packages are rejected (PL-02 Q3 recommendation; STD-PLG-004). A tampered digest or inventory makes signature verification fail; it does not produce a valid signature over changed content.
7. Revocation list. Owner answer (D1): an emergency revocation list that clients check, covering revoked keys. Recommendation: issuer-signed, with a monotonically increasing sequence number. Clients reject a list whose sequence number is lower than the stored one. Decision needed: confirm this format.
8. Stale or missing revocation list. Owner answer (2026-12-15): fail closed. Installation and update are blocked until a current list is available. This is a stated behaviour, not a grace period.
9. Publisher withdrawal. Owner answer (D3): withdrawal disables the publisher, deactivates its installed plugins, and writes an audit record. Recommendation: installed plugins keep their data, as required by AGENTS.md (retain data on disable). Permanent purge needs separate explicit confirmation.
10. Key revoked after installation. Recommendation: the installed plugin is deactivated at the next validation check, which is a dispatch-time state check, not a cache flush (same pattern as PL-03 Q3). Its data is retained.
11. Trust-store scope. Recommendation: the trust store is a read-only runtime input. It changes only through an approved, audited update, never through a package or a request.
12. Unknown publisher. Recommendation: reject with a stable reason code. No trust-on-first-use fallback.
13. Time source. Decision needed: the source of time for the 30-day overlap and the revocation list sequence. Recommendation: the server clock, with a stated maximum drift, recorded as an open item until owner acceptance.

## 4. What this policy does not decide

- Numeric archive and capacity limits (file count, size, nesting depth): OD-024. The archive-class negative cases are in PL-D02 (owner answer, 2026-12-15), but the numbers are not.
- Execution of plugin code. Same-process PHP plugins are not a security sandbox (AGENTS.md). PL-D02 does not approve sandboxing or dynamic frontend loading.
- License verification, license key distribution and licence eligibility (LIC-D).
- Key generation, key storage hardware and any real key creation. These need separate owner approval.
- Publisher onboarding procedure beyond what the trust rule needs.

## 5. Validation cases (specification only, no test code)

Identifiers are provisional. Reason codes marked "new" are not in the PC-01 error model and need owner confirmation (section 7, item 1).

| ID | Case | Expected outcome | Code | Mapping |
|---|---|---|---|---|
| PD02-T01 | Publisher not on the signed allowlist | Rejected | UNTRUSTED_PUBLISHER (new) | FR-PLUGIN-002; STD-PLG-004 |
| PD02-T02 | Package signed with a key bound to a different publisher | Rejected | UNTRUSTED_PUBLISHER (new) | STD-PLG-004 |
| PD02-T03 | Package content changed after signing | Rejected | PACKAGE_INTEGRITY_MISMATCH | PC01-T05; FR-PLUGIN-003 |
| PD02-T04 | Declared file inventory changed after signing | Rejected | PACKAGE_INTEGRITY_MISMATCH | PC01-T05, PC01-T17 |
| PD02-T05 | Unsigned package | Rejected | UNSIGNED_PACKAGE (new) | STD-PLG-004 |
| PD02-T06 | Signed envelope altered after signing | Signature verification fails; rejected | SIGNATURE_INVALID (new) | STD-PLG-004 |
| PD02-T07 | Algorithm identifier not in the policy (not Ed25519 for this version) | Rejected | UNSUPPORTED_ALGORITHM (new) | Owner answer D3 |
| PD02-T08 | Publisher key listed in the revocation list | Rejected | PUBLISHER_REVOKED | PC01-T11; STD-PLG-004 |
| PD02-T09 | Key revoked after installation | Installed plugin deactivated at the next dispatch check; data retained | PUBLISHER_REVOKED | Recommendation item 10 |
| PD02-T10 | Publisher withdrawn | Publisher disabled; installed plugins deactivated; data retained; audit record written | PUBLISHER_REVOKED | Owner answer D3 |
| PD02-T11 | Old key within the 30-day overlap after rotation | Accepted | none | Owner answer D1 |
| PD02-T12 | Old key after the 30-day overlap | Rejected | KEY_EXPIRED (new) | Owner answer D1 |
| PD02-T13 | Revocation list older than the current list is required (stale) | Installation and update blocked | STALE_REVOCATION_LIST (new) | Owner answer, item 8 |
| PD02-T14 | Revocation list with a lower sequence number (rollback) | Rejected; trust store unchanged | REVOCATION_LIST_INVALID (new) | Recommendation item 7 |
| PD02-T15 | Revocation list with an invalid issuer signature | Rejected; trust store unchanged | REVOCATION_LIST_INVALID (new) | Owner answer D1 |
| PD02-T16 | Trust-store update attempted from a package or a request | Rejected; trust store unchanged; audit record written | TRUST_STORE_UPDATE_DENIED (new) | Recommendation item 11 |
| PD02-T17 | Archive with path traversal, absolute, drive or UNC path, link entry, duplicate or case-colliding entry | Rejected in private staging; live root untouched | PACKAGE_PATH_UNSAFE | PC01-T13; STD-PLG-005 |
| PD02-T18 | Archive with an undeclared or unexpected executable file | Rejected in private staging | PACKAGE_INTEGRITY_MISMATCH (to confirm) | PC01-T17 |
| PD02-T19 | Any rejection above | Audit record contains the reason code and field or file name only; no secret material | all codes | PC01-T12; SRS FR-PLUGIN-009; STD secrets and audit standard |
| PD02-T20 | Each negative case with unrelated Core and plugin state present | Unrelated state unchanged | all codes | Regression, TASK_REGISTER PL-D02 |

Archive numeric limits (size, entry count, nesting depth) are tested under PC01-T16 and OD-024, not here.

## 6. Deliverables if the owner accepts this proposal

1. A decision record in docs/DECISION_REGISTER.md with the owner answers in section 3.
2. A trust policy document in docs/architecture/plugins/. Then update the "remain open" wording in docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md (line 3 and line 7), and the STD-PLG-004 required-evidence wording, after the owner accepts the policy.
3. The validation cases in section 5, mapped to STD-PLG-004, STD-PLG-005, FR-PLUGIN-002 and FR-PLUGIN-003.
4. A review package: exact decisions, open items, and what is not verified. This task runs no test.

## 7. Acceptance criteria (proposed)

1. Every item in section 3 is either an owner answer or an explicit owner deferral.
2. Each case in section 5 has an expected outcome, a reason code (existing or confirmed new), and a mapped requirement.
3. No algorithm, key, signed list or trust-store entry is created by this task.
4. An independent read-only review by an AI reviewer agent records a verdict. The owner accepts PL-D02 explicitly. Until then PL-02 stays BLOCKED.

## 8. Open questions for the owner

Answers below are assistant recommendations adopted for drafting. They are not owner decisions until the owner accepts PL-D02.

1. Reason codes: confirm the eight new codes as new codes, not mapped to PC-01 codes.
2. Key rotation: only a named issuer role may rotate keys, with an audit record for each rotation.
3. Algorithm identifier: a versioned identifier in the signed envelope. Version 1 is fixed to Ed25519; a change needs a new trust-policy version.
4. Revocation list format: issuer-signed, with a monotonic sequence number and publisher and key identifiers. A lower sequence number is rejected.
5. Time source: the server clock with a stated maximum drift. Revocation ordering uses the sequence number, not time.
6. Overlap: during the 30 days after rotation both keys verify; then the old key is rejected.
