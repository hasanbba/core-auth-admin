# PLUGIN DEVELOPMENT STANDARDS

**Scope and rationale:** Independent lifecycle and versioned owner contracts. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-023, DEC-030, PC-17. See the [standards index](README.md) for classifications and rule exceptions.

## STD-PLG-001 — use published owner-qualified contracts and dynamic registry definitions without hard-coded plugin catalogs or Core changes per installation

**Rule:** MUST use published owner-qualified contracts and dynamic registry definitions without hard-coded plugin catalogs or Core changes per installation.

**Required evidence:** Install/reference-test Core with no plugin and validate independent compatible registration only in future authorized environments.

## STD-PLG-002 — keep manifests declarative, namespaced, bounded and strictly validated

**Rule:** MUST keep manifests declarative, namespaced, bounded and strictly validated; version identity, ABI, migration and asset metadata independently.

**Required evidence:** Test unknown required versions, duplicate identities, executable metadata and unsafe entries.

## STD-PLG-003 — preserve explicit required and optional dependency behavior, reject cycles/conflicts and withdraw affected dependents on loss

**Rule:** MUST preserve explicit required and optional dependency behavior, reject cycles/conflicts and withdraw affected dependents on loss.

**Required evidence:** Exercise graph, optional omission and incompatible provider transitions.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
