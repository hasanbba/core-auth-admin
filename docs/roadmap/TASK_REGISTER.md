# Authoritative Future Task Register

Each section is one independently authorized leaf task. Exact executable file scope is set in its future prompt. Decisions, design, validation and acceptance are distinct from implementation. See [dependency edges](TASK_DEPENDENCY_MATRIX.md), [quality gates](QUALITY_GATES_AND_DEFINITION_OF_DONE.md) and [verification cases](TESTING_AND_VALIDATION_ROADMAP.md).

## Private development operational milestones

- DEV-DB-02-R1, DEV-DB-02-FW-R2 and DEV-HTTP-01 are accepted. Operational Stage 2 formally closed at 16/16 (100%) on 2026-12-08T03:43:07Z, including documented qualifications.
- PSD-013 is formally accepted within private development scope on 2026-12-08T05:01:05Z with a 17-path source scope. PSD-013-CLOSE-01 is the authorized governance reconciliation and local checkpoint task. Stage 3 remains open.
- UI-01 is formally accepted by the owner on 2026-12-08T19:30:54Z. The owner confirmed on 2026-12-14 that the bounded UI-02-P01 scope remains accepted; full UI-02 acceptance remains subject to V-CORE. UI-03 remains pending, subject to its existing prerequisites and authorization. The plugin frontend loading proof of concept is not completed, and production deployment is not authorized.
- PRE-01 is ACCEPTED AS PARTIAL (DEC-047), with web verification deferred. PRE-02 is ACCEPTED as an interim control (DEC-049; KI-010 open) and PRE-03 is ACCEPTED (DEC-040). PSD-010 is ACCEPTED (OWNER, 2026-12-14, DEC-046). DEC-014 remains mandatory and pending. DB-A01–03 remain proposed.

| ID | Title | Phase | Package | Task release | Classification | Status |
|---|---|---|---|---|---|---|
| ENV-01 | Harden PSD environment selection and VS Code activation | B | Environment | Foundation | Correction | ACCEPTED WITH DOCUMENTED DOWNSTREAM CONDITIONS |
| PRE-01 | Verify actual XAMPP2 and tooling baseline | B | Environment | Foundation | Validation | ACCEPTED AS PARTIAL (OWNER, 2026-12-14; WEB VERIFICATION DEFERRED) |
| PRE-02 | Protect project root before sensitive files | B | HTTP boundary | Foundation | Security | ACCEPTED (OWNER, 2026-12-14; INTERIM OPTION B) |
| PRE-03 | Approve framework compatibility and staging plan | B | Staging readiness | Foundation | Decision | ACCEPTED (OWNER, 2026-12-14) |
| PSD-010 | Laravel Fresh Installation | C | Laravel foundation | Foundation | Implementation | ACCEPTED (OWNER, 2026-12-14) |
| PSD-011 | Git Initialization | C | Version control | Foundation | Implementation | BLOCKED |
| GH-01 | Create approved private GitHub repository | C | Optional remote | Foundation | Optional | DEFERRED |
| GH-02 | Configure approved GitHub remote | C | Optional remote | Foundation | Optional | DEFERRED |
| GH-03 | Review and scan proposed remote payload | C | Optional remote | Foundation | Optional | DEFERRED |
| GH-04 | Push reviewed baseline privately | C | Optional remote | Foundation | Optional | DEFERRED |
| GH-05 | Assess external review integration | C | Optional remote | Foundation | Optional | DEFERRED |
| GH-06 | Review and revoke remote access | C | Optional remote | Foundation | Optional | DEFERRED |
| PSD-012 | Virtual Host and Database Configuration | C | Runtime boundary | Foundation | Implementation | ACCEPTED (OWNER, 2026-12-14; SCOPED) |
| PSD-013 | Vue, Inertia and Bootstrap Foundation | C | Frontend foundation | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE |
| DES-01 | Approve Core physical database design | D | Physical schema | Foundation | Decision | ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15) |
| DES-02 | Resolve identity and authentication policies | D | Identity policy | Foundation | Decision | ACCEPTED (OWNER, 2026-12-14) |
| DES-03 | Approve protected capability and delegation catalogue | D | Protected authority | Foundation | Decision | ACCEPTED (OWNER, 2026-12-14) |
| SEC-01 | Refine threat and requirement control evidence | D | Threat specification | Foundation | Correction | ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15) |
| DB-01 | Implement reproducible Core migrations | D | Core migrations | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE |
| CORE-01 | Implement account identity and lifecycle | D | Identity | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |
| CORE-02 | Implement authentication and session security | D | Authentication | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |
| CORE-03 | Implement roles, permissions and assignment-bound scopes | D | Authorization | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |

| CORE-04 | Implement Core Super Admin and client administration | D | Administration authority | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |

| CORE-05 | Implement redacted audit and Core security boundaries | D | Audit and security | Foundation | Implementation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |
| V-CORE | Verify Core security and concurrency | D | Core acceptance | Foundation | Validation | ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15) |
| UI-01 | Specify shared administration component catalogue | E | UI contracts | Foundation | Design | ACCEPTED |
| UI-02 | Implement persistent administration shell and navigation | E | Admin shell | Foundation | Implementation | ACCEPTED (OWNER, 2026-12-15) IN PRIVATE DEVELOPMENT SCOPE, full UI-02 acceptance with qualifications (see UI02_REVIEW_PACKAGE section 6) |
| UI-03 | Implement dashboard, settings and audit views | E | Admin services | Core and Plugin MVP | Implementation | BLOCKED |
| PL-D01 | Specify manifest and plugin extension contracts | F | Extension contracts | Core and Plugin MVP | Design | ACCEPTED (OWNER, 2026-12-15) |
| PL-D02 | Approve package trust and revocation policy | F | Publisher trust | Core and Plugin MVP | Decision | BLOCKED |
| PL-D03 | Review DB-A01–03 proposals | F | Database amendments | Core and Plugin MVP | Decision | DEFER RECORDED (OWNER, 2026-12-15; DB-A01–03 deferred) |
| PL-01 | Implement dynamic registry and compatibility graph | F | Registry | Core and Plugin MVP | Implementation | BLOCKED |
| PL-02 | Implement trusted package staging and controlled bootstrap | F | Intake and bootstrap | Core and Plugin MVP | Implementation | BLOCKED |
| PL-03 | Implement installation, activation and contribution withdrawal | F | Lifecycle baseline | Core and Plugin MVP | Implementation | BLOCKED |
| PL-04 | Implement verified plugin update and recovery | F | Lifecycle recovery | Core and Plugin MVP | Implementation | BLOCKED |
| PL-05 | Implement retained uninstall, reinstall and guarded purge | F | Retention lifecycle | Core and Plugin MVP | Implementation | BLOCKED |
| PL-06 | Integrate eligible owner extensions | F | Shared contributions | Core and Plugin MVP | Implementation | BLOCKED |
| PLAN-PV | Specify detailed plugin validation cases | F | Validation specification | Core and Plugin MVP | Design | BLOCKED |
| V-PLUGIN | Verify plugin lifecycle, contracts and recovery | F | Lifecycle acceptance | Core and Plugin MVP | Validation | BLOCKED |
| POC-PREP | Prepare DEC-014 isolated protocol and compare candidates | G | Feasibility preparation | Core and Plugin MVP | Design | BLOCKED |
| POC-RUN | Execute separately authorized DEC-014 proof | G | Feasibility evidence | Core and Plugin MVP | Validation | BLOCKED |
| POC-DEC | Review DEC-014 evidence and approve mechanism if eligible | G | Mechanism decision | Core and Plugin MVP | Decision | BLOCKED |
| SPA-EXT | Implement approved independent dynamic frontend mechanism | G | Production integration | Core and Plugin MVP | Implementation | BLOCKED |
| CRUD-D | Specify CRUD owner resource and field/action contracts | H | Resource contract | Core and Plugin MVP | Design | UNBLOCKED (PL-D01, UI-01 accepted; start not authorized) |
| CRUD-B | Implement reusable CRUD backend | H | Backend | Core and Plugin MVP | Implementation | BLOCKED |
| CRUD-F | Implement reusable CRUD frontend | H | Presentation | Core and Plugin MVP | Implementation | BLOCKED |
| V-CRUD | Verify reusable CRUD extensibility | H | Extensibility | Core and Plugin MVP | Validation | BLOCKED |
| LIC-D | Resolve license security, commercial and recovery policy | I | License policy | Commercial Core | Decision | BLOCKED |
| LIC-I | Implement approved developer-side issuer | I | Developer issuer | Commercial Core | Implementation | BLOCKED |
| LIC-V | Implement client verifier, selection and renewal | I | Client verification | Commercial Core | Implementation | BLOCKED |
| ENT-01 | Implement dynamic entitlements and atomic quota | I | Dynamic restrictions | Commercial Core | Implementation | BLOCKED |
| V-LIC | Verify licensed distribution and failure recovery | I | Licensed distribution gate | Commercial Core | Validation | BLOCKED |
| BR-01 | Implement optional Branch hierarchy and memberships | J | Branch data and API | Reference Plugin | Implementation | BLOCKED |
| BR-02 | Implement Branch capacity, scoped views and actions | J | Branch capacity and UI | Reference Plugin | Implementation | BLOCKED |
| V-BR | Verify Branch independence, lifecycle and scope | J | Reference acceptance | Reference Plugin | Validation | BLOCKED |
| OPS-01 | Approve backup, retention and recovery policy | K | Backup design | Core and Plugin MVP | Decision | BLOCKED |
| OPS-02 | Implement and verify foundational backup and restore | K | Backup and restore | Core and Plugin MVP | Implementation | BLOCKED |
| MOD-01 | Implement Media and Notifications services | K | Media and notifications | Core and Plugin MVP | Implementation | BLOCKED |
| MOD-02 | Implement localization and Import/Export | K | Localization and transfer | Core and Plugin MVP | Implementation | BLOCKED |
| MOD-03 | Implement System Health Monitoring and System Updates | K | Health and updates | Commercial Core | Implementation | BLOCKED |
| HOST-01 | Verify actual cPanel and production-like deployment | K | Deployment evidence | Commercial Core | Validation | BLOCKED |
| SEC-REL | Execute integrated runtime security and regression acceptance | K | Security acceptance | Commercial Core | Validation | BLOCKED |
| REL-01 | Review commercial release readiness | K | Commercial readiness | Commercial Core | Release acceptance | BLOCKED |
| PUB-D | Resolve public rendering, theme and SEO design | L | Public design | Public Frontend, Theme and SEO | Design | BLOCKED |
| PUB-01 | Implement public frontend, Theme and SEO capabilities | L | Themes and SEO | Public Frontend, Theme and SEO | Implementation | BLOCKED |
| API-01 | Implement approved API foundation and ecosystem interfaces | L | API and ecosystem | Future Ecosystem | Implementation | BLOCKED |
| REL-L | Review public and future ecosystem release | L | Public ecosystem readiness | Future Ecosystem | Release acceptance | BLOCKED |

## ENV-01 — Harden PSD environment selection and VS Code activation

- **Classification and hierarchy:** Correction; Phase B Pre-installation readiness; Environment
- **Proposed release:** Foundation
- **Objective:** Harden PSD environment selection and VS Code activation
- **Scope:** Correct ENV-F01–04 in `scripts/psd-env.ps1`, `scripts/verify-environment.ps1` and `.vscode/settings.json`.
- **Exclusions:** `scripts/php.ps1` and `scripts/composer.ps1` are read-only regression targets. Persistent PATH, execution policy, XAMPP installations and server configuration are protected.
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-01. Adjacent task work stays excluded.
- **Hard dependencies:** —
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-011 / STD-QA-001, STD-TST-001, STD-QA-004, STD-OPS-001
- **Threats and risks:** TH-OPE-011, TH-OPE-012 / R-10
- **Review findings and open decisions:** ENV-F01, ENV-F02, ENV-F03, ENV-F04 / —
- **Expected deliverables:** Three bounded corrections and the [ENV-01 report](ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md).
- **Anticipated ownership:** The three files in scope, the authorized documentation updates, and the ENV-01 report.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Positive target/INI/extensions tests and negative missing/wrong/failure paths, space paths, repeated and non-root terminal activation; protected XAMPP1 and other PATH entries unchanged
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Positive target/INI/extensions tests and negative missing/wrong/failure paths, space paths, repeated and non-root terminal activation; protected XAMPP1 and other PATH entries unchanged; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITH DOCUMENTED DOWNSTREAM CONDITIONS. The owner accepted ENV-T41–43 and the independent review. The [ENV-01-R1 report](ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md) records 58/58 tests and 140/140 criteria.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PRE-01 — Verify actual XAMPP2 and tooling baseline

- **Classification and hierarchy:** Validation; Phase B Pre-installation readiness; Environment
- **Proposed release:** Foundation
- **Objective:** Verify actual XAMPP2 and tooling baseline
- **Scope:** Gather evidence for CLI, Apache/web PHP, Composer, npm/Node, Git and database server identity; distinguish TCP and owner evidence from authenticated SQL
- **Exclusions:** Approved read-only environment scope, no unauthorised SQL or configuration
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-02. Adjacent task work stays excluded.
- **Hard dependencies:** ENV-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify actual XAMPP2 and tooling baseline outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Approved read-only environment scope, no unauthorised SQL or configuration; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Tool statuses and exact paths agree; unsupported or unknown runtime values explicitly block dependent operations
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Tool statuses and exact paths agree; unsupported or unknown runtime values explicitly block dependent operations; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED AS PARTIAL by the owner on 2026-12-14 (DEC-047); safe web-runtime verification remains deferred, and KI-010 stays open. Previous detail: PARTIAL — SAFE WEB RUNTIME VERIFICATION BLOCKED. Post-correction owner Desktop 5.1 runtime evidence satisfies Composer checks. PRE01-F01 is corrected, source reviewed, runtime verified, accepted and closed by the owner. PRE-01 acceptance remains pending. Web PHP version and four extensions are verified. The remaining web fields require an isolated route. WEB-01 owner evidence now confirms live Apache and wildcard listener ownership at the observed time. Active configuration attribution and effective route isolation remain unverified. Supplemental owner evidence completed SQL mode verification. See the [PRE-01 report](PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md).
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PRE-02 — Protect project root before sensitive files

- **Classification and hierarchy:** Security; Phase B Pre-installation readiness; HTTP boundary
- **Proposed release:** Foundation
- **Objective:** Protect project root before sensitive files
- **Scope:** Under separate server authorization inventory document roots and aliases and establish deny policy with harmless fixtures
- **Exclusions:** Apache/host boundary only if authorized; no real secrets
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-01
- **Conditional dependencies:** —
- **Requirements and use cases:** BR-014 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-OPS-002
- **Threats and risks:** TH-OPE-001, TH-OPE-002, TH-OPE-003, TH-OPE-007 / R-10
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Protect project root before sensitive files outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Apache/host boundary only if authorized; no real secrets; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Both localhost/psd and intended/alternate paths deny private fixture classes while intended public fixtures work
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Both localhost/psd and intended/alternate paths deny private fixture classes while intended public fixtures work; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED by the owner on 2026-12-14 (DEC-049) as an interim control: Apache Directory deny for the stale public copy `htdocs\psd` (Option B). Evidence: docs/roadmap/pre-02-p01/PRE_02_OPTION_B_EVIDENCE.md. KI-010 stays open, and the stale copy removal (Option A) is not decided. Full protection of the canonical PSD tree on every mapping is not claimed beyond the verified localhost and HTTPS paths.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PRE-03 — Approve framework compatibility and staging plan

- **Classification and hierarchy:** Decision; Phase B Pre-installation readiness; Staging readiness
- **Proposed release:** Foundation
- **Objective:** Approve framework compatibility and staging plan
- **Scope:** Confirm candidate PHP/Composer/package matrix, unique non-web staging, backup and collision plan with script policy
- **Exclusions:** Proposal and evidence review; no install
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-01, PRE-02
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-001, DEC-015 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-008
- **Expected deliverables:** Approve framework compatibility and staging plan outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Proposal and evidence review; no install; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Owner accepts evidence for viable dependency candidates, protected inventory and recovery approach
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Owner accepts evidence for viable dependency candidates, protected inventory and recovery approach; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED (OWNER, 2026-12-14), matching the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PSD-010 — Laravel Fresh Installation

- **Classification and hierarchy:** Implementation; Phase C Application foundation; Laravel foundation
- **Proposed release:** Foundation
- **Objective:** Laravel Fresh Installation
- **Scope:** Install only in approved unique private staging, inspect lock/scripts, merge approved nonconflicting files and verify base Laravel under target PHP
- **Exclusions:** Fresh staging and authorized workspace merge; no Git, database creation, plugin code or frontend integration
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-02, G-03, G-04. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-03
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-004, DEC-013 / STD-QA-001, STD-TST-001, STD-PHP-001, STD-PHP-002, STD-PHP-003
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Laravel Fresh Installation outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Fresh staging and authorized workspace merge; no Git, database creation, plugin code or frontend integration; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Target wrapper and lock reproduce approved skeleton; no overwrite; unsafe script/target is rejected; verify protected hashes and authorized smoke evidence
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Target wrapper and lock reproduce approved skeleton; no overwrite; unsafe script/target is rejected; verify protected hashes and authorized smoke evidence; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED (OWNER, 2026-12-14, DEC-046) within the Laravel foundation scope verified by docs/roadmap/PSD_010_VERIFICATION_EVIDENCE.md. This acceptance authorizes no further execution.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PSD-011 — Git Initialization

- **Classification and hierarchy:** Implementation; Phase C Application foundation; Version control
- **Proposed release:** Foundation
- **Objective:** Git Initialization
- **Scope:** Review initial local repository scope and exclusions; initialize and record approved local baseline
- **Exclusions:** Local Git only, no remote or push
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-05. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-010
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-QA-005
- **Threats and risks:** TH-OPE-017 / R-11
- **Review findings and open decisions:** SPA-F05 / —
- **Expected deliverables:** Git Initialization outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Local Git only, no remote or push; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Initial commit is reviewable and contains no secrets, dumps or generated dependencies; restore point recorded
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Initial commit is reviewable and contains no secrets, dumps or generated dependencies; restore point recorded; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependency PSD-010 accepted. Git initialization needs a separate owner approval (AGENTS.md) before any repository change.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-01 — Create approved private GitHub repository

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Create approved private GitHub repository
- **Scope:** Confirm account, private visibility and access owners before repository creation
- **Exclusions:** Explicit external action approval; local work remains independent
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-06. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-011
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Create approved private GitHub repository outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Explicit external action approval; local work remains independent; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Repository is private and correctly owned; abort if identity or visibility differs
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Repository is private and correctly owned; abort if identity or visibility differs; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-02 — Configure approved GitHub remote

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Configure approved GitHub remote
- **Scope:** Bind reviewed remote identity to local repo, with scoped authentication
- **Exclusions:** Separate approval; no push
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** GH-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Configure approved GitHub remote outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Separate approval; no push; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Remote identity checked and no credentials stored in repository
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Remote identity checked and no credentials stored in repository; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-03 — Review and scan proposed remote payload

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Review and scan proposed remote payload
- **Scope:** Scan intended commits for secrets, private keys, dumps and customer data; review generated artifact exclusions
- **Exclusions:** Local authorized scans only; no disclosure
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-06. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-011
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Review and scan proposed remote payload outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Local authorized scans only; no disclosure; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Clean reviewed commit set and blocked push on any sensitive finding
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Clean reviewed commit set and blocked push on any sensitive finding; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-04 — Push reviewed baseline privately

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Push reviewed baseline privately
- **Scope:** Authorize exact private destination, reviewed commit and branch
- **Exclusions:** Separate approval for transmission; no force push
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-22. Adjacent task work stays excluded.
- **Hard dependencies:** GH-02, GH-03
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Push reviewed baseline privately outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Separate approval for transmission; no force push; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Remote commit matches approved local tip and visibility remains private
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Remote commit matches approved local tip and visibility remains private; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-05 — Assess external review integration

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Assess external review integration
- **Scope:** Verify account availability and exact least-privilege scope before connecting review tool
- **Exclusions:** Separate approval for grants and transmission
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** GH-04
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Assess external review integration outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Separate approval for grants and transmission; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Connector scope, audit and revoke route documented; local snapshot fallback if unavailable
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Connector scope, audit and revoke route documented; local snapshot fallback if unavailable; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## GH-06 — Review and revoke remote access

- **Classification and hierarchy:** Optional; Phase C Application foundation; Optional remote
- **Proposed release:** Foundation
- **Objective:** Review and revoke remote access
- **Scope:** Audit membership and integration grants and revoke excess access if authorized
- **Exclusions:** Separate access-change approval; no uncontrolled access
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** GH-04
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Review and revoke remote access outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Separate access-change approval; no uncontrolled access; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Only approved identities remain; revocation evidence recorded
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Only approved identities remain; revocation evidence recorded; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFERRED; optional election and action-specific approval
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PSD-012 — Virtual Host and Database Configuration

- **Classification and hierarchy:** Implementation; Phase C Application foundation; Runtime boundary
- **Proposed release:** Foundation
- **Objective:** Virtual Host and Database Configuration
- **Scope:** Configure approved dev hostname/public root and separate app/test connection targets under explicit server and SQL permissions
- **Exclusions:** Approved hosts/Apache/database accounts only; no business migrations
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-03, G-05. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-010, PRE-02
- **Conditional dependencies:** PSD-011: When owner chooses a version-controlled baseline before local config
- **Requirements and use cases:** BR-001, BR-002 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-006 / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-018 / R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Virtual Host and Database Configuration outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Approved hosts/Apache/database accounts only; no business migrations; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Reverify alternate-route private denial, web/CLI target identity, separate authenticated app/test targets and least privilege evidence
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Reverify alternate-route private denial, web/CLI target identity, separate authenticated app/test targets and least privilege evidence; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED by the owner on 2026-12-14 (DEC-050) within the scope verified in docs/roadmap/PSD_012_EXECUTION_EVIDENCE.md: psd.test vhost, loopback fallback, hosts entry, HTTP/HTTPS status checks and read-only database grants. Not verified and not accepted: psd_migrator grants, web/CLI identity comparison, LAN access over 443. Acceptance authorizes no further configuration change.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PSD-013 — Vue, Inertia and Bootstrap Foundation

- **Classification and hierarchy:** Implementation; Phase C Application foundation; Frontend foundation
- **Proposed release:** Foundation
- **Objective:** Vue, Inertia and Bootstrap Foundation
- **Scope:** Integrate resolved Vue/Inertia/Bootstrap/Vite JS with initial Core page, layout and production build
- **Exclusions:** Core frontend foundation only; DEC-014 not satisfied by this task
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-012
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SPA-001, FR-SPA-002, FR-SPA-003, FR-SPA-004, FR-SPA-005 / UC-008, UC-022, UC-032, UC-033; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-002, DEC-003 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Vue, Inertia and Bootstrap Foundation outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Core frontend foundation only; DEC-014 not satisfied by this task; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Normal internal visit preserves shell, responsive baseline and no required production Node runtime; browser/build evidence
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Compare protected paths and exact runtime target before/after.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Normal internal visit preserves shell, responsive baseline and no required production Node runtime; browser/build evidence; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED within private development scope on 2026-12-08T05:01:05Z. The formal PSD-012 dependency and readiness gates remain unchanged; the historical execution exception is complete and grants no continuing authority.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

Private design package EX-CORE-DES-01. EX-CORE-DES-01 authorized a private documentation exception for DES-01, DES-02, DES-03 and SEC-01 while PSD-012 and PRE-03 remain unsatisfied. The physical schema, identity, capability and security reconciliation proposals are complete and pending independent review and owner decision approval. Formal task dispositions, the dependency matrix and all readiness gates retain their existing status. DB-01 remains blocked and unauthorized.

The owner accepted CORE-DES-01 delivery and the physical subset in principle on 2026-12-08T21:32:37Z. Technical acceptance recorded 23 PASS and 9 PASS WITH QUALIFICATION. Independent assessment recorded 7 PASS, 14 PASS WITH QUALIFICATION and 5 PARTIAL. EX-CORE-DES-01-R1 records proposed installation-configurable control modes, assurance persistence, migration contracts and targeted security applicability corrections. Existing independent PARTIAL dispositions and CD-IR-F01 through F10 remain preserved. DB-01 remains blocked and unauthorized.

## DES-01 — Approve Core physical database design

- **Classification and hierarchy:** Decision; Phase D Core security foundation; Physical schema
- **Proposed release:** Foundation
- **Objective:** Approve Core physical database design
- **Scope:** Review keys, columns, collation, constraints, indexes, isolation and migration boundaries on verified target
- **Exclusions:** Owner schema approval only; preserve 38/188 proposals pending approved changes
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-07. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-012
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-007, DEC-025 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Approve Core physical database design outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Owner schema approval only; preserve 38/188 proposals pending approved changes; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Document accepted DDL boundary and map negative integrity and recovery tests; no migration executed
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Document accepted DDL boundary and map negative integrity and recovery tests; no migration executed; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15). Evidence: docs/database/DES_01_ACCEPTED_SCHEMA_RECORD.md (18 tables, 92 columns, read-only listing); docs/roadmap/DES_01_SCOPE.md; docs/roadmap/DES_01_PHY03_FIX_PROPOSAL.md (PHY-03 to PHY-06 evidence). Conditions: (1) PHY-06 plugin tables (plugin_versions and plugins columns) remain approved exceptions pending PL-D03 and PL-01; (2) a real two-connection MariaDB deadlock is not tested, the retry logic is covered by tests/Feature/AuthorizationGuardRetryTest.php (4 tests, 289 of 289 full suite on psd_test_db); (3) migrations dated 11 to 14 December are recorded as the DEC-057 exception list, not rolled back; (4) the independent reviewer verdict of 2026-12-15 was NOT READY before these records were added; no fresh independent verdict is recorded after the update.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## DES-02 — Resolve identity and authentication policies

- **Classification and hierarchy:** Decision; Phase D Core security foundation; Identity policy
- **Proposed release:** Foundation
- **Objective:** Resolve identity and authentication policies
- **Scope:** Approve canonical equality, session/recovery/MFA bounds and lifecycle, preserving disjoint username/email namespaces
- **Exclusions:** Policy review; no implementation or secret handling
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-03
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUTH-001, FR-AUTH-004 / UC-001; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-003, OD-004, OD-028
- **Expected deliverables:** Resolve identity and authentication policies outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Policy review; no implementation or secret handling; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Canonical collisions, deactivation, release, password and session policy have owner-approved expected behavior
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Canonical collisions, deactivation, release, password and session policy have owner-approved expected behavior; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED by the Project Owner on 2026-12-14 (DEC-042). Gate G-09 is approved; CORE-01 still needs its own authorization.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## DES-03 — Approve protected capability and delegation catalogue

- **Classification and hierarchy:** Decision; Phase D Core security foundation; Protected authority
- **Proposed release:** Foundation
- **Objective:** Approve protected capability and delegation catalogue
- **Scope:** Resolve last-admin scope, delegation, protected identifiers and in-flight revocation treatment
- **Exclusions:** No hidden developer access or direct grants enabled by default
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-03
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-016 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-001, OD-002, OD-006
- **Expected deliverables:** Approve protected capability and delegation catalogue outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No hidden developer access or direct grants enabled by default; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Catalogue and authorization failure rules approved, including concurrent protected administrator change
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Catalogue and authorization failure rules approved, including concurrent protected administrator change; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED (OWNER, 2026-12-14, DEC-044) for the protected authority policy in DEC-043. The protected capability catalogue is confirmed by the owner on 2026-12-15 as two capabilities only, the ones already protected in code: core.audit.read and core.settings.protected.write (see docs/roadmap/CORE_03_SCOPE.md). G-10 remains open: this record does not satisfy the gate, which needs CORE-03 accepted under its own scope. No implementation is authorized.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

The owner accepted CORE-DES-01-R1 delivery with qualifications on 2026-12-08T21:59:10Z. Technical totals were 22 PASS, 1 PASS WITH QUALIFICATION and 1 PARTIAL; independent totals were 11 PASS, 13 PASS WITH QUALIFICATION and 2 PARTIAL. CD-IR-F01 through F10 and R1-IR-F01 through F12 remain recorded. EX-SEC-01-COMPLETE-01 completes a private documentary reconciliation proposal despite unsatisfied PRE-03. SEC-01 remains pending independent review and owner acceptance. Existing gates, accepted qualifications and approved risk classifications remain in force. DB-01 remains blocked and unauthorized.

## SEC-01 — Refine threat and requirement control evidence

- **Classification and hierarchy:** Correction; Phase D Core security foundation; Threat specification
- **Proposed release:** Foundation
- **Objective:** Refine threat and requirement control evidence
- **Scope:** Resolve STD-F01–03 in separately scoped authoritative threat/matrix correction; verify independent control objectives and per-threat residuals
- **Exclusions:** Protected baseline changes need explicit review; no risk downgrade
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PRE-03
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** STD-F01, STD-F02, STD-F03 / —
- **Expected deliverables:** Refine threat and requirement control evidence outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Protected baseline changes need explicit review; no risk downgrade; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Threat-specific decision/standard references and defensible likelihood, residuals and exact security traces accepted
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Threat-specific decision/standard references and defensible likelihood, residuals and exact security traces accepted; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITH CONDITIONS (OWNER, 2026-12-15). Scope: docs/roadmap/SEC_01_SCOPE.md. Correction layers docs/security/SEC_01_CORRECTION_BATCH_1.md and _BATCH_2.md cover all 142 matrix scenarios (140 mandatory and 2 supplemental). Conditions: citation substance checked at title level only, not per scenario in full; owner-fit for S-130, S-136 and S-139 kept as copied, with owner-fit notes recorded; the 148-row and two-referral figure is withdrawn pending reconciliation in the decision register. Protected original security documents unchanged. Independent read-only review: PASS WITH FINDINGS (advisory).
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

The owner accepted SEC-01-COMPLETE-01 documentary reconciliation on 2026-12-08T22:16:52Z. SC-IR-F01 through F08, CD-IR-F01 through F10, R1-IR-F01 through F12, both independent referrals, KI-019 and earlier qualifications retain their dispositions. EX-DB-01-PRIVATE-01 authorized bounded private migration implementation on 2026-12-08T22:20:56Z. Relevant DES-01/02/03 and SEC-01 contracts are accepted solely under the task-local exception; formal predecessors and deployment gates retain their existing status. The fourteen migration sources and pinned native ledger contract passed offline verification. DB-01 is PARTIAL: authenticated XAMPP2 target and owner-controlled provisioning authority were unavailable, so no disposable resources were created, no SQL was executed and no live acceptance was claimed. CORE-01 remains unauthorized. DB-01-PRIVATE-01-R1 then executed the owner-assisted live A/B verification on 2026-12-09 under EX-DB-01-PRIVATE-01-R1: 15 tables, 71 columns, 14 restrictive foreign keys and 18 named CHECK constraints in both schemas, normalized A/B equality, guard singleton, repeat no-op, fixtures, one controlled failure/recovery and verified cleanup with existing catalogs and grants preserved. DB-01 remains not formally accepted, and CORE-01 remains unauthorized.

The owner formally accepted the DB-01 private Core physical migration implementation with documented qualifications on 2026-12-09 and authorized EX-DB-01-CLOSE-01 for local Git closure. The consolidated final disposition of the 32 original criteria is 17 PASS and 15 PASS WITH QUALIFICATION after corrections; the original technical register (29 PASS, 3 qualified) and independent register (9 PASS, 16 qualified, 2 PARTIAL, 1 FAIL) remain preserved as historical evidence. The framework-only `utf8mb4_general_ci` exception is approved for the native Laravel `migrations` ledger only. The plugin-ownership CHECK branch remains deferred, DB-IR-F04 is corrected to exact authenticated account binding, and the R1 credential-sanitization failure was corrected with the original archive restricted as provenance. CORE-01 remains unauthorized pending separate owner authorization.

## DB-01 — Implement reproducible Core migrations

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Core migrations
- **Proposed release:** Foundation
- **Objective:** Implement reproducible Core migrations
- **Scope:** Implement approved identity/authorization/audit/settings ownership and controlled migration ledger on verified isolated target
- **Exclusions:** Approved Core schema only; no plugin data migrations or production data
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-07, G-08, G-09. Adjacent task work stays excluded.
- **Hard dependencies:** DES-01, DES-02, DES-03, SEC-01
- **Conditional dependencies:** —
- **Requirements and use cases:** NFR-DATA-001 / UC-019, UC-037, UC-045; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-029 / STD-QA-001, STD-TST-001, STD-DB-001, STD-DB-002, STD-DB-003, STD-DB-005, STD-DB-006
- **Threats and risks:** TH-DAT-013, TH-DAT-015 / R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement reproducible Core migrations outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Approved Core schema only; no plugin data migrations or production data; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Fresh and repeat migration evidence; constraints reject invalid state and failed partial changes recover safely
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Fresh and repeat migration evidence; constraints reject invalid state and failed partial changes recover safely; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED within private development scope on 2026-12-09 with documented qualifications. Live physical verification completed under EX-DB-01-PRIVATE-01-R1. V-CORE remains unsatisfied and CORE-01 requires separate authorization.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CORE-01 — Implement account identity and lifecycle

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Identity
- **Proposed release:** Foundation
- **Objective:** Implement account identity and lifecycle
- **Scope:** Account uniqueness, status, reservation/reuse workflow, authorized administration and safe projections
- **Exclusions:** Core user ownership only
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-09. Adjacent task work stays excluded.
- **Hard dependencies:** DB-01
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUTH-001, FR-USER-001, FR-USER-002, FR-USER-003, FR-USER-004 / UC-001, UC-002, UC-003; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-AUTH-001
- **Threats and risks:** TH-AUT-008, TH-AUT-009, TH-AUT-010, TH-DAT-006 / R-01, R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement account identity and lifecycle outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Core user ownership only; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Canonical collision/deactivation cases fail safely and retained claims cannot be reused without approved release
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Canonical collision/deactivation cases fail safely and retained claims cannot be reused without approved release; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, with the draft decisions confirmed (username 3 to 32 characters; release of a deactivated account's username and email by an administrator only, no time limit). Verified: duplicate and retained-claim tests, administrator release and its refusal for active accounts, password-hash projection tests, and a browser check on test account psd_ui_test (#7). Qualifications: no independent review; V-CORE remains unsatisfied; the username limit applies to new accounts only; no time-limited release. See docs/roadmap/CORE_01_SCOPE.md.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CORE-02 — Implement authentication and session security

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Authentication
- **Proposed release:** Foundation
- **Objective:** Implement authentication and session security
- **Scope:** Password verifier, approved login/recovery flow, generic errors, throttling, session lifecycle and CSRF
- **Exclusions:** No unresolved alternate authentication mechanism assumed
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-09. Adjacent task work stays excluded.
- **Hard dependencies:** CORE-01
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUTH-001, FR-AUTH-002, FR-AUTH-003, FR-AUTH-004, FR-AUTH-005, FR-AUTH-006, FR-SEC-002 / UC-001; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-AUTH-002, STD-AUTH-003
- **Threats and risks:** TH-AUT-001, TH-AUT-002, TH-AUT-003, TH-AUT-004, TH-AUT-005, TH-AUT-006, TH-AUT-007, TH-AUT-011, TH-AUT-012 / R-01
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement authentication and session security outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No unresolved alternate authentication mechanism assumed; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Guessing/enum/session fixation/logout/CSRF negatives and scoped recovery evidence pass
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Guessing/enum/session fixation/logout/CSRF negatives and scoped recovery evidence pass; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, with qualifications. Verified by tests: sign-in and reset generic responses, login throttling, session regeneration and logout, session revocation on password paths, CSRF refusal (419), and reset-token lifetime of 30 minutes (ID-04). Qualifications: no independent review; V-CORE remains unsatisfied; MFA and WebAuthn are not adopted for this release; session and throttling values are the owner-confirmed ones in docs/roadmap/CORE_02_SCOPE.md. Session revocation epochs and cross-worker revocation remain with PHY-05.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CORE-03 — Implement roles, permissions and assignment-bound scopes

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Authorization
- **Proposed release:** Foundation
- **Objective:** Implement roles, permissions and assignment-bound scopes
- **Scope:** Flat roles, same-assignment permission/scope, guarded delegation and fresh revocation on all affected entry points
- **Exclusions:** Direct user grants disabled; no branch requirement
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-10. Adjacent task work stays excluded.
- **Hard dependencies:** CORE-02, DES-03
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-ROLE-001, FR-ROLE-002, FR-PERM-001, FR-PERM-002, FR-PERM-003, FR-PERM-004, FR-PERM-005, FR-PERM-006, BR-007 / UC-002, UC-003, UC-004, UC-008, UC-009, UC-022, UC-023, UC-024, UC-030, UC-031, UC-034, UC-035, UC-036, UC-037, UC-041; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-020, DEC-022 / STD-QA-001, STD-TST-001, STD-AUTHZ-001, STD-AUTHZ-003
- **Threats and risks:** TH-ACZ-001, TH-ACZ-002, TH-ACZ-003, PT-07, TH-ACZ-007, TH-ACZ-008, TH-ACZ-009, TH-ACZ-012, TH-ACZ-013, TH-ACZ-014 / R-02
- **Review findings and open decisions:** — / OD-005, OD-007
- **Expected deliverables:** Implement roles, permissions and assignment-bound scopes outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Direct user grants disabled; no branch requirement; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Cross-assignment, stale browser and deferred revocation denied; required absent provider fails safely
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Cross-assignment, stale browser and deferred revocation denied; required absent provider fails safely; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, with qualifications. Acceptance was recorded before the post-acceptance review fixes of 2026-12-15, which are now in place: permission escalation refused for role create, role update and CSV import; over-grant and OD-006 checks and continuity checks run under the guard lock; disable refused while users hold the role. Verified by tests (Core03RoleAuthorityTest, ControlModeTest, RoleTrashTest, RoleCsvImportTest): full suite 229 of 229 on psd_test_db. Qualifications: one read-only sub-agent review on 2026-12-15 (findings addressed as above), no further independent review; the race fixes are not proven by a concurrency test; V-CORE remains unsatisfied; guarded delegation (admin_delegations) is not implemented; the required-absent-provider rule has no provider and no test; cross-scope is untested (single default scope); stale revocation: an open session of a deactivated account is refused on its next request (DeactivatedSessionTest, in-process), and two independent HTTP sessions against a local app on psd_test_db were refused after deactivation on 2026-12-15 (curl with separate cookie jars, not a visual browser). A visual two-browser check was performed by the owner in Chrome (normal and incognito windows) on 2026-12-15: after the account was deactivated by an administrator, the open session showed the login page and sign-in was refused. Gate G-10 is not recorded as satisfied and remains open for the owner decision. See docs/roadmap/CORE_03_SCOPE.md.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CORE-04 — Implement Core Super Admin and client administration

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Administration authority
- **Proposed release:** Foundation
- **Objective:** Implement Core Super Admin and client administration
- **Scope:** Protected roles, bounded delegation and last effective administrator continuity
- **Exclusions:** Client operator cannot gain issuer, server or framework authority
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-10. Adjacent task work stays excluded.
- **Hard dependencies:** CORE-03
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-CSA-001, FR-CSA-002, FR-CSA-003, FR-CLIENT-001, FR-CLIENT-002, FR-CLIENT-003 / UC-002, UC-003, UC-005, UC-034, UC-035; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-026 / STD-QA-001, STD-TST-001, STD-AUTHZ-002
- **Threats and risks:** TH-ACZ-004, TH-ACZ-005, TH-ACZ-006, TH-DAT-007 / R-02, R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement Core Super Admin and client administration outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Client operator cannot gain issuer, server or framework authority; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Concurrent removals cannot eliminate last administrator; over-grant and cross-installation operations denied
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Concurrent removals cannot eliminate last administrator; over-grant and cross-installation operations denied; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, after the visual two-browser session check and the G-10 acceptance. Scope: docs/roadmap/CORE_04_SCOPE.md (approved as scope 2026-12-15; implementation authorized by the owner the same day). Evidence: tests/Feature/Core04AdministrationTest.php (8 tests: protected Super Admin role, last-administrator continuity on single update, bulk, revocation, client administrator over-grant) and tests/Feature/Core04ConcurrencyTest.php (concurrent removal of the last two Super Admins; psd_test_db only; committed rows removed in tearDown). Full suite 238/238 on MariaDB psd_test_db. FR-CLIENT-001/002 are partial, implemented as settings (OrganizationProfileSettingTest, ContactEmailSettingTest, BrandingTest). Cross-installation denial is not applicable in this release (owner decision 2026-12-15). V-CORE remains unsatisfied. Gate G-10 was accepted by the owner on 2026-12-15. Full suite 257/257 on MariaDB psd_test_db. The owner will accept CORE-04 after a visual two-browser check, which the owner performs; that check is not yet recorded, so acceptance is pending. SettingsSeeder was run on psd_db by the owner's instruction on 2026-12-15 (cache cleared); the three new definitions appear on the Settings page. CORE-05 stays blocked until CORE-04 is accepted.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CORE-05 — Implement redacted audit and Core security boundaries

- **Classification and hierarchy:** Implementation; Phase D Core security foundation; Audit and security
- **Proposed release:** Foundation
- **Objective:** Implement redacted audit and Core security boundaries
- **Scope:** Owner audit, redaction, safe errors, administration visibility and explicit egress/config boundaries
- **Exclusions:** Retention policy and protected log access; no historical risk acceptance
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** CORE-04
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUDIT-001, FR-AUDIT-002, FR-AUDIT-003, FR-SEC-001, FR-SEC-004, NFR-SEC-001, BR-009 / UC-001, UC-002, UC-003, UC-004, UC-005, UC-010, UC-012, UC-013, UC-014, UC-020, UC-021, UC-026, UC-027, UC-028, UC-030, UC-035, UC-047; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-SEC-001, STD-SEC-002, STD-SEC-003, STD-SEC-010, STD-SEC-006, STD-LAR-001, STD-LAR-002, STD-LAR-003, STD-LAR-004, STD-LAR-005, STD-LAR-006, STD-SEC-007, STD-SEC-008, STD-SEC-009
- **Threats and risks:** TH-PLU-002, PT-05, TH-PLU-009, TH-LIC-003, TH-LIC-012, TH-FRO-001, TH-FRO-002, TH-FRO-003, TH-FRO-004, TH-FRO-005, TH-FRO-006, TH-FRO-014, TH-FRO-017, TH-OPE-010, PT-14, TH-OPE-016, TH-OPE-018 / R-04, R-06, R-07, R-08, R-11
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement redacted audit and Core security boundaries outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Retention policy and protected log access; no historical risk acceptance; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Attributable redacted events and safe production responses, including unauthorized export/read denial
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Attributable redacted events and safe production responses, including unauthorized export/read denial; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15. Scope: docs/roadmap/CORE_05_SCOPE.md. Allow-list and redaction (AuditContextPolicy), tests in tests/Feature/Core05AuditAndBoundariesTest.php; full suite 269/269 on MariaDB psd_test_db. Database grants: on the local psd_db, the application user no longer has UPDATE or DELETE on audit_events (verified read-only); the server grant is still to be applied at upload. Qualifications recorded at acceptance: the route 403 denial is not written to the audit log; attributable-event coverage is a sample, not every security action; retention, export and SIEM stay excluded by owner decision. V-CORE remains blocked and is the next gate. CORE-03 is accepted within private development scope. Update 2026-12-15: the route 403 qualification is addressed by the AUDIT-DENIAL scope (docs/roadmap/AUDIT_DENIAL_SCOPE.md; implemented in app/Audit/DenialAuditRecorder.php, tests/Feature/AuditDenialTest.php, 7 of 7 passed, full suite 278 of 278); owner accepted that change on 2026-12-15 within private development scope.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## V-CORE — Verify Core security and concurrency

- **Classification and hierarchy:** Validation; Phase D Core security foundation; Core acceptance
- **Proposed release:** Foundation
- **Objective:** Verify Core security and concurrency
- **Scope:** Review exact fixtures/targets, two-session claims and guards, all entry points and independently observed release evidence
- **Exclusions:** No production data; no assumption of unverified control effectiveness
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** CORE-05
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUTH-001, FR-AUTH-002, FR-AUTH-003, FR-AUTH-004, FR-AUTH-005, FR-AUTH-006, FR-USER-001, FR-USER-002, FR-USER-003, FR-USER-004, FR-ROLE-001, FR-ROLE-002, FR-PERM-001, FR-PERM-002, FR-PERM-003, FR-PERM-004, FR-PERM-005, FR-PERM-006, FR-CSA-001, FR-CSA-002, FR-CSA-003, FR-CLIENT-001, FR-CLIENT-002, FR-CLIENT-003, FR-AUDIT-001, FR-AUDIT-002, FR-AUDIT-003, FR-SEC-001, FR-SEC-002, FR-SEC-004, NFR-SEC-001 / UC-001, UC-002, UC-003, UC-004, UC-005, UC-008, UC-010, UC-012, UC-013, UC-014, UC-020, UC-021, UC-022, UC-023, UC-024, UC-026, UC-027, UC-028, UC-030, UC-031, UC-034, UC-035, UC-036, UC-037, UC-041, UC-047; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-DB-004
- **Threats and risks:** TH-AUT-001, TH-AUT-002, TH-AUT-003, TH-AUT-004, TH-AUT-005, TH-AUT-006, TH-AUT-007, TH-AUT-008, TH-AUT-009, TH-AUT-010, TH-AUT-011, TH-AUT-012, TH-ACZ-001, TH-ACZ-002, TH-ACZ-003, PT-07, TH-ACZ-004, TH-ACZ-005, TH-ACZ-006, TH-ACZ-007, TH-ACZ-008, TH-ACZ-009, TH-ACZ-012, TH-ACZ-013, TH-ACZ-014, TH-DAT-006, TH-DAT-007, TH-DAT-013, TH-DAT-015, TH-PLU-002, PT-05, TH-PLU-009, TH-LIC-003, TH-LIC-012, TH-FRO-001, TH-FRO-002, TH-FRO-003, TH-FRO-004, TH-FRO-005, TH-FRO-006, TH-FRO-014, TH-FRO-017, TH-OPE-010, PT-14, TH-OPE-016, TH-OPE-018 / R-01, R-02, R-03, R-04, R-06, R-07, R-08, R-11
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify Core security and concurrency outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No production data; no assumption of unverified control effectiveness; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Revocation, claim and last-admin races meet expected commits; critical security uncertainty blocks enablement
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Revocation, claim and last-admin races meet expected commits; critical security uncertainty blocks enablement; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner on 2026-12-15, with the listed qualifications. Scope: docs/roadmap/V_CORE_SCOPE.md (approved 2026-12-15). Verified on psd_test_db: revocation race and claim race in tests/Feature/VCoreRaceTest.php (10 of 10 runs each); last-admin race in tests/Feature/Core04ConcurrencyTest.php (10 of 10 runs); full suite 271 of 271; entry-point review in scope section 11 (flag: Inertia DevTools route; configuration change not made). Qualifications: the revocation test checks one interleaving (uncommitted revoke, then commit), not a blocking race; the claim test checks the database unique key, not the HTTP registration path; two-session browser check not performed; route 403 denials are not audited (CORE-05 qualification). Gate G-11 remains a separate owner review. Update 2026-12-15: the route 403 qualification is addressed by the AUDIT-DENIAL scope (docs/roadmap/AUDIT_DENIAL_SCOPE.md; implemented in app/Audit/DenialAuditRecorder.php, tests/Feature/AuditDenialTest.php, 7 of 7 passed, full suite 278 of 278); owner accepted that change on 2026-12-15 within private development scope.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## UI-01 — Specify shared administration component catalogue

- **Classification and hierarchy:** Design; Phase E Administration foundation; UI contracts
- **Proposed release:** Foundation
- **Objective:** Specify shared administration component catalogue
- **Scope:** Resolve SPA-F01 with owners, input/output, access, focus, error, state, compatibility and verification
- **Exclusions:** Design only; no loader or runtime selection
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-013
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-HTML-001, STD-HTML-002, STD-HTML-003
- **Threats and risks:** — / —
- **Review findings and open decisions:** SPA-F01 / OD-027
- **Expected deliverables:** Specify shared administration component catalogue outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Design only; no loader or runtime selection; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Catalogue covers shared tables/forms/dialogs/navigation accessible feedback and extension boundaries
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Catalogue covers shared tables/forms/dialogs/navigation accessible feedback and extension boundaries; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED by the Project Owner on 2026-12-08T19:30:54Z after the scoped 25-component implementation, 24/24 implementation acceptance, 16/16 correction acceptance and accepted R3 review. The owner accepted UI-01 closure on 2026-12-08T20:23:01Z at commit `de51b1ff19c05e7a2fae292094d9053bffc465d9`. The independent closure review recorded 6 PASS, 6 PASS WITH QUALIFICATION and 3 PARTIAL. The owner accepted residual findings CLOSE-R2-IR-F01 through F07. Contradictory retained evidence leaves historical staged-blob equality and manifest reference resolution inconclusive. KI-019 remains open. UI-02/UI-03 dependencies, DEC-014 and production readiness retain their existing gates.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## UI-02 — Implement persistent administration shell and navigation

- **Classification and hierarchy:** Implementation; Phase E Administration foundation; Admin shell
- **Proposed release:** Foundation
- **Objective:** Implement persistent administration shell and navigation
- **Scope:** Reusable Bootstrap design system, route ownership, responsive shell, safe fallback and eligible menu projection
- **Exclusions:** Core works without business plugins; no dynamic plugin loader
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-11. Adjacent task work stays excluded.
- **Hard dependencies:** UI-01, V-CORE
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-MENU-001, FR-MENU-002, FR-SPA-001, FR-SPA-002, FR-SPA-003, FR-SPA-004, FR-SPA-005, NFR-ACCESS-001 / UC-004, UC-008, UC-022, UC-031, UC-032, UC-033; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-ENG-004, STD-ENG-005, STD-ENG-006, STD-ENG-001, STD-ENG-002, STD-ENG-003, STD-ENG-007, STD-ENG-008, STD-ENG-009, STD-VUE-001, STD-VUE-002
- **Threats and risks:** TH-FRO-007, TH-FRO-008, TH-FRO-015, TH-FRO-016, TH-FRO-018, TH-FRO-019, TH-FRO-021, TH-FRO-025, TH-FRO-026, TH-FRO-027 / R-08, R-09
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement persistent administration shell and navigation outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Core works without business plugins; no dynamic plugin loader; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Direct URL/history and no routine reload, denied links never authorize, Core fallback stays available
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Direct URL/history and no routine reload, denied links never authorize, Core fallback stays available; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED for the bounded private scope UI-02-P01 (owner confirmation 2026-12-14); full UI-02 acceptance remains blocked by V-CORE. The owner accepted the bounded private administration shell UI-02-P01 on 2026-12-08T20:46:56Z under implementation authorization EX-UI-02-P01-01. Technical acceptance recorded 22 PASS and 6 PASS WITH QUALIFICATION. Independent implementation review recorded 11 PASS and 11 PASS WITH QUALIFICATION. The owner accepted P01-IR-F01 through F10, all five implementation artifact identities, all three ZIP integrity checks and all 15 archived source identity comparisons. EX-UI-02-P01-CLOSE-01 authorizes the local closure checkpoint and independent closure review. V-CORE remains mandatory and unsatisfied for authorization-aware navigation and full UI-02 acceptance. UI-03 has not started.
- **Bounded private closure:** The owner accepted UI-02-P01 closure on 2026-12-08T20:59:28Z at commit c8d8f7bb9dcab9984b35f2d6ff38458d2c89880e, tree ba25da9b27ab0539896deaa29b2e630487f476a2. Closure technical review recorded 13 PASS and 3 PASS WITH QUALIFICATION. Independent closure review recorded 9 PASS and 7 PASS WITH QUALIFICATION. Accepted findings P01-CLOSE-IR-F01 through F06 and P01-IR-F01 through F10 remain in force, including the inherited accepted CSS end-of-file whitespace observation and the future per-group navigation state and wider content-layout considerations. KI-019 remains open.
- **Full acceptance (OWNER, 2026-12-15):** The owner accepted full UI-02 within private development scope, with qualifications recorded in docs/roadmap/UI02_REVIEW_PACKAGE.md section 6: the browser check covered one sidebar link and back navigation only; Core fallback after plugin deactivation is proven by AdminShellGapTest at HTTP and database level, not in the browser; dynamic plugin frontend loading remains unproven. Evidence: AdminShellGapTest 5/5; full suite 285/285 on psd_test_db. Production deployment is not authorized.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## UI-03 — Implement dashboard, settings and audit views

- **Classification and hierarchy:** Implementation; Phase E Administration foundation; Admin services
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement dashboard, settings and audit views
- **Scope:** Authorized dashboard widgets, validated settings and scoped redacted audit history presentation
- **Exclusions:** Owner-controlled projections; no privileged raw metadata
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** UI-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-DASH-001, FR-DASH-002, FR-SET-001, FR-SET-002 / UC-005, UC-033; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement dashboard, settings and audit views outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Owner-controlled projections; no privileged raw metadata; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Protected settings only through authority; invalid widgets and unauthorized audit read/export fail safely
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Protected settings only through authority; invalid widgets and unauthorized audit read/export fail safely; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependency UI-02 accepted with qualifications (UI02_REVIEW_PACKAGE section 6); authorization gate per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-D01 — Specify manifest and plugin extension contracts

- **Acceptance (owner, 2026-12-15):** accepted as the specification only (DEC-064). PL-01 and plugin implementation remain blocked.
- **Classification and hierarchy:** Design; Phase F Plugin and extension infrastructure; Extension contracts
- **Proposed release:** Core and Plugin MVP
- **Objective:** Specify manifest and plugin extension contracts
- **Scope:** Refine F-05, manifest schema/version and PC-01–28 ownership, errors, idempotency, transactions, compatibility and tests
- **Exclusions:** No executable contract or mechanism approval in roadmap
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** SEC-01, DES-01
- **Conditional dependencies:** —
- **Requirements and use cases:** BR-004 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-005 / STD-QA-001, STD-TST-001, STD-DOC-001, STD-DOC-002, STD-DOC-003, STD-PLG-002
- **Threats and risks:** — / —
- **Review findings and open decisions:** F-05 / —
- **Expected deliverables:** Specify manifest and plugin extension contracts outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No executable contract or mechanism approval in roadmap; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Reviewed contract specs assign validation and version behavior for every PC; preserve identities
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Reviewed contract specs assign validation and version behavior for every PC; preserve identities; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** ACCEPTED (OWNER, 2026-12-15), specification only (DEC-064); implementation remains outside this status.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-D02 — Approve package trust and revocation policy

- **Classification and hierarchy:** Decision; Phase F Plugin and extension infrastructure; Publisher trust
- **Proposed release:** Core and Plugin MVP
- **Objective:** Approve package trust and revocation policy
- **Scope:** Resolve OD publisher identities, evidence, withdrawal, private staging, safe limits and execution policy
- **Exclusions:** Do not equate license verifier and package trust; algorithm needs explicit decision
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** SEC-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-018
- **Expected deliverables:** Approve package trust and revocation policy outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Do not equate license verifier and package trust; algorithm needs explicit decision; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Approved trust policy includes negative cases for wrong issuer, substitution, archive classes and revocation
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Approved trust policy includes negative cases for wrong issuer, substitution, archive classes and revocation; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: SEC-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-D03 — Review DB-A01–03 proposals

- **Classification and hierarchy:** Decision; Phase F Plugin and extension infrastructure; Database amendments
- **Proposed release:** Core and Plugin MVP
- **Objective:** Review DB-A01–03 proposals
- **Scope:** Evaluate existing operations/audit/version metadata first for checkpoints, provenance and reconciliation
- **Exclusions:** No amendment approved by inclusion; require separate physical scope
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-08. Adjacent task work stays excluded.
- **Hard dependencies:** DES-01, PL-D01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-031
- **Expected deliverables:** Review DB-A01–03 proposals outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No amendment approved by inclusion; require separate physical scope; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Owner records accept/defer/reject with evidence; no unreviewed schema expansion
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Owner records accept/defer/reject with evidence; no unreviewed schema expansion; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** DEFER RECORDED (OWNER, 2026-12-15); DB-A01–03 deferred, matching the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-01 — Implement dynamic registry and compatibility graph

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Registry
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement dynamic registry and compatibility graph
- **Scope:** Owner IDs, validated version/dependency/status generations and retained references
- **Exclusions:** No static business plugin list; no execution from file scans
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-11, G-13. Adjacent task work stays excluded.
- **Hard dependencies:** PL-D01, PL-D03, V-CORE
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-001, FR-PLUGIN-010, FR-PLUGIN-011, FR-PLUGIN-013, BR-003, BR-016 / UC-006, UC-009, UC-038, UC-039, UC-046, UC-047, UC-048; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-018, DEC-023 / STD-QA-001, STD-TST-001, STD-PLG-001, STD-PLG-003
- **Threats and risks:** TH-PLU-008, TH-PLU-010, TH-PLU-011, PT-06, TH-PLU-018, PT-04 / R-04, R-05
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement dynamic registry and compatibility graph outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No static business plugin list; no execution from file scans; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Required unavailable dependencies block affected work; optional absence narrows only applicable contribution; graph conflicts/cycles reject
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Required unavailable dependencies block affected work; optional absence narrows only applicable contribution; graph conflicts/cycles reject; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-D01, PL-D03, V-CORE. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-02 — Implement trusted package staging and controlled bootstrap

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Intake and bootstrap
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement trusted package staging and controlled bootstrap
- **Scope:** Digest-bound preview, private archive validation, trusted registration and compatible process startup
- **Exclusions:** No untrusted code, scripts or arbitrary writes
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-03, G-12. Adjacent task work stays excluded.
- **Hard dependencies:** PL-01, PL-D02, PRE-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SEC-003, FR-PLUGIN-002, FR-PLUGIN-003, BR-008 / UC-006, UC-007, UC-023; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-030 / STD-QA-001, STD-TST-001, STD-PLG-004, STD-PLG-005, STD-PLG-006
- **Threats and risks:** PT-01, TH-PLU-001, TH-PLU-003, PT-02, TH-PLU-004, TH-PLU-005, TH-PLU-006, TH-PLU-007, PT-08, PT-03 / R-04, R-05
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement trusted package staging and controlled bootstrap outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No untrusted code, scripts or arbitrary writes; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Negative archive inventory/trust classes and changed artifact fail before publication; stale processes cannot dispatch
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Negative archive inventory/trust classes and changed artifact fail before publication; stale processes cannot dispatch; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-01, PL-D02, PRE-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-03 — Implement installation, activation and contribution withdrawal

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Lifecycle baseline
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement installation, activation and contribution withdrawal
- **Scope:** Install inactive, coordinate migrations, activate technically, deactivation and ordinary eligibility separate
- **Exclusions:** No required future license mechanism for technical activation; block ordinary licensed operations until implemented
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PL-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-004, BR-005 / UC-008, UC-009, UC-024, UC-033, UC-041; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-PLU-012, PT-12 / R-05
- **Review findings and open decisions:** F-01, F-02 / —
- **Expected deliverables:** Implement installation, activation and contribution withdrawal outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No required future license mechanism for technical activation; block ordinary licensed operations until implemented; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Technical/ordinary states separate; deactivation denies next stale route/job and retains data
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Technical/ordinary states separate; deactivation denies next stale route/job and retains data; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-04 — Implement verified plugin update and recovery

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Lifecycle recovery
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement verified plugin update and recovery
- **Scope:** Checkpoints, graph and artifact consistency, process renewal, owner-approved forward repair/restore
- **Exclusions:** Update must not enable without verified recovery; no universal rollback
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-18. Adjacent task work stays excluded.
- **Hard dependencies:** PL-03, OPS-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-005, FR-PLUGIN-007 / UC-008, UC-010, UC-041, UC-045, UC-046; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-031 / STD-QA-001, STD-TST-001, STD-PLG-007
- **Threats and risks:** TH-DAT-016, TH-PLU-013, TH-PLU-014, TH-PLU-015, TH-OPE-013, TH-OPE-014 / R-03, R-05, R-11
- **Review findings and open decisions:** — / OD-020
- **Expected deliverables:** Implement verified plugin update and recovery outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Update must not enable without verified recovery; no universal rollback; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Partial archive/schema/registry failure blocks affected use and known-good verified recovery restores coherent state
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Partial archive/schema/registry failure blocks affected use and known-good verified recovery restores coherent state; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-03, OPS-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-05 — Implement retained uninstall, reinstall and guarded purge

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Retention lifecycle
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement retained uninstall, reinstall and guarded purge
- **Scope:** Preserve data and history, require separate purge authority and dependency/hold checks
- **Exclusions:** Ordinary uninstall retains; actual destructive operation separately authorized
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-18. Adjacent task work stays excluded.
- **Hard dependencies:** PL-03, OPS-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-006, FR-PLUGIN-008, BR-006 / UC-007, UC-009, UC-010, UC-011; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-SEC-011
- **Threats and risks:** TH-DAT-014, TH-PLU-016, PT-13, TH-PLU-017 / R-03, R-05
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement retained uninstall, reinstall and guarded purge outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Ordinary uninstall retains; actual destructive operation separately authorized; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Retained history and compatible reinstall proven; denied purge has no side effects
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Retained history and compatible reinstall proven; denied purge has no side effects; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-03, OPS-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PL-06 — Integrate eligible owner extensions

- **Classification and hierarchy:** Implementation; Phase F Plugin and extension infrastructure; Shared contributions
- **Proposed release:** Core and Plugin MVP
- **Objective:** Integrate eligible owner extensions
- **Scope:** Registry routes, grants/scopes, menus, settings, services/events/jobs, validation and bounded presentation
- **Exclusions:** Only compatible published PC contracts; frontend dynamic asset enablement depends on separate gate
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PL-03, UI-03
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-009, FR-PLUGIN-012 / UC-006, UC-007, UC-009, UC-011, UC-038, UC-039, UC-046; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Integrate eligible owner extensions outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Only compatible published PC contracts; frontend dynamic asset enablement depends on separate gate; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Withdraw unavailable contributions safely; stale policy, loops and malformed descriptors rejected
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Withdraw unavailable contributions safely; stale policy, loops and malformed descriptors rejected; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-03, UI-03. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PLAN-PV — Specify detailed plugin validation cases

- **Classification and hierarchy:** Design; Phase F Plugin and extension infrastructure; Validation specification
- **Proposed release:** Core and Plugin MVP
- **Objective:** Specify detailed plugin validation cases
- **Scope:** Resolve F-03 by reconciling all 24 PV cases and source scenarios with specific negative evidence
- **Exclusions:** No runtime execution or silent deletion of historical IDs
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PL-D01, PL-D02
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** F-03 / —
- **Expected deliverables:** Specify detailed plugin validation cases outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No runtime execution or silent deletion of historical IDs; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Each case identifies fixture, prerequisites, steps, negatives, evidence and unresolved coverage
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Each case identifies fixture, prerequisites, steps, negatives, evidence and unresolved coverage; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-D01, PL-D02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## V-PLUGIN — Verify plugin lifecycle, contracts and recovery

- **Classification and hierarchy:** Validation; Phase F Plugin and extension infrastructure; Lifecycle acceptance
- **Proposed release:** Core and Plugin MVP
- **Objective:** Verify plugin lifecycle, contracts and recovery
- **Scope:** Execute separately authorized scoped lifecycle acceptance in disposable environment
- **Exclusions:** No production package trust or customer DB
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PL-04, PL-05, PL-06, PLAN-PV
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SEC-003, FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003, FR-PLUGIN-004, FR-PLUGIN-005, FR-PLUGIN-006, FR-PLUGIN-007, FR-PLUGIN-008, FR-PLUGIN-009, FR-PLUGIN-010, FR-PLUGIN-011, FR-PLUGIN-012, FR-PLUGIN-013 / UC-006, UC-007, UC-008, UC-009, UC-010, UC-011, UC-023, UC-024, UC-033, UC-038, UC-039, UC-041, UC-045, UC-046, UC-047, UC-048; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-014, TH-DAT-016, PT-01, TH-PLU-001, TH-PLU-003, PT-02, TH-PLU-004, TH-PLU-005, TH-PLU-006, TH-PLU-007, PT-08, TH-PLU-008, TH-PLU-010, TH-PLU-011, TH-PLU-012, PT-06, PT-12, TH-PLU-013, TH-PLU-014, TH-PLU-015, TH-PLU-016, PT-13, TH-PLU-017, TH-PLU-018, TH-OPE-013, TH-OPE-014, PT-03, PT-04 / R-03, R-04, R-05, R-11
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify plugin lifecycle, contracts and recovery outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No production package trust or customer DB; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** All applicable states, transitions and failed checkpoints produce valid evidence or block release
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** All applicable states, transitions and failed checkpoints produce valid evidence or block release; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PL-04, PL-05, PL-06, PLAN-PV. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## POC-PREP — Prepare DEC-014 isolated protocol and compare candidates

- **Classification and hierarchy:** Design; Phase G Dynamic frontend feasibility and integration; Feasibility preparation
- **Proposed release:** Core and Plugin MVP
- **Objective:** Prepare DEC-014 isolated protocol and compare candidates
- **Scope:** Resolve SPA-F02 comparison, fixture/build/evidence plan for all 52 scenarios and security gates
- **Exclusions:** No PoC code or actual environment change without explicit future authorization
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-12, G-13. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-013, PL-D01, PL-D02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SPA-006 / UC-022; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-014 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** SPA-F02 / —
- **Expected deliverables:** Prepare DEC-014 isolated protocol and compare candidates outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No PoC code or actual environment change without explicit future authorization; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Reviewed protocol addresses CSP, shared Vue, immutable Core builds, independent assets and safe fallback
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Reviewed protocol addresses CSP, shared Vue, immutable Core builds, independent assets and safe fallback; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PSD-013, PL-D01, PL-D02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## POC-RUN — Execute separately authorized DEC-014 proof

- **Classification and hierarchy:** Validation; Phase G Dynamic frontend feasibility and integration; Feasibility evidence
- **Proposed release:** Core and Plugin MVP
- **Objective:** Execute separately authorized DEC-014 proof
- **Scope:** Use isolated independent builds and production-like static serving to exercise all 52 expected cases
- **Exclusions:** Future proof only; not a release or loader approval
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** POC-PREP, PL-03, PRE-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SPA-006 / UC-022; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Execute separately authorized DEC-014 proof outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Future proof only; not a release or loader approval; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Produce reproducible hashes, Vue identity, policy failures and recovery evidence; partial/fail cannot authorize integration
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Produce reproducible hashes, Vue identity, policy failures and recovery evidence; partial/fail cannot authorize integration; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: POC-PREP, PL-03, PRE-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## POC-DEC — Review DEC-014 evidence and approve mechanism if eligible

- **Classification and hierarchy:** Decision; Phase G Dynamic frontend feasibility and integration; Mechanism decision
- **Proposed release:** Core and Plugin MVP
- **Objective:** Review DEC-014 evidence and approve mechanism if eligible
- **Scope:** Owner reviews PASS/PARTIAL/FAIL and candidate trade-offs
- **Exclusions:** No substitute loader or Core rebuild assumption if evidence fails
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** POC-RUN
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SPA-006 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Review DEC-014 evidence and approve mechanism if eligible outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No substitute loader or Core rebuild assumption if evidence fails; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Selection requires complete verified mandatory evidence and explicit owner approval
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Selection requires complete verified mandatory evidence and explicit owner approval; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: POC-RUN. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## SPA-EXT — Implement approved independent dynamic frontend mechanism

- **Classification and hierarchy:** Implementation; Phase G Dynamic frontend feasibility and integration; Production integration
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement approved independent dynamic frontend mechanism
- **Scope:** Versioned PC-17 page resolver, trusted assets, coherent revisions and stale fallback
- **Exclusions:** Only approved candidate; no preapproval of packages or production host
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-14. Adjacent task work stays excluded.
- **Hard dependencies:** POC-DEC, PL-06, UI-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-SPA-006 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-032, DEC-033 / STD-QA-001, STD-TST-001, STD-FSEC-001, STD-FSEC-002, STD-FSEC-003, STD-JS-001, STD-JS-002
- **Threats and risks:** TH-FRO-009, TH-FRO-010, TH-FRO-011, TH-FRO-012, TH-FRO-013, TH-FRO-022, TH-FRO-023, TH-FRO-024, TH-FRO-028, PT-09 / R-08, R-09
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement approved independent dynamic frontend mechanism outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Only approved candidate; no preapproval of packages or production host; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Independent update/add leave Core artifact hashes unchanged and failed assets retain safe Core shell
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat eligible/unavailable integration with unrelated Core/plugin state preserved.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Independent update/add leave Core artifact hashes unchanged and failed assets retain safe Core shell; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: POC-DEC, PL-06, UI-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CRUD-D — Specify CRUD owner resource and field/action contracts

- **Classification and hierarchy:** Design; Phase H Reusable CRUD infrastructure; Resource contract
- **Proposed release:** Core and Plugin MVP
- **Objective:** Specify CRUD owner resource and field/action contracts
- **Scope:** Bound list/filter/sort/validation and mutation policy, custom pages and typed metadata
- **Exclusions:** No arbitrary executable metadata; no mandatory Branch package
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-13. Adjacent task work stays excluded.
- **Hard dependencies:** PL-D01, UI-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-010 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Specify CRUD owner resource and field/action contracts outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No arbitrary executable metadata; no mandatory Branch package; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Approved resource and field registry contract, negative type, scope and resource existence expectations
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Approved resource and field registry contract, negative type, scope and resource existence expectations; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** All hard dependencies accepted (PL-D01, UI-01). Start not yet authorized by the owner.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CRUD-B — Implement reusable CRUD backend

- **Classification and hierarchy:** Implementation; Phase H Reusable CRUD infrastructure; Backend
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement reusable CRUD backend
- **Scope:** Owner services with allowlisted query, scoped writes, concurrency/idempotency, audit and file references
- **Exclusions:** Core API authority and no branch coupling
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** CRUD-D, PL-06
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-CRUD-001, FR-CRUD-002, FR-CRUD-003, FR-CRUD-004, FR-CRUD-005, FR-CRUD-006 / UC-012, UC-013, UC-014; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-001, TH-DAT-002, TH-DAT-003, TH-DAT-004, TH-DAT-005 / R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement reusable CRUD backend outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Core API authority and no branch coupling; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Unknown fields and direct unauthorized actions fail; independent owner adapter works
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Unknown fields and direct unauthorized actions fail; independent owner adapter works; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: CRUD-D, PL-06. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## CRUD-F — Implement reusable CRUD frontend

- **Classification and hierarchy:** Implementation; Phase H Reusable CRUD infrastructure; Presentation
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement reusable CRUD frontend
- **Scope:** Typed tables/forms, server errors, accessible dialogs and empty/pending/fallback states
- **Exclusions:** No browser-side security authority; use approved loader only for plugin pages
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-14. Adjacent task work stays excluded.
- **Hard dependencies:** CRUD-B, UI-02, SPA-EXT
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-CRUD-001, FR-CRUD-002, FR-CRUD-003, FR-CRUD-004, FR-CRUD-005, FR-CRUD-006 / UC-012, UC-013, UC-014; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement reusable CRUD frontend outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No browser-side security authority; use approved loader only for plugin pages; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Validate ordinary Inertia visits, direct URLs, denied stale submits, conflict and bulk handling
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Validate ordinary Inertia visits, direct URLs, denied stale submits, conflict and bulk handling; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: CRUD-B, UI-02, SPA-EXT. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## V-CRUD — Verify reusable CRUD extensibility

- **Classification and hierarchy:** Validation; Phase H Reusable CRUD infrastructure; Extensibility
- **Proposed release:** Core and Plugin MVP
- **Objective:** Verify reusable CRUD extensibility
- **Scope:** Exercise generic owned resources with and without Branch Management
- **Exclusions:** Isolated test targets; no business plugin required
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** CRUD-F
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-CRUD-001, FR-CRUD-002, FR-CRUD-003, FR-CRUD-004, FR-CRUD-005, FR-CRUD-006 / UC-012, UC-013, UC-014; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-001, TH-DAT-002, TH-DAT-003, TH-DAT-004, TH-DAT-005 / R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify reusable CRUD extensibility outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Isolated test targets; no business plugin required; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Compatible definition works without Core-specific changes and malformed/executable definitions reject
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Compatible definition works without Core-specific changes and malformed/executable definitions reject; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: CRUD-F. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## LIC-D — Resolve license security, commercial and recovery policy

- **Classification and hierarchy:** Decision; Phase I Commercial licensing and entitlements; License policy
- **Proposed release:** Commercial Core
- **Objective:** Resolve license security, commercial and recovery policy
- **Scope:** Review issuer custody, format, signing, client trust, offline clock, binding, transfer, replay and renewal policies
- **Exclusions:** Asymmetric signatures proposed only; never mandate remote access by assumption
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** SEC-01, DES-03
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-LICENSE-003, BR-013 / UC-029, UC-042, UC-043; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-019, DEC-024 / STD-QA-001, STD-TST-001, STD-LIC-004
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-017, OD-021, OD-022, OD-029
- **Expected deliverables:** Resolve license security, commercial and recovery policy outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Asymmetric signatures proposed only; never mandate remote access by assumption; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Owner approves exact mechanism and offline limitations with test and recovery criteria
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Owner approves exact mechanism and offline limitations with test and recovery criteria; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: SEC-01, DES-03. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## LIC-I — Implement approved developer-side issuer

- **Classification and hierarchy:** Implementation; Phase I Commercial licensing and entitlements; Developer issuer
- **Proposed release:** Commercial Core
- **Objective:** Implement approved developer-side issuer
- **Scope:** Create separately trusted issuance, operator and controlled artifact workflow
- **Exclusions:** Private issuer material never on ordinary client; no embedded hidden access
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-15. Adjacent task work stays excluded.
- **Hard dependencies:** LIC-D
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-LICENSE-003 / UC-042, UC-043; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-LIC-002, TH-LIC-004 / R-06
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement approved developer-side issuer outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Private issuer material never on ordinary client; no embedded hidden access; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Synthetic trusted issuance and revoked/wrong context fixtures satisfy approved policy
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Synthetic trusted issuance and revoked/wrong context fixtures satisfy approved policy; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: LIC-D. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## LIC-V — Implement client verifier, selection and renewal

- **Classification and hierarchy:** Implementation; Phase I Commercial licensing and entitlements; Client verification
- **Proposed release:** Commercial Core
- **Objective:** Implement client verifier, selection and renewal
- **Scope:** Validate evidence and current eligibility; preserve one effective selection plus history; independent ordinary gates and authorized recovery
- **Exclusions:** No client self-issue, self-extension or forced per-branch license
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-15. Adjacent task work stays excluded.
- **Hard dependencies:** LIC-D, PL-06, DB-01
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-004, FR-LICENSE-005, FR-LICENSE-006, FR-LICENSE-007, FR-LICENSE-008, FR-LICENSE-009, FR-LICENSE-010, BR-012 / UC-017, UC-029, UC-042, UC-043, UC-044, UC-048, UC-049; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-027, DEC-028 / STD-QA-001, STD-TST-001, STD-LIC-001, STD-LIC-002, STD-LIC-003
- **Threats and risks:** TH-DAT-011, PT-10, TH-LIC-001, TH-LIC-005, TH-LIC-006, TH-LIC-007, TH-LIC-008, PT-15, TH-LIC-009, TH-LIC-010, TH-LIC-016, TH-LIC-017, TH-LIC-018, TH-FRO-020 / R-03, R-06, R-09
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement client verifier, selection and renewal outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No client self-issue, self-extension or forced per-branch license; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Racing replacements preserve one effective record plus history; expiry blocks ordinary use without deleting data
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Racing replacements preserve one effective record plus history; expiry blocks ordinary use without deleting data; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: LIC-D, PL-06, DB-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## ENT-01 — Implement dynamic entitlements and atomic quota

- **Classification and hierarchy:** Implementation; Phase I Commercial licensing and entitlements; Dynamic restrictions
- **Proposed release:** Commercial Core
- **Objective:** Implement dynamic entitlements and atomic quota
- **Scope:** Owner-qualified definition registration, optional mode, enabled-empty behavior and required-provider denial
- **Exclusions:** Commercial checks cannot be weakened locally and do not grant authorization
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** LIC-V, CRUD-B
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-ENT-001, FR-ENT-002, FR-ENT-003, BR-017, BR-018 / UC-038, UC-040, UC-041, UC-046, UC-047, UC-049; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-ENT-001, STD-ENT-002
- **Threats and risks:** TH-DAT-012, TH-LIC-011, TH-LIC-013, TH-LIC-014, PT-11, TH-LIC-015 / R-03, R-07
- **Review findings and open decisions:** — / OD-030
- **Expected deliverables:** Implement dynamic entitlements and atomic quota outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Commercial checks cannot be weakened locally and do not grant authorization; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Concurrent usage and repeated requests retain exact committed quantity; missing required definitions deny
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Concurrent usage and repeated requests retain exact committed quantity; missing required definitions deny; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: LIC-V, CRUD-B. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## V-LIC — Verify licensed distribution and failure recovery

- **Classification and hierarchy:** Validation; Phase I Commercial licensing and entitlements; Licensed distribution gate
- **Proposed release:** Commercial Core
- **Objective:** Verify licensed distribution and failure recovery
- **Scope:** Run authorized synthetic issuer/verifier evidence, quotas, stale clock and recovery controls per approved policy
- **Exclusions:** No real commercial artifact or production clients
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** LIC-I, LIC-V, ENT-01, OPS-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003, FR-LICENSE-004, FR-LICENSE-005, FR-LICENSE-006, FR-LICENSE-007, FR-LICENSE-008, FR-LICENSE-009, FR-LICENSE-010, FR-ENT-001, FR-ENT-002, FR-ENT-003 / UC-017, UC-029, UC-038, UC-040, UC-042, UC-043, UC-044, UC-046, UC-047, UC-048, UC-049; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-011, TH-DAT-012, PT-10, TH-LIC-001, TH-LIC-002, TH-LIC-004, TH-LIC-005, TH-LIC-006, TH-LIC-007, TH-LIC-008, PT-15, TH-LIC-009, TH-LIC-010, TH-LIC-011, TH-LIC-013, TH-LIC-014, PT-11, TH-LIC-015, TH-LIC-016, TH-LIC-017, TH-LIC-018, TH-FRO-020 / R-03, R-06, R-07, R-09
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify licensed distribution and failure recovery outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No real commercial artifact or production clients; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Only approved fixtures grant rights; licensing and history restore matches approved semantics
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Only approved fixtures grant rights; licensing and history restore matches approved semantics; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: LIC-I, LIC-V, ENT-01, OPS-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## BR-01 — Implement optional Branch hierarchy and memberships

- **Classification and hierarchy:** Implementation; Phase J Branch Management reference plugin; Branch data and API
- **Proposed release:** Reference Plugin
- **Objective:** Implement optional Branch hierarchy and memberships
- **Scope:** Multiple roots, explicit move impact, roles and membership, stable codes and optional primary link
- **Exclusions:** Plugin-owned migration; Core no Branch FK/dependency
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** V-CRUD, PL-06, DES-01
- **Conditional dependencies:** —
- **Requirements and use cases:** BR-010, BR-011, FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003, FR-BRANCH-004, FR-BRANCH-005, FR-BRANCH-006, FR-BRANCH-007, FR-BRANCH-012, FR-BRANCH-013, FR-BRANCH-014, FR-BRANCH-016, FR-BRANCH-023, FR-BRANCH-024 / UC-013, UC-014, UC-015, UC-016, UC-017, UC-018, UC-019, UC-026, UC-036, UC-037, UC-043, UC-044, UC-045, UC-046, UC-047; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-009, DEC-017, DEC-021 / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-009, TH-DAT-010 / R-03
- **Review findings and open decisions:** — / OD-012, OD-013, OD-014, OD-015
- **Expected deliverables:** Implement optional Branch hierarchy and memberships outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Plugin-owned migration; Core no Branch FK/dependency; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** If branch missing Core works; wrong scope, cycle/unsafe move and invalid primary reject
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** If branch missing Core works; wrong scope, cycle/unsafe move and invalid primary reject; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: V-CRUD, PL-06, DES-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## BR-02 — Implement Branch capacity, scoped views and actions

- **Classification and hierarchy:** Implementation; Phase J Branch Management reference plugin; Branch capacity and UI
- **Proposed release:** Reference Plugin
- **Objective:** Implement Branch capacity, scoped views and actions
- **Scope:** Active direct local membership, no inheritance, quota distinct; reusable list/form and authorized scope
- **Exclusions:** Local capacity independent of commercial quota; optional licensing integration only if applicable
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** BR-01, CRUD-F
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-BRANCH-008, FR-BRANCH-018, FR-BRANCH-019, FR-BRANCH-020, FR-BRANCH-021, FR-BRANCH-022 / UC-015, UC-016, UC-018, UC-036, UC-038, UC-039, UC-040; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-008 / R-03
- **Review findings and open decisions:** — / OD-016
- **Expected deliverables:** Implement Branch capacity, scoped views and actions outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Local capacity independent of commercial quota; optional licensing integration only if applicable; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Concurrent assignments and capacity reduction guard; deactivate clears primary eligibility per approved policy
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Concurrent assignments and capacity reduction guard; deactivate clears primary eligibility per approved policy; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: BR-01, CRUD-F. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## V-BR — Verify Branch independence, lifecycle and scope

- **Classification and hierarchy:** Validation; Phase J Branch Management reference plugin; Reference acceptance
- **Proposed release:** Reference Plugin
- **Objective:** Verify Branch independence, lifecycle and scope
- **Scope:** Exercise removal/reinstall recovery, retained data, permission freshness and integration
- **Exclusions:** Conditionally require V-LIC if distributing as licensed product
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** BR-02, V-PLUGIN
- **Conditional dependencies:** V-LIC: Only when the reference distribution requires licensing
- **Requirements and use cases:** BR-015, FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003, FR-BRANCH-004, FR-BRANCH-005, FR-BRANCH-006, FR-BRANCH-007, FR-BRANCH-008, FR-BRANCH-012, FR-BRANCH-013, FR-BRANCH-014, FR-BRANCH-016, FR-BRANCH-018, FR-BRANCH-019, FR-BRANCH-020, FR-BRANCH-021, FR-BRANCH-022, FR-BRANCH-023, FR-BRANCH-024 / UC-015, UC-016, UC-017, UC-018, UC-019, UC-036, UC-037, UC-038, UC-039, UC-040, UC-043, UC-044, UC-045; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-DAT-008, TH-DAT-009, TH-DAT-010 / R-03
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Verify Branch independence, lifecycle and scope outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Conditionally require V-LIC if distributing as licensed product; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Core unaffected without Branch, move impact and scope denies evidenced, optional features remain optional
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Core unaffected without Branch, move impact and scope denies evidenced, optional features remain optional; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: BR-02, V-PLUGIN. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## OPS-01 — Approve backup, retention and recovery policy

- **Classification and hierarchy:** Decision; Phase K Commercial readiness; Backup design
- **Proposed release:** Core and Plugin MVP
- **Objective:** Approve backup, retention and recovery policy
- **Scope:** Resolve method, actor, protected custody, progress, RPO/RTO and isolated restore target
- **Exclusions:** No backup execution or retention default without approval
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PSD-012, SEC-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-009, OD-010, OD-019, OD-025
- **Expected deliverables:** Approve backup, retention and recovery policy outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No backup execution or retention default without approval; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Approved RPO/RTO or recorded unresolved blocker; recovery protocol and safe-failure criteria
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Approved RPO/RTO or recorded unresolved blocker; recovery protocol and safe-failure criteria; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PSD-012, SEC-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## OPS-02 — Implement and verify foundational backup and restore

- **Classification and hierarchy:** Implementation; Phase K Commercial readiness; Backup and restore
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement and verify foundational backup and restore
- **Scope:** Coordinate Core/plugin data and files in approved isolated test scope, with verified recovery evidence
- **Exclusions:** No client data or destructive production restore
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** OPS-01, DB-01
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-PLUGIN-007, FR-BACKUP-001, FR-BACKUP-002, NFR-RECOV-001 / UC-010, UC-020, UC-021, UC-028; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-OPS-006
- **Threats and risks:** TH-DAT-017, TH-OPE-004, TH-OPE-015 / R-03, R-10, R-11
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement and verify foundational backup and restore outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No client data or destructive production restore; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Coherent restore reproduces approved fixture state and fails safely on mismatched artifact or target
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Coherent restore reproduces approved fixture state and fails safely on mismatched artifact or target; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: OPS-01, DB-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## MOD-01 — Implement Media and Notifications services

- **Classification and hierarchy:** Implementation; Phase K Commercial readiness; Media and notifications
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement Media and Notifications services
- **Scope:** Private owner uploads/download policy and bounded notification delivery with redacted payloads
- **Exclusions:** No arbitrary remote delivery destinations
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** UI-03, PL-06
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-MEDIA-001, FR-MEDIA-002, FR-NOTIFY-001, FR-NOTIFY-002 / UC-023, UC-024; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-SEC-004
- **Threats and risks:** TH-ACZ-011 / R-02
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement Media and Notifications services outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No arbitrary remote delivery destinations; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Invalid/cross-owner file access denied; notification scope and delivery evidence
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Invalid/cross-owner file access denied; notification scope and delivery evidence; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: UI-03, PL-06. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## MOD-02 — Implement localization and Import/Export

- **Classification and hierarchy:** Implementation; Phase K Commercial readiness; Localization and transfer
- **Proposed release:** Core and Plugin MVP
- **Objective:** Implement localization and Import/Export
- **Scope:** Owner namespaced locales, controlled imports and per-row scoped exports/jobs
- **Exclusions:** No unsupported locale compliance claim; no sensitive file exposure
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** UI-03, CRUD-B
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-I18N-001, FR-I18N-002, FR-IO-001, FR-IO-002, FR-IO-003 / UC-025, UC-026; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** TH-ACZ-010 / R-02
- **Review findings and open decisions:** — / OD-011
- **Expected deliverables:** Implement localization and Import/Export outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No unsupported locale compliance claim; no sensitive file exposure; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Locale fallback and export/revocation and negative row/isolation tests pass
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Locale fallback and export/revocation and negative row/isolation tests pass; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: UI-03, CRUD-B. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## MOD-03 — Implement System Health Monitoring and System Updates

- **Classification and hierarchy:** Implementation; Phase K Commercial readiness; Health and updates
- **Proposed release:** Commercial Core
- **Objective:** Implement System Health Monitoring and System Updates
- **Scope:** Redacted health status and approved coordinated update checks/recovery
- **Exclusions:** No global diagnostics, no package scripts by default
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** V-PLUGIN, OPS-02
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-HEALTH-001, FR-HEALTH-002, FR-UPDATE-001, FR-UPDATE-002 / UC-010, UC-021, UC-027, UC-028; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement System Health Monitoring and System Updates outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No global diagnostics, no package scripts by default; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Only authorized status, failed update holds unsafe dispatch and verified rollback/recovery evidence
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Only authorized status, failed update holds unsafe dispatch and verified rollback/recovery evidence; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: V-PLUGIN, OPS-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## HOST-01 — Verify actual cPanel and production-like deployment

- **Classification and hierarchy:** Validation; Phase K Commercial readiness; Deployment evidence
- **Proposed release:** Commercial Core
- **Objective:** Verify actual cPanel and production-like deployment
- **Scope:** Provider-specific PHP/static/DB/cron permissions, TLS, document root, backup and no persistent Node dependency
- **Exclusions:** Provider authorization; no release deployment approval implied
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-18. Adjacent task work stays excluded.
- **Hard dependencies:** SPA-EXT, OPS-02
- **Conditional dependencies:** —
- **Requirements and use cases:** NFR-DEPLOY-001 / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-012 / STD-QA-001, STD-TST-001, STD-OPS-007, STD-OPS-004, STD-OPS-005, STD-OPS-003
- **Threats and risks:** TH-OPE-005, TH-OPE-006, TH-OPE-008, TH-OPE-009, TH-OPE-019 / R-10, R-11
- **Review findings and open decisions:** — / OD-026
- **Expected deliverables:** Verify actual cPanel and production-like deployment outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Provider authorization; no release deployment approval implied; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Intended and alternate paths deny private artifacts, resources fit and documented recovery succeeds
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Intended and alternate paths deny private artifacts, resources fit and documented recovery succeeds; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: SPA-EXT, OPS-02. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## SEC-REL — Execute integrated runtime security and regression acceptance

- **Classification and hierarchy:** Validation; Phase K Commercial readiness; Security acceptance
- **Proposed release:** Commercial Core
- **Objective:** Execute integrated runtime security and regression acceptance
- **Scope:** Run approved threat-specific, negative, concurrency, hosting and recovery evidence cases in authorized environment
- **Exclusions:** Risk acceptance remains owner-only; do not test unapproved live targets
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-11, G-16, G-17, G-19, G-23. Adjacent task work stays excluded.
- **Hard dependencies:** V-CORE, V-PLUGIN, V-CRUD, V-LIC, V-BR, MOD-01, MOD-02, MOD-03, HOST-01
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-AUTH-003, FR-AUTH-006, FR-PERM-005, FR-SPA-001, FR-SPA-002, FR-SPA-003, FR-SPA-004, FR-SPA-005, NFR-PERF-001, NFR-REL-001, NFR-AVAIL-001, NFR-MAINT-001, NFR-EXT-001, NFR-TEST-001, NFR-USAB-001, NFR-COMPAT-001, NFR-PORT-001, NFR-OBS-001, NFR-SCALE-001, NFR-I18N-001 / UC-001, UC-003, UC-004, UC-022, UC-025, UC-027, UC-032, UC-033, UC-034, UC-036, UC-037, UC-041; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-QA-006, STD-QA-002, STD-QA-003, STD-TST-002, STD-TST-003
- **Threats and risks:** TH-ACZ-010, TH-ACZ-011, TH-DAT-018, TH-FRO-007, TH-FRO-008, TH-FRO-009, TH-FRO-010, TH-FRO-011, TH-FRO-012, TH-FRO-013, TH-FRO-015, TH-FRO-016, TH-FRO-018, TH-FRO-019, TH-FRO-021, TH-FRO-022, TH-FRO-023, TH-FRO-024, TH-FRO-025, TH-FRO-026, TH-FRO-027, TH-FRO-028, PT-09, TH-OPE-017 / R-02, R-03, R-08, R-09, R-11
- **Review findings and open decisions:** F-04, SPA-F03, SPA-F04, STD-F04 / OD-024
- **Expected deliverables:** Execute integrated runtime security and regression acceptance outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Risk acceptance remains owner-only; do not test unapproved live targets; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Unmitigated required threats and missing evidence block release; cross-layer regressions and fail-safe hold accepted
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Unmitigated required threats and missing evidence block release; cross-layer regressions and fail-safe hold accepted; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: V-CORE, V-PLUGIN, V-CRUD, V-LIC, V-BR, MOD-01, MOD-02, MOD-03, HOST-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## REL-01 — Review commercial release readiness

- **Classification and hierarchy:** Release acceptance; Phase K Commercial readiness; Commercial readiness
- **Proposed release:** Commercial Core
- **Objective:** Review commercial release readiness
- **Scope:** Owner review of release requirements, security and recovery evidence, open residuals and deployment scope
- **Exclusions:** No production deployment from acceptance alone
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-16, G-17, G-18, G-19, G-20. Adjacent task work stays excluded.
- **Hard dependencies:** SEC-REL
- **Conditional dependencies:** GH-06: Only when external private review is elected for this release
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Review commercial release readiness outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No production deployment from acceptance alone; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Owner signs exact build/scope only with all applicable evidence and blockers resolved
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Owner signs exact build/scope only with all applicable evidence and blockers resolved; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: SEC-REL. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PUB-D — Resolve public rendering, theme and SEO design

- **Classification and hierarchy:** Design; Phase L Public frontend and ecosystem; Public design
- **Proposed release:** Public Frontend, Theme and SEO
- **Objective:** Resolve public rendering, theme and SEO design
- **Scope:** Separate public shell and indexing decisions with public metadata and protected paths
- **Exclusions:** Public design only; preserve administration authority and optional business plugins
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: G-21. Adjacent task work stays excluded.
- **Hard dependencies:** REL-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** DEC-008 / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / OD-023
- **Expected deliverables:** Resolve public rendering, theme and SEO design outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Public design only; preserve administration authority and optional business plugins; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Approved choices distinguish private routes and safe publication without reusing admin assets blindly
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Approved choices distinguish private routes and safe publication without reusing admin assets blindly; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: REL-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## PUB-01 — Implement public frontend, Theme and SEO capabilities

- **Classification and hierarchy:** Implementation; Phase L Public frontend and ecosystem; Themes and SEO
- **Proposed release:** Public Frontend, Theme and SEO
- **Objective:** Implement public frontend, Theme and SEO capabilities
- **Scope:** Published theme contracts, public content integration and visibility rules
- **Exclusions:** Private routes remain protected; no premature search or policy guarantees
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PUB-D
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-THEME-001, FR-THEME-002, FR-SEO-001, FR-SEO-002 / UC-004, UC-031, UC-032; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement public frontend, Theme and SEO capabilities outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Private routes remain protected; no premature search or policy guarantees; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Public valid pages render and index as intended; private data/URLs do not become public
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Public valid pages render and index as intended; private data/URLs do not become public; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PUB-D. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## API-01 — Implement approved API foundation and ecosystem interfaces

- **Classification and hierarchy:** Implementation; Phase L Public frontend and ecosystem; API and ecosystem
- **Proposed release:** Future Ecosystem
- **Objective:** Implement approved API foundation and ecosystem interfaces
- **Scope:** Scoped API assertions, extension developer documentation and compatibility certification
- **Exclusions:** Optional external integrations require separate authority
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** V-PLUGIN, V-CORE
- **Conditional dependencies:** —
- **Requirements and use cases:** FR-API-001, FR-API-002 / UC-030; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001, STD-SEC-005
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Implement approved API foundation and ecosystem interfaces outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** Optional external integrations require separate authority; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** API policy, rate and direct scope negatives pass; no proprietary or mandatory external integration
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** API policy, rate and direct scope negatives pass; no proprietary or mandatory external integration; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: V-PLUGIN, V-CORE. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

## REL-L — Review public and future ecosystem release

- **Classification and hierarchy:** Release acceptance; Phase L Public frontend and ecosystem; Public ecosystem readiness
- **Proposed release:** Future Ecosystem
- **Objective:** Review public and future ecosystem release
- **Scope:** Verify applicable public, API, compatibility and authorized optional integration gates
- **Exclusions:** No release credit before owner acceptance
- **Preconditions:** Accepted hard predecessors, approved target and separate owner scope; gate consumers: —. Adjacent task work stays excluded.
- **Hard dependencies:** PUB-01, API-01
- **Conditional dependencies:** —
- **Requirements and use cases:** — / —; dedicated prerequisite tasks also inherit expectations from their consumer gates
- **Decisions and standards:** — / STD-QA-001, STD-TST-001
- **Threats and risks:** — / —
- **Review findings and open decisions:** — / —
- **Expected deliverables:** Review public and future ecosystem release outcome, scoped change/evidence record and owner review package.
- **Anticipated ownership:** No release credit before owner acceptance; execution prompt must specify precise bounded paths.
- **Implementation constraints:** Protect baseline and approved owner boundaries; fail closed and stop on target drift or unsatisfied prerequisite.
- **Positive validation:** Owner accepts exact scope with private boundaries and unresolved themes/ecosystem limits documented
- **Negative validation:** Exercise the relevant denied, incorrect-target and unavailable conditions in its mapped future cases; compare before/after records.
- **Security verification:** Apply linked threat and gate requirements to current actor/target, failure handling and redacted evidence.
- **Regression verification:** Repeat owner allow/deny and isolation tests and preserve unrelated data.
- **Evidence:** Record exact target, committed result or policy disposition, applicable negatives, status, logs and hash/restore evidence without secrets.
- **Acceptance:** Owner accepts exact scope with private boundaries and unresolved themes/ecosystem limits documented; explicit owner acceptance after review.
- **Failure and rollback:** Stop, preserve evidence and hold affected use. Restore only under approved procedure with actual state verified.
- **Documentation obligations:** Update authorized task/gate references and evidence, keep unresolved policy and skipped checks explicit.
- **Authorization:** Separate explicit future owner authorization, including exact effect and target. No roadmap approval authorizes execution.
- **Current status and blockers:** BLOCKED; hard dependencies: PUB-01, API-01. Status per the summary table.
- **Completion:** Authorized scope fulfilled; evidence and diff reviewable; owner accepts separately.

### PRE-01 current owner reconciliation — 2026-12-07

This current disposition supersedes earlier statements that PRE01-F01 acceptance or Apache identity were pending: PRE01-F01 is accepted and closed; the owner has established point-in-time Apache process/listener identity and loopback root reachability. Gate A remains blocked by unproven exact live config/effective merge, UNKNOWN local relay topology, UNKNOWN smartphone non-loopback IPv6 capability and uncorrelated active denial logging. No marker or PHP diagnostic exists. PRE01-F02–06 remain open, and PRE-01 acceptance is pending. See the current PRE-01 report.


### PRE-01-WEB-01 final feasibility — 2026-12-07

Outcome D recommended; Gate A blocked, PRE-01 pending. TEST H–J did not change official criterion status. Alternative B and a separate Apache instance are not substitutes for current-instance, relay and IPv6 evidence. Limited PRE-02 sequencing is proposal only; PRE-02 retains its hard PRE-01 dependency and no dependency/task status changed. No PRE-02, PRE-03 or PSD-010 work began. See the PRE-01 report.

### DEV-LOCAL-03-R1 — 2026-12-08

**Status:** Documentation reconciliation complete for owner review; integration not authorized. Recovered source coverage includes DEV-LOCAL-01/S01 mapping and DEV-LOCAL-02 S04-R1, S05–S07, S09–S11. S02/S03/S08 primary transcripts and the original step definitions remain unavailable. The initial S04 failure is retained separately from recovery. S11 is owner-accepted qualified PASS. The R1 report lists LOCAL03-AC01–AC11 individually and preserves five PARTIAL results. See the [report](dev-local-03/DEV_LOCAL_03_REPORT.md), [evidence inventory](dev-local-03/EVIDENCE_INVENTORY.md), and [separate integration proposal](dev-local-03/INTEGRATION_PROPOSAL.md).

## DEV-INT-01 — Workspace Integration Readiness and Collision Assessment

- **Classification and hierarchy:** Validation and authorization preparation; private bootstrap integration readiness.
- **Authority:** Owner-approved read-only assessment only. Exact prompt: [DEV-INT-01 execution prompt](DEV_INT_01_EXECUTION_PROMPT.md).
- **Scope:** Recursive source/destination inventory, path identity, ACL and reparse assessment, installed baseline reconciliation, collision and preservation analysis, alternative locations, HTTP protection plan, non-executable backup/rollback design, gate reconciliation, and future runbook/authorization package.
- **Exclusions:** Any file mutation, integration, copy/move/merge, permissions or host configuration changes, HTTP probe or activation, PHP/Composer/Artisan/application execution, dependency/database/Git/frontend activity.
- **Formal gate status:** PRE-01 PARTIAL with acceptance pending; PRE-02 BLOCKED; PRE-03 BLOCKED; PSD-010 BLOCKED and unauthorized. DEV-INT-01 does not satisfy or change these gates. DEC-014 remains mandatory and pending; DB-A01–03 remain proposed.
- **Acceptance:** Individually assess DEVINT01-AC01–AC13 from the execution prompt. Report host-environment limits and focused owner-run read-only PowerShell checks. Complete the integration proposal and stop at owner review.
- **Current status (2026-12-08):** Owner accepted DEV-INT-01 with limitations; historical results remain 8 PASS, 5 PARTIAL, 0 BLOCKED (independent review: 5 PASS, 8 PARTIAL). The temporary inventory-file deviation and historical HTTP uncertainty remain documented. See the [assessment report](dev-int-01/DEV_INT_01_ASSESSMENT_REPORT.md).

## DEV-INT-02-PREP — Focused verification and private integration preparation

- **Authority:** Owner-approved read-only verification, manifest preparation, and scoped documentation/status updates only. Permanent destination approved in principle; creation and population explicitly not authorized by this preparation task.
- **Three-location model:** Source A is the accepted private Laravel installation; Source B is the current PSD governance workspace; Destination C is `C:\newserver\projects\psd`. Preserve both sources.
- **Historical preparation disposition:** Preparation completed for owner review. 12 PASS, 3 PARTIAL, 0 BLOCKED across AC01–AC15. The refreshed proposed manifest contains 56 Source A files and 174 Source B files (230 total); 9,103 vendor files and three named generated/upstream files are excluded; two A collisions resolve to B; zero held files.
- **Open items:** Physical volume serial unavailable; effective Apache access/active configuration unavailable; INT-IR-F01–F15 full finding text and accepted dispositions unavailable. These are recorded without fabrication. No HTTP diagnostics were run.
- **Private prerequisite decision:** INT-P01 proposes a one-task, offline Track A exception to the earlier DEV-INT-01 runbook's all-gates-before-write condition. It does not amend the normative task dependency matrix and is not adopted until the owner accepts it explicitly.
- **Live gates:** PRE-01 PARTIAL, PRE-02 BLOCKED, PRE-03 BLOCKED, PSD-010 BLOCKED/unauthorized, DEC-014 mandatory/pending, DB-A01–03 proposed. Unchanged.
- **Deliverables:** [Preparation report](dev-int-02/DEV_INT_02_PREP_REPORT.md), [proposed executable runbook](dev-int-02/DEV_INT_02_PROPOSED_RUNBOOK.md), [prerequisite decision](dev-int-02/PRIVATE_INTEGRATION_PREREQUISITE_DECISION.md), and [focused owner checks](dev-int-02/OWNER_READ_ONLY_COMMANDS.md). Detailed manifests are stored at the external location recorded in the report.
- **Historical next boundary (at preparation close):** Separate integration authorization was required.
- **Current disposition:** DEV-INT-02 Track A, DEV-INT-03 and DEV-INT-04A are accepted. The separately authorized DEV-INT-04B install is technically accepted.


## DEV-INT-04 governance handoff

The owner accepted DEV-INT-02 Track A through R1 and closed DEV-INT-03 with 12 PASS (including qualified PASS), 0 PARTIAL and 0 BLOCKED. Original DEV-INT-02 failed because Windows assigned Administrators ownership to execution.log. Restricted inherited access rules were correct. R1 corrected journal ownership, reused the verified directories and completed at 2026-12-08T05:20:42.6488989+06:00. EXEC-LIVE-F01/F02 were addressed in runtime and F03/F04 in code with successful guarded execution; no injected failure retest is claimed.

The independent transcript review matched 3/3 artifact checks, 230/230 paths and hashes and 51/51 directories including root. DEV-INT-03 directly found 230 files, 3,620,813 bytes and 50 subdirectories with zero discrepancies. Historical integration manifest SHA-256: 9fed1412b5dc138169ca4766ab651e3215b80686a8b498d21c2e176ebf5a6501. Accepted closure report SHA-256: 50cd4471b92c4d3f8bbd9b3aac62bf43bf0ce4059710ff5f94701a465654baad. The handoff edits are a separate change set.

INT3-F01 — Evidence hashes independently recomputed only for the closure report. Informational; retain evidence provenance.
INT3-F02 — No new byte-level comparison of original source trees. Low; retain source-preservation limitation.
INT3-F03 — Active Apache mapping and HTTP isolation unverified. Existing deployment blocker; carry forward to applicable readiness tasks.

DEC-035 / EX-DEV-INT-04B. Owner-approved exception for the locked Composer install in the permanent private workspace only, with separate bounded execution authorization and the referenced DEV-SEC-01 controls. Expires at completion, failure or deadline. INT-P01 remains historical offline consolidation authority. The normative graph is unchanged.

PRE-01 PARTIAL. PRE-02 and PRE-03 BLOCKED. PSD-010 BLOCKED and unauthorized. DEC-014 mandatory and pending. DB-A01–03 proposed.


## DEV-GIT-01 — Local version-control baseline

DEV-GIT-01 is the proposed local Git baseline for the authoritative private workspace C:\newserver\projects\psd. MariaDB readiness follows owner acceptance and separate authorization. Active HTTP isolation remains unverified.

DEV-INT-04B-R4 is technically accepted: 110 locked distribution packages (77 runtime, 33 development), Laravel skeleton v13.11.0, framework v13.45.0, PHP 8.4.27 and Composer 2.10.3. DEV-INIT-01 stopped at exit 11; DEV-INIT-01-RECOVERY-01 is accepted at 2026-12-08T07:05:25.4750835+06:00 (SHA-256 b5f991c93e5101b1e77aaec155ab13330e3b4df1cf91ea7293868266ee3ef96a). The recovery moved from 8/9 assertions to 9/9 after the targeted logging correction, preserved the existing key, passed Laravel CLI and encryption checks and left the database deliberately disabled.

INIT-LIVE-F05: historical exit 11 retained; recovery passed. F06: bare dotenv null resolved to PHP null, corrected by nested quoting. F07: partial state and key reused. F08: allowlisted assertion diagnostics verified. The earlier malformed artifact digest was superseded by the approved 64-character script digest. The supplied closure evidence does not assign individual original dispositions to F01–F04; those historical records are not reconstructed. INIT-IR-F01–F03 and REC-IR-F01 retain their owner-accepted limitations.

PRE-01 remains PARTIAL. PRE-02 and PRE-03 are ACCEPTED (OWNER, 2026-12-14). PSD-010 is ACCEPTED (OWNER, 2026-12-14). DEC-014 remains mandatory and pending. DB-A01–03 remain proposed.
