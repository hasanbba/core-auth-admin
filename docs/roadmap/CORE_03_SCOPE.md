# CORE-03 scope proposal: roles, permissions and assignment-bound scopes

Status: scope approved by the owner on 2026-12-15 (scope only). Implementation was authorized and completed on 2026-12-15 (see Implementation evidence). The owner accepted CORE-03 within private development scope on 2026-12-15, with the qualifications recorded in the [task register](TASK_REGISTER.md). Gate G-10 is not recorded as satisfied by this acceptance.

## Authority and gates

- Task: CORE-03, Phase D. Hard dependencies: CORE-02 (accepted within private development scope on 2026-12-15) and DES-03 (accepted on 2026-12-14 for the protected authority policy; the exact protected capability catalogue is still open).
- Gate consumer: G-10. G-10 remains open until the protected catalogue is confirmed.
- Decisions and standards: DEC-020, DEC-022, STD-QA-001, STD-TST-001, STD-AUTHZ-001, STD-AUTHZ-003.
- Requirements: FR-ROLE-001, FR-ROLE-002, FR-PERM-001 to FR-PERM-006, BR-007; use cases UC-002, UC-003, UC-004, UC-008, UC-009, UC-022 to UC-024, UC-030, UC-031, UC-034 to UC-037, UC-041.
- Threats: TH-ACZ-001, TH-ACZ-002, TH-ACZ-003, PT-07, TH-ACZ-007 to TH-ACZ-009, TH-ACZ-012 to TH-ACZ-014. Risk: R-02.
- Open items in the register: OD-005, OD-007.
- Register note (2026-12-15): CAP-01 role catalogue, CAP-02 slice 1 and the authorization guard exist in code ahead of this task. They are not accepted under CORE-03.
- Register acceptance: cross-assignment, stale-browser and deferred-revocation requests are denied; a required absent provider fails safely; explicit owner acceptance after review.

## Objective

Flat roles, permissions bound to the same assignment and scope, guarded delegation, and fresh revocation on every affected entry point. Direct user grants are disabled, and no branch requirement applies.

## Already present in the repository (verified by reading the code)

- `Authorizer::can()` (`app/Authorization/Authorizer.php`) returns true only when an active assignment links the user to an active, non-deleted role that grants an active permission within an active resource scope. The check is one query against `role_assignments`, `roles`, `resource_scopes`, `role_permissions` and `permissions`.
- `AppServiceProvider` routes every `can:` check and `Gate::allows` through `Authorizer` via `Gate::before`, so a capability check is decided by the database on each request (no cached grant).
- Tables exist by migration: `role_assignments`, `resource_scopes`, `admin_delegations` (2026-12-09 migrations 000008, 000009, 000011), and the DES-01 physical schema (DEC-062).
- `UserController` grants and revokes roles through `role_assignments`, with the Super Admin continuity lock and the guard transaction (CORE-04 items listed in its scope).
- `RoleController` enforces protected role and permission rules (see [CORE-04 scope](CORE_04_SCOPE.md)).

## Findings from read-only review (2026-12-15)

- Every role grant uses one default scope: `UserController` reads `ResourceScope::query()->firstOrFail()` (around line 596). No code path chooses a scope per assignment, so "assignment-bound scope" is not yet implemented in the sense of FR-PERM and BR-007.
- Direct user grants: no route or column for direct per-user permission was found in `app/`. The rule "direct user grants disabled" is therefore met by absence, but no test asserts it.
- Stale browser and deferred revocation: revocation is written as a status change (`RoleAssignment::STATUS_REVOKED`). Because `Authorizer` reads the live row on each request, a revoked assignment is denied at the next request. No test was found that performs this across two sessions. CORE-02 session revocation is a separate control.
- The register states "a required absent provider fails safely". No provider concept was identified in this review. The meaning must be confirmed.
- Two entry points were not checked in this review: plugin routes and the CSV role import (`RoleCsvImport`). Their use of `Authorizer` must be confirmed before scope approval.

## Proposed bounded scope

1. Confirm the protected capability catalogue (DES-03) with the owner. Without it, no protected flag may be enabled and G-10 stays open. This is the first decision.
2. Decide the scope model: keep the single default scope, or bind each assignment to a scope selected by the grantor (requires an owner decision and possibly a schema change, which needs separate approval).
3. Verify "direct user grants disabled": no route, form or table path grants a permission to a user without a role. Add a test for each entry point that could.
4. Verify cross-assignment denial: a permission granted through one assignment does not grant access in another scope, using the `Authorizer` query.
5. Verify stale-browser and deferred revocation: after revocation, a request from an already signed-in browser is denied on its next capability check; add a test that performs the revocation between two requests.
6. Verify guarded delegation: `admin_delegations` cannot exceed the delegator's own permissions (over-grant denial).
7. Verify fail-safe behaviour for an absent required provider once the owner defines the provider.

## Exclusions

- Branch requirement (not in this release).
- Dual control, custodians and WebAuthn (CAP-02 remainder, next release).
- Super Admin and client administration (CORE-04).
- Audit redaction and safe errors (CORE-05).
- Plugin write locks and plugin lifecycle (PL-01).
- Session revocation epochs (PHY-05).
- Any schema change or migration without separate owner approval.

## Owner decisions (answered 2026-12-15)

- Scope model: this release keeps one default scope for all role grants. Assignment-bound scopes are not part of this release and need a separate decision and approval if wanted later. No schema change is proposed.

- OD-001 break-glass (owner answer, 2026-12-15): not in this release. No emergency direct-access path is in scope.
- OD-006 role disable or removal (owner answer, 2026-12-15): a role that still has active users cannot be disabled or removed. The change is refused until those users are removed from it. Verified on 2026-12-15 after acceptance: the rule was enforced for Trash and purge only. Disable (single update and bulk) was not refused, which was a gap against OD-006. The owner then decided that disable must be refused too, and the gap was closed the same day: `RoleController::update` and `RoleController::bulkStatus` refuse disabling a role with active users. Tests in `Core03RoleAuthorityTest` cover the single update and the bulk action, plus a positive control for an unused role. The CORE-03 acceptance on the register was recorded before this fix.
- OD-007 direct user grants (owner answer, 2026-12-15): remain disabled by default in this release. Enabling them needs a separate decision.
- DES-03 protected capability catalogue (owner answer, 2026-12-15): only the two capabilities already protected in code stay protected, `core.audit.read` and `core.settings.protected.write`. The register's DES-03 status and G-10 are not updated by this note; that needs a separate record.

## Open decisions for the owner

- None on the protected catalogue for this scope. The candidates below were not chosen and stay unprotected.
- "Required absent provider" (owner answer, 2026-12-15): when a required provider is absent, the action is refused (fails closed). The service does not fall back to a role default.
- OD-005 and OD-007, as listed in the register, which were not read in this review.

## Protected catalogue review (draft given to owner; owner answer recorded above)

Protected in code today (DEC-060 and `RbacSeeder::PROTECTED`):

- `core.audit.read`: held only by the protected Super Admin role.
- `core.settings.protected.write`: held only by the protected Super Admin role.

Candidates the owner may want to protect (not in code; no decision recorded):

- `core.role.define` and `core.role.assign`: could change who holds administrator authority, so they relate to last-administrator continuity.
- `core.user.status.manage`: can deactivate administrators, so it relates to the same continuity rule.

Plugin keys (`plugins.view`, `plugins.manage`) are not protected in the current code (DEC-060 item 1).

## Validation cases (proposed)

- A user without an active assignment to a role holding the capability is refused, including after the assignment is revoked, on the next request.
- A permission granted in one assignment is refused in another scope.
- No route grants a permission directly to a user without a role.
- A delegation cannot grant permissions the delegator does not hold.
- A required absent provider causes a safe refusal, not an allow.

## Implementation evidence (2026-12-15, owner authorized implementation)

- Over-grant denial added to `UserController`: `grantRole` and `revokeRole` now refuse unless the acting administrator holds every permission of the role (`assertActorHoldsRolePermissions`). Refusals are audited as `authority.denied` with reason `over_grant` or `over_revoke`. Before this change, a holder of `core.role.assign` alone could grant the protected Super Admin role, or revoke it from another administrator.
- Tests in `tests/Feature/Core03RoleAuthorityTest.php` (6 tests): over-grant refused; grant of held permissions allowed; mixed role refused; over-revoke refused; no route for a direct permission grant (404); a revoked role is refused on the next request.
- Full suite on `psd_test_db`: 221 of 221 pass (215 before, plus these 6).
- Not covered and not implemented: `admin_delegations` has a table (migration 000011) but no model or code uses it, so guarded delegation is not implemented. The "required absent provider" rule has no provider concept in code, so no test exists for it. The cross-scope case is not tested because only one default scope exists. The stale-revocation test runs within one test process and does not use a second real browser session; the per-request check is in `Authorizer`.

## Post-acceptance review and fixes (2026-12-15)

An independent read-only review by a sub-agent (requested by the owner) found these issues after acceptance. Items fixed on 2026-12-15 are marked:

- Permission-edit escalation (important), fixed: `RoleController::update` and `store` now refuse adding a permission the actor does not hold (`authority.denied`, reason `permission_escalation`). Test: `Core03RoleAuthorityTest` (3 new tests).
- Race between the over-grant and OD-006 checks and their writes (important), fixed by design: the checks now run inside the guard transaction after `lockAndBump()`, and audit runs after the transaction. The fix is not proven by a concurrency test; the suite runs in one process.
- CSV role import escalation (important), fixed on 2026-12-15 by owner decision: preview marks a row that grants an unheld permission as an error, and `RoleCsvImport::apply()` re-checks under the guard lock, writes nothing, and audits `authority.denied` when a row fails. Tests: two CSV tests in `Core03RoleAuthorityTest`.
- Continuity checks (`assertManageCapabilityRemains` and `assertManageCapabilityRemainsWithout`), fixed on 2026-12-15 by owner decision: now run inside the guard transaction after `lockAndBump()`.
- Direct-grant route test, strengthened on 2026-12-15 by owner decision: it inspects the route table for any URI containing "permission", instead of accepting a 404.
- Unverified: whether deactivating a user revokes their sessions.

## Acceptance

Explicit owner acceptance after review. This scope does not accept any part of CORE-03 and does not unblock CORE-03, CORE-04, CORE-05 or V-CORE.
