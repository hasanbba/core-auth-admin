# CORE-05 scope proposal: redacted audit and Core security boundaries

Status: scope approved by the owner on 2026-12-15 (scope only). No implementation, test or acceptance is recorded by this document. Implementation needs a separate owner authorization. Predecessor CORE-04 is accepted within private development scope (2026-12-15). See the [task register](TASK_REGISTER.md).

## Authority and gates

- Task: CORE-05, Phase D. Hard dependency CORE-04 (Core Super Admin and client administration), currently BLOCKED in the register. CORE-03 is also BLOCKED.
- Requirements: FR-AUDIT-001 to FR-AUDIT-003, FR-SEC-001, FR-SEC-004, NFR-SEC-001, BR-009.
- Standards: STD-SEC-001 to STD-SEC-003, STD-SEC-006 to STD-SEC-010, STD-LAR-001 to STD-LAR-006.
- Threats: TH-PLU-002, PT-05, TH-PLU-009, TH-LIC-003, TH-LIC-012, TH-FRO-001 to TH-FRO-006, TH-FRO-014, TH-FRO-017, TH-OPE-010, PT-14, TH-OPE-016, TH-OPE-018. Risks R-04, R-06, R-07, R-08, R-11.
- Register acceptance criteria: attributable redacted events and safe production responses, including unauthorized export and read denial; explicit owner acceptance after review.

## Objective

Owner-attributable audit records with redaction, safe error responses, administration visibility, and explicit boundaries for egress and configuration.

## Already present in the repository (verified by reading the code)

- `App\Audit\AuditRecorder::record()` writes one `audit_events` row per call: actor reference, subject reference, event key, outcome, correlation key, timestamp, and a JSON context object. Its docblock says context must never contain passwords or hashes, but no code enforces this.
- Audit calls exist for security actions in the Core flows (for example `identifier.released` from CORE-01, and authorization denials from CAP-02 slice 1 as `authority.denied`).
- `AuditEvent` model maps to `audit_events`; the physical schema is recorded in DEC-062.

## Findings from read-only review (2026-12-15)

- No redaction filter exists. `AuditRecorder` JSON-encodes the caller's context as given; redaction depends entirely on each caller. No test checks that a password, token or hash cannot reach the context.
- Context values are typed `scalar|null` only by a docblock annotation; the runtime does not restrict keys.
- An audit read screen exists: `GET /admin/audit` (`AuditController::index`), protected by `can:core.audit.read` (`routes/web.php`). No export route or export code was found in `AuditController`.
- No retention policy was found in the code reviewed. Retention is listed as an exclusion below.
- Whether an existing test denies an unauthorized user access to `/admin/audit` was not checked in this review. It must be confirmed before scope approval.
- Append-only protection of `audit_events` (for example, no update or delete grant for the application user) has not been verified here. It depends on the database grants that the owner manages.

## Proposed bounded scope

1. Define an allow-list of context keys per event key, enforced by `AuditRecorder`, so unknown keys are rejected or dropped and sensitive names (password, token, hash, secret) can never be stored.
2. Add tests that prove redaction: a recorded event with a forbidden key does not store its value.
3. Verify that every security-relevant action in CORE-01 to CORE-04 records an attributable event (actor, subject, outcome) with a correlation key.
4. Verify safe error responses in production mode: no stack trace, SQL text or internal path in the response body; test with `APP_DEBUG=false` in the testing environment.
5. Verify that unauthorized access to the audit read route (`/admin/audit`) is denied server-side (403). If an export is wanted, it is a new feature and needs separate owner scope; this proposal does not add one.
6. Document the egress and configuration boundaries that the core uses (outbound mail, external HTTP calls, plugin sources) and list which ones are allowed by default. No new outbound call is proposed here.
7. Confirm the database grants for `audit_events` as the owner-managed fact, and record the result as evidence. No grant change is proposed without separate owner approval.

## Exclusions

- Retention policy and protected log access (owner decision; no period is set in this proposal).
- Historical risk acceptance.
- Any change to physical schema, migrations, or database grants (needs separate owner approval).
- Plugin write locks and plugin audit (PL-01).
- SIEM or external log shipping.

## Owner decisions (answered 2026-12-15)

- Audit export: not in this release. Export is a later feature with its own scope.
- Retention: no audit record is deleted until the owner sets a retention policy. No period is set by this document.
- Outbound calls by default: only the necessary mail. No other outbound call is allowed by default.
- DES-01 acceptance is not affected by this scope. It stays open until portability evidence exists for the owner's target engine.

## Open decisions for the owner

- Owner decision (2026-12-15): if a context key is outside the allow-list, the whole event is rejected and nothing is stored. Silent dropping of keys is not used.
- Whether CORE-05 starts only after CORE-04 is accepted (required by the register).

## Validation cases (proposed)

- A context key outside the allow-list is rejected or dropped, and its value is not stored.
- A sensitive key (password, token, hash) cannot be written, even through a direct call to `AuditRecorder`.
- A security action records an event with actor, subject, outcome and correlation key.
- A production-mode error response contains no stack trace or internal path.
- An unauthorized user cannot read or export audit records; the denial is recorded without protected content.

## Implementation evidence (2026-12-15)

Implementation was authorized by the owner on 2026-12-15 after the scope approval. Not accepted.

- Allow-list: `App\Audit\AuditContextPolicy` lists every event key and its context keys (inventory from the 45 audit call sites found by search). `AuditRecorder::record()` calls it before writing. An unlisted event, an unlisted context key, or a secret-named key (password, token, hash, secret, credential) rejects the whole event, and nothing is stored (owner decision).
- Tests: `tests/Feature/Core05AuditAndBoundariesTest.php` covers unlisted event, unlisted key, secret-named keys (data provider), the allowed flag `password_change_required`, attributable fields (actor, subject, outcome, correlation key), unauthorized read denial (403), guest redirect, and production-mode error body (`app.debug` false) with no class name, stack trace or internal path.
- Full suite: 269 of 269 on MariaDB `psd_test_db` (the same run that includes the earlier tests).
- Database grants (read-only check, 2026-12-15): the application user has `SELECT, INSERT, UPDATE, DELETE` on `psd_db`. So `audit_events` is not append-only at the database level. No application code updates or deletes audit records. Changing grants is owner-managed and was not changed here.
- Egress boundaries: the only outbound call found in `app/` is the password-reset mail (`PasswordResetController`). No `Http::`, Guzzle or curl call was found. Plugin package sources were not verified in this pass.

Gaps (not met in this pass):
- The validation case "the denial is recorded" is not implemented: a 403 from the `can:` route middleware is not written to the audit log.
- Attributable-event coverage is partial: the tests cover a sample; the other security actions are not each tested.
- Retention, export and SIEM stay excluded by owner decision.

## Acceptance

Explicit owner acceptance after review. This scope does not accept any part of CORE-05 and does not unblock CORE-05 or V-CORE.
