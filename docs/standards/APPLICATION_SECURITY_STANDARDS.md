# APPLICATION SECURITY STANDARDS

**Scope and rationale:** Defense in depth for authorized web operations. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** NFR-SEC-001, FR-SEC-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-SEC-001 — validate typed input, encode output in context and deny by default at server for every owner action including direct routes and API

**Rule:** MUST validate typed input, encode output in context and deny by default at server for every owner action including direct routes and API.

**Required evidence:** Test invalid inputs, denied paths and output contexts without relying on frontend hiding.

## STD-SEC-002 — separate errors safe for users from protected operator evidence

**Rule:** MUST separate errors safe for users from protected operator evidence. Suppress stack traces, secrets and sensitive existence details in production.

**Required evidence:** Verify denied requests and failure logs at both exposure levels.

## STD-SEC-003 — use narrowly scoped reviewable controls at every trust boundary and document residual risks before enabling high-impact features

**Rule:** SHOULD use narrowly scoped reviewable controls at every trust boundary and document residual risks before enabling high-impact features.

**Required evidence:** Review threat links and verify deployment-specific assumptions.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
