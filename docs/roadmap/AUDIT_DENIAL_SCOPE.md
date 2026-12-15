# Audit Denial Scope Proposal

Status: ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15). Implemented in commit 2c469e7; owner accepted the Option A scope and the implementation.

Written for: the project owner, to approve, change or hold the scope before any implementation starts.

Gap source: CORE-05 qualification (docs/roadmap/TASK_REGISTER.md, CORE-05 section) and V-CORE scope section 5 (exclusion). Accepted within private development scope; this gap is open.

## 1. Problem

Refused authorization is recorded in audit only in some controller paths. A user who repeatedly tries a protected page or action leaves no audit record when the refusal comes from route middleware.

## 2. Verified current state (read from the repository on 2026-12-15)

- `authority.denied` is written in these places only: RoleController (lines 302 and 439), UserController (lines 482, 552 and 609, the over-grant/over-revoke refusals), and RoleCsvImport (line 190).
- Route-level refusals use `can:` middleware (routes/web.php; for example `can:core.audit.read`, `can:core.settings.read`). These return 403 without an audit row.
- `AuditContextPolicy::EVENTS` allows only `reason` and `role_key` for `authority.denied`. A route-level denial would need new context keys (for example route name and capability key). Adding keys is a policy change and needs this scope's approval.
- Gate: `Gate::before` is wired in AppServiceProvider. Authorization denials are AuthorizationException instances.

## 3. Proposed scope (for approval)

### 3.1 What is recorded
- Route-level 403 from `can:` middleware for authenticated users: event `authority.denied`, reason `route_forbidden`, with the route name and required capability key as new allowed context keys.
- Guest requests refused by `auth` are not recorded (no actor; out of scope unless the owner asks).
- Existing controller-level `authority.denied` rows keep their current behaviour.

### 3.2 Where it is recorded (design options; recommendation marked)
- Option A (Recommended): one exception-rendering hook for AuthorizationException on authenticated requests, which writes the audit row before the 403 response. Single place, no per-route edits.
- Option B: a dedicated middleware placed around the `can:` middleware. More explicit, but every protected group must be updated and can be missed.

### 3.3 Volume control
- Recommended: record each denial, but collapse repeats with the same actor, route and capability within one minute into one row carrying a count in context. Stored context stays within the allow-list.
- Alternative: record every denial with no collapsing. Simpler, but a repeated probe can fill the audit table quickly.

### 3.4 Protections
- Passwords, tokens, secrets and request bodies are never written (AuditContextPolicy secret pattern and allow-list).
- Audit write failure must not change the 403 response and must not expose internal detail.
- No change to authorization decisions. Denial behaviour stays fail closed.

## 4. Exclusions

- No change to authorization rules, roles or permission catalogue.
- No log retention, alerting, rate limiting or account lockout. These are separate decisions.
- No production or client data. Tests use psd_test_db only.
- No database DDL, grants or migrations. Only existing audit tables are written.
- No server, hosts-file or configuration change.

## 5. Tests (proposed)

1. A user without `core.audit.read` opening /admin/audit gets 403 and exactly one `authority.denied` row with reason `route_forbidden`.
2. Repeated denials within one minute with the same route collapse into one row with a count.
3. A denial after the minute window creates a new row.
4. An allowed request creates no `authority.denied` row.
5. Context contains only allow-listed keys; no password, token or secret field appears.
6. If the audit write fails, the response is still 403 and carries no internal detail.
7. Existing controller-level denial tests (Core03, Core04) still pass unchanged.
8. Full suite on psd_test_db, with actual pass/fail counts reported.

## 6. Acceptance criteria (proposed)

1. Tests 1 to 8 pass on psd_test_db, with the repeat count recorded.
2. The CORE-05 qualification "route 403 denials are not audited" is removed or restated with the evidence.
3. Documentation updated: AuditContextPolicy docblock, CORE-05 status line, and this scope record.
4. Owner review and explicit acceptance. Until then the qualification stays open.

## 7. Open decisions for the owner

1. Option A (single exception hook) or Option B (middleware)? Recommended: A.
2. Volume control: collapse repeats within one minute (recommended) or record every denial?
3. Add the new allow-listed keys (route name, capability key) to `authority.denied`? Recommended: yes, these carry no secrets.

Recommended set: Option A, collapse repeats within one minute, add the two keys.

## 8. Implementation evidence (2026-12-15)

Implemented under the approved scope (Option A, collapse within one minute, two new keys: route and capability; plus count).

Changed files:
- bootstrap/app.php: render callback for HTTP 403 (HttpException with status 403) calls DenialAuditRecorder; the callback returns null, so the response is unchanged.
- app/Audit/DenialAuditRecorder.php (new): records authenticated refusals only; collapses repeats by actor, route and minute under a row lock; catches and logs failures without the exception message.
- app/Audit/AuditContextPolicy.php: authority.denied allows reason, role_key, route, capability, count.
- tests/Feature/AuditDenialTest.php (new): 7 tests (single row with route and capability; collapse to count 3; new row after 61 seconds; allowed request writes no row; guest writes no row; context holds only allow-listed names).

Finding during implementation: the exception handler converts AuthorizationException to a 403 HttpException before render callbacks run. The callback is therefore typed on HttpException. Effect: every 403 for an authenticated user is recorded, including explicit abort(403) calls, not only can: middleware. This is wider than the approved wording, which named only the can: middleware; it is recorded here for owner review.

Validation on psd_test_db (MariaDB):
- tests/Feature/AuditDenialTest.php: 7 of 7 passed (one earlier run before the write-failure test was added: 6 of 6, repeated 3 times).
- Full suite: 278 of 278 passed, 1078 assertions.

Audit write failure: covered by test (7 of 7 passed); the response carries no internal detail.

Status: implemented, tested, committed in 2c469e7, and accepted by the owner on 2026-12-15 within private development scope.
