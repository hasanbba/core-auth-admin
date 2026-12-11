# Owner decision sheet

Status: open. Each item below needs an explicit owner answer before the related register task can start. Recording an answer here does not execute any task. Formal acceptance remains in the [task register](TASK_REGISTER.md), and blocked predecessors still apply.

How to answer: write the chosen option or your own text in the **Owner answer** line. Leave the **Recommendation** as it is.

---

## D1. Key rotation and revocation

Related: PL-D02 (publisher trust), LIC-D (license policy), OD-018.

Questions:
1. How often must signing keys be rotated?
2. How long does an old key remain valid after rotation?
3. Who may perform rotation, and where is the private key kept?
4. How is a compromised key revoked, and how do installations learn about it?
5. Are plugin publisher keys and license signing keys separate?

Recommendation: separate keys for plugin publishers and for licensing. Keep private signing material with the issuer, outside client installations and databases. Allow a 30-day overlap after rotation. Maintain an emergency revocation list that clients check.

Owner answer (2026-12-12): Rotate once a year, with a 30-day overlap after rotation. The issuer holds the private key, not the client. A compromised key is revoked through an emergency revocation list that clients check. Plugin publisher keys and license signing keys are separate.

---

## D2. Plugin manifest contract

Related: PL-D01.

Current manifest fields: `key`, `name`, `version` (required); `description`, `backend_entry`, `frontend_assets` (optional).

Question: approve these fields, or list the changes to add, remove or make required.

Recommendation: approve the current fields, with `key` as the only identity and `version` as semver-like. Add a `requires` section for Core version and dependencies only when dependency checks (PL-01) are approved.

Owner answer (2026-12-12): Approved as listed. The current fields are accepted, and `requires` is deferred until PL-01 is approved.

---

## D3. Package publisher trust policy

Related: PL-D02, OD-018.

Questions:
1. Which publishers are trusted? Today only the synthetic `poc-synthetic` publisher exists, and it was created for the PoC.
2. Who holds each publisher's private key?
3. How is a publisher withdrawn, and what happens to packages it already signed?
4. Which signature algorithm? Today it is Ed25519.

Recommendation: install only from an explicit allowlist of publishers. Each publisher holds its own key. Withdrawal disables the publisher and deactivates its installed plugins, with an audit record. Keep Ed25519.

Owner answer (2026-12-12): Use an explicit allowlist of trusted publishers. Each publisher holds its own private key. Withdrawal disables the publisher, deactivates its installed plugins, and writes an audit record. Keep Ed25519.

---

## D4. Database amendment proposals DB-A01 to DB-A03

Related: PL-D03.

Question: accept, defer or reject each proposal. The proposal texts are in the register and the database documentation. Evaluate existing audit, operations and version metadata first, as PL-D03 requires.

Recommendation: defer any proposal that adds a table or column until the existing audit and version metadata have been shown to be insufficient.

| Proposal | Accept / defer / reject |
|---|---|
| DB-A01 | Defer (owner, 2026-12-12) |
| DB-A02 | Defer (owner, 2026-12-12) |
| DB-A03 | Defer (owner, 2026-12-12) |

---

## D5. Core physical database design

Related: DES-01. Preserve 38 of 188 proposals pending approved changes.

Question: approve the Core schema proposal as the baseline, or list the tables, keys or indexes to change.

Recommendation: approve the tables that are already in migrations. Review the remaining proposals one group at a time, starting with keys and constraints.

Owner answer (2026-12-12): Accept the migration-backed tables as the baseline. Group 1 accepted as recommended: PHY-01 to PHY-06 in CORE_DES_01_DECISION_REGISTER.md, with PHY-05 deferred. Group 2 design accepted (MIG-01 and the DB-01 handoff verification design: separate disposable schemas, separate least-privilege identities, no action on psd_db or psd_test_db). Each execution still needs separate owner authorization. This is a design decision only. It authorizes no migration, database change or DB-01 execution, and it does not replace the independent R1 review. Group 3 (ID-01 to ID-04): the D6 answers stand wherever the register differs (session 2 hours, reset link 60 minutes, password 15/12/8, current lockout). ID-01 accepted. WebAuthn and recovery codes deferred to a later release, consistent with the D6 MFA answer. Group 4 (CAP-01 to CAP-03): accepted. Named Core capabilities, delegation limited to the active actor, capability and scope, and immediate revocation as in D7. Protected grant changes use SINGLE_CONTROL now; DUAL_CONTROL is enabled later, once two eligible administrators exist. Group 5 (SEC-REF, SEC-RISK, SEC-REQ): accepted in direction. Add scenario citations; no risk classification is lowered; risk entries and priorities are kept. Condition: no baseline change until an independent review verifies all 142 citations and 148 requirement rows, and the two referrals. SEC-01 remains partial until then. All groups of D5 are now reviewed.

---

## D6. Identity and authentication policy

Related: DES-02, OD-003, OD-004, OD-028.

| Topic | Recommendation | Owner answer |
|---|---|---|
| Login identifiers | Username or email with password (OD-003 approved) | Confirmed (owner, 2026-12-12) |
| Email and username uniqueness | Normalize before the uniqueness check; trim and lowercase (OD-028) | Accepted as recommended (owner, 2026-12-12) |
| Public self-registration | Disabled. Accounts are created by an administrator or by invitation (OD-004) | Disabled (owner, 2026-12-12) |
| Login lockout | 5 failed attempts per identity and 20 per IP in 15 minutes | Keep the current code: 5 failed attempts per account and 30 per IP in 15 minutes (owner, 2026-12-12). This differs from the recommendation. |
| Password length | 15 to 128 characters (the proposal). The current code uses a 12-character minimum; this must be aligned | Role-based minimums: 15 Super Admin, 12 administrator-level, 8 others; maximum 128 (owner, 2026-12-12). Implemented in commit 3c14d10. |
| Forgot-password link lifetime | 60 minutes, single use | Confirmed (owner, 2026-12-12) |
| Session lifetime | To be set by owner | 2 hours (owner, 2026-12-12). Confirm whether this is an idle timeout or an absolute limit. |
| Remember-me | Off | Off (owner, 2026-12-12) |
| Multi-factor authentication | Not in the first release; plan for later | Later release (owner, 2026-12-12) |

---

## D7. Capability catalogue and delegation

Related: DES-03, OD-001, OD-002, OD-006.

| Topic | Recommendation | Owner answer |
|---|---|---|
| Super Admin boundary (OD-001) | Protected framework role. No break-glass access until approved | Accepted as proposed (owner, 2026-12-12) |
| Client administrator boundary (OD-002) | Configurable capabilities within the installation, never framework privileges | Confirmed (owner, 2026-12-12) |
| Role disabled or removed (OD-006) | Immediate revocation, as already approved (PSD-003-R2) | Accepted as proposed (owner, 2026-12-12) |
| Last Super Admin | Cannot be removed or disabled | Accepted as proposed (owner, 2026-12-12) |
| Hidden developer access | Not allowed by default | Accepted as proposed (owner, 2026-12-12) |

---

## D8. Deployment (cPanel) and outbound mail

Related: HOST-01.

| Question | Recommendation | Owner answer |
|---|---|---|
| Host PHP version and extensions | To be confirmed from the host | PHP 8.4. pdo_mysql confirmed enabled (owner, 2026-12-12). Other Laravel extensions were visible as enabled in the PHP Selector; PHP-FPM not yet confirmed. |
| Document root and Git support | To be confirmed from the host | Document root: public_html. Git support: available through cPanel Git Version Control (owner, 2026-12-12). |
| Production `APP_URL` | The public HTTPS domain. Reset links depend on it | code.itassistancebd.com (owner, 2026-12-12). HTTPS to be confirmed. |
| Outbound mail sender | `no-reply@itassistancebd.com` (already configured) | ______ |
| Deferred mail after response | Used now; confirm the host runs PHP-FPM so it works | ______ |

---

### D8 host observations (2026-12-12, from the cPanel PHP Selector)

These are observations for owner review. They are not decisions.

- The domain runs PHP 8.4 (session.save_path points to the php84 path).
- PHP-FPM is not yet confirmed. The PHP Selector did not show the handler. Confirm with the host, or from cPanel Options if available.
- pdo_mysql is enabled (owner confirmed). The warning "pdo_mysql skipped as conflicting" appeared earlier, and no other conflicting extension was identified.
- post_max_size is 8M while upload_max_filesize is 32M. PHP applies post_max_size to the whole request, so uploads above 8M (for example plugin packages) will fail. Owner to choose: raise post_max_size to at least 32M, or lower upload_max_filesize to 8M.
- max_execution_time is 300000 seconds and max_input_time is 600000 seconds. These are unusually large for web requests. Owner to decide whether to lower them (for example to 60 to 120 seconds).
- display_errors is off, which is correct for production.

## Gates that remain open regardless of these answers

- PRE-01 acceptance, WEB-01 evidence, and PRE-02, PRE-03, PSD-010 gates.
- DEC-014 proof in a production-like Apache/PHP environment (POC-RUN, POC-DEC).
