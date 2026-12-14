# CORE-04 scope proposal: Core Super Admin and client administration

Status: scope approved by the owner on 2026-12-15 (scope only). Implementation is not authorized, and no implementation, test or acceptance is recorded by this document. Hard predecessor CORE-03 is accepted within private development scope (2026-12-15). The task stays BLOCKED for acceptance until gate G-10 and the owner decide.

## Authority and gates

- Task: CORE-04, Phase D. Hard dependency CORE-03 (roles, permissions and assignment-bound scopes), currently BLOCKED in the register.
- Gate consumer: G-10.
- Decisions and standards: DEC-026, STD-QA-001, STD-TST-001, STD-AUTHZ-002.
- Requirements: FR-CSA-001 to FR-CSA-003, FR-CLIENT-001 to FR-CLIENT-003; use cases UC-002, UC-003, UC-005, UC-034, UC-035.
- Threats: TH-ACZ-004, TH-ACZ-005, TH-ACZ-006, TH-DAT-007. Risks: R-02, R-03.
- Register acceptance: concurrent removals cannot eliminate the last administrator; over-grant and cross-installation operations are denied; explicit owner acceptance after review.

## Objective

Protected Super Admin role, bounded delegation, client administration that cannot gain issuer, server or framework authority, and continuity of the last effective administrator.

## Already present in the repository (verified by reading the code)

- Protected Super Admin role (`Role::SUPER_ADMIN = 'super_admin'`). `RoleController` refuses to deactivate it or remove any of its permissions (messages "must stay active" and "must keep every permission").
- Protected permissions: a protected permission can be held only by the Super Admin role (`RoleController`, around line 280–293).
- Last active Super Admin continuity: `UserController::assertSuperAdminRemains()` checks the locked set of active Super Admins (`lockedActiveSuperAdminIds()`). It applies to single status change, bulk deactivation, and role revocation. The check runs inside the authorization guard transaction (CAP-02 and PHY-04 work).
- Permissions are seeded in `RbacSeeder`, including `core.settings.protected.write` and `core.audit.read`.

These items are listed so the owner sees what CORE-04 would verify rather than rebuild.

## Findings from read-only review (2026-12-15)

- No code, route or table for "client administration" was found by searching `app/` for "client" and "tenant". The only "client" matches are in branding file handling. The meaning of "client operator" in DEC-026 and FR-CLIENT-001 to 003 has not been checked against the authoritative documents in this review and must be confirmed first.
- Concurrent removal of the last Super Admin is protected by row locks in code. No test that runs two concurrent removals was found; the existing continuity tests are sequential. Concurrency evidence depends on the same retry and lock limits recorded for DEC-062 (PHY-04).
- No cross-installation scope exists in the code reviewed. The register requires it to be denied; this cannot be verified until the scope model is defined.
- Delegation of roles to other administrators is covered by CAP-02 slice 1 (self-grant and self-revoke refused). Bounded delegation beyond that is part of CAP-02 remainder, which the owner placed in the next release.

## Proposed bounded scope

1. Record the owner-confirmed meaning of "client operator" (see Owner decisions below). No code is written before this scope is approved.
2. Verify the protected Super Admin role: it cannot be deactivated, edited, or stripped of permissions through any role route (update, bulk, purge, CSV import), as checked by reading `RoleController`.
3. Enumerate every path that can remove an administrator (the review checked status change, bulk status change and role revocation; any others, such as user purge or deletion, must be found first), and verify the last-administrator rule on each, with a test.
4. Add a concurrency test: two competing removals of the last two Super Admins must leave at least one active administrator. Owner decision (2026-12-15): put it in a separate test class that runs against `psd_test_db` only, without the RefreshDatabase transaction, using two database connections. It must refuse to run unless the connection database is `psd_test_db`, and it must clean up its own rows.
5. Verify that a client operator cannot grant themselves issuer, server or framework permissions (over-grant denial).
6. Verify cross-installation denial only if the owner defines an installation scope in this release; otherwise record it as not applicable.

## Owner decisions (answered 2026-12-15)

- "Client operator" means the FR-CLIENT client administrator.
- FR-CLIENT-001 and 002 (organization profile, client-owned settings and configuration) are in this release. FR-CLIENT-003 (client capability delegation) is deferred; its catalogue is still pending.
- Concurrency test: a separate test class on `psd_test_db` only, without the RefreshDatabase transaction, with two database connections (see scope item 4).

## Exclusions

- FR-CLIENT-003 client capability delegation (deferred by owner decision above).
- Dual control and custodian approval (CAP-02 remainder, next release).
- Plugin lifecycle and plugin write locks (PL-01).
- Session revocation epochs (PHY-05).
- Any change to the physical schema or migrations (needs separate owner approval).
- Audit redaction and safe errors (CORE-05).

## Open decisions for the owner

- Definition of "client operator" and "client administration" (see finding above). This must be answered before implementation. Findings from the sources (read 2026-12-15):
  - DEC-026 does not define "client operator". It covers architecture, identity and continuity; it says the exact protected catalogue is still open.
  - FR-CLIENT-001 (SRS): authorized client administrators manage the organization profile and client-owned settings in their own installation; another installation's profile must not be readable or changeable.
  - FR-CLIENT-002: validate and authorize client branding, contact and enabled-plugin configuration changes, with audit.
  - FR-CLIENT-003: delegate configurable client capabilities. Its catalogue is still pending (traceability matrices: "catalog pending", status NOT IMPLEMENTED).
  - USE_CASES.md describes a "client operator" only in licensing scenarios (issuing or applying an artifact), not in administration.
  - Owner decision (2026-12-15): in CORE-04, "client operator" means the client administrator of FR-CLIENT-001 to 003 (administrator of one installation). The licensing "client operator" is a separate role and is outside CORE-04.
- None on the concurrency test method (owner decided; see scope item 4).
- Whether cross-installation denial is in scope for this release.

## Validation cases (proposed)

- The protected Super Admin role cannot be deactivated, edited, or stripped of permissions through any route.
- Each administrator-removal path refuses when it would leave no active Super Admin.
- Two concurrent removals of the last two administrators leave at least one active administrator.
- A client operator cannot grant issuer, server or framework permissions to anyone, including themselves.
- Cross-installation operations are denied (only if the owner confirms the scope).

## Acceptance

Explicit owner acceptance after review. This scope does not accept any part of CORE-04 and does not unblock CORE-04, CORE-05 or V-CORE.
