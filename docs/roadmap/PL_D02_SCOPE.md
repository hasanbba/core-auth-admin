# PL-D02 Scope Proposal: package trust and revocation policy

Status: PROPOSED, NOT APPROVED. This proposal does not decide the policy, does not accept PL-D02, and does not authorize key creation, signing, trust-store changes, or any implementation. The owner must accept the policy explicitly. Until then PL-D02 stays BLOCKED in docs/roadmap/TASK_REGISTER.md.

Written for: the project owner, to decide the publisher trust and revocation policy that PL-02 must enforce.

## 1. Task identity and current position

- Task: PL-D02, "Approve package trust and revocation policy" (docs/roadmap/TASK_REGISTER.md, PL-D02 section).
- Classification: Decision; Phase F plugin and extension infrastructure; publisher trust. Proposed release: Core and Plugin MVP.
- Hard dependency: SEC-01 (ACCEPTED WITH CONDITIONS, 2026-12-15).
- Open requirement decision: OD-018, "Plugin publisher trust policy" (docs/OPEN_REQUIREMENTS_DECISIONS.md). OD-024 covers archive and capacity limits and is not part of this decision.
- Blocks: PL-02 (trusted package staging) and PLAN-PV, POC-PREP (docs/roadmap/TASK_DEPENDENCY_MATRIX.md). PL-02 scope was approved on 2026-12-15 with the recommendation that PL-D02 is accepted first.
- Owner input already recorded: docs/roadmap/OWNER_DECISION_SHEET.md, D1 (owner answer 2026-12-12). Rotation once a year; 30-day overlap after rotation; the issuer holds the private key, not the client; a compromised key is revoked through an emergency revocation list that clients check; plugin publisher keys and license signing keys are separate.
- Current sources: docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md and docs/standards/PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md (STD-PLG-004). Both state that the exact trust policy is pending. Neither chooses an algorithm, a list format or a revocation update rule.

## 2. Problem statement

FR-PLUGIN-002 (docs/SRS.md) requires that invalid integrity, unsupported compatibility, missing dependency and policy-untrusted publisher each block installation with an audit-safe reason. STD-PLG-004 requires publisher trust and artifact identity to be verified before activation, and requires tests for rejected unknown, changed and revoked publisher evidence. A digest alone does not establish who published a package. A valid signature does not establish that the code is harmless. PL-02 cannot enforce a trust rule that has not been decided.

## 3. Proposed policy (for owner decision)

Each item lists the recommendation first. Items marked "Decision needed" have no owner answer yet.

1. Trust model. Recommendation: a signed publisher list issued and held by the issuer. The client trusts only publishers on that list, and only for the issuer's signed statements. This matches the OD-018 recommendation (install only from an explicitly trusted allowlist with integrity validation) and the PL-02 Q2 recommendation.
2. Key ownership. Owner answer (D1, 2026-12-12): the issuer holds the private key. Clients hold only public verification material. Private keys are never stored in client installations or databases.
3. Key separation. Owner answer (D1): plugin publisher keys and license signing keys are separate. This proposal does not define license verification; that belongs to LIC-D and STD-LIC-004.
4. Rotation. Owner answer (D1): rotation once a year, with a 30-day overlap after rotation, during which both old and new keys verify. Decision needed: who may perform rotation (recommendation: a named issuer role only, recorded in an audit record).
5. Signature algorithm and key format. Decision needed. The sources do not choose an algorithm. Recommendation: an asymmetric signature scheme with a fixed, versioned algorithm identifier in the signed envelope, so that an algorithm can be changed only by a new trust-policy version. The exact algorithm is not chosen in this proposal.
6. Signed content. Recommendation: the signature covers the publisher identity, key identifier, package identifier, version, the package digest and the declared file inventory. Unsigned packages are rejected (PL-02 Q3 recommendation; STD-PLG-004).
7. Emergency revocation list. Owner answer (D1): a list of revoked keys and publishers that clients check. Decision needed: the list format (recommendation: signed by the issuer and carrying a monotonically increasing sequence number), and the update rule.
8. Freshness and offline behaviour. Decision needed. Clients that cannot obtain a current revocation list must choose: fail closed for installation and update (recommendation), or allow a bounded grace period. The choice must be stated, because an offline client cannot verify revocation in real time.
9. Effect of revocation on installed plugins. Recommendation: a plugin from a revoked publisher or key is blocked from new installation and update. An installed plugin is deactivated through the PL-03 lifecycle, and its data is retained (AGENTS.md: retain data on disable and ordinary uninstall). Permanent purge needs separate explicit confirmation. Decision needed to confirm this default.
10. Effect of revocation on the next request. Recommendation: a revoked publisher is denied at the next validation check, not by a cache flush, so the rule is testable (same pattern as PL-03 Q3).
11. Trust-store scope. Recommendation: the trust store is a read-only input at runtime. It changes only through an approved, audited update, and never through a package or a request.
12. Unknown publisher. Recommendation: reject with a stable reason code and no fallback to trust-on-first-use.

## 4. What this policy does not decide

- Archive limits, file-count and size bounds: OD-024, not PL-D02.
- Execution of plugin code: same-process PHP plugins are not a security sandbox (AGENTS.md). PL-D02 does not approve sandboxing or dynamic frontend loading.
- License verification, license key distribution and licence eligibility (LIC-D).
- Key generation ceremony, key storage hardware and any real key creation. These need separate owner approval.
- Publisher onboarding procedure and review process beyond what is needed to state the trust rule.

## 5. Proposed validation cases (specification only, no test code)

Each case lists the expected outcome. Identifiers are provisional until the policy is accepted.

| ID | Case | Expected outcome |
|---|---|---|
| PD02-T01 | Package signed by a key not on the trusted list | Rejected; reason UNTRUSTED_PUBLISHER |
| PD02-T02 | Package signed by a key issued for another publisher (wrong issuer) | Rejected; reason UNTRUSTED_PUBLISHER |
| PD02-T03 | Valid signature, but package digest changed after signing (substitution) | Rejected; reason DIGEST_MISMATCH |
| PD02-T04 | Valid signature, but declared file inventory changed | Rejected; reason DIGEST_MISMATCH |
| PD02-T05 | Unsigned package | Rejected; reason UNSIGNED_PACKAGE |
| PD02-T06 | Signature with an algorithm identifier not in the policy | Rejected; reason UNSUPPORTED_ALGORITHM |
| PD02-T07 | Key listed in the emergency revocation list | Rejected; reason PUBLISHER_REVOKED |
| PD02-T08 | Key revoked after installation | Installed plugin is deactivated at the next validation check; data retained |
| PD02-T09 | Old key inside its 30-day overlap after rotation | Accepted |
| PD02-T10 | Old key after the 30-day overlap | Rejected; reason KEY_EXPIRED |
| PD02-T11 | Revocation list older than the freshness limit (decision in section 3, item 8) | Installation and update blocked, per the owner's chosen behaviour |
| PD02-T12 | Revocation list with a sequence number lower than the stored one (rollback) | Rejected; trust store unchanged |
| PD02-T13 | Revocation list with an invalid issuer signature | Rejected; trust store unchanged |
| PD02-T14 | Trust-store update attempted from a package or a request | Rejected; trust store unchanged; audit record written |
| PD02-T15 | Negative cases above run with unrelated Core and plugin state | Unrelated state unchanged (regression) |

Reason codes are working names. The error model must reuse the PC-01 error model where a code exists (docs/architecture/plugins/PLUGIN_MANIFEST_AND_CONTRACT_SPEC.md), and any new code needs an owner decision.

## 6. Deliverables if the owner accepts this scope

1. A decision record in docs/DECISION_REGISTER.md with the owner's answers to section 3.
2. A trust policy document in docs/architecture/plugins/ that replaces the "remain open" wording in PLUGIN_PACKAGE_SECURITY.md line 3 only after the owner accepts the policy.
3. The validation cases in section 5, mapped to STD-PLG-004 and FR-PLUGIN-002.
4. A review package: exact decisions, open items, and what is not verified. No runtime test is run by this task.

## 7. Acceptance criteria (proposed)

1. Every decision needed in section 3 has an owner answer or an explicit owner deferral.
2. Each PD02 case in section 5 has a stated expected outcome and a mapped requirement.
3. No algorithm, key or revocation list is created by this task.
4. An independent read-only review by an AI reviewer agent records a verdict. The owner accepts PL-D02 explicitly; until then PL-02 stays BLOCKED.

## 8. Open questions for the owner

1. Accept the trust model in section 3, item 1 (signed publisher list held by the issuer)? Recommendation: yes.
2. Signature algorithm: choose the algorithm now, or defer the choice to PL-D02 acceptance review? Recommendation: decide now, with a versioned identifier in the signed envelope.
3. Revocation list format and update rule (section 3, item 7). Recommendation: issuer-signed, with a monotonically increasing sequence number.
4. Offline and stale-list behaviour (section 3, item 8). Recommendation: fail closed for installation and update.
5. Revoked publisher with an installed plugin (section 3, item 9). Recommendation: deactivate through PL-03, retain data, purge only with explicit confirmation.
6. Who may rotate keys (section 3, item 4). Recommendation: a named issuer role only.
