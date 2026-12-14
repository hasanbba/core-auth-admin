# CORE-02 scope proposal: authentication and session security

Status: accepted by the owner within private development scope on 2026-12-15, with qualifications recorded in the [task register](TASK_REGISTER.md). The owner-confirmed decisions below apply; the validation results are in the sections that follow.

## Authority and gates

- Task: CORE-02, Phase D. Hard dependency CORE-01, accepted within private development scope on 2026-12-15.
- Gate consumer: G-09 (approved, DEC-042).
- Requirements: FR-AUTH-001 to FR-AUTH-006, FR-SEC-002; use case UC-001.
- Threats: TH-AUT-001 to TH-AUT-007, TH-AUT-011, TH-AUT-012.
- Identity policy: ID-02 (password parameters, accepted DEC-058), ID-03 (session lifetime, DEC-041/042), ID-04 (reset and assurance, DEC-041/042).

## Objective

Password verification, approved login and recovery flows, generic error responses, throttling, session lifecycle, and CSRF protection.

## Already present in the repository (verified by reading the code)

- Login (`LoginController`): per-account and per-address rate limits, a lockout window, session regeneration on successful sign-in, session invalidation on logout, and remember-me disabled (`remember = false`).
- Password reset (`PasswordResetController`): per-address request limit and time-limited, hashed, single-use tokens stored in `password_reset_tokens`. Unknown addresses get the same response as known ones (test `PasswordResetTest`).
- Password hashing: Argon2id by default with 64 MiB, time 3, threads 1; legacy bcrypt is rehashed on sign-in (ID-02).
- Session storage: database sessions with a RESTRICT foreign key (DEC-062). Session lifetime is 120 minutes (`config/session.php`, `SESSION_LIFETIME`), matching the ID-03 inactivity timeout.
- Existing tests: `LoginTest`, `PasswordResetTest`, `SessionForeignKeyTest`.

These items are listed so the owner sees what CORE-02 would verify rather than rebuild.

## Findings from read-only review (2026-12-15)

- Session revocation exists in code: `User::revokeSessions()` is called by the self password change (keeps the current session), the administrator password reset (all sessions), and the password reset flow (all sessions). No test verifies these effects. No email change path was found in this review, so item 6 below covers only the password paths for now.
- CSRF: Laravel's default web middleware applies; no explicit configuration or test in the repository verifies that a request without a valid token is refused.
- Reset-token lifetime and throttling thresholds were not checked against ID-04 in this review.

## Validation added (2026-12-15)

- `Core02RequestSecurityTest` (3 tests, psd_test_db): `revokeSessions()` keeps only the given session and does not touch other users' sessions; without a keep identifier it removes all of the user's sessions; a state-changing request without a CSRF token returns 419. The CSRF test switches the environment to `local` for one request, because the framework skips request-forgery checks in unit tests.
- HTTP paths that call the revocation are already covered by existing tests: self password change (`AdminFeatureTest::test_self_password_change_signs_out_other_sessions`), administrator reset (`AdminFeatureTest`, sessions of the target removed), and password reset (`PasswordResetTest::test_valid_token_sets_a_new_password_and_signs_out_other_sessions`). An earlier note in this document said these were untested; that was incorrect.
- Full suite: 215 tests passed on psd_test_db.

## Proposed bounded scope

1. Verify the sign-in negatives: a wrong password, an unknown account and a locked account produce the same generic message, and timing does not reveal account existence.
2. Verify throttling: repeated failures trigger the account and address limits, and a success clears the account limit.
3. Verify session fixation protection: the session identifier changes on sign-in, and the old identifier is no longer valid.
4. Verify logout: the server-side session is removed, and the old cookie cannot be reused.
5. Verify CSRF on every state-changing admin and account route. This is not yet verified by a test in the repository.
6. Verify password or email change revokes the user's other sessions (ID-03). This was recorded as a requirement; the code path has not yet been verified.
7. Verify the reset-token lifetime against ID-04 (30 minutes). The current value is defined in code and has not been checked against ID-04 in this review.
8. Add or extend tests for each item that is not yet covered. No schema change is proposed unless a verified gap requires one, and any such change needs separate owner approval.

## Exclusions

- Multi-factor authentication and WebAuthn (not adopted for this release, DEC-056).
- Assisted recovery and recovery custodians (CAP-02 remainder, next release).
- Self-registration and invitations (not adopted, DEC-041/042).
- Session revocation epochs and cross-worker revocation (PHY-05, identity support work).

## Owner decisions (answered 2026-12-15)

- Session: 120 minutes inactivity as in ID-03; unlimited concurrent sessions. No change.
- Reset token lifetime: 30 minutes, as in ID-04. Code changed from 60 to 30 minutes (`PasswordResetController::TOKEN_LIFETIME_MINUTES`); test `test_a_new_reset_token_lasts_thirty_minutes` added.
- Login throttling: keep the current code values (5 attempts per account, 30 per address, 15-minute lockout). Reset request limit (5 per address per 15 minutes) unchanged.

## Validation cases (proposed)

- Wrong password, unknown account and locked account return the same message.
- Repeated failures are throttled per account and per address; a success clears the account limit.
- Sign-in regenerates the session identifier; the old identifier is rejected afterwards.
- Logout removes the server-side session; the old cookie gives no access.
- A state-changing request without a valid CSRF token is refused.
- Password or email change ends the user's other sessions.
- A reset token is single-use and expires within the approved lifetime.

## Acceptance

Explicit owner acceptance after review. This scope does not accept any part of CORE-02.
