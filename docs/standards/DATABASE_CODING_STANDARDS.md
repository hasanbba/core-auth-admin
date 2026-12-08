# DATABASE CODING STANDARDS

**Scope and rationale:** Relational integrity, ownership and query discipline. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-025. See the [standards index](README.md) for classifications and rule exceptions.

## STD-DB-001 — preserve per-client and test isolation, owner schemas, stable names, approved engine/text directions and explicit canonical identity equality

**Rule:** MUST preserve per-client and test isolation, owner schemas, stable names, approved engine/text directions and explicit canonical identity equality.

**Required evidence:** Inspect migration proposals, canonicalization fixtures and exact connection target guards.

## STD-DB-002 — parameterize values and map dynamic columns or sort keys to approved identifiers

**Rule:** MUST parameterize values and map dynamic columns or sort keys to approved identifiers. Independently scope queries, exports and serialized results.

**Required evidence:** Review query construction and test rejected foreign scopes, prohibited columns and sensitive fields.

## STD-DB-003 — measure actual query plans and contention on supported engines

**Rule:** SHOULD measure actual query plans and contention on supported engines; avoid N+1 access, unbounded pagination or unverifiable compatibility claims.

**Required evidence:** Record representative workloads, execution plans and candidate index evidence.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
