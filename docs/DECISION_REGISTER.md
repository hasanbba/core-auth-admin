# PSD Decision Register

Statuses distinguish approved architectural direction from provisional versions and implementation details that still require validation.

## DEC-001 — Laravel backend

- **Status:** Approved framework direction; version provisional.
- **Context:** PSD needs a reusable PHP administration core.
- **Selected approach:** Laravel on PHP 8.4.27.
- **Rationale:** Matches the approved PHP/XAMPP environment and target cPanel deployment model.
- **Alternatives:** Other PHP frameworks; none selected.
- **Consequences:** Framework version and package constraints must be resolved before installation; Laravel is not installed yet.
- **Validation:** Resolve dependencies with the PSD PHP/Composer wrappers and check the target cPanel account.

## DEC-002 — Vue and Inertia administration SPA

- **Status:** Approved architecture; exact package versions provisional.
- **Context:** The administration panel requires SPA navigation and Laravel-backed routing.
- **Selected approach:** Vue 3 with Inertia; current target is Inertia 3.x.
- **Rationale:** Provides a Vue-driven SPA experience while retaining Laravel server routing and controllers.
- **Alternatives:** Separate frontend/API or another SPA adapter; not selected.
- **Consequences:** Direct URL access, browser history, refresh recovery, and asset delivery need explicit validation.
- **Validation:** Custom Vue/Inertia foundation and production asset behavior proof of concept.

## DEC-003 — Bootstrap 5.3 administration UI

- **Status:** Approved.
- **Context:** A consistent administration interface is required.
- **Selected approach:** Bootstrap 5.3, with responsive, accessible components and light/dark theme support.
- **Rationale:** Explicit project-owner selection.
- **Alternatives:** Tailwind is not selected.
- **Consequences:** Laravel's current Vue starter kit favors Tailwind; do not adopt it automatically. PSD must evaluate a custom Bootstrap/Vite integration.
- **Validation:** Resolve package versions and verify layouts, forms, navigation, and theme behavior.

## DEC-004 — Modular Monolith

- **Status:** Approved direction.
- **Context:** PSD must support a shared core and independently managed feature extensions.
- **Selected approach:** Modular Monolith with a core-first boundary.
- **Rationale:** Supports clear module ownership without requiring unapproved infrastructure.
- **Alternatives:** Microservices or distributed services; not selected.
- **Consequences:** Module boundaries, contracts, and dependency rules must be documented before implementation.
- **Validation:** System architecture design and module-boundary review.

## DEC-005 — Core and plugin separation

- **Status:** Approved governance principle.
- **Context:** Plugins must extend PSD without fragile core edits.
- **Selected approach:** Plugins use documented core extension mechanisms and declared dependencies; they do not modify core source directly.
- **Rationale:** Limits upgrade coupling and supports independent plugin management.
- **Alternatives:** Core patches per plugin; rejected.
- **Consequences:** Lifecycle, permissions, routes, menus, assets, migrations, and failure handling need later formal contracts.
- **Validation:** Plugin architecture design and lifecycle tests.

## DEC-006 — Separate client installations

- **Status:** Approved product direction; operations model pending.
- **Context:** PSD is intended to serve multiple future client applications.
- **Selected approach:** Separate application installations for clients.
- **Rationale:** Provides client-level operational separation.
- **Alternatives:** Shared multi-tenant installation; not selected as the default.
- **Consequences:** Upgrade, licensing, and support procedures must account for independent installations.
- **Validation:** SRS and deployment architecture.

## DEC-007 — Separate client databases

- **Status:** Approved product direction; provisioning details pending.
- **Context:** Client data must be separated between installations.
- **Selected approach:** A separate database per client installation.
- **Rationale:** Aligns database ownership and recovery boundaries with client installations.
- **Alternatives:** Shared client tables; not selected as the default.
- **Consequences:** Backups, migrations, and automated tests must target the correct database and never cross client boundaries.
- **Validation:** Database architecture and deployment plan.

## DEC-008 — Public frontend sequence

- **Status:** Approved sequence; rendering approach pending.
- **Context:** Public websites are a future PSD capability.
- **Selected approach:** Build administration core, plugin architecture, CRUD engine, and reference plugin before public frontend/theme integration.
- **Rationale:** Establishes reusable management capabilities first.
- **Alternatives:** Build public pages concurrently; not selected.
- **Consequences:** Preserve extension points, but do not implement public pages during foundation tasks.
- **Validation:** Review architecture for SEO and server-rendered HTML needs.

## DEC-009 — Branch Management reference plugin

- **Status:** Approved as the planned reference plugin; detailed requirements pending.
- **Context:** PSD needs a concrete module to validate plugin architecture.
- **Selected approach:** Branch Management will be the reference plugin.
- **Rationale:** Exercises hierarchical data, access control, limits, activation, reporting, and audit integration.
- **Alternatives:** Other business module; none selected as reference.
- **Consequences:** Branch Management is an optional reference plugin; Core remains independent. Detailed plugin contracts and owner acceptance of the requirements baseline remain pending.
- **Validation:** Owner acceptance of the SRS, then plugin architecture and lifecycle tests.

## DEC-010 — Schema-driven CRUD

- **Status:** Approved approach; design details pending.
- **Context:** Common admin data workflows should be reusable.
- **Selected approach:** Support runtime schema-driven CRUD and controlled source generation where justified.
- **Rationale:** Balances reuse with maintainable feature-specific logic.
- **Alternatives:** Force all business behavior into generic schemas; rejected.
- **Consequences:** Complex business rules remain in explicit code; generated code must stay readable and testable.
- **Validation:** CRUD architecture and representative module proof of concept.

## DEC-011 — Project-specific PHP wrappers

- **Status:** Approved and implemented.
- **Context:** Unqualified machine PHP intentionally resolves to XAMPP1, while PSD requires XAMPP2.
- **Selected approach:** Use PSD-local PHP, Composer, activation, and verification scripts targeting XAMPP2 PHP 8.4.27.
- **Rationale:** Avoids global PATH changes and protects other projects.
- **Alternatives:** Permanent PATH modification; rejected.
- **Consequences:** Each process/session must activate locally or use wrappers.
- **Validation:** Wrapper version, argument, exit-code, and environment checks.

## DEC-012 — cPanel shared hosting target

- **Status:** Approved target; provider compatibility pending.
- **Context:** Production deployment is planned for cPanel shared hosting.
- **Selected approach:** Build for standard PHP hosting, MariaDB/MySQL, Apache-compatible routing, compiled assets, and a `public` document root.
- **Rationale:** Matches the stated production target without assuming persistent infrastructure.
- **Alternatives:** Container orchestration or a persistent Node service; not approved.
- **Consequences:** The actual host's PHP version, extensions, Composer workflow, and domain root must be confirmed.
- **Validation:** Deployment smoke test on the selected account.

## DEC-013 — Staging-based Laravel installation

- **Status:** Approved strategy; execution pending a separate task.
- **Context:** PSD already contains governance/environment files and sits below XAMPP `htdocs`.
- **Selected approach:** Scaffold to a unique directory outside the Apache document root, use the PSD Composer wrapper and `--no-scripts`, inspect hidden/ordinary file conflicts, preserve existing files, and merge only reviewed non-conflicting files after backup.
- **Rationale:** Reduces overwrite risk and prevents scaffold hooks from creating environment files or running migrations as side effects.
- **Alternatives:** Create Laravel directly over the PSD workspace; rejected.
- **Consequences:** Public root protection must be addressed before sensitive files are served; no staging tree currently exists.
- **Validation:** Path checks, inventory/conflict report, verified backup, post-merge file review.

## DEC-014 — Dynamic plugin frontend asset proof of concept

- **Status:** Pending validation; not an approved implementation claim.
- **Context:** Plugins should eventually add frontend assets without rebuilding the whole core application on cPanel.
- **Selected approach:** Evaluate runtime component registration, dependency sharing, Inertia page resolution, asset loading, compatibility, activation/deactivation, and production delivery in a dedicated proof of concept.
- **Rationale:** The capability is technically consequential and currently unproven.
- **Alternatives:** Require a full core asset rebuild for every plugin; not selected as the intended experience.
- **Consequences:** Do not promise dynamic loading until acceptance evidence exists.
- **Validation:** Dedicated proof of concept before architecture approval.

## DEC-015 — Requirements baseline and release proposals

- **Status:** Working baseline accepted for PSD-004. Detailed requirements, release proposals and unresolved policies retain their recorded status.
- **Context:** PSD-003 created the system and Branch Management SRS, traceability matrix, use cases, and open-decision register.
- **Selected approach:** Use these documents as a traceable draft baseline; keep each detailed requirement, priority, and release allocation proposed until the owner approves them.
- **Rationale:** The SRS task requires requirements to be testable and traceable while prohibiting invented owner approval.
- **Alternatives:** Treat draft requirements as approved; rejected because no such approval was supplied.
- **Consequences:** Architecture and implementation tasks must not silently promote proposed requirements to approved scope.
- **Validation:** Owner reviews and records acceptance or requested changes before the requirements baseline is treated as approved.

## DEC-016 — Protected authorization and multiple scoped roles

- **Status:** Owner-approved product direction; architecture contract pending.
- **Context:** The framework needs protected administrative capabilities, explicit delegation, and a flat role model without implicit inheritance.
- **Selected approach:** Protect framework roles and permissions; use flat roles with explicit grants; keep future direct user grants architecture-ready but disabled by default. Multiple scoped role composition is recorded separately in DEC-020.
- **Rationale:** Explicit grants support least privilege and avoid scope leakage while retaining future extension capability.
- **Alternatives:** Implicit role inheritance and unconditional direct grants are not approved.
- **Consequences:** Effective permission, scope intersection, role lifecycle, delegation, and protected administrative access contracts must be defined in PSD-004. No deny-rule precedence is implied.
- **Affected requirements:** FR-ROLE-001–002, FR-PERM-001–004, FR-PERM-006, FR-CSA-001–003, FR-CLIENT-003, BR-007, BR-017.
- **Dependencies:** Approved session authentication and account-status enforcement; branch scope remains an optional extension.
- **Remaining uncertainties:** Protected capability catalog, role assignment composition details, direct-grant enablement/revocation, and cache consistency.
- **Required resolution stage:** PSD-004; direct-grant enablement remains a future owner decision.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §5.1–5.7.

## DEC-017 — Optional Branch Management

- **Status:** Owner-approved architectural requirement.
- **Context:** Branch Management is the reference plugin, but the reusable Core must serve applications without branches.
- **Selected approach:** Keep Branch Management independently installable and optional; branch data and business logic belong to the plugin; Core exposes only generic scope/resource extension boundaries.
- **Rationale:** Preserves reusable Core independence and avoids imposing branch columns, login selection, or membership on unrelated applications.
- **Alternatives:** Mandatory Branch Management dependency or pervasive Core branch coupling are not approved.
- **Consequences:** Required dependents fail closed when Branch Management is unavailable; branch-scoped data is not silently made global. Plugin dependency contracts remain for PSD-006.
- **Affected requirements:** BR-015, FR-BRANCH-024, FR-ENT-002, NFR-DATA-001.
- **Dependencies:** Generic authorization, resource-context, registry, and entitlement extension boundaries.
- **Remaining uncertainties:** Exact generic contracts and dependent-plugin lifecycle handling.
- **Required resolution stage:** PSD-004/PSD-006.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §6.

## DEC-018 — Dynamic plugin discovery and stable identifiers

- **Status:** Owner-approved product direction; registry contract pending.
- **Context:** New compatible plugins must be selectable without a hard-coded business catalog or Core/Branch source change.
- **Selected approach:** Dynamically discover validated registered plugins and their declared capabilities using stable identifiers; apply lifecycle, compatibility, dependency, and administrative eligibility.
- **Rationale:** Enables independent plugin extension without fixed module lists.
- **Alternatives:** Hard-coded business plugin catalogs are prohibited; fixed system-service identifiers remain permissible.
- **Consequences:** Registration, eligibility, cache invalidation, compatibility, and historical reference handling need PSD-006 contracts.
- **Affected requirements:** FR-PLUGIN-011–013, FR-BRANCH-019–020, BR-016.
- **Dependencies:** Plugin lifecycle and trust contracts.
- **Remaining uncertainties:** Manifest/identifier format, eligibility reconciliation, and unavailable dependency behavior.
- **Required resolution stage:** PSD-006.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §§3, 7, 11.

## DEC-019 — Configurable branch activation and extensible entitlements (historical scope clarified)

- **Status:** Owner-approved capability direction; detailed lifecycle and entitlement policies pending.
- **PSD-004-R2 clarification:** DEC-024 governs generic commercial licensing. The historical interpretation below does not establish a mandatory branch activation feature.
- **Context:** Branch activation may control activation duration, optional user capacity, optional plugin restrictions, and extensible feature entitlements.
- **Selected approach:** Keep activation and entitlements distinct from authentication, authorization, plugin installation/activation, and commercial licensing. Use dynamic registered definitions and optional restrictions; do not hard-code business features.
- **Rationale:** Supports configurable client needs while preserving security gates and plugin optionality.
- **Alternatives:** Fixed plugin/feature catalogs, mandatory remote licensing, or treating activation as user invitation are not approved.
- **Consequences:** Activation lifecycle, code purpose/redemption, defaults, quotas, eligibility, and reconciliation must be explicitly resolved; no remote service or commercial enforcement is implied.
- **Affected requirements:** FR-BRANCH-009–023, FR-ENT-001–003, BR-016–018, BR-012–013.
- **Dependencies:** Branch plugin optionality; Plugin Registry; server-side authorization; applicable retention.
- **Remaining uncertainties:** Start/expiry/renewal semantics, applicability, policy replacement/merging, empty allowlists, entitlement defaults/revocation, historical reconciliation, and quota behavior.
- **Required resolution stage:** PSD-005 for data relationships; PSD-006 for registry/contracts; later implementation and commercial tasks for detailed policy.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §§8–17.

## DEC-020 — Multiple scoped roles per user

- **Status:** Owner-approved product direction; effective-permission contract pending.
- **Context:** Users may need multiple roles that apply to distinct resource scopes.
- **Selected approach:** Permit multiple active scoped role assignments; compose only valid grants within the same applicable assignment/scope; do not allow unrelated-scope combination or implicit inheritance.
- **Rationale:** Supports scoped responsibilities while preventing permission-scope leakage.
- **Alternatives:** Single role per user is not selected; deny-rule precedence is not approved.
- **Consequences:** PSD-004 must define scope representation and effective permission evaluation; plugin-specific scopes use generic extension contracts.
- **Affected requirements:** FR-PERM-005, FR-ROLE-002, FR-BRANCH-006–007.
- **Dependencies:** DEC-016; account status and plugin/entitlement checks remain independent gates.
- **Remaining uncertainties:** Exact scope intersection and aggregation contract; no unapproved deny semantics.
- **Required resolution stage:** PSD-004.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §5.7.

## DEC-021 — Branch hierarchy, membership, scope, and capacity directions

- **Status:** Owner-approved product directions; detailed policy pending.
- **Context:** Branch Management must support useful hierarchical organization while remaining an optional plugin with explicit authorization boundaries.
- **Selected approach:** Support multiple roots and configurable hierarchy depth; multiple user memberships with an optional primary branch; explicit scope to one or selected branches and optionally selected descendants; and optional active direct-membership capacity that does not inherit or automatically aggregate children.
- **Rationale:** These directions support multi-level branch use without automatic access inheritance or mandatory capacity limits.
- **Alternatives:** Single-root/fixed-depth, one membership only, implicit descendant access, inherited limits, and required finite limits are not selected as approved defaults.
- **Consequences:** Exact depth/code/primary-selection rules, capacity defaults and reductions, and hierarchy lifecycle transitions remain open. Hierarchy changes must not create privilege escalation; exact data constraints belong to PSD-005.
- **Affected requirements:** FR-BRANCH-002–008, FR-BRANCH-014–016, FR-BRANCH-024, BR-010–011, BR-015.
- **Dependencies:** DEC-017 optional plugin boundary; DEC-020 scope-safe role composition.
- **Remaining uncertainties:** OD-012–016 details remain as recorded; parent deactivation/reactivation remains pending.
- **Required resolution stage:** PSD-004 authorization scope; PSD-005 hierarchy/membership/capacity data; later branch lifecycle implementation.
- **Source of approval:** Explicit owner instructions in PSD-003-R2 §§5.8–5.12.

## DEC-022 — Assignment-bound authorization

- **Status:** Owner-approved architecture direction in PSD-004-R2. Detailed implementation and validation remain pending.
- **Context and problem:** Multiple active grants and plugin scopes must not combine unrelated permission and resource coverage.
- **Alternatives:** Global flattened grants, branch-specific Core roles, or assignment-bound evaluation.
- **Recommendation and rationale:** Evaluate permission and resource scope on the same active assignment through a Core-owned scope contract. This records the proposed mechanism for approved product constraints.
- **Benefits and trade-offs:** Keeps Core independent and reduces scope leakage. Resolver validation and revocation consistency require explicit coordination.
- **Risks:** Stale authorization or incomplete resource context can cause incorrect decisions.
- **Affected requirements:** FR-PERM-005, FR-PERM-006, FR-BRANCH-007, BR-015.
- **Dependencies:** DEC-016, DEC-020, OD-001, OD-002, OD-014.
- **Required validation:** Check unrelated grants, disabled roles, unavailable providers, job reauthorization and last-admin continuity.

## DEC-023 — Registry as a discovery boundary

- **Status:** Owner-approved architecture direction in PSD-004-R2. Detailed implementation and validation remain pending.
- **Context and problem:** Dynamic contributions must be discoverable without turning metadata into runtime authority.
- **Alternatives:** Fixed catalogs, direct module discovery by callers, or centralized contract-based discovery.
- **Recommendation and rationale:** Use a logical registry of validated contributions and separate eligibility, authorization and entitlement checks.
- **Benefits and trade-offs:** Consistent extensions and failure semantics. Registry lifecycle and cache consistency add design work.
- **Risks:** Stale entries, unavailable dependencies and orphaned references.
- **Affected requirements:** FR-PLUGIN-011, FR-PLUGIN-012, FR-PLUGIN-013, FR-ENT-001, FR-ENT-002, FR-ENT-003.
- **Dependencies:** DEC-014, DEC-018, DEC-019, OD-019, OD-030, OD-031.
- **Required validation:** Discover new compatible contributions and safely handle invalid, disabled or missing dependencies while preserving history.


## DEC-024 — Commercial plugin licensing and issuer trust separation

- **Status:** Owner-approved product direction. Asymmetric signatures are a proposed mechanism.
- **Context and rationale:** The prior branch activation interpretation represented commercial sale of a plugin to a client installation. A Core License Management boundary supports multiple compatible products without coupling to Branch Management.
- **Direction:** Authorized developer-side issuance and client-side verification are distinct. Applicable validity, expiry, renewal, optional dynamic entitlements, protected recovery and retention follow the Core SRS. Ordinary client settings cannot bypass trusted applicability.
- **Alternatives and trade-offs:** Self-contained offline artifacts reduce infrastructure dependency but complicate time and revocation. Opaque codes need trusted lookup. Hybrid provisioning adds operational complexity. Exact mechanism remains open.
- **Affected requirements:** FR-LICENSE-001–010, FR-ENT-001–003, BR-012, BR-013.
- **Remaining decisions and stage:** Logical boundaries in PSD-005. Registry, entitlement, binding and delivery contracts in PSD-006 or dedicated licensing design before distribution. Commercial/legal decisions before sales.

## DEC-025 — Database design directions

- **Status:** Owner-approved design directions in PSD-004-R2. Schema and implementation remain pending.
- **Direction and rationale:** Use the system architecture database boundaries for client isolation, portable integrity, compact ordinary identifiers, stable extension references, transactional invariants and independent migration ownership.
- **Alternatives and trade-offs:** UUID/ULID remain justified exceptions. Portable verified persistence takes precedence over unverified engine-specific assumptions. Adjacency is the initial branch direction, with alternate structures considered only if evidence justifies them.
- **Affected requirements:** NFR-DATA-001, NFR-COMPAT-001, FR-PERM-005, FR-BRANCH-002, FR-BRANCH-006, FR-BRANCH-008, FR-PLUGIN-008, FR-AUDIT-003.
- **Required stage:** PSD-005 after separate authorization. Exact schema, identifier representations, constraints and indexes remain open.

## DEC-026 — PSD-004 architecture acceptance and approved integrity policies

- **Status:** Owner accepted PSD-004 subject to PSD-004-R2 corrections. DEC-022 and DEC-023 are explicitly approved. The three correction conditions passed documentation validation, as recorded in project status.
- **Direction:** Preserve next-decision revocation and protected administrator continuity. Use disjoint case-insensitive login identities, controlled identity release, stable branch identity, eligible optional primary membership, dynamic explicit descendant scope, controlled lifecycle, atomic capacity and retained history.
- **Rationale and trade-offs:** Consistent identity and lifecycle rules limit ambiguity and privilege leakage. Controlled changes require authorization impact checks and audit. Alternatives such as implicit cascading, fixed descendants and automatic identifier reuse are excluded by the owner decisions.
- **Affected requirements:** FR-AUTH-001, FR-USER-001, FR-ROLE-002, FR-PERM-005, FR-CSA-003, FR-BRANCH-003, FR-BRANCH-006–008, FR-BRANCH-014.
- **Remaining uncertainty and stage:** Exact protected catalog and recovery authority, canonicalization, detailed transitions, and in-flight work policy remain for PSD-005/006/008 or later authorized policy work.

## DEC-027 — Commercial license cardinality and database design authorization

- **Approval:** The owner accepted the PSD-004-R2 implementation report and authorized PSD-005 documentation. One effective commercial license per plugin per client installation and multiple historical license records are approved. Asymmetric signatures remain proposed. PSD-006 requires separate authorization.
- **Context and alternatives:** Prior conditional cardinality is settled. Simultaneous stacking and per-branch commercial licenses are excluded from the approved design. Future stacking would need a separate product decision.
- **Rationale and trade-offs:** A single effective commercially applicable entitlement avoids ambiguous terms while retaining historical, renewed, expired, replaced and scheduled evidence.
- **Affected requirements and objects:** FR-LICENSE-004–007, FR-LICENSE-010; license history, effective selection, verification and audit.
- **Compatibility:** Use portable logical cardinality. Physical design is proposed and requires engine evidence.
- **Pending stage:** Exact delivery, clock, precedence, recovery and cryptography before licensing implementation.

## DEC-028 — Dedicated effective license selection relationship

- **Approval:** Owner-approved database design direction in PSD-006. Physical schema and implementation choices remain proposed.
- **Context and alternatives:** Compare plugin-row pointer, dedicated relationship, and temporal controlled selection. Recommend a dedicated relationship keyed by plugin with an ownership-constrained activation reference.
- **Rationale and trade-offs:** One row permits deterministic concurrent replacement without erasing history. Validity still requires time, verification and applicability evaluation. Scheduling and restore need explicit protocols.
- **Affected requirements and objects:** FR-LICENSE-004–007, FR-LICENSE-010; license_records, license_activations, license_selections.
- **Compatibility:** Conventional keys and composite FKs, no dependence on partial unique or time-dependent constraints. Verify actual MariaDB and claimed MySQL targets.
- **Pending stage:** Review in PSD-005 acceptance and verify policy and integrity before implementation.

## DEC-029 — Serialized critical database invariants

- **Approval:** Owner-approved database design direction in PSD-006. Physical schema and implementation choices remain proposed.
- **Context and alternatives:** Use stable lock owners and ordered locks rather than relying on stale counts or DB-wide table locks.
- **Rationale and trade-offs:** Guards and owner locks coordinate protected admin continuity, hierarchy edits, commercial selection and quota or branch capacity. Contention and retries require measurement.
- **Affected requirements and objects:** FR-CSA-003, FR-ROLE-002, FR-PERM-005, FR-BRANCH-002, FR-BRANCH-008, FR-LICENSE-007, FR-LICENSE-008; authorization and hierarchy guards, branches, plugins and entitlement usage.
- **Compatibility:** Requires verified InnoDB locking, isolation and compatible reads. No claim of production capacity.
- **Pending stage:** Review order and independent-connection evidence before implementation acceptance.

## DEC-030 — Registry-driven verified plugin distribution and bootstrap

- **Status:** Owner-approved design direction in PSD-007. DEC-023 remains approved. Technical mechanisms and verification remain pending.
- **Context and alternatives:** Independent distribution requires a safe package boundary. Compare uncontrolled scan, Core build registration and verified registry-driven discovery with prebuilt ZIP artifacts.
- **Recommendation and rationale:** Use private validated staging and digest-bound approval followed by registry registration and controlled provider resolution. This preserves independence and provenance.
- **Trade-offs and implications:** Adds staging, registry and process refresh requirements. Shared PHP remains trusted code. Database operation and snapshot evidence may need refinement. Frontend assets are approved compiled contributions subject to DEC-014. Hosting needs private staging and verified runtime controls.
- **Affected requirements:** FR-PLUGIN-002, FR-PLUGIN-003, FR-PLUGIN-011–013, FR-SPA-006.
- **Pending and validation:** OD-018 publisher trust and exact autoload and packaging rules remain open. Verify malformed archive refusal, stale process safety, namespace conflicts and independent distribution.

## DEC-031 — Checkpointed lifecycle and separate runtime eligibility

- **Status:** Owner-approved design direction in PSD-007. DEC-028 and DEC-029 remain approved directions. Physical choices and detailed mechanisms remain proposed.
- **Context and alternatives:** A combined status or universal rollback assumption obscures operational and commercial availability. Compare checkpointed owner operations with monolithic file and database workflows.
- **Recommendation and rationale:** Separate technical, compatibility, dependency, commercial and authorization decisions; publish coherent generations with durable failure and recovery evidence. Retain optional plugin data by default.
- **Trade-offs and implications:** Requires coordination across DB, files, caches and workers. DB-A01–03 are separate proposed review inputs. Frontend withdraws ineligible contributions and uses safe errors. Provider recovery must be proven.
- **Affected requirements:** FR-PLUGIN-004–008, FR-PLUGIN-013, FR-LICENSE-002, FR-LICENSE-006, FR-PERM-005.
- **Pending and validation:** Resolve exact operation state, caching, migration and recovery design. Verify abort, reactivation, expiry, conditional retention and restoration with approved evidence.

## DEC-032 — Server-authorized plugin pages and versioned frontend contribution boundary

- **Status:** Owner-approved design direction in PSD-008; DEC-014 mandatory and pending.
- **Context and direction:** Keep the approved persistent Core shell and server policies. Resolve validated PC-17 descriptors using stable owner-qualified IDs and a versioned shared component/runtime contract.
- **Alternatives:** Independent precompiled entries, controlled runtime registration, governed import mapping, or Core-build-time registration. The last conflicts with the independent distribution target when required for every plugin.
- **Rationale and consequences:** Preserve centralized route authority and give compatible contributions a portable seam without a separate app per plugin.
- **Dependencies and risks:** DEC-014, DEC-030, PC-17 and resolved versions. Risks include duplicate Vue, incompatible imports, CSP and shared-context exposure.
- **Verification and resolution:** DEC-014 production fixtures, immutable Core hashes, runtime identity and navigation evidence before selecting a mechanism. Later owner approval required.

## DEC-033 — Coherent frontend asset generations and Core-owned fallback

- **Status:** Owner-approved design direction in PSD-008; DEC-014 mandatory whenever dynamic loading is used.
- **Context and direction:** Bind eligible page descriptors to complete verified asset revisions. Withdraw eligibility before removing assets. Use safe bounded Core fallback and no blind mutation replay.
- **Alternatives:** Mutable in-place files, or separate immutable revisions with explicit generation coordination. Recommend evaluating the latter.
- **Rationale and consequences:** Avoid mixing registry, artifact and stale browser revisions without treating browser cache as authority.
- **Dependencies and risks:** DEC-014, DEC-031, public/private HTTP protection, verified update recovery and actual provider evidence. Risks include old tabs, missing chunks, partial publication and cache drift.
- **Verification and resolution:** Verify stale, unavailable, interrupted publication, expiry and recovery cases under operation authority before adopting implementation contract.

## PSD-008 owner acceptance note

The owner accepted PSD-007 with documented downstream conditions and approved DEC-032/033 as design directions. Concrete loader, shared runtime, SDK, publication and validation mechanisms remain proposed. DEC-014 remains mandatory and pending, DB-A01–03 remain proposed and physical schema remains proposed. No new architecture decision is adopted in PSD-008.

## DEC-034 — Accepted review inputs and scoped roadmap governance

- **Status:** PSD-009 accepted by the Project Owner with downstream conditions. The owner separately authorized ENV-01's three project-local technical changes and bounded documentation work. See the [ENV-01 report](roadmap/ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md).
- **Subsequent owner acceptance:** ENV-01 accepted with documented downstream conditions, including ENV-T41–43 and the independent review. The owner assigned ENV-RF01–03 to PRE-01 and authorized limited ROAD-F01 and ROAD-F04 wording corrections through ENV-RF04–05. Technical files were read-only during ENV-01-R1. PRE-01 requires separate explicit authorization. See the [ENV-01-R1 report](roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md).
- **Context and scope:** The owner accepts PSD-008 with documented downstream conditions and the Full Workspace Review, authorizes limited AGENTS.md synchronization, requires separate ENV-F01–04 hardening before installation, and authorizes a complete WBS with traceability and gates.
- **Optional workflow:** Private GitHub integration may be planned. Each external action requires separate owner approval. Local Git and sanitized local review remain viable.
- **Preserved directions:** DEC-014 mandatory/pending; DEC-028–033 approved design directions; DB-A01–03 proposed. F-04 and SPA-F03 remain documentation-only resolutions. Historical ZIP discrepancy remains non-blocking, AC-175/176 stay PARTIAL. No technical verification, risk acceptance, schema or mechanism approval follows.
- **PRE-01 owner authorization:** The owner accepted and closed ENV-01-R1, authorized PRE-01 runtime verification and bounded verifier corrections, read-only authenticated database metadata, and a diagnostic subject to loopback safeguards. Later owner evidence was reconciled without expanding the original scope. The owner subsequently accepted the SQL evidence and authorized the Composer-only PRE01-F01 correction and tests. The correction was implemented within the verifier. Subsequent owner Desktop 5.1 evidence verified the corrected Composer path. PRE01-F01 is accepted and closed; safe verification of the remaining web PHP metadata remains pending. PRE-01 acceptance remains pending. See the [PRE-01 report](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md).
- **Required evidence:** Verified ENV-01, PRE-01, PRE-02 and PRE-03 precede separately authorized PSD-010. STD-F01–04 retain future correction/verification owners.


### PRE-01-WEB-01 authorization record

The owner authorized a temporary, effectively isolated, metadata-only route and permitted essential temporary Apache access-control changes subject to preflight. Activation and restoration reload/restart require separate owner confirmation. Preflight stopped before creating any route or changing configuration. See the [operation record](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md#pre-01-web-01).


The independent architect verified the reviewed PRE-01 export and completed the Composer source review. The owner supplied live Apache process and listener evidence. Neither source review nor the isolation design authorizes deployment or service interruption, and PRE-01 remains unaccepted.

### PRE-01-WEB-01 owner evidence reconciliation — 2026-12-07

The owner-confirmed XAMPP2 Apache process tree, wildcard listeners, loopback root responses and same-LAN smartphone IPv4 dashboard reachability are point-in-time evidence only. The running configuration is supported by the installed parse and launch context but not proven byte-for-byte; local proxy/relay status and smartphone non-loopback IPv6 capability remain UNKNOWN. Gate A remains blocked and no Alternative A artifacts were deployed. PRE01-F01 is accepted and closed; PRE01-IR-F01/02 are accepted non-blocking observations. PRE-01 is not accepted. DEC-014 remains mandatory/pending; DB-A01–03 remain proposed. See the current PRE-01 report.


### PRE-01-WEB-01 final feasibility record — 2026-12-07

Status/evidence record only, not a new architecture decision. TEST H–J did not change any official WEB criterion status. Outcome D is recommended. Limited PRE-02 sequencing is proposed for owner review only; no dependency or approved decision changed. DEC-014 remains mandatory/pending and DB-A01–03 remain proposed.


### DEV-LOCAL-03 acceptance reconciliation

The owner-accepted DEV-LOCAL-02 private staging baseline records Laravel skeleton v13.11.0 and Laravel Framework v13.45.0 with 77 runtime and 33 development packages. This is evidence for the isolated bootstrap only. Exact future dependency versions and implementation choices retain their existing provisional status. DEV-SEC-01 was approved only for its specific local operation; original policy text was not recovered and no broader policy acceptance is inferred. PRE-01 remains pending, WEB-01 deferred, PRE-02/PRE-03/PSD-010 retain their gates, DB-A01–03 remain proposed, and DEC-014 remains mandatory and pending. See the [R1 evidence report](roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md) and [inventory](roadmap/dev-local-03/EVIDENCE_INVENTORY.md).

[Evidence, limits and integration gates](roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md).


## DEC-035 — Scoped locked dependency installation

DEC-035 / EX-DEV-INT-04B. Owner-approved exception for the locked Composer install in the permanent private workspace only, with separate bounded execution authorization and the referenced DEV-SEC-01 controls. Expires at completion, failure or deadline. INT-P01 remains historical offline consolidation authority. The normative graph is unchanged.

## DEC-036 — UI-02 bounded private acceptance

- **Status:** Owner-confirmed on 2026-12-14 within private development scope. Governance record only; it authorizes no implementation.
- **Decision:** The bounded private administration shell scope UI-02-P01 remains accepted. Acceptance evidence: commit `c8d8f7bb9dcab9984b35f2d6ff38458d2c89880e`, tree `ba25da9b27ab0539896deaa29b2e630487f476a2`, as recorded in [TASK_REGISTER](roadmap/TASK_REGISTER.md).
- **Not decided:** Full UI-02 acceptance remains subject to V-CORE, which is mandatory and unsatisfied for authorization-aware navigation. Waiving V-CORE would require a separate, explicit owner decision.
- **Consequences:** UI-03 is not started and keeps its existing prerequisites and authorization. The plugin frontend loading proof of concept and DEC-014 are unchanged. No deployment is authorized.

## DEC-037 — DES-01, DES-02 and DES-03 remain blocked pending formal review

- **Status:** Owner decision on 2026-12-14. Governance record only; it authorizes no implementation.
- **Decision:** DES-01 (Core physical database design), DES-02 (identity and authentication policy) and DES-03 (protected capability and delegation catalogue) remain BLOCKED in the task register. They are not formally accepted.
- **Scope of the DB-01 exception:** The task-local exception recorded for DB-01 does not accept these decisions for CORE-01 to CORE-05.
- **Consequences:** CORE-01 to CORE-05, V-CORE, UI-03 and the dependent plugin and proof-of-concept tasks remain blocked. Formal review of DES-01/02/03 is a prerequisite before any of them can start.

## DEC-038 — Documented predecessor exception for PRE-03 only

- **Status:** Owner decision on 2026-12-14, with the risk stated below. Governance record only; it authorizes no implementation, server change or deployment.
- **Decision:** The owner waives the unaccepted PRE-02 predecessor for PRE-03 (framework compatibility and staging plan) only. PRE-03 may be reviewed on this basis.
- **What is not changed:** PRE-02 remains BLOCKED and is not accepted. KI-010 (parent Apache document-root exposure, High) remains open. The stale copy under `htdocs\psd` is unchanged.
- **Accepted risk:** PRE-03's staging plan depends on the root-protection outcome that PRE-02 would have verified. Until PRE-02 is accepted, staging and any sensitive file placement must not depend on this exception.
- **Consequences:** Accepting PRE-03 does not accept DES-02, DES-03, CORE-01 or any other dependent task. Each still needs its own explicit owner decision.

## DEC-039 — Laravel 13.46.0 as the framework baseline

- **Status:** Owner decision on 2026-12-14. Governance record only; it authorizes no implementation, server change or deployment.
- **Decision:** Laravel framework 13.46.0 is the approved baseline for PSD. It supersedes the 13.45.0 record in PSD-013. Other baseline versions are listed in [PRE-03 staging plan](roadmap/PRE_03_STAGING_PLAN.md) section 1.
- **Basis:** The 13.46.0 version is the one currently locked in `composer.lock`, after the security upgrade recorded in git history (laravel/framework and guzzlehttp/guzzle). `composer audit` reported no advisories at that time.
- **Not decided:** PRE-03 acceptance, the staging plan's approval, and the Vite lock version remain open.

## DEC-040 — PRE-03 staging plan accepted

- **Status:** Owner acceptance on 2026-12-14. Governance record only; it authorizes no staging build, database creation, server change or deployment.
- **Decision:** The owner accepts the [PRE-03 staging plan](roadmap/PRE_03_STAGING_PLAN.md) with the Laravel 13.46.0 baseline (DEC-039). The backup destination is fixed as `C:\newserver\backups\psd-<timestamp>`, outside `htdocs` and the working tree. The Vite lock version 8.4.1 was verified against `package-lock.json`.
- **Not decided:** The staging database name and account remain open and require a separate owner authorization before creation. Each staging build step also needs its own authorization.
- **Consequences:** PRE-03 is accepted. DES-02 lists PRE-03 as its hard dependency, so it can now be reviewed for formal approval. DES-02 approval, DES-03, CORE-01 and all other dependent tasks still need their own explicit owner decisions. PRE-02 remains BLOCKED (see DEC-038), and KI-010 remains open.

## DEC-041 — Identity and authentication policy decisions (DES-02 input)

- **Status:** Owner decisions on 2026-12-14, recorded as input to DES-02. This is not DES-02's formal acceptance and authorizes no implementation.
- **Decided:**
  - Email and username are canonicalized by trim and lower-case, as currently implemented. Username uses only `A-Za-z0-9._-`, so `@` is not allowed.
  - Session lifetime is 120 minutes of inactivity, and sessions end when the browser closes is not enabled.
  - Remember-me stays disabled.
  - Multi-factor authentication is not required now and will be added later.
  - Concurrent sessions per account are not limited.
  - A password change revokes all other sessions. The current session is kept, as the code does for a self-initiated change. Administrator reset and password-reset flows revoke all sessions.
  - Login lockout stays at 5 failures per account and 30 per address, with a 900-second window.
  - Public registration is closed. Administrators create accounts.
- **Verified in code:** Login errors are generic ("The username, email or password is incorrect."). Lockout counts do not depend on whether the account exists. Username validation rejects `@`.
- **Decided (follow-up, 2026-12-14):**
  - An email change revokes all sessions for the account, as a password change does.
  - Email verification is deferred. Administrators create and verify accounts for now.
  - MFA, when introduced, uses a TOTP authenticator app with single-use backup codes.
- **Not decided:** Formal acceptance of DES-02 by the owner, and the exact MFA enrolment and recovery flow, which belongs to a later implementation phase.

## DEC-042 — DES-02 identity and authentication policy accepted

- **Status:** Accepted by the Project Owner on 2026-12-14. Governance record; it authorizes no implementation.
- **Decision:** DES-02 is accepted on the basis of DEC-041 and the follow-up decisions, together with the addition below.
- **Addition:** Identifiers (email and username) of deactivated accounts stay reserved. Only an administrator can release them. A released identifier is not reassigned automatically.
- **Gate:** Gate G-09 (identity policy) is approved. CORE-01 depends on G-09, but starting CORE-01 still needs a separate explicit owner authorization naming its scope and paths.
- **Not decided:** Retention periods for deactivated accounts and the purge procedure (OD-009, OD-010, OD-019) remain open.

## DEC-043 — DES-03 protected authority decisions (input)

- **Status:** Owner decisions on 2026-12-14, recorded as input to DES-03. This is not DES-03's formal acceptance and authorizes no implementation.
- **Decided:**
  - At least one active Super Admin must remain at all times.
  - No delegation for now. Only a Super Admin grants roles.
  - Role and permission management capabilities are protected. The exact list (for example roles.manage, users.manage and settings.manage) is confirmed in the catalogue during formal review.
  - A revocation takes effect on the next request. Operations already running complete.
  - Concurrent changes to the last Super Admin are serialized by a database lock, so only one change succeeds.
- **Code gap (verified 2026-12-14):** The last-Super-Admin check in UserController counts active administrators and then changes state, with no lock. Two concurrent requests can both pass the check. The protected flag is set only on the super_admin role; all seeded permissions have protected_flag = 0. Both gaps must be fixed in a later implementation task that needs separate owner authorization.
- **Not decided:** DES-03 formal acceptance by the owner, and the exact final capability catalogue. Formal acceptance is recorded in DEC-044.

## DEC-044 — DES-03 protected authority policy accepted

- **Status:** Accepted by the Project Owner on 2026-12-14. Governance record; it authorizes no implementation.
- **Decision:** DES-03 is accepted on the basis of the decisions in DEC-043.
- **Open item (resolved 2026-12-15):** The owner confirmed the protected capability catalogue as core.audit.read and core.settings.protected.write only. Gate G-10 is decided; its acceptance is a separate owner review.
- **Consequences:** No implementation is authorized. The lock and continuity fix is already committed (d723282) as a Core-boundary fix. Setting protected flags on permissions still needs a separate owner authorization.

## DEC-045 — PSD-010 status corrected after PRE-03 acceptance

- **Status:** Recorded on 2026-12-14 as a governance status correction. It authorizes no execution.
- **Decision:** PSD-010 is no longer blocked by its only hard dependency, PRE-03, which was accepted under DEC-040. PSD-010 is still unauthorized and unaccepted. A separate owner authorization naming scope and paths is required before execution, and owner acceptance is required afterward.
- **Context:** The earlier BLOCKED status was set while PRE-03 was unsatisfied. The Laravel 13.46.0 baseline already exists in the accepted private foundation work (see DEC-039). That work does not by itself accept PSD-010.

## DEC-046 — PSD-010 Laravel Fresh Installation accepted

- **Status:** Accepted by the Project Owner on 2026-12-14. Governance record; it authorizes no further execution.
- **Decision:** PSD-010 is accepted within the Laravel foundation scope verified by `docs/roadmap/PSD_010_VERIFICATION_EVIDENCE.md` (runtime PHP 8.4.27, Laravel 13.46.0, full test suite 166/166 on `psd_test_db`).
- **Not covered:** Any further execution, staging or production behaviour, and Apache or document-root isolation (KI-010). These remain under their own tasks and decisions.

## DEC-047 — PRE-01 accepted as PARTIAL

- **Status:** Accepted by the Project Owner on 2026-12-14 with the risk stated below. Governance record; it authorizes no implementation, server change, deployment or web-runtime verification.
- **Decision:** PRE-01 is accepted in its PARTIAL state. Safe web-runtime verification (Gate A) remains deferred under the formal Outcome D. The PRE-01 evidence on the tooling baseline stands as recorded.
- **Accepted risk:** The web-runtime verification that PRE-01 could not complete remains unproved. PRE-02 and any later task that depends on web-runtime behaviour must not assume it.
- **What is not changed:** KI-010 (parent Apache document-root exposure, High) stays open. PRE-02 remains BLOCKED and is not accepted. Its own owner authorization and verification are still required.
- **Consequences:** PRE-02's hard predecessor condition is treated as satisfied only in this partial form. DES-01, PSD-012 and PRE-02 still need their own decisions and evidence.

## DEC-048 — PRE-02 interim Apache deny for the stale public copy applied

- **Status:** Owner instruction on 2026-12-14. The change was applied and verified. The owner has not accepted PRE-02 or KI-010.
- **Decision:** Option B from `docs/roadmap/pre-02-p01/PRE_02_DENY_POLICY_DESIGN.md` was applied as an interim control. A Directory deny for `C:/newserver/xampp2/htdocs/psd` was added through a separate include, and Apache was restarted by the owner from XAMPP Control Panel as Administrator.
- **Scope limits:** Other htdocs applications are excluded, as the owner decided. Removal of the stale copy (Option A) is not decided.
- **Evidence:** `docs/roadmap/pre-02-p01/PRE_02_OPTION_B_EVIDENCE.md`. The `/psd/` paths return 403; neighbouring paths return unchanged responses.
- **Not verified:** the SSL default vhost on port 443, and any other host or alias.
- **Consequences:** KI-010 stays open. PRE-02 stays BLOCKED pending owner acceptance of this evidence.

## DEC-049 — PRE-02 accepted as an interim control

- **Status:** Accepted by the Project Owner on 2026-12-14 after review of `docs/roadmap/pre-02-p01/PRE_02_OPTION_B_EVIDENCE.md`. Governance record; it authorizes no further configuration change.
- **Decision:** PRE-02 is accepted in the form applied under DEC-048: an Apache Directory deny for the stale public copy `htdocs\psd`.
- **Accepted limits:** Verified paths are localhost and 127.0.0.1 over HTTP and HTTPS. Other hosts, aliases and the full set of private fixture classes were not separately tested. KI-010 stays open because the stale copy still exists on disk.
- **Not decided:** Removal of the stale copy (Option A), and disabling the local 443 listener. Each needs its own owner decision.
- **Consequences:** The PRE-02 predecessor for PSD-012 is satisfied in this interim form. PSD-012 and DES-01 still need their own decisions and evidence.

## DEC-050 — PSD-012 accepted within the verified scope

- **Status:** Accepted by the Project Owner on 2026-12-14, within the scope in `docs/roadmap/PSD_012_EXECUTION_EVIDENCE.md`. Governance record; it authorizes no further configuration change.
- **Decision:** PSD-012 is accepted for the development hostname `psd.test`, the loopback vhost with the 127.0.0.1 fallback, the hosts entry, the HTTP and HTTPS status checks, and the read-only grant check of `psd_app` and `psd_test_runner`.
- **Accepted limits:** `psd_migrator` grants were not verified. Web and CLI identity were not compared. LAN access over 443 was not tested. Only the hostname `psd.test` was verified.
- **Consequences:** The PSD-012 predecessor for DES-01 and other dependants is satisfied in this scoped form. DES-01 still needs its own decision and evidence. `psd_migrator` must be verified before any migration that uses it.

## DEC-051 — Stale public copy moved out of the served tree (Option A)

- **Status:** Owner instruction on 2026-12-14. The move was performed and verified. KI-010 is not closed.
- **Decision:** `C:\newserver\xampp2\htdocs\psd` was moved, not deleted, to `C:\newserver\backups\htdocs-psd-stale-20261214-045206\psd`. The manifest before and after is identical, and the archive hash was verified.
- **Verification:** `/psd/` paths on 127.0.0.1, localhost and HTTPS return 404. `psd.test` and the neighbouring apps are unchanged.
- **Not changed:** The Apache deny block (DEC-049) remains. It now refers to a missing folder. Removing it needs its own approval and a restart.
- **Consequences:** KI-010 stays open until the owner accepts its closure. The backup folder needs access restricted to the owner. Deleting the backup is a separate decision.

## DEC-052 — KI-010 closed by owner acceptance

- **Status:** Accepted by the Project Owner on 2026-12-14. Governance record; it authorizes no further configuration change.
- **Decision:** KI-010 (parent Apache document-root exposure, High) is closed. Closure rests on the interim Apache deny (DEC-049) and the move of the stale copy out of the served tree (DEC-051). Evidence: `docs/roadmap/pre-02-p01/PRE_02_OPTION_B_EVIDENCE.md` and `docs/roadmap/pre-02-p01/PRE_02_OPTION_A_EVIDENCE.md`.
- **Not decided:** Removal of the now-unused deny block in `psd-deny.conf` (needs a restart and its own approval). Access restriction for the backup folder. Final deletion of the backup (irreversible, separate decision). The local 443 listener.
- **Consequences:** Sensitive Laravel files may be placed under the project tree as long as they stay outside `public/`. Any future placement under the Apache document root still needs its own review.

## DEC-053 — Interim Apache deny removed

- **Status:** Owner instruction on 2026-12-14. Applied and verified after an Apache restart by the owner.
- **Decision:** The Include of `conf\extra\psd-deny.conf` was removed from `httpd.conf`. The file was moved to the backup folder. The reason was that the folder it protected (`htdocs\psd`) had been moved out of the served tree under DEC-051.
- **Verification:** `psd.test` returns 200. The `/psd/` paths on 127.0.0.1, localhost and HTTPS return 404. Neighbouring apps return 200. Evidence: `docs/roadmap/pre-02-p01/PRE_02_DENY_REMOVAL_EVIDENCE.md`.
- **Consequences:** DEC-049 is superseded for the configuration. If `htdocs\psd` is ever recreated, it is public until a deny is reinstated from the backup. PRE-02 remains accepted under DEC-049 as recorded, and its scope is now served by DEC-051.

## DEC-054 — DES-01 physical design recommendations approved

- **Status:** Owner decision on 2026-12-14, recorded in `docs/roadmap/CORE_DES_01_DECISION_REGISTER.md`. It is a design approval only. It authorizes no migration or database change.
- **Decision:** The owner approved the recommended option for PHY-01, PHY-02, PHY-03, PHY-04, PHY-06 and MIG-01. The owner approved the deferral recommended for PHY-05 (session, revocation and MFA persistence deferred to a separate identity task).
- **Not decided:** DES-01 task acceptance. The register still shows independent R1 review as pending. The DES-02 (ID-01–04), DES-03 (CAP-01–03) and SEC-01 rows in the same register also remain marked Pending, even though those tasks are accepted elsewhere. That mismatch needs its own reconciliation.
- **Consequences:** MIG-01 still needs a separate owner authorization naming the schema, the migrator account and the rollback step before any run. DB-01 status is unchanged by this decision.

## DEC-055 — DES-02, DES-03 and SEC-01 register reconciliation (findings, no approval)

- **Status:** Reconciliation record on 2026-12-14. It approves nothing. It records the state of each R1 row against the accepted policy records.
- **Findings:**
  - **ID-01 (username/email terms):** Conflicts with DEC-041/042. The register proposes a 90-day two-party controlled release and a 24-hour invitation. DEC-042 says only an administrator releases identifiers, and DEC-041 says administrators create accounts. Owner decision required.
  - **ID-02 (password hashing and length):** Not decided in DEC-041/042. Open.
  - **ID-03 (sessions):** Conflicts with DEC-041/042. The register proposes 30 minutes or 8 hours with 3 concurrent sessions. The decided policy is 120 minutes with unlimited concurrent sessions. Owner decision required.
  - **ID-04 (recovery and assurance):** Conflicts with DEC-041. The register requires WebAuthn for protected operators. DEC-041 says MFA is not required now. Owner decision required.
  - **CAP-01 (capability catalogue):** Open. The exact list is pending (DEC-043/044).
  - **CAP-02 (delegation):** Partly consistent with DEC-043 (no delegation now). The self-grant refusal still needs confirmation.
  - **CAP-03 (reassignment):** Partly decided. Revocation timing and last-admin continuity are decided (DEC-043). The two-approver rule for protected grant changes is not decided.
  - **SEC-REF, SEC-RISK, SEC-REQ:** SEC-01 was accepted at task level on 2026-12-08. The individual rows were not reconciled and remain open at row level.
- **Consequences:** DES-02 and DES-03 are accepted as policy tasks, but their register rows cannot be marked accepted until the conflicts above are decided. DES-01 task acceptance is unchanged.

## DEC-056 — DES-02 register rows aligned to accepted identity policy

- **Status:** Owner direction on 2026-12-14. Register alignment only; it changes no policy and no code.
- **Decision:** The accepted identity policy (DEC-041 and DEC-042) is kept. The DES-02 register rows are aligned to it, as follows:
  - **ID-01:** administrator-created accounts with no invitation flow; reserved identifiers of deactivated accounts are released only by an administrator. The 90-day two-party release is not adopted. Username length 3–32 is not decided in DEC-041 and remains open.
  - **ID-03:** 120-minute inactivity timeout, browser-close ending not enabled, remember-me disabled, unlimited concurrent sessions, and revocation of other sessions on password or email change.
  - **ID-04:** MFA is not required now and will be added later. WebAuthn and assisted recovery are not adopted for this release.
- **Still open:** ID-02 (password hashing and length parameters) is not decided and remains open. CAP-01, CAP-02 and CAP-03 keep their DEC-055 status. DES-01 task acceptance is unchanged.

## DEC-057 — DB-01 remains accepted with a condition on DES-01

- **Status:** Owner decision on 2026-12-14. Governance record; it authorizes no migration, database change or downstream work.
- **Decision:** DB-01 stays accepted within private development scope, as recorded on 2026-12-09 under EX-DB-01-PRIVATE-01-R1. The acceptance is qualified as follows.
- **Condition:** DB-01 lists DES-01 as a hard dependency. DES-01 has its physical design recommendations approved (DEC-054), but its task-level formal acceptance is pending independent R1 review. Until DES-01 is formally accepted, no work that depends on DB-01 beyond its accepted scope may proceed. This includes CORE-01 and any further migration.
- **Consequences:** `docs/roadmap/CORE_DES_01_DB_01_HANDOFF.md` still says "DB-01 remains blocked" and lists PSD-012 and PRE-03 as unsatisfied. Those statements are superseded by the accepted status of DB-01, PSD-012 and PRE-03, and need an update.

PRE-01 ACCEPTED AS PARTIAL (DEC-047). PRE-02 ACCEPTED as interim control (DEC-049; interim deny removed under DEC-053). PSD-012 ACCEPTED within the verified scope (DEC-050). Stale copy moved to backup (DEC-051). KI-010 CLOSED (DEC-052). DES-01 physical design recommendations approved (DEC-054); DES-01 task acceptance pending. Register reconciliation findings recorded (DEC-055). DES-02 rows aligned to the accepted identity policy (DEC-056). DB-01 accepted with a condition on DES-01 (DEC-057). ID-02 password policy ACCEPTED (DEC-058); implementation gap open.

## DEC-058 — ID-02 password hashing and length policy accepted

- **Status:** Accepted by the Project Owner on 2026-12-14 as the register proposal. Policy record; it authorizes no code change.
- **Decision:** Passwords are normalized to NFC and must be 15 to 128 code points. Hashing uses Argon2id with 64 MiB memory, 3 iterations and parallelism 1. A local blocklist and layered account and source limits apply.
- **Implementation status:**
  - Hashing: `config/hashing.php` sets Argon2id (64 MiB, time 3, 1 thread). Passwords stored as bcrypt are upgraded to Argon2id on a successful sign-in (`PsdUserProvider::rehashPasswordIfRequired`). Commit `495543f`. Hosting CLI check (PHP 8.4.28): Argon2id supported, median about 277 ms per hash; see `docs/roadmap/ID_02_HASHING_HOSTING_EVIDENCE.md`. Web request limits remain unverified until deployment under an approved task.
  - Minimum length: 15 for every account, as the owner directed after the policy was accepted. The role-based 8/12/15 rule was removed from `app/Auth/PasswordPolicy.php`. Passwords set before this change may be shorter and keep working until changed.
- **Not decided:** Benchmark results under load. The Argon2id parameters are accepted as proposed.

## DEC-059 — CAP-01 capability catalogue identifiers accepted

- **Status:** Accepted by the Project Owner on 2026-12-14 as the proposal in `docs/architecture/CORE_PROTECTED_CAPABILITIES_AND_DELEGATION_PROPOSAL.md` (section CAP-01, "Exact catalogue"). This record is the decision only; it authorizes no code or database change.
- **Decision:** The `core.*` identifiers and the P (protected) and D (delegable) classification in that proposal form the authoritative catalogue.
- **Current state (verified read-only on 2026-12-14):**
  - The code still uses the eight earlier keys seeded by `database/seeders/RbacSeeder.php`: `users.view`, `users.manage`, `roles.manage`, `audit.view`, `settings.view`, `settings.manage`, `plugins.view`, `plugins.manage`.
  - About 32 references in app, route and resource files, plus several tests, use those keys.
- **Not decided:** The mapping from the eight earlier keys to the `core.*` identifiers is drafted in `docs/roadmap/CAP_01_IMPLEMENTATION_PLAN.md` (see DEC-060). Owner authorization is still required before any rename, seed change or migration.
- **Still open:** CAP-02 (R1 control modes) and CAP-03 (protected approval transaction) remain pending owner approval.

## DEC-060 — CAP-01 implementation choices accepted

- **Status:** Accepted by the Project Owner on 2026-12-14, adopting the recommendations in `docs/roadmap/CAP_01_IMPLEMENTATION_PLAN.md`. This record authorizes no migration, seed or code change.
- **Decisions:**
  1. `plugins.view` and `plugins.manage` keep their current names until a trusted plugin registry is approved.
  2. `core.audit.read` (protected) is attached only to the protected Super Admin role. No general role can receive it.
  3. Splitting `users.manage` and `roles.manage` into the new keys must not reduce the effective access of any existing role.
- **Next:** Implementation phases in the plan each need separate owner authorization before they start.

## DEC-061 — CAP-01 implementation recorded (Phases 1 to 5)

- **Status:** Implemented in code and on the development database. Recorded on 2026-12-14 from the owner's authorizations for Phase 1, Phases 2 and 3, and the development-database migration after backup. Phase 4 (CSV import refusal of earlier keys with replacements) is committed in `d6a8022` and pushed. Phase 5 (rollback verification) passed on `psd_test_db` on 2026-12-14; no rollback was run on the development database.
- **Evidence:**
  - Migration `2026_12_14_000003_rename_capability_keys_to_core_catalogue`, committed in `4df6290`. Verified on `psd_test_db` for refusal, upward migration with data, and rollback.
  - Seeder, routes, middleware, controllers, CSV import, Vue comments and tests moved to the `core.*` identifiers, committed in `9539669`.
  - Phase 4 evidence: commit `d6a8022`; CSV import tests pass (8 of 8).
  - Full suite on `psd_test_db`: 177 of 177 pass after Phase 4.
  - Development database `psd_db`: backed up first (`C:\newserver\backups\psd_db-20261214-pre-cap01.sql`), then migrated. Verified read-only: 11 `core.*` keys, no earlier keys, Super Admin holds 13 keys, `core.audit.read` protected and held only by Super Admin.
- **Protected rule (DEC-060):** Role saves and CSV import refuse protected permissions for general roles.
- **Open:**
  - Phase 4 resolved: a CSV row that uses an earlier key is refused and names the replacement key. Nothing is converted silently.
  - Phase 5 result: rollback verification on `psd_test_db` passed (refusal with `audit.view` held by a general role; upward migration; rollback restores earlier keys and delegations). A corrected scratch script was used; the rollback has not been run on the development database.
  - CAP-02 (R1 control modes) and CAP-03 (protected approval transaction) remain pending owner approval.

PRE-01 ACCEPTED AS PARTIAL (DEC-047). PRE-02 ACCEPTED as interim control (DEC-049; interim deny removed under DEC-053). PSD-012 ACCEPTED within the verified scope (DEC-050). Stale copy moved to backup (DEC-051). KI-010 CLOSED (DEC-052). DES-01 physical design recommendations approved (DEC-054); DES-01 task acceptance pending. Register reconciliation findings recorded (DEC-055). DES-02 rows aligned to the accepted identity policy (DEC-056). DB-01 accepted with a condition on DES-01 (DEC-057). ID-02 password policy ACCEPTED (DEC-058); implementation gap open. PRE-03 ACCEPTED (DEC-040). DES-02 ACCEPTED (DEC-042). DES-03 ACCEPTED (DEC-044); exact capability catalogue still open. PSD-010 ACCEPTED (DEC-046). DEC-014 mandatory and pending. DB-A01–03 proposed.


## DEC-062 — DES-01 review: out-of-scope schema recorded as deviations

- **Status:** Recorded on 2026-12-14. DES-01 task acceptance is not decided.
- **Review scope (read-only):** migrations under `database/migrations`; `php artisan migrate:status` on the development database; `docs/database/CORE_PHYSICAL_SCHEMA_PROPOSAL.md` (PHY-01 to PHY-06); DEC-057; `docs/roadmap/CORE_DES_01_DB_01_HANDOFF.md`. No database or code was changed.
- **Consistent with the approved direction:** native `migrations` ledger (PHY-02); InnoDB and utf8mb4_bin with ASCII keys (PHY-03, in part); `authorization_guard` singleton with `CHECK (id = 1)` and `revision >= 1` (PHY-04, in part).
- **Deviations found:**
  - `sessions` (2026_12_11_000002): the handoff defers sessions and PHY-05 defers session persistence.
  - `password_reset_tokens` (2026_12_13_000001): the handoff defers it.
  - `plugin_versions` and its follow-up change (2026_12_12_000001 and 000002): PHY-01 excludes it until PL-01.
  - Columns added after the approval: `plugins.administrative_intent`, `plugins.display_name`, `account_passwords.must_change`, `roles.deleted_at`, `users.avatar_path`. PHY-01 states no business column additions.
- **Condition conflict:** DEC-057 says no migration beyond accepted scope may proceed until DES-01 is formally accepted. The migrations above ran between 11 and 14 December, after DEC-057.
- **Not verified in this review:** the PHY-01 counts (15 tables, 71 columns); the `authorization_guard` row-1 insert; lock contention (PHY-04); CHECK and ordered-index enforcement (PHY-03); portability.
- **Owner decision:** record the deviations as documented; no rollback. DES-01 task acceptance remains open.
- **Per-deviation decisions:** DES-01 stays open; each deviation is decided separately.
  - `sessions`: approved as required for session management (login, revocation on password change, reset and account disable). This supersedes the PHY-05 deferral for this table only.
  - `password_reset_tokens`: approved as required for the password reset flow (PasswordResetController). This supersedes the handoff deferral for this table only.
  - `plugin_versions`: approved as required by the implemented plugin install and activation code (PluginInstaller, PluginActivator, PluginController). The PL-01 gate stays open; this approval does not accept PL-01. This supersedes the PHY-01 exclusion for this table only.
  - Added columns approved as required by implemented code: `plugins.administrative_intent` and `plugins.display_name` (plugin install, activation and display; PL-01 stays open and is not accepted by this approval); `account_passwords.must_change` (password change enforcement); `roles.deleted_at` (role trash and restore); `users.avatar_path` (profile pictures). Each supersedes the PHY-01 "no business column additions" statement for that column only.
- **Independent read-only review input (2026-12-14, fresh reviewer; not an acceptance):**
  - Verdicts: PHY-01 FAIL (migrations derive 18 tables and 92 columns: the 15 approved tables hold 76 columns after 5 additions, plus sessions, plugin_versions and password_reset_tokens with 16 columns; the baseline is not restated in DEC-062). PHY-02 PASS (native ledger; the proposal cites Laravel 13.45.0 but composer.lock pins 13.46.0). PHY-03 PARTIAL (must_change has no CHECK; sessions has no explicit charset; password_reset_tokens timestamps lack precision 6; roles.deleted_at is a softDeletes column). PHY-04 PARTIAL (no row-1 insert exists in any migration, seeder or code; no code locks authorization_guard). PHY-05 FAIL (sessions and password_reset_tokens exist; DEC-062 supersedes the deferral for those tables only). PHY-06 PARTIAL (no branch, licensing or CRUD tables; plugin_versions belongs to PL-01, which is not accepted).
  - Not covered by DEC-062: the CAP-01 data migration 2026_12_14_000003 (permission rows and role links; see DEC-061); password_reset_tokens uses ON DELETE CASCADE where the proposal requires RESTRICT; defaults not in the proposal (administrative_intent DEFAULT 'disabled'; must_change DEFAULT false); sessions.user_id has no foreign key, so user-level revocation is not enforced by the database; sessions has two indexes beyond the proposal rule.
  - Cannot be verified from files alone: runtime CHECK enforcement on MariaDB; actual collations and column types; whether psd_db contains a guard row 1; lock behaviour and deadlock retry; portability; FK orphan rejection; live SESSION_DRIVER and DB_COLLATION values; whether the owner-pinned migration prefix exists.
  - Reviewer recommendation (owner decides): do not accept DES-01 on the current evidence. Restate the PHY-01 baseline as 18 tables and 92 columns, or change the schema; treat the guard row-1 insert and the guard lock as gating items before DB-01; record the items above in a follow-up. This review was done by an agent, not a human reviewer; the assistant's earlier review is also not independent.
- **Correction (2026-12-14, after the second independent review):** the `authorization_guard` row-1 insert now exists (`2026_12_14_000004`, commit `7610f89`, applied to `psd_db` and verified read-only: id 1, revision 1). The guard lock is used by role grant and revoke, role create and update, bulk role actions and purge, CSV role import, user status and bulk status changes, admin password reset, self password change and password reset. Plugin lifecycle writes are not locked; they belong to PL-01. The "row-1 insert" item in the bullet above is superseded by this correction.
- **password_reset_tokens foreign key (owner decision, 2026-12-14):** changed from ON DELETE CASCADE to ON DELETE RESTRICT, as the approved schema requires for every foreign key. Applied by migration `2026_12_14_000005` (implemented and verified on psd_test_db). Not yet applied to psd_db; that needs separate owner approval.
- **sessions foreign key (owner decision, 2026-12-14):** a RESTRICT foreign key from sessions.user_id to users.id is added, as the approved schema requires for every foreign key. Migration `2026_12_14_000006` (implemented and verified on psd_test_db; 0 orphan session rows on psd_db; 5 guest rows with NULL user_id remain allowed). Not yet applied to psd_db; that needs owner-run DDL, because psd_app has no ALTER privilege.
- **Defaults and collation (owner decision, 2026-12-14):** the DEFAULT values on account_passwords.must_change and plugins.administrative_intent are removed, and sessions uses utf8mb4_bin, as the approved schema requires (no column defaults; utf8mb4_bin for text). Migration `2026_12_14_000007`. Implemented and verified on psd_test_db (194 of 194 pass). Inserts set must_change explicitly. Not yet applied to psd_db; that needs owner-run DDL, because psd_app has no ALTER privilege.
- **Migration filename prefix (owner decision, 2026-12-14):** the current naming (`2026_12_09` to `2026_12_14` date-based prefixes) stays. No approved document pins a different prefix; the reviewer's citation to an owner-pinned prefix did not match the proposal text.
- **Correction (2026-12-14):** the three schema migrations recorded above as "not yet applied to psd_db" are now applied and verified read-only: `2026_12_14_000005` (password_reset_tokens foreign key RESTRICT), `2026_12_14_000006` (sessions foreign key RESTRICT), and `2026_12_14_000007` (no defaults on must_change and administrative_intent; sessions utf8mb4_bin). Each is recorded in migrations with its batch number. The remaining open items are listed in the review input above and in DES-01 acceptance.
- **Owner decision (2026-12-14):** the unlocked plugin lifecycle writes (`PluginController.php:134`, `PluginInstaller.php:166-178`, `PluginUninstaller.php:81-84`, `PluginPurger.php:56`) are deferred to PL-01 and are not locked under the authorization guard now. Plugin lifecycle is not yet approved for implementation.
- **Correction (2026-12-15):** the owner revised PHY-03 fix 3. roles.deleted_at stays DATETIME(6) (migration 2026_12_14_000009), so the earlier deferred or open wording in this entry is superseded for that column. The owner also set the baseline to 18 tables and 92 columns on 2026-12-15, superseding the 15-table and 71-column statements above. DES-01 acceptance remains open.
- **Owner decision (2026-12-14):** migration `2026_12_14_000003` (CAP-01 data migration: seeds permissions and links the protected `core.audit.read` and `core.settings.protected.write` to Super Admin) is recorded as an accepted owner decision.
- **Owner decision (2026-12-14):** the PHY-03 precision and CHECK gaps (must_change CHECK, DATETIME(6) on password_reset_tokens, roles.deleted_at TIMESTAMP, sessions.last_activity INT, sessions.id collation, token_hash CHAR(64)) are deferred to a separate migration and are not corrected now.
- **Owner decision (2026-12-14):** DES-01 task acceptance remains open.
- **Implementation (2026-12-14, applied to psd_db as batch 15, verified read-only):** migration `2026_12_14_000008_tighten_phy03_checks_and_precision` adds the named CHECK `ck_account_passwords_must_change`, DATETIME(6) on password_reset_tokens expires_at and created_at, and ascii_bin on sessions.id. Verified on psd_test_db (197 tests passed). Still open under PHY-03: token_hash storage type, roles.deleted_at type, and sessions.last_activity width, each pending owner decision.
- **Owner decision (2026-12-14):** password_reset_tokens.token_hash stays CHAR(64) hexadecimal (SHA-256 hex, as the current code writes it); BINARY(32) is not adopted.
- **Implementation (2026-12-14, applied to psd_db as batch 15, verified read-only):** migration `2026_12_14_000009_widen_roles_deleted_at_and_session_activity` changes roles.deleted_at to DATETIME(6) and sessions.last_activity to BIGINT. Verified on psd_test_db (199 tests passed). Both migrations are applied to psd_db as batch 15 (verified read-only). PHY-03 has no open items recorded in this register.
- **Owner decision (2026-12-14):** account_passwords.must_change uses TINYINT UNSIGNED with the named 0/1 CHECK, per the physical schema convention. Implemented by migration `2026_12_14_000010_align_must_change_to_unsigned_tinyint`; verified on psd_test_db (200 tests passed); applied to psd_db as batch 16 and verified read-only (2026-12-14).
- **Owner decision (2026-12-14):** plugin_versions stays a core-owned table, recorded as a documented exception to PHY-06 (plugin-owned migrations stay package-owned). The exception is revisited when PL-01 is approved.
- **Owner decision (2026-12-14):** DES-01 task acceptance stays open. Two behavioural checks were added and pass on psd_test_db (202 tests in the full suite): the database rejects a must_change value other than 0 or 1, and a second connection cannot lock the authorization guard row while a transaction holds it. Still not tested: deadlock and lock-timeout retry, and the proposal portability test.
- **Implementation (2026-12-14):** guard-locked writes run through `AuthorizationGuard::transaction()`, which retries the whole transaction up to two times on a deadlock or lock wait timeout (TX-02/03). Laravel retries only a top-level transaction, so the guard calls must not be nested. RoleCsvImport resets its counters on each attempt. Verified: full suite 203 tests passed on psd_test_db. Not verified by a test: the retry path itself, because RefreshDatabase nests the test transaction and Laravel rethrows there; the retry path is therefore verified by reading the framework code only.
- **PHY-01 baseline (owner decision, 2026-12-14):** restated as 18 tables and 92 columns, matching the migrations after the deviations above. The original 15 tables and 71 columns stay in the history of DEC-054. DES-01 acceptance is still open.
- **DES-01 task acceptance (owner decision, 2026-12-14):** kept open until an independent R1 review is completed. The owner's decision on every deviation is recorded above.
- **Consequences:** DEC-057 stays in force. DES-01 acceptance waits for the independent R1 review. This review was carried out by the assistant and is not an independent R1 review.

## DEC-063 — PL-D01 plugin error codes, audit rows and archive-limit citation

- **Owner decision (2026-12-15):** PL-D01 adds the proposed error codes PUBLISHER_REVOKED, PACKAGE_PATH_UNSAFE and RESOURCE_LIMIT_EXCEEDED to the PC-01 error model. The source does not name these outcomes; reviewer confirmation remains open.
- **Owner decision (2026-12-15):** a repeated rejection of the same package writes one redacted audit row per attempt. The validation result stays the same. Audit rows are not deduplicated.
- **Owner decision (2026-12-15):** docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md line 3 cites OD-024 for archive limits and OD-018 for publisher policy. OD-018 is publisher trust policy (OPEN_REQUIREMENTS_DECISIONS.md); OD-024 covers plugin and archive targets.
- **Consequences:** the PL-D01 draft is not accepted. Reviewer confirmation of the new codes and owner acceptance of PL-D01 remain open.

## DEC-064 — PL-D01 plugin manifest and contract specification accepted

- **Owner decision (2026-12-15):** PL-D01 is accepted as the specification in docs/architecture/plugins/PLUGIN_MANIFEST_AND_CONTRACT_SPEC.md. The acceptance was given by the owner's words.
- **Working values (not chosen by the owner):** the 27 PC-02 to PC-28 missing-dependency rows use the proposed shared code REQUIRED_DEPENDENCY_MISSING. The owner has not chosen per-contract codes, so the shared code stands until the owner decides otherwise.
- **Conditions that remain open:** reviewer confirmation of PC01-T09 (MANIFEST_INVALID), PUBLISHER_REVOKED, PACKAGE_PATH_UNSAFE, RESOURCE_LIMIT_EXCEEDED and REQUIRED_DEPENDENCY_MISSING; the PC-01 matrix requirement for a rejected or missing-dependency outcome (PC01-T14 hands off to PC-03); test identifiers for PC-02 to PC-28, to be written with the first implementation.
- **Not approved by this decision:** any plugin code, migration, registry table, lifecycle implementation, executable mechanism, or PL-01. PL-01 and later tasks keep their own gates.

## DEC-065 — PL-D03 disposition and PL-01 and PL-03 sequencing

- **Owner decision (2026-12-15):** DB-A01, DB-A02 and DB-A03 are deferred. Evidence: docs/roadmap/PL_D03_REVIEW.md. No table or column is added by this decision.
- **Owner decision (2026-12-15):** PL-01 waits for PL-D03 before it starts.
- **Owner decision (2026-12-15):** PL-03 does not run plugin migrations. A plugin that needs a migration is not activated until PL-04 exists.
- **Not approved by this decision:** any implementation of PL-01, PL-02 or PL-03.