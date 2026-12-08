# LARAVEL CODING STANDARDS

**Scope and rationale:** HTTP, validation and domain boundaries. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-001, FR-API-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-LAR-001 — keep controllers focused on request/use-case orchestration

**Rule:** MUST keep controllers focused on request/use-case orchestration. Use Form Requests or equivalent validated input, policies and owner services for invariants.

**Required evidence:** Review auth-before-mutation, handler size and separate negative tests.

## STD-LAR-002 — name routes, declare middleware and authorize the server-resolved object

**Rule:** MUST name routes, declare middleware and authorize the server-resolved object. Use safe response semantics, CSRF for applicable state changes, and never mutate on GET.

**Required evidence:** Check route table, direct access and error handling.

## STD-LAR-003 — map allowlisted input fields into explicit validated commands

**Rule:** MUST map allowlisted input fields into explicit validated commands. Do not use raw request arrays for mass assignment or serialization.

**Required evidence:** Exercise unknown keys, wrong-scoped IDs and unauthorized state fields.

## STD-LAR-004 — use focused Eloquent relationships, scoped queries and service-level transactions

**Rule:** SHOULD use focused Eloquent relationships, scoped queries and service-level transactions; avoid hidden side effects in global observers.

**Required evidence:** Inspect SQL shape, scopes and audit/transaction boundaries.

## STD-LAR-005 — emit events after commit where required and define idempotency, bounded retries, current actor authority and service scope for deferred work

**Rule:** MUST emit events after commit where required and define idempotency, bounded retries, current actor authority and service scope for deferred work.

**Required evidence:** Verify duplicate, delayed delivery and revoked authority outcomes.

## STD-LAR-006 — keep environment values and secrets at approved configuration boundaries

**Rule:** MUST keep environment values and secrets at approved configuration boundaries; validate required typed config and preserve safe cache generation.

**Required evidence:** Check missing config, environment isolation and secret-free diagnostics.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Route middleware resolves request-wide session and CSRF conditions; policies and Gates handle operation and resource authority. Application services own transactions and error translation. Models expose scoped relationships and serialization allowlists, not cross-owner table access. Schedulers use explicit service authority and overlap guards; Jobs and listeners recheck eligibility at execution.
