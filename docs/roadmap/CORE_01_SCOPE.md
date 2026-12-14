# CORE-01 scope proposal: account identity and lifecycle

Status: accepted by the owner within private development scope on 2026-12-15, with the two draft decisions below confirmed. Execution and validation were carried out as recorded in the findings section; the [task register](TASK_REGISTER.md) holds the acceptance and its qualifications.

## Authority and gates

- Task: CORE-01, Phase D, hard dependency DB-01 (accepted within private development scope on 2026-12-09).
- Gate G-09 is approved (DEC-042). The register states that CORE-01 still needs its own authorization.
- Requirements: FR-AUTH-001, FR-USER-001 to FR-USER-004; use cases UC-001 to UC-003.
- Threats: TH-AUT-008, TH-AUT-009, TH-AUT-010, TH-DAT-006.
- Identity policy: [DEC-041 and DEC-042](../DECISION_REGISTER.md); [identifier policy ID-01](CORE_DES_01_DECISION_REGISTER.md).

## Objective

Account uniqueness, status, reservation and reuse workflow, authorized administration, and safe projections for the Core user record.

## Already present in the repository (verified by reading the migrations and controllers)

- `users`, `account_identifiers` and `account_passwords` tables (migrations 2026_12_09_000001 to 000003), with RESTRICT foreign keys.
- Administrator-created accounts, status changes and bulk deactivation (`UserController`), guarded by the authorization guard (DEC-029) and retried on deadlock (DEC-062 retry work).
- Canonical username and email uniqueness is enforced by the unique key `uq_ai_claim` on `account_identifiers` (`kind`, `reserved_value`), not on `users`.

These items are not accepted under CORE-01. They are listed so the owner can see what CORE-01 would verify rather than rebuild.

## Proposed bounded scope

1. Confirm the account identifier rules against ID-01: ASCII username, case-insensitive ASCII email, and reservation of deactivated identifiers.
2. Verify the reservation workflow: a deactivated account's identifiers stay reserved and are released only by an administrator, with an audit record (DEC-041/042).
3. Verify safe projections: the user list and detail views expose no password hash, token or internal identifier beyond what the administrator needs.
4. Verify collision behaviour: a duplicate username or email fails safely with a generic, non-enumerating message where the policy requires it.
5. Add or extend tests for each case above. No schema change is proposed unless a verified gap requires one, and any such change needs separate owner approval.

## Exclusions

- Authentication, sessions and password reset (CORE-02).
- Roles, permissions and assignment (CORE-03).
- Self-registration, invitations and public account flows (not adopted: DEC-041/042).
- Plugin-owned user data.

## Owner decisions (confirmed 2026-12-15)

- Username length: draft 3 to 32 characters (ID-01 value). DEC-041 leaves the length undecided. Current code accepts 3 to 64 (`UserController`), so adopting 32 requires a validation change.
- Reservation release: draft administrator-only, with no time limit and an audit record. ID-01 does not adopt the 90-day two-party release.

## Findings from the first execution step (2026-12-15)

- Existing tests cover duplicate username refusal (`AdminFeatureTest`), duplicate claim refusal by the database (`LoginTest`), retired identifiers cannot sign in (`LoginTest`), and email sign-in in any case (`LoginTest`).
- New tests (`CoreIdentityLifecycleTest`, 2 tests passed on psd_test_db): a deactivated account keeps its active username claim, and another account cannot claim that username.
- Gap (closed 2026-12-15): no administrator release path existed. Now `POST /admin/users/{user}/identifiers/release` (permission `core.user.status.manage`) releases a deactivated account's active claims: status `released`, `released_at` set, `reserved_value` cleared (the unique key allows NULL), canonical value kept, audited as `identifier.released`. An active account is refused. Covered by `AdminIdentifierReleaseTest` (3 tests). A "Release username and email" button now appears on the user detail page for deactivated accounts when the viewer has `core.user.status.manage`. The button asks for confirmation first. The Vue build succeeded (2026-12-15); the browser check of the button was not run.
- Gap (closed 2026-12-15): username maximum changed from 64 to 32 characters on account creation (`UserController`), matching the draft answer. Existing accounts are not revalidated.
- Note: `STATUS_RETIRED` is still set only by tests.
- Not yet verified: projections omit the password hash and tokens, and non-administrators cannot change status or release identifiers.

## Validation cases (proposed)

- Duplicate username and duplicate email, case-insensitive, are refused.
- A deactivated account's identifiers cannot be reused until an administrator releases them, and the release is audited.
- A non-administrator cannot change status or release an identifier (server-side check).
- Projections omit the password hash and tokens.
- Failure paths leave the user record unchanged.

## Acceptance

Explicit owner acceptance after review. This scope does not itself accept any part of CORE-01.
