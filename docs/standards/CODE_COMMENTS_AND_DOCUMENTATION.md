# CODE COMMENTS AND DOCUMENTATION

**Scope and rationale:** Comments, PHPDoc, JSDoc and durable docs. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** NFR-MAINT-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-DOC-001 — explain non-obvious contracts, authority, concurrency decisions, units, compatibility and recovery assumptions

**Rule:** MUST explain non-obvious contracts, authority, concurrency decisions, units, compatibility and recovery assumptions; remove stale comments.

**Required evidence:** Compare commentary to executable invariants and behavior during review.

## STD-DOC-002 — document structured payloads and extension responsibilities in PHPDoc/JSDoc where types alone are insufficient

**Rule:** SHOULD document structured payloads and extension responsibilities in PHPDoc/JSDoc where types alone are insufficient; avoid restating readable code.

**Required evidence:** Verify examples, errors and lifecycle semantics against the published contract.

## STD-DOC-003 — record approved versus proposed decisions, sensitive exclusions and actual verification status in task documentation

**Rule:** MUST record approved versus proposed decisions, sensitive exclusions and actual verification status in task documentation.

**Required evidence:** Compare reports to evidence and search for fabricated successful checks.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Use professional English for source comments. HTML comments must not disclose private details to users; CSS comments explain non-obvious layout or compatibility boundaries. TODO and FIXME require a tracked work reference, owner and reason; never leave one as an authorization or security substitute.
