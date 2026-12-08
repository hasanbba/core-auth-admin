# CODE ORGANIZATION AND NAMING

**Scope and rationale:** Ownership, naming and filesystem portability. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-025, DEC-030. See the [standards index](README.md) for classifications and rule exceptions.

## STD-ENG-004 — organize code by owner and responsibility

**Rule:** MUST organize code by owner and responsibility; routes, policy, service, persistence and presentation stay in their documented layers.

**Required evidence:** Trace a request through one owner and reject cross-module private access.

## STD-ENG-005 — use English identifiers, PascalCase classes/components, camelCase methods/variables, namespaced stable contribution keys and lowercase snake_case DB names

**Rule:** MUST use English identifiers, PascalCase classes/components, camelCase methods/variables, namespaced stable contribution keys and lowercase snake_case DB names.

**Required evidence:** Review namespace registry, case-sensitive builds and collision checks.

## STD-ENG-006 — prefer meaningful domain names over framework-detail labels and keep ownership namespaces stable through renames

**Rule:** SHOULD prefer meaningful domain names over framework-detail labels and keep ownership namespaces stable through renames.

**Required evidence:** Check rename impact on routing, history and manifests.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
