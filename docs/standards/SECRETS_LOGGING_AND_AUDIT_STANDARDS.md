# SECRETS LOGGING AND AUDIT STANDARDS

**Scope and rationale:** Credential and attributable evidence protection. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** FR-AUDIT-003, OD-010. See the [standards index](README.md) for classifications and rule exceptions.

## STD-SEC-007 — isolate secrets from code, public storage, browser props and logs

**Rule:** MUST isolate secrets from code, public storage, browser props and logs; protect environment values, recovery materials and issuer private material outside client runtime.

**Required evidence:** Verify access paths and run approved secret checks; rotation procedures need separate approval.

## STD-SEC-008 — log redacted diagnostic context and separate security audit evidence

**Rule:** MUST log redacted diagnostic context and separate security audit evidence. Attribute actor, owner, target, action, outcome and correlation without raw payload secrets.

**Required evidence:** Review sample failure and privileged-action evidence and access controls.

## STD-SEC-009 — protect audit retention and deletion with distinct authority

**Rule:** MUST protect audit retention and deletion with distinct authority. Do not claim immutable records or tamper resistance without approved design and evidence.

**Required evidence:** Test unauthorized reads, mutations and purge path; exact tamper-evidence policy remains pending.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
