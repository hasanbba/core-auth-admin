# PHP CODING STANDARDS

**Scope and rationale:** PHP readability and boundary design. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-PHP-001 — follow PSR-12 and use focused methods, explicit parameter and return types where meaningful, and deliberate nullable/error semantics

**Rule:** MUST follow PSR-12 and use focused methods, explicit parameter and return types where meaningful, and deliberate nullable/error semantics.

**Required evidence:** Review public signatures, static check results when an approved tool is in use, and error paths.

## STD-PHP-002 — use constructor injection for stable collaborators

**Rule:** SHOULD use constructor injection for stable collaborators; do not hide business behavior in service locators, magic state or broad catch blocks.

**Required evidence:** Trace dependencies and check failure behavior from caller to owner.

## STD-PHP-003 — use explicit transformations and comparison semantics for identity, money, authorization and state

**Rule:** MUST use explicit transformations and comparison semantics for identity, money, authorization and state; avoid unsafe coercion.

**Required evidence:** Test null, unexpected types and boundary values through owner entry points.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Use explicit imports and PSR-4-compatible namespace layout subject to Composer resolution, with PSR-12 style. Evaluate PSR-3 interfaces for logging where compatible with Laravel; do not mandate unrelated standards packages. Catch only failures the boundary can translate, compensate or report; preserve original protected error context.
