# PSD System Architecture

Status: PSD-004 accepted by the owner subject to PSD-004-R2 corrections. The three correction conditions passed documentation validation. PSD-003-R2 is the accepted working requirements baseline for this design. Proposed requirements and unresolved policies retain their original status. All application functionality is pending implementation.

## Architecture style and context

Use the approved core-first modular monolith with plugin extensions. Each client operates its own application, database and private storage. This supports simple cPanel deployment and local transactions with explicit ownership boundaries. A tightly coupled monolith has lower initial ceremony but increases release coupling and unsafe cross-module changes. Microservices offer independent deployment and stronger process separation at the cost of network failure modes, distributed consistency and operational overhead. Separate bespoke applications allow independent customization but duplicate maintenance and upgrades. Revisit topology only with measured need and owner approval.

One process simplifies calls but shares CPU, memory, database connections and executable trust. Bound pagination, uploads and background batches. Measure query count, slow requests and lifecycle operations before selecting caches or setting targets. The deployment owner controls the installation. Framework ownership confers no remote access.

```mermaid
flowchart LR
 User[Application users] --> Web
 Admin[Authorized administrators] --> Web
 Core[Core Super Admin] --> Web
 Client[Client Super Admin] --> Web
 Packages[Trusted package sources] --> Intake
 Issuer[Authorized developer license issuer] -. approved delivery pending .-> Verify[Client license verifier]
 subgraph Hosting[Client deployment trust boundary]
 Verify --> Web[PSD application]
 Web --> DB[(Client database)]
 Web --> Storage[Private file storage]
 Intake[Controlled package intake] --> Web
 end
 Web -. optional future integration .-> External[External services]
```

Public frontend follows administration, plugin, CRUD and reference plugin foundations. Authorized issuance and client verification are required before any licensed plugin distribution. External integrations require separate approval. See [commercial licensing](LICENSING_ARCHITECTURE.md). See [deployment](DEPLOYMENT_ARCHITECTURE.md) for the approved technology direction and evidence gates.

## Logical layers

| Layer | Responsibility and ownership | Allowed calls and extension points | Security, errors and verification |
|---|---|---|---|
| Presentation | Shared administration shell and page components | Server page responses and registered pages. No persistence access | Encode content, show safe errors, exercise keyboard, history and direct navigation |
| HTTP and security | Routes, middleware, identity, request validation and response conversion | Application services and policies. No business writes through routing | CSRF, rate limits, access checks, safe 401/403/404/422 handling and request tests |
| Application | Use cases, transactions, orchestration and audit context | Domain owners, ports and declared contracts. No other module internals | Check operation and resource, translate expected failures, verify transaction and retry behavior |
| Domain and modules | Owned invariants, policies and resources | Owned models and explicit public contracts. No dependence on UI or optional business plugins | Enforce invariants, return typed outcomes, verify invalid transitions and scope |
| Extension contracts | Definitions, public services and contribution boundaries | Stable Core concepts only. No plugin runtime classes | Validate inputs and availability, reject incompatible contributions, test contract compatibility |
| Persistence | Owner-controlled read/write adapters and migrations | Installation database through owned queries | Scope queries, constrain writes, map storage errors, verify isolation and concurrency |
| Infrastructure | Storage, scheduling, logging, cache and deployment adapters | Framework and provider adapters behind application boundaries where justified | Limit privileges, redact diagnostics, surface failures, test provider capabilities |

Simple CRUD may use Laravel validation, policy and an owner service or model directly where an extra abstraction adds no value.

```mermaid
flowchart TD
 UI[Presentation] --> HTTP[HTTP and security]
 HTTP --> App[Application services]
 App --> Domain[Owning module]
 App --> Ports[Extension contracts]
 Domain --> Data[Owned persistence]
 App --> Infra[Infrastructure adapters]
 Plugin[Trusted plugin] --> Ports
```

## Conceptual Laravel layout

Use app/ for application services, policies, proposed module groupings and extension contracts. Use bootstrap/, routes/ and config/ for Laravel composition and configuration. Use resources/js/ for Vue pages, persistent admin layouts and shared components, resources/ for frontend assets, lang/ for translations where the resolved Laravel layout calls for it, tests/ for verification and docs/ for design and deployment material. Keep private package staging and runtime files outside public/. Public contains entry points and compiled public assets. Plugin manifests, runtime layouts and package directory format belong to PSD-006. Preserve exact casing in imports, namespaces and paths and verify builds on a case-sensitive target before deployment.

## CRUD and administration SPA

Register declarative resource definitions under an owning module. Allowlist fields, relations, operators, sorting, actions and writable attributes. Reuse list, detail, forms, filtering, search, sorting, pagination, bulk actions and validation. Integrate import/export through its own service and permission checks. Owner services enforce invariants, apply server-derived scope, authorize each affected record, and coordinate transactions and audit. Reject unrecognized definitions, arbitrary PHP, SQL and JavaScript, and direct table selection. Custom actions use registered, trusted service handlers. Complex workflows own their own services and pages.

Runtime metadata minimizes repeated work but constrains customization and needs validation and versioning. Development-time generation can provide reviewable scaffolding for conventional operations at the cost of regeneration and maintenance. Treat it as an optional authoring path. Generated code goes through the same authorization and review.

```mermaid
flowchart LR
 Request[CRUD action] --> Definition[Resolve eligible definition]
 Definition --> Scope[Validate input and enforce policy and scope]
 Scope --> Owner[Run owner operation]
 Owner --> Result[Return result and record applicable audit]
```

Use a persistent Vue/Inertia administration layout with header, sidebar, registry-driven navigation, breadcrumbs, page titles, account controls, dashboard and notifications. Share Bootstrap-based responsive tables, forms, dialogs, confirmations, loading, error and empty states. Support accessible focus and feedback, localization and light/dark themes. Menu visibility reflects access for presentation. Every route and action enforces its own checks.

Internal navigation uses Inertia visits, meaningful URLs and browser history. Direct entry and refresh resolve on the server and hydrate the same eligible page. Forms surface field validation, expired sessions offer reauthentication, and authorization errors expose safe feedback. Initial entry, explicit refresh, external links and asset-version refresh can require full loads. PSD-007 owns the page resolver and component contracts. DEC-014 requires the dynamic frontend PoC before committing to runtime plugin page loading. Verify asset versioning, compatibility, page resolution, refresh/deep links and safe degradation with missing assets in that separate task.

```mermaid
flowchart LR
 Entry[Direct URL or refresh] --> Route[Laravel route and policy]
 Nav[Inertia navigation] --> Route
 Route --> Page[Eligible page response]
 Page --> Layout[Vue persistent administration layout]
 Page -. asset version change .-> Refresh[Full refresh]
```

## Data and communication

The installation database is a deployment boundary. Core owns identity, roles and shared service records. Plugins own their data and migrations. Cross-owner references use stable published identities. Avoid direct writes and cross-plugin database coupling. The initiating owner coordinates synchronous operations that must succeed together within a supported transaction. Dispatch deferred work only after committed state is visible. Preserve history across disable and ordinary uninstall. Purge requires explicit authority, dependency and retention checks, backup where applicable, and audit. PSD-005 owns constraints, retention representation and transaction details. PSD-006 owns plugin migration coordination.

Use a synchronous public service for commands and consistent reads. Publish domain facts or application notifications when the publisher can complete independently. Use hooks and registry capability lookups only at declared extension points. The producer owns semantics. Eligible listeners register and stop taking new work when unavailable. Recheck actor/service identity, scope and plugin status at execution. Design retryable handlers for duplicate processing, record failures and define compensation where appropriate. No external broker is mandatory. Delivery guarantees and event schemas remain deferred.

## Quality attributes and validation

| Requirement | Architectural support and evidence gate |
|---|---|
| NFR-SEC-001 | Server policies, protected configuration and trusted intake. Verify negative authorization and upload cases in PSD-008 and implementation. |
| NFR-DATA-001 | Single installation data boundary and scoped ownership. Verify integrity and concurrent writes after PSD-005. |
| NFR-MAINT-001 | Explicit module contracts and reviewable dependencies. Check dependency graph and contract changes. |
| NFR-EXT-001 | Registry contributions and documented extension contracts. Verify a compatible addition in PSD-006. |
| NFR-REL-001 | Owner transactions and explicit failed lifecycle outcomes. Exercise partial failures and retries. |
| NFR-AVAIL-001 | Independent installations and narrow maintenance windows. Verify actual hosting and operational requirements. |
| NFR-PERF-001 | Bounded queries and operations. Measure response times, query counts and resource consumption using representative workloads in PSD-009. |
| NFR-SCALE-001 | Measure concurrency, database size and package/upload throughput on representative hosting before selecting limits in PSD-009. |
| NFR-ACCESS-001 | Semantic components, focus and validation feedback. WCAG 2.2 AA remains proposed under OD-027. Verify UI evidence before acceptance. |
| NFR-COMPAT-001 | Verify resolved packages and a real host/runtime matrix before deployment. |
| NFR-PORT-001 | Laravel conventions, case-sensitive verification and documented provider capabilities. |
| NFR-DEPLOY-001 | Public root, precompiled assets, recoverable release and deployment smoke checks. |
| NFR-TEST-001 | Separate test environment and independent module, contract and cross-boundary scenarios. |
| NFR-RECOV-001 | Verified recovery paths. Measure restore time and data loss against eventual OD-025 targets. |
| NFR-OBS-001 | Structured redacted logs, audited changes and restricted health detail. |
| NFR-USAB-001 | Shared layouts and forms. Verify responsive, error and empty states with representative workflows. |
| NFR-I18N-001 | Catalog ownership, locale fallback and translated presentation. Launch languages remain OD-011. |

## Requirements questions and downstream gates

FR-SPA-006 requires a mandatory PoC, while the eventual delivery and failure behavior for dynamically supplied pages remains open. Preserve the gate and review any fallback with the owner before changing the requirement. FR-ENT-002 and FR-BRANCH-020 require separate optional restriction enforcement. FR-LICENSE-002 governs required commercial applicability independently. Define empty-list administration and unavailable-provider outcomes in PSD-006 under OD-030/031, preserving fail-safe behavior. No SRS wording change is proposed for either design question at this stage.

| Task | Readiness | Inputs and required next decisions |
|---|---|---|
| PSD-005 Database Architecture | READY WITH CONDITIONS | Approved identity, scope, branch, history and technical boundaries support logical planning. Explicit authorization is required. Bound license cardinality and ownership before fixing integrity constraints. Keep exact format, crypto, delivery, binding, clock and renewal policies open behind the conceptual boundary. |
| PSD-006 Plugin Architecture | BLOCKED | Uses module and registry boundaries. Requires upstream data and architecture decisions, owner clarification on trust, registry, compatibility, dependency failure, entitlement and recovery (OD-008/017–020/030/031), then contract and lifecycle verification. |
| PSD-007 SPA Architecture | BLOCKED | Uses persistent shell, authorization and route requirements. Requires registry and page boundary inputs, owner review of accessibility scope, and DEC-014 validation before commitment to dynamic loading. |
| PSD-008 Coding and Security Standards | READY WITH CONDITIONS | Uses approved security constraints and proposed ownership model. Obtain task authorization, preserve pending identity and operations policies and require concrete negative verification in later implementation. |
| PSD-009 Master Development Roadmap | BLOCKED | Uses accepted working requirements and accepted architecture. Requires downstream design, downstream sequencing and defensible host, workload, recovery and release inputs under OD-024–026. |


## Approved database design directions

Separate client and test databases. Use MariaDB as reference, InnoDB for transactional storage, utf8mb4 for general text, and MySQL compatibility only where verified. Use compact internal integers ordinarily and justified UUID/ULID exceptions. Stable plugin identifiers are namespaced and feature identifiers owner-qualified. Use lowercase snake_case, collision-safe plugin ownership, UTC persisted instants and configurable display timezone. Start with adjacency for branches and many-to-many memberships. Persist assignment-bound scoped roles, typed extensible scope references, typed namespaced settings and validated JSON extension metadata where appropriate. Keep access-sensitive data relational. Define explicit transaction boundaries and atomic critical invariants. Track plugin migrations independently, retain data on ordinary uninstall, authorize permanent purge separately and protect and redact audit records. Exact names, types, lengths, indexes, keys, ERDs and license persistence remain for authorized downstream design.
