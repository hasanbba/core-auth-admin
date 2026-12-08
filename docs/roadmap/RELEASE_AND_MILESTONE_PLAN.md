# Release and Milestone Plan

SRS allocation labels remain Foundation, Core and Plugin MVP, Reference Plugin, Commercial Core, Future Releases and All releases. The public and ecosystem rows below are planning slices of future work and do not create replacement SRS priorities. Commercial Core timing must satisfy the verification gate before any licensed distribution, including a licensed reference distribution.

| Release plan | Purpose and capabilities | Required task evidence | Decision inputs | Gates | Exclusions |
|---|---|---|---|---|---|
| Foundation | Approved environment, Laravel baseline, identity, authorization and shell | V-CORE and UI-02 | DEC-001, DEC-022, DEC-025, DEC-029 | G-01–11 as applicable | No licensed or optional package availability assumed |
| Core and Plugin MVP | Verified registry, package lifecycle, Core-compatible plugin assets and reusable CRUD | V-PLUGIN, POC-DEC, V-CRUD | DEC-014, DEC-023, DEC-030–033 | G-12–14, G-18 | No silent loader fallback; lifecycle recovery required |
| Reference Plugin | Optional Branch Management interoperable with independent Core | V-BR | DEC-009, DEC-017, DEC-021 | G-23; G-16 if licensed | No Core requirement for Branch; licensing optional by trusted applicability |
| Commercial Core | Issuer/verifier, independent entitlement enforcement and operational evidence | REL-01 | DEC-024, DEC-027–029 | G-15–21 | No production deployment or risk acceptance from roadmap |
| Public Frontend, Theme and SEO | Approved public rendering and safe metadata after admin/reference readiness | PUB-01, REL-L | DEC-008 and approved public design | G-21, G-24 | Private surfaces and unpublished rendering choices remain protected |
| Future Ecosystem | Scoped API and authorized optional interoperability | API-01, REL-L | Future explicit decisions | G-24 | No mandatory external service or forced business plugin |

Required requirements are selected by **unchanged source allocation** in [requirement traceability](REQUIREMENTS_TO_TASK_TRACEABILITY.md): include relevant All releases controls throughout; owner defines exact public/future requirement slice before those releases. Mandatory security and recovery evidence must satisfy each applicable gate. Open policies and direct blockers remain in the [risk register](RISK_DEPENDENCY_AND_RELEASE_READINESS_REGISTER.md). Owner accepts exact artifacts, evidence, residual risks and release scope separately; acceptance is not production deployment authority.

## Milestones

| Milestone | Entry | Exit evidence task | Measurable exit |
|---|---|---|---|
| Pre-installation readiness | PSD-009 owner acceptance and ENV-01 authority | PRE-03 | ENV, runtime, protected paths and staging evidence accepted |
| Laravel foundation | PRE-03 accepted and dedicated install authorization | PSD-010 | Reproducible safe skeleton and approved preservation verified |
| Version-controlled baseline | Accepted PSD-010 and reviewed exclusions | PSD-011 | Local history and clean approved baseline |
| Database readiness | Approved hosts and isolated connection authorization | PSD-012 | Exact app/test separation, lowest required privilege and repeat exposure checks |
| Frontend foundation | Accepted PSD-012 and verified compatible version plan | PSD-013 | Core page and builds work without normal document reload |
| Authentication readiness | Reviewed identity policy and verified migrations | CORE-02 | Authentication/session positive and negative evidence ready |
| Authorization readiness | Core identity, protected catalogue and isolation evidence | V-CORE | Current assignment, revocation and last-admin invariants verified |
| Administration shell | Core authority and approved component catalogue | UI-02 | Persistent shell and safe direct routes without business plugins |
| Dynamic frontend feasibility | Approved isolated proof plan and technical lifecycle baseline | POC-DEC | Verified mandatory scenarios and explicit mechanism approval; otherwise hold |
| Plugin intake readiness | Trusted policy, registry and protected staging | PL-02 | Quarantine, trust and substitution negatives accepted |
| Plugin lifecycle readiness | Intake, migration and verified recovery plan | V-PLUGIN | Scoped ACL, transition failure, retained uninstall and recovery verified |
| CRUD readiness | Owner contracts, authority and asset gates | V-CRUD | Generic owner resources and rejected executable metadata verified |
| Commercial licensing readiness | Approved actual issuer/verifier policy and entitlement contracts | V-LIC | Synthetic trust/time/renewal/concurrency and restore verified |
| Reference plugin readiness | Generic CRUD and lifecycle accepted | V-BR | Optional installation/scope/capacity and Core independence verified |
| Recovery readiness | Accepted backup policy and isolated target | OPS-02 | Actual consistent restricted fixture restoration verified |
| Deployment readiness | Production-like artifacts, approved provider and restore | HOST-01 | Real host exposure and capability evidence accepted |
| Commercial release readiness | Integrated technical evidence complete for applicable scope | REL-01 | Exact scope/build owner acceptance; deployment still separate |

### D-03 — Release relationships

```mermaid
flowchart LR
 V_CORE[V-CORE] --> PL_01[PL-01]
 V_CRUD[V-CRUD] --> BR_01[BR-01]
 V_BR[V-BR] --> SEC_REL[SEC-REL]
 SEC_REL[SEC-REL] --> REL_01[REL-01]
 REL_01[REL-01] --> PUB_D[PUB-D]
```
