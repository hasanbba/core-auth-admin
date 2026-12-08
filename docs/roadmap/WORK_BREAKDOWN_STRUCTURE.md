# Work Breakdown Structure

The work packages below group separately authorized executable leaves. Phase order is a planning category; use the dependency matrix to determine actual order.

## Phase A — Pre-implementation governance

Preserve PSD-000 Project Configuration, PSD-001 Environment Verification, PSD-002 Master AGENTS.md, PSD-003 Software Requirements Specification, PSD-004 System Architecture, PSD-005 Database Architecture, PSD-006 Plugin Architecture, PSD-007 SPA Architecture, PSD-008 Coding and Security Standards, PSD-009 Master Development Roadmap and all historical revision IDs in project history.

## Phase B — Pre-installation readiness

- **Environment:** ENV-01 Harden PSD environment wrappers and VS Code activation; PRE-01 Verify actual XAMPP2 and tooling baseline.
- **HTTP boundary:** PRE-02 Protect project root before sensitive files.
- **Staging readiness:** PRE-03 Approve framework compatibility and staging plan.

## Phase C — Application foundation

- **Laravel foundation:** PSD-010 Laravel Fresh Installation.
- **Version control:** PSD-011 Git Initialization.
- **Optional remote:** GH-01 Create approved private GitHub repository; GH-02 Configure approved GitHub remote; GH-03 Review and scan proposed remote payload; GH-04 Push reviewed baseline privately; GH-05 Assess external review integration; GH-06 Review and revoke remote access.
- **Runtime boundary:** PSD-012 Virtual Host and Database Configuration.
- **Frontend foundation:** PSD-013 Vue, Inertia and Bootstrap Foundation.

## Phase D — Core security foundation

- **Physical schema:** DES-01 Approve Core physical database design.
- **Identity policy:** DES-02 Resolve identity and authentication policies.
- **Protected authority:** DES-03 Approve protected capability and delegation catalogue.
- **Threat specification:** SEC-01 Refine threat and requirement control evidence.
- **Core migrations:** DB-01 Implement reproducible Core migrations.
- **Identity:** CORE-01 Implement account identity and lifecycle.
- **Authentication:** CORE-02 Implement authentication and session security.
- **Authorization:** CORE-03 Implement roles, permissions and assignment-bound scopes.
- **Administration authority:** CORE-04 Implement Core Super Admin and client administration.
- **Audit and security:** CORE-05 Implement redacted audit and Core security boundaries.
- **Core acceptance:** V-CORE Verify Core security and concurrency.

## Phase E — Administration foundation

- **UI contracts:** UI-01 Specify shared administration component catalogue.
- **Admin shell:** UI-02 Implement persistent administration shell and navigation.
- **Admin services:** UI-03 Implement dashboard, settings and audit views.

## Phase F — Plugin and extension infrastructure

- **Extension contracts:** PL-D01 Specify manifest and plugin extension contracts.
- **Publisher trust:** PL-D02 Approve package trust and revocation policy.
- **Database amendments:** PL-D03 Review DB-A01–03 proposals.
- **Registry:** PL-01 Implement dynamic registry and compatibility graph.
- **Intake and bootstrap:** PL-02 Implement trusted package staging and controlled bootstrap.
- **Lifecycle baseline:** PL-03 Implement installation, activation and contribution withdrawal.
- **Lifecycle recovery:** PL-04 Implement verified plugin update and recovery.
- **Retention lifecycle:** PL-05 Implement retained uninstall, reinstall and guarded purge.
- **Shared contributions:** PL-06 Integrate eligible owner extensions.
- **Validation specification:** PLAN-PV Specify detailed plugin validation cases.
- **Lifecycle acceptance:** V-PLUGIN Verify plugin lifecycle, contracts and recovery.

## Phase G — Dynamic frontend feasibility and integration

- **Feasibility preparation:** POC-PREP Prepare DEC-014 isolated protocol and compare candidates.
- **Feasibility evidence:** POC-RUN Execute separately authorized DEC-014 proof.
- **Mechanism decision:** POC-DEC Review DEC-014 evidence and approve mechanism if eligible.
- **Production integration:** SPA-EXT Implement approved independent dynamic frontend mechanism.

## Phase H — Reusable CRUD infrastructure

- **Resource contract:** CRUD-D Specify CRUD owner resource and field/action contracts.
- **Backend:** CRUD-B Implement reusable CRUD backend.
- **Presentation:** CRUD-F Implement reusable CRUD frontend.
- **Extensibility:** V-CRUD Verify reusable CRUD extensibility.

## Phase I — Commercial licensing and entitlements

- **License policy:** LIC-D Resolve license security, commercial and recovery policy.
- **Developer issuer:** LIC-I Implement approved developer-side issuer.
- **Client verification:** LIC-V Implement client verifier, selection and renewal.
- **Dynamic restrictions:** ENT-01 Implement dynamic entitlements and atomic quota.
- **Licensed distribution gate:** V-LIC Verify licensed distribution and failure recovery.

## Phase J — Branch Management reference plugin

- **Branch data and API:** BR-01 Implement optional Branch hierarchy and memberships.
- **Branch capacity and UI:** BR-02 Implement Branch capacity, scoped views and actions.
- **Reference acceptance:** V-BR Verify Branch independence, lifecycle and scope.

## Phase K — Commercial readiness

- **Backup design:** OPS-01 Approve backup, retention and recovery policy.
- **Backup and restore:** OPS-02 Implement and verify foundational backup and restore.
- **Media and notifications:** MOD-01 Implement Media and Notifications services.
- **Localization and transfer:** MOD-02 Implement localization and Import/Export.
- **Health and updates:** MOD-03 Implement System Health Monitoring and System Updates.
- **Deployment evidence:** HOST-01 Verify actual cPanel and production-like deployment.
- **Security acceptance:** SEC-REL Execute integrated runtime security and regression acceptance.
- **Commercial readiness:** REL-01 Review commercial release readiness.

## Phase L — Public frontend and ecosystem

- **Public design:** PUB-D Resolve public rendering, theme and SEO design.
- **Themes and SEO:** PUB-01 Implement public frontend, Theme and SEO capabilities.
- **API and ecosystem:** API-01 Implement approved API foundation and ecosystem interfaces.
- **Public ecosystem readiness:** REL-L Review public and future ecosystem release.

| Existing Core module | Owning task |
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

Branch Management is an optional reference plugin (BR-01, BR-02 and V-BR), outside the 24 Core count. [Task register](TASK_REGISTER.md).
