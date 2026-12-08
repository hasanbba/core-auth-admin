# AI AGENT AND CHANGE MANAGEMENT STANDARDS

**Scope and rationale:** Governance, Git and integrity evidence. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-013. See the [standards index](README.md) for classifications and rule exceptions.

## STD-QA-004 — honor user authorization, workspace boundaries and existing changes

**Rule:** MUST honor user authorization, workspace boundaries and existing changes. Inventory and hash protected paths before and after governed work where feasible; record unexpected absence without guessing cause or recreating evidence.

**Required evidence:** Compare actual snapshots and distinguish historical discrepancies from new diffs.

### DEV-LOCAL-03-R1 authorization record

The Project Owner authorized evidence recovery and documentation reconciliation for DEV-LOCAL-03-R1. DEV-SEC-01 was approved for the specific DEV-LOCAL-02 private local bootstrap only. Its original approval text and control execution record remain unavailable; do not extend its residual-risk acceptance to future local development, deployment, plugin execution, production operations, or unrelated activity. No technical execution or workspace integration is covered by DEV-LOCAL-03-R1. See the [R1 report](../roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md) and [evidence inventory](../roadmap/dev-local-03/EVIDENCE_INVENTORY.md).

## STD-QA-005 — use reviewable incremental Git history once authorized, isolate unrelated changes, protect secrets and retain lock files

**Rule:** MUST use reviewable incremental Git history once authorized, isolate unrelated changes, protect secrets and retain lock files. Initialization, publishing and destructive operations need separate approvals.

**Required evidence:** Review intended diff, evidence and approved target; never use history edits to conceal scope.

## STD-QA-006 — document exceptions with stable record, exact rule, scope, reason, compensating control, owner, expiry/review and verification

**Rule:** MUST document exceptions with stable record, exact rule, scope, reason, compensating control, owner, expiry/review and verification. No implied policy exception or silent requirements change.

**Required evidence:** Check explicit authority before applying exception and revisit at expiry.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).


### DEV-LOCAL-03 acceptance reconciliation

Owner accepted DEV-LOCAL-02 private Laravel skeleton v13.11.0 and framework v13.45.0 with 77 runtime and 33 development dependencies. DEV-SEC-01 applies only to the approved local operation. PRE-01 acceptance remains pending, WEB-01 deferred, PRE-02/PRE-03/PSD-010 retain existing gates, and DEC-014 remains mandatory and pending. Recursive filesystem, effective ACL and reparse verification is mandatory before integration.

[Evidence, limits and integration gates](../roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md).
