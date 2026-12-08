# Risk, Blocker and Release Readiness Register

Preserve the source [security risk classifications](../security/SECURITY_RISK_REGISTER.md). STD-F04 prioritizes sequence by direct blockers and affected release, not by downgrading residual risk. For each cluster the detailed CT/SV evidence comes from the [security task map](SECURITY_IMPLEMENTATION_ROADMAP.md). Acceptance and residual risk determination remain owner-only.

| Risk | Cluster and affected assets | Source priority | Mitigation dependencies/owners | Verification obligations | Policy / owner decision | Release impact |
|---|---|---|---|---|---|---|
| R-01 | Identity takeover | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Core Identity Owner | CORE-02, CORE-01 | V-CORE | Recovery, MFA, rate policy and session settings before auth use | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-02 | Unauthorized resource or privilege | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Core Authorization Owner | CORE-03, CORE-04, MOD-02, MOD-01 | V-CORE, SEC-REL | Protected capability and in-flight policy before affected release | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-03 | Data and concurrent invariant failure | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Database/owner reviewers | CRUD-B, CORE-01, CORE-04, BR-02, BR-01, LIC-V, ENT-01, DB-01, PL-05, PL-04, OPS-02, PSD-012 | V-CRUD, V-CORE, V-BR, V-LIC, V-PLUGIN, OPS-02, SEC-REL | Physical design and observed locks/restore before implementation acceptance | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-04 | Untrusted package and supply chain | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Plugin security owner | CORE-05, PL-02, PL-01 | V-CORE, V-PLUGIN | Publisher trust and package evidence before installation | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-05 | Plugin lifecycle drift and data destruction | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Plugin operations owner | PL-02, PL-01, PL-03, PL-04, PL-05 | V-PLUGIN | Checkpoint evidence, retention and recovery before operations | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-06 | Commercial terms, time and issuer trust | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | License owner and developer issuer | LIC-V, LIC-I, CORE-05 | V-LIC, V-CORE | Trust, clock, binding, offline and renewal policies before sales | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-07 | Entitlement and commercial consistency | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | License and capability owners | ENT-01, CORE-05 | V-LIC, V-CORE | Reconciliation and usage contract before enforcement | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-08 | Browser execution or protected props exposure | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | SPA and security owners | CORE-05, UI-02, SPA-EXT | V-CORE, SEC-REL | CSP and presentation validation before eligible rollout | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-09 | SPA generation, stale gates and operational failures | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | SPA and registry owners | SPA-EXT, UI-02, LIC-V | SEC-REL, V-LIC | DEC-014 and safe generation evidence before relying on loading | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-10 | Hosting exposure and runtime target drift | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Environment and hosting owner | PRE-02, OPS-02, HOST-01, ENV-01 | PRE-02, OPS-02, HOST-01, ENV-01 | HTTP gate and actual cPanel verification before production | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |
| R-11 | Recovery, deployment and evidence integrity | Credible where the linked prerequisite exists and control fails; operational likelihood unmeasured | High | Operations and audit owner | HOST-01, CORE-05, PL-04, OPS-02, PSD-011 | HOST-01, V-CORE, V-PLUGIN, OPS-02, SEC-REL | Verified restore, integrity and monitoring policy before change | Hold affected feature and applicable release pending evidence and owner's residual-risk disposition |

Immediate planning blockers:
- ENV-01 requires separate scope, acceptance and XAMPP1 protection. PSD-010 stays blocked until environment, alternate-route HTTP and staging gates pass.
- Exact database settings and actual MySQL/cPanel compatibility remain unverified. Gate migration, host and release evidence accordingly.
- Publisher trust, schema amendments, commercial trust/clock policy and DEC-014 remain unresolved. Missing verification blocks affected features; do not change a requirement or declare a weakened default to provide release credit.
- Planning has no accepted schedule, risk acceptance or production authorization.

### D-20 — Deployment and recovery

```mermaid
flowchart LR
 OPS_01[OPS-01] --> OPS_02[OPS-02]
 OPS_02[OPS-02] --> HOST_01[HOST-01]
 HOST_01[HOST-01] --> SEC_REL[SEC-REL]
 OPS_02[OPS-02] --> PL_04[PL-04]
```
