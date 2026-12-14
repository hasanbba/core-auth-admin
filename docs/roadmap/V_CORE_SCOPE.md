# V-CORE Scope Proposal

Status: SCOPE APPROVED by the owner on 2026-12-15. V-CORE ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, with the qualifications listed in sections 10 and 11. Approved changes are limited to section 4. Gate G-11 remains a separate owner review.

Written for: the project owner, to approve, change or hold the V-CORE scope before any verification work starts.

Task: V-CORE, "Verify Core security and concurrency" (docs/roadmap/TASK_REGISTER.md, V-CORE section). Register status: BLOCKED until a separate owner scope approval and owner acceptance.

## 1. Predecessor status

| Task | Status (owner, 2026-12-15, private development scope) |
|---|---|
| CORE-01 | Accepted within private development scope |
| CORE-02 | Accepted within private development scope |
| CORE-03 | Accepted within private development scope, with qualifications (guarded delegation not implemented) |
| CORE-04 | Accepted within private development scope (G-10 decided) |
| CORE-05 | Accepted within private development scope, with qualifications |

The hard dependency CORE-05 is accepted. V-CORE still needs its own approved scope. Owner acceptance of V-CORE is a separate step.

## 2. Purpose

Independently check three Core security properties under concurrency and session change:

1. Revocation race: a revoked role or deactivated account must stop granting access on the next decision.
2. Claim race: two accounts must not hold the same identifier (username) at the same time.
3. Last-admin race: the last active Super Admin must not be removed by two simultaneous requests.

## 3. Current evidence (read from the repository, not re-run)

| Property | Existing test | What it proves | Gap |
|---|---|---|---|
| Last-admin race | tests/Feature/Core04ConcurrencyTest.php | Two connections; guard lock held by the first; second blocks (MariaDB error 1205); after commit the second request is refused | Runs only on MariaDB; one scenario only |
| Revocation | Core03RoleAuthorityTest: "revoked role stops granting access on the next request" | Sequential: revoke, then next request denied | No concurrent revoke-while-request test |
| Deactivated session | tests/Feature/DeactivatedSessionTest.php; owner browser check | Open session refused after deactivation (sequential) | No concurrent case |
| Identifier claim | AdminIdentifierReleaseTest, CoreIdentityLifecycleTest | Retained username not reclaimable; release only by permitted admin | No concurrent two-claim test found |

Conclusion of this review: the last-admin race has a concurrency test. The revocation race and the claim race have only sequential tests so far. Nothing in this proposal states that a control is effective until V-CORE tests run and pass.

## 4. Proposed scope (for approval)

### 4.1 Revocation race (target: psd_test_db only)
- Fixture: one Super Admin (holder) and one client administrator with a role that grants a capability.
- Connection A: starts a request to a protected route; holds an open transaction or a lock point.
- Connection B: revokes the role or deactivates the account and commits.
- Expected: A's next authorization decision after B's commit is denied. Denials are recorded as authority.denied.
- Negative: revoking an unrelated role must not change A's access.

### 4.2 Claim race (target: psd_test_db only)
- Fixture: one free username.
- Two connections try to create or claim the same identifier at the same time.
- Expected: exactly one commit succeeds; the other fails with a unique-key or validation refusal. The database unique constraint uq_ai_claim on account_identifiers is the check under test, not application code alone.
- Negative: a retained (deactivated) username cannot be claimed by a second account.

### 4.3 Last-admin race (existing, re-verify)
- Re-run the existing two-Super-Admin concurrency test and confirm the result is repeatable (run N times). No change to the test assertions.

### 4.4 Entry-point review (read-only)
- List routes and controllers that change roles, permissions, identifiers, status or sessions. Confirm each uses the server-side authorization path. Record the list as evidence.

### 4.5 Two-session check
- Repeat the owner's two-browser method only if the owner asks for it. Not part of the automated scope by default.

## 5. Exclusions

- No production data, client data or real credentials. Test users are created and removed by the tests on psd_test_db only.
- No connection to psd_db (owner-managed) for writes. No DDL, no grants, no migrations.
- No server (code.itassistancebd.com) work, no hosts-file or service changes, no deployment.
- No assumption that an unverified control is effective. Items not covered by a passing test stay listed as open.
- Adjacent tasks (for example UI-03, PLU or CAP tasks) stay out of scope.
- The audit denial gap (403 from route middleware not written to audit) is not part of V-CORE unless the owner adds it.

## 6. Environment and safeguards

- Database: psd_test_db only. Before any run, load the test env file into the process only and check that DB_DATABASE equals psd_test_db. Remove leftover DB_* variables before any run against psd_db.
- PHP: C:\newserver\xampp2\php\php.exe (8.4.27) through .\scripts\php.ps1.
- Credentials are never printed or written to documents.
- Concurrency tests use a second connection with a short lock-wait timeout, and must refuse to run unless the database name is psd_test_db.

## 7. Governance mapping

- Gate G-11 (Fresh next-decision revocation, correct assignment scope and protected admin negative evidence): PENDING. V-CORE would supply evidence for G-11; G-11 acceptance is a separate owner review.
- Threat IDs and risks are those listed in the V-CORE register entry (TH-AUT, TH-ACZ, TH-DAT, R-01 to R-11). The mapping above does not change any threat status.

## 8. Acceptance criteria (proposed)

1. Revocation race: after the revoke commit, the next decision in the other connection is denied in every repeated run.
2. Claim race: exactly one of two simultaneous claims succeeds in every repeated run; the other is refused without partial rows.
3. Last-admin race: the existing test passes in every repeated run; at least one active Super Admin remains.
4. Entry-point list is complete for the listed routes and attached as evidence.
5. Full suite run on psd_test_db with actual pass/fail counts reported. Skipped tests are reported as skipped.
6. Evidence record in docs/roadmap with exact target, results, failures and remaining gaps. No secrets.
7. Owner review and explicit acceptance. Until then the register status stays BLOCKED or changes only to "Verification in progress".

## 9. Open decisions for the owner

1. Approve this scope as written, or change it.
2. Include the audit denial gap (route 403 not audited) in V-CORE, or keep it as a separate task.
3. Number of repeats for the race tests (proposed: 10 runs each).

Recommended: approve the scope with the repeat count of 10 and keep the audit denial gap as a separate task.

## 10. Execution evidence (2026-12-15)

Target: psd_test_db only (MariaDB), checked with DB_DATABASE before each run. Scratch PHPUnit config (same as phpunit.xml without the SQLite override). No production or client data. No DDL, grants or migrations run.

| Check | Result |
|---|---|
| tests/Feature/VCoreRaceTest.php (new, 2 tests: revocation race, claim race) | Passed 10 of 10 runs (8 assertions each) |
| tests/Feature/Core04ConcurrencyTest.php (last-admin race, existing, unchanged) | Passed 10 of 10 runs (8 assertions each) |
| Full suite `tests` | 271 of 271 passed, 1051 assertions |

What the new tests prove:
- Revocation race: a revocation inside an uncommitted transaction (guard lock held) is not visible to a second connection (the viewer keeps access). After commit, the next request on the second connection is refused with 403.
- Claim race: two connections insert the same username claim. The competing insert waits on the uncommitted unique key (lock wait, MariaDB 1205). After the first commit it fails as a duplicate (1062). Exactly one claim row remains.

Qualifications (not yet accepted):
- The revocation test checks one interleaving (uncommitted revoke, then commit). It is not a blocking race: MariaDB reads are not blocked by the guard lock. The test shows no premature denial and no dirty read.
- The claim test checks the database unique key directly, not the HTTP registration or user-creation path. Application code paths are not raced in this proof.
- Section 4.4 (entry-point review) and section 4.5 (two-session browser check) are not done in this record. They remain open.
- The audit denial gap (route 403 not audited) is unchanged and is not covered by V-CORE.
- Fixture note: in the revocation test, a 403 after commit is only a response when exception handling is restored; this was corrected before the final runs.

Status: evidence recorded. Owner acceptance of V-CORE is not given. Changes are uncommitted in the working tree (committed only on the owner's "commit this").

## 11. Entry-point review (scope 4.4, read-only, 2026-12-15)

Method: route list from `artisan route:list --json` (read only; no database writes, no code changes). Scope: every state-changing route and every route without a permission gate.

Result summary:
- Admin area: 39 routes. All admin GET routes carry a `can:` gate. Every state-changing admin route carries `auth` plus a `can:` capability (core.role.define, core.role.assign, core.user.create, core.user.update, core.user.status.manage, core.settings.write, plugins.manage). Controllers add their own authorization checks as well (see tests in section 3).
- Self-service account routes (`account/*`, `logout`): `auth` only. They act on `$request->user()` only; no user id is taken from input.
- Guest routes (`login`, `forgot-password`, `reset-password`): `guest` only, by design.
- `PUT storage/{path}` and `GET storage/{path}` (framework served-disk routes for the private local disk): the framework checks a valid signed URL before reading or writing. Not a gate bypass; no app code in this path.
- `GET branding/{filename}`: public by design. It serves only the logo/favicon file currently set in settings (BrandingTest: unknown filenames 404).

Finding requiring owner decision (not changed):
- `GET /_inertia/devtools/entries` and `/_inertia/devtools/entries/{id}` are registered without `auth`. The Inertia package enables them only when `config('inertia.devtools.enabled')` is null and the app environment is `local` (vendor/inertiajs/inertia-laravel/src/DevTools/DevTools.php). The current dev environment is APP_ENV=local, so these routes exist here. If a server ever runs with APP_ENV=local, or with the setting enabled, request data could be exposed without login. AGENTS.md forbids exposing diagnostic endpoints without approval.
- Recommended: set `inertia.devtools.enabled` to false explicitly for the production target and verify with `route:list` at upload time. This is a configuration change and needs owner approval; it was not made.

Gaps (unchanged): none new. Route 403 denials from `can:` middleware are still not audited (see CORE-05 qualifications).

Status: review evidence recorded. No owner acceptance of V-CORE is implied.

## 12. Follow-up: DevTools disabled (2026-12-15, owner decision)

- config/inertia.php added (copy of the package default) with `devtools.enabled` fixed to false. The environment variable is no longer read for this setting.
- Verified: `artisan route:list` shows no `_inertia/devtools` routes; full suite on psd_test_db 271 of 271 passed.
- Not verified on the server: the server's configuration is checked at upload time.
