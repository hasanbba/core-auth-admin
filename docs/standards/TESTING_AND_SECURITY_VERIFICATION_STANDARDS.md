# TESTING AND SECURITY VERIFICATION STANDARDS

**Scope and rationale:** Evidence and future verification stages. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** NFR-TEST-001, DEC-014. See the [standards index](README.md) for classifications and rule exceptions.

## STD-TST-001 — distinguish unit, integration, policy, contract, database, frontend, browser and deployment/security evidence

**Rule:** MUST distinguish unit, integration, policy, contract, database, frontend, browser and deployment/security evidence. Specify case ID, scenario, environment, prerequisites, fixture, action, positive and specific negative outcomes, evidence, references, stage and actual status.

**Required evidence:** Reject case descriptions without expected negative behavior or observable evidence.

## STD-TST-002 — isolate test data and confirm exact approved target before destructive test or migration

**Rule:** MUST isolate test data and confirm exact approved target before destructive test or migration. For critical races use two independent sessions and verify committed state.

**Required evidence:** Execute only in authorized future fixtures and verify state, audit, rollback and no production impact.

## STD-TST-003 — evaluate PHPUnit or Pest for backend, PHPStan/Larastan for analysis, Pint for PHP formatting, ESLint/Prettier for frontend and Vitest/Playwright for component/browser evidence

**Rule:** PROPOSED evaluate PHPUnit or Pest for backend, PHPStan/Larastan for analysis, Pint for PHP formatting, ESLint/Prettier for frontend and Vitest/Playwright for component/browser evidence. Compare compatibility and maintenance cost.

**Required evidence:** Adopt only in separately authorized tasks; no package installs or mandatory tool version or coverage target.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
