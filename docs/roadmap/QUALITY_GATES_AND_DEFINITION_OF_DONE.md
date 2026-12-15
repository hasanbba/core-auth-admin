# Quality Gates and Definition of Done

Gate status begins PENDING. Producer must be separately authorized and enter with accepted hard prerequisites, approved target and exact scope. Acceptance authority for every gate is the owner, with domain evidence reviewed by an independent qualified reviewer where applicable. A failed or missing gate blocks the listed consumers and any derived availability. Reverify on changed artifacts, relevant dependency, schema, trust, state, target or owner scope; HTTP checks repeat on root, host or alias change. Planning documentation cannot satisfy a technical gate.

| Gate | Purpose | Evidence producer | Blocked consumer(s) | Required evidence | State |
|---|---|---|---|---|---|
| G-01 | Governance synchronization | PSD-009 | ENV-01 | Review limited AGENTS diff and owner authorization before starting the next task | PENDING |
| G-02 | Environment hardening | ENV-01 | PRE-01,PSD-010 | Verify positive/negative ENV-F01–04 cases, scripts and XAMPP1 hashes | PENDING |
| G-03 | HTTP boundary | PRE-02 | PSD-010,PSD-012,PL-02 | Record harmless probes for intended host and localhost/psd plus aliases; repeat after changes | PENDING |
| G-04 | Framework compatibility | PRE-03 | PSD-010 | Record validated proposed PHP/Composer and framework compatibility, bound scripts and lock review | PENDING |
| G-05 | Laravel acceptance | PSD-010 | PSD-011,PSD-012 | Approved staging, preservation and smoke evidence at exact target | PENDING |
| G-06 | Local Git baseline | PSD-011 | GH-01,GH-03 | Reviewed initial commit and exclusions; optional remote never blocks local work | PENDING |
| G-07 | Database environment | PSD-012 | DES-01,DB-01 | Authenticated distinct targets and verify test database guard | PENDING |
| G-08 | Physical schema approval | DES-01 | DB-01,PL-D03 | Owner approval of exact physical objects and migration/recovery impact | PENDING |
| G-09 | Identity policy | DES-02 | DB-01,CORE-01,CORE-02 | Approved canonicalization and lifecycle, password/session/recovery expectations | APPROVED (DEC-042) |
| G-10 | Protected catalogue | DES-03 | CORE-03,CORE-04 | Approved capability/delegation and continuity expectations | ACCEPTED (owner, 2026-12-15): protected catalogue is core.audit.read and core.settings.protected.write only; the last active Super Admin cannot be removed by any path; client administrators cannot receive protected permissions. Enforced and tested in CORE-03 and CORE-04. Gate acceptance is a separate owner review. |
| G-11 | Authorization verification | V-CORE | UI-02,PL-01,SEC-REL | Fresh next-decision revocation, correct assignment scope and protected admin negative evidence | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15). Qualifications: capability checks are global-only (Authorizer::can, tests/Feature/CrossScopeAuthorizationTest.php, 2 of 2); no scoped capability exists yet; guarded delegation (admin_delegations) is not implemented and is deferred by owner decision. Evidence: docs/roadmap/G11_REVIEW_PACKAGE.md. |
| G-12 | Publisher trust | PL-D02 | PL-02,POC-PREP | Approved publisher/verification policy including rejection and withdrawal evidence | PENDING |
| G-13 | Manifest and contract readiness | PL-D01 | PL-01,CRUD-D,POC-PREP | Review versioned manifest and detailed PC contracts as scoped by task | PENDING |
| G-14 | DEC-014 | POC-DEC | SPA-EXT,CRUD-F | PASS for all mandatory POC cases plus owner mechanism choice; no assumed fallback | PENDING |
| G-15 | License security policy | LIC-D | LIC-I,LIC-V | Approve actual artifact, binding, issuer and client recovery rules | PENDING |
| G-16 | Commercial entitlement verification | V-LIC | SEC-REL,REL-01 | Verify issuer/client, one effective license, history, quotas and safe expiry | PENDING |
| G-17 | Transaction and concurrency verification | V-CORE,V-LIC,V-BR | SEC-REL,REL-01 | Independent sessions prove guards, effective selection and quotas | PENDING |
| G-18 | Verified recovery | OPS-02 | PL-04,PL-05,HOST-01,REL-01 | Protected coherent isolated restore with exact target and proven invariants | PENDING |
| G-19 | Actual cPanel compatibility | HOST-01 | SEC-REL,REL-01 | Own-host evidence for PHP/DB/TLS, root, static MIME/case, private artifacts, cron and restore | PENDING |
| G-20 | Runtime security verification | SEC-REL | REL-01 | Threat-specific test evidence, remaining risk acceptance by owner only | PENDING |
| G-21 | Exact release acceptance | REL-01 | PUB-D | Record owner acceptance of exact scope/build and all applicable security/recovery gates | PENDING |
| G-22 | Optional remote approval | GH-03,GH-02 | GH-04 | Independent approval for reviewed exact contents and credentials/visibility check; local workflows unaffected | PENDING |
| G-23 | Reference independence | V-BR | SEC-REL | Core without Branch; optional contribution, scope, capacity and lifecycle records pass | PENDING |
| G-24 | Public ecosystem acceptance | REL-L | Release only | Owner approval of public rendering and future API scope; not deployment authorization | PENDING |

**Definition of Ready:** owner-authorized bounded scope, target and approved policies; accepted predecessor evidence; protected baseline verified; trust, recoverability and isolated fixture/negative cases defined.

**Definition of Done:** deliver exact authorized scope; positive and relevant negative cases executed, evidence redacted and reproducible; protected integrity and failure/recovery verified; controls and scope reviewed independently; record skips, actual implementation/verification disposition and owner acceptance. No weakening negative assertions or claiming PASS from a planned operation. Any deferred control needs explicitly accepted scope and risk owner, not silent release credit.

### D-18 — Security gate relationships

```mermaid
flowchart LR
 SEC_01[SEC-01] --> DB_01[DB-01]
 V_CORE[V-CORE] --> PL_01[PL-01]
 V_CORE[V-CORE] --> SEC_REL[SEC-REL]
 HOST_01[HOST-01] --> SEC_REL[SEC-REL]
 SEC_REL[SEC-REL] --> REL_01[REL-01]
```

### D-19 — Validation and acceptance

```mermaid
flowchart LR
 CORE_05[CORE-05] --> V_CORE[V-CORE]
 PLAN_PV[PLAN-PV] --> V_PLUGIN[V-PLUGIN]
 V_PLUGIN[V-PLUGIN] --> SEC_REL[SEC-REL]
 SEC_REL[SEC-REL] --> REL_01[REL-01]
```
