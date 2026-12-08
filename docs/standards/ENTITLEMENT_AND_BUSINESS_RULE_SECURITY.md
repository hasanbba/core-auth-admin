# ENTITLEMENT AND BUSINESS RULE SECURITY

**Scope and rationale:** Dynamic definitions, concurrent usage and local boundaries. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** FR-ENT-001, FR-LICENSE-008, DEC-029. See the [standards index](README.md) for classifications and rule exceptions.

## STD-ENT-001 — use stable owner-qualified validated definitions

**Rule:** MUST use stable owner-qualified validated definitions; absence of optional restriction adds no gate, enabled-empty differs from disabled, and required unavailable definitions deny safely.

**Required evidence:** Verify all states, history preservation and safe re-enablement.

## STD-ENT-002 — apply authenticated commercial limits independently of user permissions and local policies

**Rule:** MUST apply authenticated commercial limits independently of user permissions and local policies. Enforce applicable quantitative usage atomically with current selection and idempotent evidence.

**Required evidence:** Test concurrent quota, repeated submission, local policy weakening and stale selection.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Represent unlimited, zero and finite capacity distinctly so absent or zero limits cannot be coerced into unlimited. Recheck typed limits under the transaction that records usage; maintain separate branch-local and commercial quantities.
