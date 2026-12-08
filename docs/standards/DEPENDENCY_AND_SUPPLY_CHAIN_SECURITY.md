# DEPENDENCY AND SUPPLY CHAIN SECURITY

**Scope and rationale:** Provenance, reproducible dependencies and update controls. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** OD-008, OD-018. See the [standards index](README.md) for classifications and rule exceptions.

## STD-OPS-004 — review dependency provenance, lockfile changes, licenses and security advisories in approved tasks

**Rule:** MUST review dependency provenance, lockfile changes, licenses and security advisories in approved tasks. Avoid arbitrary installation scripts and surprise upgrades.

**Required evidence:** Review resolved lock diff, target compatibility and vulnerable-dependency evidence before release.

## STD-OPS-005 — keep dependency sets minimal and prefer supported versions with explicit update, rollback and disclosure ownership

**Rule:** SHOULD keep dependency sets minimal and prefer supported versions with explicit update, rollback and disclosure ownership.

**Required evidence:** Record current evidence, risk decisions and affected components; no tool installed here.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
