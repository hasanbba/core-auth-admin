# JAVASCRIPT CODING STANDARDS

**Scope and rationale:** JavaScript modules and async behavior. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-002, FR-SPA-006. See the [standards index](README.md) for classifications and rule exceptions.

## STD-JS-001 — use explicit modules, clear names and controlled async failure handling

**Rule:** MUST use explicit modules, clear names and controlled async failure handling. No arbitrary module imports from user metadata.

**Required evidence:** Inspect import graph and exercise rejected requests and missing assets.

## STD-JS-002 — use small composable functions, cancel stale reads where feasible, and keep only approved non-sensitive data in client state

**Rule:** SHOULD use small composable functions, cancel stale reads where feasible, and keep only approved non-sensitive data in client state.

**Required evidence:** Verify stale response ordering and inspect browser storage.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
