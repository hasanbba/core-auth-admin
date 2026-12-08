# AUTHENTICATION AND SESSION SECURITY

**Scope and rationale:** Identity, password and session invariants. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** FR-AUTH-001, FR-AUTH-003, OD-028. See the [standards index](README.md) for classifications and rule exceptions.

## STD-AUTH-001 — support approved email-or-username login, case-insensitive uniqueness within each namespace, no @ in usernames and controlled identity release

**Rule:** MUST support approved email-or-username login, case-insensitive uniqueness within each namespace, no @ in usernames and controlled identity release.

**Required evidence:** Verify independent namespace collisions, deactivation and controlled reuse; canonicalization algorithm remains pending.

## STD-AUTH-002 — protect credential verifiers with approved password hashing, generic errors and layered rate limiting

**Rule:** MUST protect credential verifiers with approved password hashing, generic errors and layered rate limiting; do not expose passwords, verifier details or recovery material.

**Required evidence:** Verify abuse rejection, masking and redacted telemetry with synthetic fixtures.

## STD-AUTH-003 — regenerate session at security transitions, invalidate logout and deactivation as applicable, and enforce server CSRF on applicable writes

**Rule:** MUST regenerate session at security transitions, invalidate logout and deactivation as applicable, and enforce server CSRF on applicable writes.

**Required evidence:** Test fixation, expired/logout sessions, cookie posture and forged state-changing requests. MFA, recovery and exact duration remain pending.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
