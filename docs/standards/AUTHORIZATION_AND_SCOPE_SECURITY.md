# AUTHORIZATION AND SCOPE SECURITY

**Scope and rationale:** Current actor, resource and assignment decisions. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-022, DEC-029, FR-PERM-005. See the [standards index](README.md) for classifications and rule exceptions.

## STD-AUTHZ-001 — perform deny-by-default server authorization per operation and resource

**Rule:** MUST perform deny-by-default server authorization per operation and resource. Permission and scope must be on the same active assignment; missing required provider denies affected use.

**Required evidence:** Test stale and direct URLs, two unrelated assignments and provider withdrawal.

## STD-AUTHZ-002 — protect framework roles and delegation boundaries and preserve last effective administrator atomically through relevant changes

**Rule:** MUST protect framework roles and delegation boundaries and preserve last effective administrator atomically through relevant changes.

**Required evidence:** Verify concurrent protected admin changes and over-grant attempts.

## STD-AUTHZ-003 — exclude committed revoked grants from the next applicable decision, including deferred execution, exports and plugins

**Rule:** MUST exclude committed revoked grants from the next applicable decision, including deferred execution, exports and plugins. Treat in-flight work under separate policy.

**Required evidence:** Use fresh authoritative decisions after commit across each entry point and record rejection evidence.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Resource scope types remain generic; Core has no required Branch provider. Optional provider absence omits only optional integration and required provider absence denies. Exports and downloads recheck current actor and scope; hidden developer access is prohibited.
