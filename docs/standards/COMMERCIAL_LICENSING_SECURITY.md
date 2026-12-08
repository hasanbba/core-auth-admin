# COMMERCIAL LICENSING SECURITY

**Scope and rationale:** Independent commercial eligibility, trusted issuance and failure. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-024, DEC-027, DEC-028. See the [standards index](README.md) for classifications and rule exceptions.

## STD-LIC-001 — separate developer issuance, client verification, technical activation, authorization and resource scope

**Rule:** MUST separate developer issuance, client verification, technical activation, authorization and resource scope. Client cannot self-issue or self-extend.

**Required evidence:** Verify role separation, wrong applicability and expired ordinary denial with authorized recovery retained.

## STD-LIC-002 — enforce required missing, invalid, expired or unverifiable license denial independently of technical state

**Rule:** MUST enforce required missing, invalid, expired or unverifiable license denial independently of technical state. Unlicensed products add no gate; expiry never purges data.

**Required evidence:** Verify license states and preserve technical intent, unrelated functionality and history.

## STD-LIC-003 — maintain one effective commercial license per plugin/installation plus history using the approved selection direction and transactional verification

**Rule:** MUST maintain one effective commercial license per plugin/installation plus history using the approved selection direction and transactional verification.

**Required evidence:** Verify racing replacements yield one eligible selection with history; exact precedence and clock policy remain pending.

## STD-LIC-004 — asymmetric signatures

**Rule:** PROPOSED asymmetric signatures; preserve binding, trust, delivery, replay and offline policies pending. Self-hosted code tampering limits enforcement.

**Required evidence:** Require a separately approved mechanism with evidence for key handling, offline limitations and no mandatory external server.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Private issuer signing material must never be distributed to ordinary clients. Hosted PHP/JS under client control is not tamper-proof; offline operation can limit reliable clock enforcement, revocation and global replay prevention. No automatic per-branch licensing and no mandatory remote provider.
