# Versioned Extension Contracts

Proposed contracts are declarative registration and controlled dispatch boundaries. Registration validates owner namespace, contribution version, input schema, compatibility and lifecycle. Activation publishes a coherent snapshot and deactivation withdraws eligibility. Preserve historical references. Contract owner publishes its API version and compatibility policy; contributors declare their supported range. Compatible additions may be minor, incompatible changes require a new major version and a migration or deprecation path. Unknown required versions fail safely. For each listed contract the named owner is also responsible for versioning.

| ID | Contract | Owner | Consumer | Purpose | Applicability | Security responsibility | Relevant requirements | Status |
|---|---|---|---|---|---|---|---|---|
| PC-01 | Package validation | Plugin Management | Intake and lifecycle | Verify immutable inventory and provenance | Required for installation | No package code execution; bind approval to digest | FR-PLUGIN-002, FR-PLUGIN-003 | Proposed |
| PC-02 | Registry discovery | Plugin Management | Core and installed plugins | Resolve available contribution metadata | Required | No authorization from discovery; generation checks | FR-PLUGIN-011, FR-PLUGIN-013 | Proposed |
| PC-03 | Dependency resolver | Plugin Management | Operations and dispatch | Evaluate required/optional capabilities | Required | Block unsafe dependency or conflict | FR-PLUGIN-005 | Proposed |
| PC-04 | Lifecycle authority | Plugin Management | Administrators | Authorize and coordinate state transitions | Required | Separate scoped powers and explicit purge | FR-PLUGIN-004, FR-PLUGIN-008 | Proposed |
| PC-05 | Migration coordinator | Plugin Management | Lifecycle and plugin owners | Order migration evidence and recovery | Optional for data-owning plugins | Trusted migration only; preserve owner boundaries | FR-PLUGIN-006, FR-PLUGIN-007 | Proposed |
| PC-06 | Route contribution | Core HTTP | Plugin and SPA | Validated owner-prefixed routes | Optional | Server middleware, CSRF and policy | FR-API-001, FR-PERM-005 | Proposed |
| PC-07 | Permission contribution | Permission Management | Plugin and authorization | Declare stable capability definitions | Optional | No permission auto-grants or protected Core names | FR-PERM-001, FR-PERM-005 | Proposed |
| PC-08 | Scope provider | Permission Management | Plugin owners and policies | Resolve typed owned resources | Optional | Missing required resolver denies safely | FR-PERM-005, FR-BRANCH-007 | Proposed |
| PC-09 | Menu contribution | Menu Management | Admin shell | Publish namespaced eligible navigation | Optional | Visibility never grants access | FR-MENU-001, FR-MENU-002 | Proposed |
| PC-10 | Setting definition | System Settings | Plugins and administration | Validate typed owner-scoped settings | Optional | Protect secrets and required license terms | FR-SET-001 | Proposed |
| PC-11 | CRUD resource/action | CRUD Engine | Resource owners and SPA | Register definitions and owner handlers | Optional | Scope each object, field and bulk write | FR-CRUD-001, FR-CRUD-002 | Proposed |
| PC-12 | Domain event | Core event boundary | Publisher and subscriber | Notify of committed domain facts | Optional | Redaction, availability and actor context | FR-AUDIT-001 | Proposed |
| PC-13 | Extension hook | Owning application service | Registered plugin | Evaluate bounded synchronous extension | Optional | Validate response and never override mandatory policy | FR-PLUGIN-011 | Proposed |
| PC-14 | Service capability | Owning Core or plugin service | Declared consumer | Use a versioned operation interface | Optional | Authorize operation and resource | FR-PLUGIN-005 | Proposed |
| PC-15 | Background job | Owning Core service | Plugin worker | Run retryable deferred operation | Optional | Reauthorize and validate eligibility at execution | FR-PERM-005 | Proposed |
| PC-16 | Schedule contribution | Core scheduler | Plugin runner | Run bounded authorized periodic task | Optional | Explicit service authority and concurrency guard | NFR-DEPLOY-001 | Proposed |
| PC-17 | Frontend page and asset | Core admin shell | Plugin and page resolver | Resolve page, layout and compiled asset revisions | Optional; DEC-014 gate | Authorized page data and validated assets | FR-SPA-006 | Proposed |
| PC-18 | License verifier | License Management | Lifecycle, plugin dispatch and client admin | Apply issuer evidence and current entitlement | Required when licensing applies | No self-issue, valid scope and time | FR-LICENSE-002, FR-LICENSE-004 | Proposed |
| PC-19 | Entitlement definition and gate | License Management | Registry, policy and plugin owners | Validate registered limits and enforce optional restrictions | Optional definition; mandatory when applicable | Missing required data denies and preserves history | FR-ENT-001, FR-ENT-002 | Proposed |
| PC-20 | Locale catalog | Localization | Plugin pages and services | Publish owner namespace and fallback | Optional | Encode rendered values | FR-I18N-001 | Proposed |
| PC-21 | Media reference | Media Management | Plugin resource owner | Private file ownership and access | Optional | Validate uploads and authorize retrieval | FR-MEDIA-001 | Proposed |
| PC-22 | Notification contribution | Notification Management | Plugin business service | Validate message and recipient | Optional | Redact payload and scope audience | FR-NOTIFY-001 | Proposed |
| PC-23 | Dashboard widget | Administration Dashboard | Plugin UI | Register reusable authorized widget | Optional | Scope queries and cached data | FR-DASH-001 | Proposed |
| PC-24 | Theme contribution | Theme Management | Plugin UI and later public theme | Use published surfaces and metadata | Optional and public scope deferred | No executable theme configuration or auth bypass | FR-THEME-001 | Proposed |
| PC-25 | API contribution | API Foundation | Plugin service | Expose authorized versioned endpoint | Optional | Validate and rate-limit when applicable | FR-API-001 | Proposed |
| PC-26 | Transfer profile | Import and Export | Plugin data owner | Register controlled import/export operations | Optional | Scope each row and protect files | FR-IO-001 | Proposed |
| PC-27 | Audit evidence | Audit Logs | Lifecycle, licensing and business owners | Record redacted decisions and outcomes | Required for privileged lifecycle | No secrets or unauthorized reads | FR-AUDIT-001, FR-AUDIT-003 | Proposed |
| PC-28 | Health and recovery evidence | Health and Update Management | Lifecycle administrator | Report restricted readiness and recovery evidence | Required for applicable lifecycle gates | Redact diagnostics and verify approved restore path | FR-HEALTH-001, FR-PLUGIN-007 | Proposed |

Categories for inventory purposes: package and lifecycle (PC-01–05), access and administration (PC-06–11), service and process (PC-12–16), frontend and commercial eligibility (PC-17–19), shared integrations (PC-20–28). No plugin must implement unused contributions.
