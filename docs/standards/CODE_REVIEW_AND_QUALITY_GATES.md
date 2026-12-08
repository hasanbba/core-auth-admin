# CODE REVIEW AND QUALITY GATES

**Scope and rationale:** Ready/done and evidence gates. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** NFR-MAINT-001, NFR-TEST-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-QA-001 — establish Definition of Ready: authorized scope, baseline, owner/requirements, trust boundaries, dependencies, test target, stop gates and reviewable acceptance

**Rule:** MUST establish Definition of Ready: authorized scope, baseline, owner/requirements, trust boundaries, dependencies, test target, stop gates and reviewable acceptance.

**Required evidence:** Reviewer verifies no unresolved blocker is silently converted into approval.

## STD-QA-002 — establish Definition of Done: requirements fulfilled, protected work preserved, reviewable diff, negative tests and actual evidence at authorized scope, open risks explicitly gated

**Rule:** MUST establish Definition of Done: requirements fulfilled, protected work preserved, reviewable diff, negative tests and actual evidence at authorized scope, open risks explicitly gated.

**Required evidence:** Record checks run, failures/skips, approvals and downstream work; no fabricated PASS.

## STD-QA-003 — review privilege and tenancy, failure/recovery, tests, compatibility, sensitive data, migrations, UI consistency and docs

**Rule:** MUST review privilege and tenancy, failure/recovery, tests, compatibility, sensitive data, migrations, UI consistency and docs. Never weaken tests to pass.

**Required evidence:** Gate release on current evidence and separate irreversible actions; numerical thresholds require approval.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
