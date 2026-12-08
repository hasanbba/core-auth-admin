# PSD Module Architecture

Proposed component boundaries. The 24 rows reproduce the SRS module catalog. Identifiers below are documentation labels. The [traceability map](ARCHITECTURE_TRACEABILITY.md) lists exact requirement IDs and preserved release allocations. Each module groups its owned use cases, policies and adapters as needed. Simple modules can use Laravel conventions without separate packages.

| ID | SRS module | Purpose and owned capability | Public boundary | Allowed dependencies | Data ownership | Security boundary | SRS release labels | Deferred design |
|---|---|---|---|---|---|---|---|---|
| AUTH | Authentication and Account Management | Identity and sessions | Login and account-state services | User Management | Identity credentials and session state | Rate limit and regenerate sessions | Foundation | Provider and recovery policies |
| USER | User Management | Account lifecycle | Account lookup and administration | Audit Logs | User profiles and status | Protect disable and deletion | Foundation | Retention and onboarding |
| ROLE | Role Management | Flat role lifecycle | Role and assignment administration | Audit Logs | Roles and assignments | Revoke disabled grants immediately | Core and Plugin MVP | Consistency and reassignment |
| PERM | Permission Management | Effective access and delegation | Policy, scope and contribution contracts | Authentication and Account Management; Role Management | Permission definitions and grants | Bind permission and scope in one assignment | Foundation, Core and Plugin MVP, Future Releases | Identifier and cache contracts |
| CSA | Core Super Admin | Protected administration | Protected capability checks | Permission Management; Audit Logs | Protected administration policy | Preserve last effective administrator | Core and Plugin MVP | Exact capability catalog |
| CLIENT | Client Administration | Installation and delegated administration | Installation context and client management | Permission Management; System Settings | Client configuration | Bound delegation to current installation | Core and Plugin MVP | Delegation matrix |
| DASH | Administration Dashboard | Summarize authorized activity | Registered widget definitions | Permission Management; Plugin Management and Registry | Dashboard preferences | Scope widget queries and cached data | Foundation, Core and Plugin MVP | Widget contract |
| AUDIT | Audit Logs | Record attributable operations | Audit writer and restricted query | System Security primitives | Audit records | Redact secrets and protect integrity | Core and Plugin MVP | Retention and tamper evidence |
| SEC | System Security | Shared security controls | Guard, validation and protection primitives | Framework infrastructure | Security configuration | Protect defaults and sanitize errors | Foundation, Core and Plugin MVP | Detailed PSD-008 controls |
| SET | System Settings | Validate runtime settings | Typed setting definitions and access | System Security primitives | Core settings and plugin setting references | Separate protected and user preferences | Core and Plugin MVP | Persistence and cache |
| PLUGIN | Plugin Management and Registry | Control lifecycle and discovery | Registry and lifecycle/query contracts | Permission Management; Audit Logs; System Security | Package metadata and lifecycle history | Publisher trust and dependency integrity | Core and Plugin MVP | PSD-006 package and registry details |
| CRUD | CRUD Engine | Reusable resource operations | Resource definition and action contracts | Permission Management; Plugin Management and Registry | Definition metadata. Resource records belong to owners | Allowlist fields and scope each action | Core and Plugin MVP | Generator and renderer contracts |
| THEME | Theme Management | Manage presentation adaptation | Theme metadata and presentation hooks | System Settings; Plugin Management and Registry | Theme settings and references | Constrain templates and public exposure | Core and Plugin MVP, Future Releases | Public themes and inheritance |
| MENU | Menu Management | Compose navigation | Menu contribution and resolution | Permission Management; Plugin Management and Registry | Core navigation and menu settings | Hide unavailable entries and protect routes separately | Foundation | Ordering and compatibility |
| MEDIA | Media Management | Serve managed files | Authorized upload and file access | Permission Management; System Security | Media metadata and storage references | Validate and privately store uploads | Core and Plugin MVP | Provider and quota limits |
| NOTIFY | Notification Management | Route approved notifications | Notification types and channels | User Management; System Settings | Notification preferences and delivery state | Limit payload and audience | Core and Plugin MVP | Provider and retry semantics |
| I18N | Language and Localization | Resolve translated presentation | Translation namespaces and locale resolution | System Settings | Core catalogs and locale preferences | Validate locale and encode translated content | Commercial Core | Additional launch languages |
| IO | Import and Export | Move authorized data | Import profiles and export queries | Permission Management; Media Management | Transfer status and files. Owners retain business data | Validate fields and recheck scope per record | Commercial Core | Formats and processing limits |
| BACKUP | Backup and Restore | Coordinate recoverable copies | Recovery operation boundary | Audit Logs; System Security | Protected backup metadata and copies | Restrict restore and verify recovery | Commercial Core | RPO/RTO and UI |
| HEALTH | System Health Monitoring | Surface service and dependency health | Restricted health indicators | Plugin Management and Registry; infrastructure | Health observations | Redact sensitive detail | Core and Plugin MVP, Foundation | Host-specific probes |
| UPDATE | Update Management | Coordinate controlled release changes | Update orchestration and recovery | Backup and Restore; Plugin Management and Registry; System Health Monitoring | Update operation history | Preflight and tested recovery before enablement | Commercial Core | Recovery mechanics |
| LICENSE | License Management | Generic client license verification and enforcement | Applicability, verifier and authenticated terms boundary | Registry queries, Authorization, Audit | Client verification and activation history. Issuer histories remain issuer-owned | No self-issuance or authorization bypass | Commercial Core, before licensed distribution | Delivery, binding, verification and reconciliation mechanics |
| API | API Foundation | Expose approved application operations | Versioned HTTP adapters | Authentication and Account Management; Permission Management | API contract metadata. Owners keep resources | Validate and authorize every operation | Commercial Core, Core and Plugin MVP | External integration policy |
| SEO | SEO Foundation | Provide approved public visibility metadata | Public metadata boundary | Permission Management; Theme Management | Visibility metadata and settings | Foundation access controls for private resources | Future Releases, Foundation | Public rendering and indexing strategy |

Authentication, permissions, security and shared infrastructure are framework services. Users, roles, client administration, dashboard, settings and navigation are administration modules. Optional core functionality such as commercial licensing and public-facing theme features follows its SRS release allocation. Entitlement support and the administration SPA are cross-cutting. Branch Management is a business plugin.

## Dependency direction

The composition root connects Core services and eligible plugins. Core consumes extension contributions through Core-owned contracts. Plugins may depend on published Core contracts and explicitly declared plugin capabilities. Required unresolved dependencies block the dependent operation or plugin safely. Optional dependencies are tested for availability and the dependent optional feature is omitted or reports unavailable. Check declared dependencies before taking lifecycle actions and reject cycles. Never modify another module's internals or query its private tables as a substitute for its public boundary. An auditing operation consumes an already resolved actor context so it does not create a reverse authorization dependency. Registry read interfaces are distinct from privileged lifecycle commands. Low-level security primitives do not call lifecycle commands.

```mermaid
flowchart TD
 Admin[Core administration] --> Application[Core application services]
 Application --> Infra[Core infrastructure and adapters]
 Admin --> Contracts[Core extension contracts]
 Application --> Contracts
 Plugins[Business plugins] --> Contracts
 Pages[Frontend extensions] --> UI[Shared frontend contracts]
 Composition[Composition root] --> Plugins
 Composition --> Admin
```

## Plugin Management and registry

Discovery inventories candidates. Validate metadata, compatibility, publisher authorization, integrity, archive safety and dependency declarations before controlled installation. Registration exposes validated definitions. Activation enables eligible runtime contributions. Installation, registration and activation are separate facts. Deactivation withdraws contributions and prevents new dependent work. Updates require verified recovery. Ordinary uninstall preserves data by default. Permanent purge is a separate controlled action. Audit actor, target, version and outcome, including failed transitions. PSD-006 owns manifest, format, signing, state machine, installer, migration and runtime asset loading mechanics.

The registry supplies stable identifiers, versions, lifecycle, compatibility, dependencies and registered capabilities, permissions, features, entitlements, menu, frontend, CRUD and settings contributions. Persistent references use stable identifiers across display-name changes. Consumers query eligible entries dynamically. Discovery metadata does not authorize use. Eligibility depends on lifecycle, dependencies and compatibility. User access and entitlement enforcement are downstream checks. Distinguish unavailable references from deleted data. PSD-005 and PSD-006 own persistence, invalidation and registration mechanics.

```mermaid
flowchart LR
 Discover[Discover packages] --> Validate[Validate package and dependencies]
 Validate --> Install[Controlled installation]
 Install --> Register[Register eligible contributions]
 Register --> Active[Activate eligible runtime]
 Active --> Stop[Withdraw on deactivation]
 Stop --> Retain[Ordinary uninstall retains data]
 Active --> Update[Update through recovery gate]
```

```mermaid
flowchart LR
 Inventory[Installed packages] --> Definitions[Validated registration metadata]
 Definitions --> Registry[Registry by stable identifier]
 Registry --> Eligibility[Lifecycle compatibility and dependency filter]
 Eligibility --> Selection[Eligible choices]
 Eligibility --> Dispatch[Server dispatch]
 Dispatch --> Policy[Authorization and applicable restrictions]
```

## Extension contracts

Authors own the semantics and validation inputs of their contributions. Core validates definition type, ownership, uniqueness and compatibility at registration and filters discovery by availability. Dispatch applies authorization and applicable entitlement checks. Invalid contributions report safe errors, required integrations fail safely, and optional ones degrade explicitly. Withdraw definitions from active use on deactivation while preserving applicable history. Declarative configuration carries validated data. Executable handlers belong to reviewed trusted packages.

| Contribution | Owner and discovery | Dispatch and failure behavior |
|---|---|---|
| Permissions, scopes, resource context | Authorization registers approved definitions and typed resolver capabilities | Resolve server-side context. Deny unknown required scopes and protected grants outside delegation |
| Features, entitlements | Contributing plugins declare definitions. Registry resolves stable references | Evaluate applicable gates and preserve history when definitions disappear |
| Navigation, menus, widgets and pages | Menu, Dashboard and SPA consume eligible contributions | Reauthorize route and resource. Hide unavailable contributions and show safe errors |
| CRUD and API | Resource owners publish validated definitions and authorized operations | Validate schema and request, scope results and delegate to owner service |
| Settings, localization | Settings and Localization discover owned definitions and namespaces | Validate writes and protected settings. Use supported locale fallback |
| Notifications and events | Owners publish types and explicit subscriptions | Route authorized recipients, redact payloads and handle absent listeners |
| Jobs and scheduled operations | Owners register deferred handlers and schedules | Recheck eligibility and authority at runtime. Handle duplicate attempts and audit relevant outcomes |

```mermaid
flowchart LR
 Package[Trusted plugin owner] --> Contract[Published Core contracts]
 Contract --> Registry[Validated contributions]
 Registry --> Consumer[Core or plugin consumer]
 Consumer --> Checks[Availability and operation policy]
 Checks --> Handler[Owning handler]
```

## Optional Branch Management

Core functions with no branch data, login selection or branch dependency. Branch Management owns multiple roots and configurable depth, cycle prevention, multiple memberships, optional primary branch, explicit descendant scope, non-inherited active direct-member limits, controlled transfer/archive and operational history. It contributes scope resolvers and optional restrictions via contracts. Enforce limits atomically on assignment/reactivation and coordinate movement, history and dependencies through owner services. A dependent plugin declares the dependency. Branch-independent flows continue without it.

```mermaid
flowchart LR
 Core[Core authorization and registry] --> Contract[Generic scope and entitlement contracts]
 Branch[Optional Branch Management] --> Contract
 Dependent[Explicitly dependent plugin] --> Branch
 Independent[Independent plugin] --> Contract
```

## Registry use at the composition boundary

```mermaid
flowchart LR
 Owner[Lifecycle authority] --> Control[Privileged plugin lifecycle service]
 Control --> Registry[Validated registry]
 Consumer[Core feature consumer] --> Read[Read-only registry contract]
 Read --> Registry
 Registry --> Decision[Eligible capability and operation checks]
```

License Management reads trusted registry product identities and optional entitlement definitions. The registry separates metadata, runtime availability and valid commercial entitlement. See [Licensing Architecture](LICENSING_ARCHITECTURE.md).
