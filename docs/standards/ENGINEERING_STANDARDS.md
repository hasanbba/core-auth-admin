# ENGINEERING STANDARDS

**Scope and rationale:** Approved modular monolith and proportional technology choices. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-004, DEC-005. See the [standards index](README.md) for classifications and rule exceptions.

## STD-ENG-001 — preserve independent client installations and business plugin ownership

**Rule:** MUST preserve independent client installations and business plugin ownership. Core cannot depend on optional plugin data or code.

**Required evidence:** Review dependency direction and prove Core boots without the optional package.

## STD-ENG-002 — reuse owner services and add abstractions only for a demonstrated boundary, invariant, or extension need

**Rule:** SHOULD reuse owner services and add abstractions only for a demonstrated boundary, invariant, or extension need.

**Required evidence:** Review a real call path for coupling and avoid speculative base classes.

## STD-ENG-003 — keep Laravel/Inertia/Vue/Bootstrap/Vite and JavaScript directions

**Rule:** MUST keep Laravel/Inertia/Vue/Bootstrap/Vite and JavaScript directions; PHP/framework package versions follow approved resolution. New tools and infrastructure require review.

**Required evidence:** Compare package manifests and build dependencies to the approved stack; identify provisional versions.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
