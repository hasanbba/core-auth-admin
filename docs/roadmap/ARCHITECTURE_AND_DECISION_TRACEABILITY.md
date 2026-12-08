# Architecture and Decision Traceability

Preserve approved directions, including DEC-028 through DEC-033. DEC-014 remains mandatory and pending. DEC-034 records PSD-009 planning acceptance inputs only. Mechanism approval and implementation authority remain separate.

| Decision | Actual title | Owning future task | Application and evidence |
|---|---|---|---|
| DEC-001 | Laravel backend | PRE-03 | Preserve direction and verify approve framework compatibility and staging plan under original decision boundaries. |
| DEC-002 | Vue and Inertia administration SPA | PSD-013 | Preserve direction and verify vue, inertia and bootstrap foundation under original decision boundaries. |
| DEC-003 | Bootstrap 5.3 administration UI | PSD-013 | Preserve direction and verify vue, inertia and bootstrap foundation under original decision boundaries. |
| DEC-004 | Modular Monolith | PSD-010 | Preserve direction and verify laravel fresh installation under original decision boundaries. |
| DEC-005 | Core and plugin separation | PL-D01 | Preserve direction and verify specify manifest and plugin extension contracts under original decision boundaries. |
| DEC-006 | Separate client installations | PSD-012 | Preserve direction and verify virtual host and database configuration under original decision boundaries. |
| DEC-007 | Separate client databases | DES-01 | Preserve direction and verify approve core physical database design under original decision boundaries. |
| DEC-008 | Public frontend sequence | PUB-D | Preserve direction and verify resolve public rendering, theme and seo design under original decision boundaries. |
| DEC-009 | Branch Management reference plugin | BR-01 | Preserve direction and verify implement optional branch hierarchy and memberships under original decision boundaries. |
| DEC-010 | Schema-driven CRUD | CRUD-D | Preserve direction and verify specify crud owner resource and field/action contracts under original decision boundaries. |
| DEC-011 | Project-specific PHP wrappers | ENV-01 | Preserve direction and verify harden psd environment wrappers and vs code activation under original decision boundaries. |
| DEC-012 | cPanel shared hosting target | HOST-01 | Preserve direction and verify verify actual cpanel and production-like deployment under original decision boundaries. |
| DEC-013 | Staging-based Laravel installation | PSD-010 | Preserve direction and verify laravel fresh installation under original decision boundaries. |
| DEC-014 | Dynamic plugin frontend asset proof of concept | POC-PREP | Preserve direction and verify prepare dec-014 isolated protocol and compare candidates under original decision boundaries. |
| DEC-015 | Requirements baseline and release proposals | PRE-03 | Preserve direction and verify approve framework compatibility and staging plan under original decision boundaries. |
| DEC-016 | Protected authorization and multiple scoped roles | DES-03 | Preserve direction and verify approve protected capability and delegation catalogue under original decision boundaries. |
| DEC-017 | Optional Branch Management | BR-01 | Preserve direction and verify implement optional branch hierarchy and memberships under original decision boundaries. |
| DEC-018 | Dynamic plugin discovery and stable identifiers | PL-01 | Preserve direction and verify implement dynamic registry and compatibility graph under original decision boundaries. |
| DEC-019 | Configurable branch activation and extensible entitlements (historical scope clarified) | LIC-D | Preserve direction and verify resolve license security, commercial and recovery policy under original decision boundaries. |
| DEC-020 | Multiple scoped roles per user | CORE-03 | Preserve direction and verify implement roles, permissions and assignment-bound scopes under original decision boundaries. |
| DEC-021 | Branch hierarchy, membership, scope, and capacity directions | BR-01 | Preserve direction and verify implement optional branch hierarchy and memberships under original decision boundaries. |
| DEC-022 | Assignment-bound authorization | CORE-03 | Preserve direction and verify implement roles, permissions and assignment-bound scopes under original decision boundaries. |
| DEC-023 | Registry as a discovery boundary | PL-01 | Preserve direction and verify implement dynamic registry and compatibility graph under original decision boundaries. |
| DEC-024 | Commercial plugin licensing and issuer trust separation | LIC-D | Preserve direction and verify resolve license security, commercial and recovery policy under original decision boundaries. |
| DEC-025 | Database design directions | DES-01 | Preserve direction and verify approve core physical database design under original decision boundaries. |
| DEC-026 | PSD-004 architecture acceptance and approved integrity policies | CORE-04 | Preserve direction and verify implement core super admin and client administration under original decision boundaries. |
| DEC-027 | Commercial license cardinality and database design authorization | LIC-V | Preserve direction and verify implement client verifier, selection and renewal under original decision boundaries. |
| DEC-028 | Dedicated effective license selection relationship | LIC-V | Preserve direction and verify implement client verifier, selection and renewal under original decision boundaries. |
| DEC-029 | Serialized critical database invariants | DB-01 | Preserve direction and verify implement reproducible core migrations under original decision boundaries. |
| DEC-030 | Registry-driven verified plugin distribution and bootstrap | PL-02 | Preserve direction and verify implement trusted package staging and controlled bootstrap under original decision boundaries. |
| DEC-031 | Checkpointed lifecycle and separate runtime eligibility | PL-04 | Preserve direction and verify implement verified plugin update and recovery under original decision boundaries. |
| DEC-032 | Server-authorized plugin pages and versioned frontend contribution boundary | SPA-EXT | Preserve direction and verify implement approved independent dynamic frontend mechanism under original decision boundaries. |
| DEC-033 | Coherent frontend asset generations and Core-owned fallback | SPA-EXT | Preserve direction and verify implement approved independent dynamic frontend mechanism under original decision boundaries. |
| DEC-034 | Accepted review inputs and scoped roadmap governance | PSD-009 | Planning authorization only; owner review of PSD-009 still pending. |

## Cross-design ownership

| Core owner | Task |
|---|---|
| Authentication and Account Management | CORE-02 |
| User Management | CORE-01 |
| Role Management | CORE-03 |
| Permission Management | CORE-03 |
| Core Super Admin | CORE-04 |
| Client Administration | CORE-04 |
| Administration Dashboard | UI-03 |
| Audit Logs | CORE-05 |
| System Security | CORE-05 |
| System Settings | UI-03 |
| Plugin Management and Registry | PL-01 |
| CRUD Engine | CRUD-B |
| Theme Management | PUB-01 |
| Menu Management | UI-02 |
| Media Management | MOD-01 |
| Notification Management | MOD-01 |
| Language and Localization | MOD-02 |
| Import and Export | MOD-02 |
| Backup and Restore | OPS-02 |
| System Health Monitoring | MOD-03 |
| Update Management | MOD-03 |
| License Management | LIC-V |
| API Foundation | API-01 |
| SEO Foundation | PUB-01 |

### Preserved lifecycle transitions

Keep eight views: Discovered, Validated, Installed inactive, Active, Update pending, Failed, Uninstalled retained and Uninstalled with authorized data purged. Commercial eligibility is independent of technical state.

| Transition | Original source | Original target | Tasks |
|---|---|---|---|
| LT-01 | Discovered | Validated | PL-02, V-PLUGIN |
| LT-02 | Validated | Installed inactive | PL-03, V-PLUGIN |
| LT-03 | Installed inactive | Active | PL-03, V-PLUGIN |
| LT-04 | Active | Installed inactive | PL-03, V-PLUGIN |
| LT-05 | Active or installed inactive | Update pending | PL-04, V-PLUGIN |
| LT-06 | Update pending | Installed inactive or Active | PL-04, V-PLUGIN |
| LT-07 | Update pending | Prior stable state | PL-04, V-PLUGIN |
| LT-08 | Install, activation, withdrawal or update in progress | Failed | PL-04, V-PLUGIN |
| LT-09 | Failed | Installed inactive or prior verified state | PL-04, V-PLUGIN |
| LT-10 | Installed inactive | Uninstalled retained | PL-05, V-PLUGIN |
| LT-11 | Uninstalled retained | Installed inactive | PL-05, V-PLUGIN |
| LT-12 | Uninstalled retained | Uninstalled, authorized data purged | PL-05, V-PLUGIN |

### Extension contract coverage

F-05 starts with PL-D01 and does not approve executable signatures. Each contract keeps its baseline owner, lifecycle and validation boundary. PC-17 requires DEC-014 plus selection approval before production integration.

| Contract | Name | Implementation and evidence |
|---|---|---|
| PC-01 | Package validation | PL-D01 → PL-02; verify in relevant owner acceptance and SEC-REL |
| PC-02 | Registry discovery | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-03 | Dependency resolver | PL-D01 → PL-01; verify in relevant owner acceptance and SEC-REL |
| PC-04 | Lifecycle authority | PL-D01 → PL-03; verify in relevant owner acceptance and SEC-REL |
| PC-05 | Migration coordinator | PL-D01 → PL-04; verify in relevant owner acceptance and SEC-REL |
| PC-06 | Route contribution | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-07 | Permission contribution | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-08 | Scope provider | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-09 | Menu contribution | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-10 | Setting definition | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-11 | CRUD resource/action | PL-D01 → CRUD-B; verify in relevant owner acceptance and SEC-REL |
| PC-12 | Domain event | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-13 | Extension hook | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-14 | Service capability | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-15 | Background job | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-16 | Schedule contribution | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-17 | Frontend page and asset | PL-D01 → POC-PREP → POC-RUN → POC-DEC → SPA-EXT; verify in relevant owner acceptance and SEC-REL |
| PC-18 | License verifier | PL-D01 → LIC-V; verify in relevant owner acceptance and SEC-REL |
| PC-19 | Entitlement definition and gate | PL-D01 → ENT-01; verify in relevant owner acceptance and SEC-REL |
| PC-20 | Locale catalog | PL-D01 → MOD-02; verify in relevant owner acceptance and SEC-REL |
| PC-21 | Media reference | PL-D01 → MOD-01; verify in relevant owner acceptance and SEC-REL |
| PC-22 | Notification contribution | PL-D01 → MOD-01; verify in relevant owner acceptance and SEC-REL |
| PC-23 | Dashboard widget | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-24 | Theme contribution | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-25 | API contribution | PL-D01 → API-01; verify in relevant owner acceptance and SEC-REL |
| PC-26 | Transfer profile | PL-D01 → MOD-02; verify in relevant owner acceptance and SEC-REL |
| PC-27 | Audit evidence | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
| PC-28 | Health and recovery evidence | PL-D01 → PL-06; verify in relevant owner acceptance and SEC-REL |
