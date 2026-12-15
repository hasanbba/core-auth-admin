# Plugin Manifest v1 and Contract Specification (PL-D01 working draft)

Status: WORKING DRAFT FOR INDEPENDENT REVIEW. Not accepted. No executable contract, mechanism or plugin code is approved by this document. Exact numeric limits and cryptographic formats remain pending evidence and approval, as stated in PLUGIN_STRUCTURE_AND_MANIFEST.md.

Scope: PL-D01 deliverables 1 (manifest and version specification) and deliverable 2 for all 28 contracts. Section 3 covers PC-01 in detail. Section 4 gives the same attributes for PC-02 to PC-28, with the same status as section 3: source text is quoted from PLUGIN_EXTENSION_CONTRACTS.md, and error, idempotency, transaction and test entries are proposals for independent review.

Written for: the project owner and the independent AI reviewer agent, to check the rules before PL-D01 acceptance.

## 1. Version policy (owner decision, 2026-12-15)

- `package_version` follows Semantic Versioning 2.0.0 (MAJOR.MINOR.PATCH, with optional pre-release and build metadata). Build metadata does not affect precedence.
- `core_compatibility` and other compatibility declarations use version ranges. A range states the supported Core application version and the supported extension API version.
- `schema_version` is the manifest format version. It is an integer. A Core release accepts only the manifest versions it declares as supported and rejects any other value with a structured error (no partial parse).
- A change to the extension API that breaks an existing contract increments the API MAJOR version. A plugin declares the API range it supports; the registry refuses activation when the range does not include the installed Core API.

## 2. Manifest v1 field rules

Each row states the rule a validator must apply. The required and optional status is taken from PLUGIN_STRUCTURE_AND_MANIFEST.md, unchanged.

| Field | Required | Validation rule (proposed) |
|---|---|---|
| schema_version | Yes | Integer; must equal a supported manifest version; otherwise reject. |
| plugin_id | Yes | Canonical lowercase `publisher.product`; reserved Core IDs rejected; case-fold duplicates rejected. |
| display_name | Yes | Bounded plain text; no markup. |
| publisher_id | Yes | Must match trusted package evidence, not only the manifest. |
| package_version | Yes | SemVer 2.0.0 grammar; invalid grammar rejected. |
| core_compatibility | Yes | Version range; empty or unbounded ranges are rejected. |
| runtime_compatibility | Yes | Declared PHP version, extensions, database and capabilities; checked against the target environment. |
| licensing_applicability | Yes | Explicit `required` or `not_required`; trusted and verified separately. |
| integrity_ref | Yes | Relative reference bound to the package inventory and integrity evidence. |
| required_dependencies | No | Stable plugin IDs with supported version ranges; cycles rejected by the dependency resolver (PC-03). |
| optional_dependencies | No | As required, plus a declared behaviour when the dependency is absent. |
| conflicts | No | Stable IDs or capabilities with a reason. |
| contributions | No | Versioned named categories; bounded declarative references only. |
| backend_entry | No | Approved internal class reference inside the validated namespace mapping. |
| migrations | No | Ordered stable keys, relative paths and checksums. |
| frontend_assets | No | Compiled asset metadata only. |
| entitlement_definitions | No | Owner-qualified typed definitions. |
| scope_definitions | No | Owner-qualified scope kinds and resolver contributions. |
| prerequisites | No | Declarative provider capability checks. |
| description | No | Bounded plain text. |

Global rules for every manifest:
- Reject unknown top-level fields, duplicate keys, unsupported schema versions, and ambiguous security metadata.
- Metadata must contain no executable PHP, JavaScript or SQL.
- Security facts (publisher, integrity, licensing) are checked against trusted package evidence. The manifest's own claim alone is never sufficient.

## 3. Contract PC-01: package validation

| Attribute | Proposed value |
|---|---|
| Contract | PC-01 Package validation |
| Owner | Plugin Management (source: PLUGIN_EXTENSION_CONTRACTS.md) |
| Lifecycle stage | Intake and lifecycle |
| Obligation | Verify immutable inventory and provenance |
| Applies when | Required for installation |
| Mechanism constraint | No package code execution; bind approval to digest (source text) |
| Trace | FR-PLUGIN-002, FR-PLUGIN-003 (source) |
| Input | Package archive and its declared manifest, before any extraction into a live root |
| Output | Accepted validation result bound to a digest, or a structured rejection |
| Error model (proposed) | Stable error codes: MANIFEST_SCHEMA_UNSUPPORTED, MANIFEST_INVALID, PACKAGE_INTEGRITY_MISMATCH, PUBLISHER_MISMATCH, VERSION_INVALID, COMPATIBILITY_UNSATISFIED. Errors carry the field or file name, not raw input values, and no secrets. |
| Idempotency (proposed) | Validation is a read. The same package digest and the same Core and API versions always return the same result. Repeating validation writes nothing. |
| Transaction boundary (proposed) | No database write during validation. Any record of acceptance is written only by the lifecycle operation that consumes the result, inside its own transaction (PC-04 and PC-05). |
| Compatibility (proposed) | The validator supports manifest schema versions it declares. Adding a new manifest version does not change the result for an existing digest. |
| Test reference (proposed, not yet written) | A validation test set covering each error code, a digest mismatch, a publisher mismatch, and a repeated-validation idempotency check. Names to be assigned in the execution prompt. |

Open for review:
- The error codes above are proposals. The source does not define them.
- The idempotency and transaction rules are proposals consistent with the source constraint "no package code execution".

## 4. Contracts PC-02 to PC-28 (deliverable 2, same attributes as section 3)

Source columns (contract, owner, stage, obligation, applies, constraint, trace) are copied from PLUGIN_EXTENSION_CONTRACTS.md. The last four columns are proposals.

| PC | Contract | Owner | Stage | Obligation | Applies | Constraint | Trace | Error codes (proposed) | Idempotency (proposed) | Transaction boundary (proposed) | Test reference (proposed) |
|---|---|---|---|---|---|---|---|---|---|---|---|
| PC-02 | Registry discovery | Plugin Management | Core and installed plugins | Resolve available contribution metadata | Required | No authorization from discovery; generation checks | FR-PLUGIN-011, FR-PLUGIN-013 | DISCOVERY_SOURCE_INVALID, MANIFEST_UNREADABLE | Read-only; same inputs give the same registry view | No write; cache invalidation only through the lifecycle commit | Discovery fixture set and a check that discovery never grants access |
| PC-03 | Dependency resolver | Plugin Management | Operations and dispatch | Evaluate required and optional capabilities | Required | Block unsafe dependency or conflict | FR-PLUGIN-005 | DEPENDENCY_UNSATISFIED, DEPENDENCY_CYCLE, CONFLICT_PRESENT | Pure function of the registry snapshot and Core version | No write; result consumed by PC-04 inside its transaction | Cycle, missing, conflicting and optional-absent fixtures |
| PC-04 | Lifecycle authority | Plugin Management | Administrators | Authorize and coordinate state transitions | Required | Separate scoped powers and explicit purge | FR-PLUGIN-004, FR-PLUGIN-008 | LIFECYCLE_TRANSITION_DENIED, STATE_CONFLICT, PURGE_NOT_CONFIRMED | A repeated transition to the current state is a no-op with an audit note | Each transition is one transaction under the authorization guard (PHY-04); plugin lifecycle locking is deferred to PL-01 | State-machine tests and a purge-confirmation test |
| PC-05 | Migration coordinator | Plugin Management | Lifecycle and plugin owners | Order migration evidence and recovery | Optional for data-owning plugins | Trusted migration only; preserve owner boundaries | FR-PLUGIN-006, FR-PLUGIN-007 | MIGRATION_CHECKSUM_MISMATCH, MIGRATION_ORDER_INVALID, MIGRATION_FAILED | Migrations are applied once by stable key; rerun checks checksum and skips | Each migration in its own transaction where the engine allows; failure records evidence and stops | Ordering, checksum and failure-recovery tests |
| PC-06 | Route contribution | Core HTTP | Plugin and SPA | Validated owner-prefixed routes | Optional | Server middleware, CSRF and policy | FR-API-001, FR-PERM-005 | ROUTE_PREFIX_INVALID, ROUTE_COLLISION | Registering the same route twice with the same owner is a no-op | No database write | Prefix collision and CSRF-on-write tests |
| PC-07 | Permission contribution | Permission Management | Plugin and authorization | Declare stable capability definitions | Optional | No permission auto-grants or protected Core names | FR-PERM-001, FR-PERM-005 | CAPABILITY_RESERVED, CAPABILITY_DUPLICATE | Declaration is idempotent for the same definition | Definitions are stored separately from assignments; no automatic grant | Reserved-name and no-auto-grant tests |
| PC-08 | Scope provider | Permission Management | Plugin owners and policies | Resolve typed owned resources | Optional | Missing required resolver denies safely | FR-PERM-005, FR-BRANCH-007 | SCOPE_RESOLVER_MISSING, SCOPE_RESOURCE_UNKNOWN | Same resource and scope give the same decision | Read within the request; no write | Missing-resolver denial and unrelated Core continuity tests |
| PC-09 | Menu contribution | Menu Management | Admin shell | Publish namespaced eligible navigation | Optional | Visibility never grants access | FR-MENU-001, FR-MENU-002 | MENU_ITEM_INVALID, MENU_NAMESPACE_CONFLICT | Projection is recomputed from the same inputs | Read only; each action still authorized on the server | Hidden-link-still-403 test |
| PC-10 | Setting definition | System Settings | Plugins and administration | Validate typed owner-scoped settings | Optional | Protect secrets and required license terms | FR-SET-001 | SETTING_TYPE_INVALID, SETTING_SECRET_EXPOSED | Setting write with the same value is a no-op | Write inside the owner transaction; secret fields excluded from responses | Type validation and secret-redaction tests |
| PC-11 | CRUD resource/action | CRUD Engine | Resource owners and SPA | Register definitions and owner handlers | Optional | Scope each object, field and bulk write | FR-CRUD-001, FR-CRUD-002 | CRUD_DEFINITION_INVALID, CRUD_HANDLER_MISSING | Definition registration is idempotent | Bulk writes in one transaction per batch with per-row scope check | Per-row scope and bulk-partial-failure tests |
| PC-12 | Domain event | Core event boundary | Publisher and subscriber | Notify of committed domain facts | Optional | Redaction, availability and actor context | FR-AUDIT-001 | EVENT_PAYLOAD_INVALID, EVENT_SUBSCRIBER_UNAVAILABLE | Subscribers receive each committed event at least once and must be idempotent | Events are dispatched after commit, never before | Post-commit dispatch and redaction tests |
| PC-13 | Extension hook | Owning application service | Registered plugin | Evaluate bounded synchronous extension | Optional | Validate response and never override mandatory policy | FR-PLUGIN-011 | HOOK_RESPONSE_INVALID, HOOK_TIMEOUT | Hook result is validated before use; a rerun gives the same result for the same input | Hook runs inside the owner transaction only when read-only | Mandatory-policy-not-overridden test |
| PC-14 | Service capability | Owning Core or plugin service | Declared consumer | Use a versioned operation interface | Optional | Authorize operation and resource | FR-PLUGIN-005 | CAPABILITY_VERSION_UNSUPPORTED, CAPABILITY_UNAVAILABLE | Versioned call returns the same result for the same version | Inherits the caller transaction | Version-mismatch and unauthorized-call tests |
| PC-15 | Background job | Owning Core service | Plugin worker | Run retryable deferred operation | Optional | Reauthorize and validate eligibility at execution | FR-PERM-005 | JOB_AUTHORITY_REVOKED, JOB_RETRY_EXHAUSTED | Job carries a stable key so a retry does not duplicate effects | Authority is checked inside the job transaction (see SEC-01 scenario S-022) | Revoked-authority-before-run test |
| PC-16 | Schedule contribution | Core scheduler | Plugin runner | Run bounded authorized periodic task | Optional | Explicit service authority and concurrency guard | NFR-DEPLOY-001 | SCHEDULE_OVERLAP, SCHEDULE_AUTHORITY_MISSING | A run that finds the previous run active is skipped | Concurrency guard by lock or lease | Overlap-skip test |
| PC-17 | Frontend page and asset | Core admin shell | Plugin and page resolver | Resolve page, layout and compiled asset revisions | Optional; DEC-014 gate | Authorized page data and validated assets | FR-SPA-006 | ASSET_REVISION_UNKNOWN, PAGE_NOT_AUTHORIZED | Page resolution is a pure read | No write; blocked until DEC-014 mechanism is approved | Blocked-until-DEC-014 check; asset validation tests |
| PC-18 | License verifier | License Management | Lifecycle, plugin dispatch and client admin | Apply issuer evidence and current entitlement | Required when licensing applies | No self-issue, valid scope and time | FR-LICENSE-002, FR-LICENSE-004 | LICENSE_SIGNATURE_INVALID, LICENSE_EXPIRED, LICENSE_SCOPE_MISMATCH | Verification is a pure read of evidence and current time | No write during verification; issuance is a separate owner flow | Self-issue, expired and wrong-scope tests |
| PC-19 | Entitlement definition and gate | License Management | Registry, policy and plugin owners | Validate registered limits and enforce optional restrictions | Optional definition; mandatory when applicable | Missing required data denies and preserves history | FR-ENT-001, FR-ENT-002 | ENTITLEMENT_DATA_MISSING, ENTITLEMENT_LIMIT_REACHED | Gate result is a pure read of the current entitlement | Quota decrement in its own transaction (ENT-01) | Missing-data-denies and history-preserved tests |
| PC-20 | Locale catalog | Localization | Plugin pages and services | Publish owner namespace and fallback | Optional | Encode rendered values | FR-I18N-001 | LOCALE_KEY_INVALID, LOCALE_FALLBACK_MISSING | A catalog lookup with the same key and locale returns the same text | No write | Fallback and output-encoding tests |
| PC-21 | Media reference | Media Management | Plugin resource owner | Private file ownership and access | Optional | Validate uploads and authorize retrieval | FR-MEDIA-001 | MEDIA_TYPE_REJECTED, MEDIA_ACCESS_DENIED | Retrieval is a pure authorized read | Upload record in the owner transaction; file stored privately | Upload-validation and per-download-authorization tests |
| PC-22 | Notification contribution | Notification Management | Plugin business service | Validate message and recipient | Optional | Redact payload and scope audience | FR-NOTIFY-001 | NOTIFICATION_RECIPIENT_INVALID, NOTIFICATION_PAYLOAD_REDACTED | Sending the same notification key twice sends once | Outbox record in the owner transaction | Audience-scope and redaction tests |
| PC-23 | Dashboard widget | Administration Dashboard | Plugin UI | Register reusable authorized widget | Optional | Scope queries and cached data | FR-DASH-001 | WIDGET_DEFINITION_INVALID, WIDGET_DATA_UNAUTHORIZED | Registration is idempotent | Read only; cache keyed by actor and scope | Scoped-query and cache-key tests |
| PC-24 | Theme contribution | Theme Management | Plugin UI and later public theme | Use published surfaces and metadata | Optional and public scope deferred | No executable theme configuration or auth bypass | FR-THEME-001 | THEME_METADATA_INVALID, THEME_EXECUTABLE_REJECTED | Metadata validation is a pure function | No write; public scope deferred (PUB-D) | No-executable-config test |
| PC-25 | API contribution | API Foundation | Plugin service | Expose authorized versioned endpoint | Optional | Validate and rate-limit when applicable | FR-API-001 | API_VERSION_UNSUPPORTED, API_RATE_LIMITED | Same request key returns the same response within the version | Inherits request transaction | Version and rate-limit tests |
| PC-26 | Transfer profile | Import and Export | Plugin data owner | Register controlled import/export operations | Optional | Scope each row and protect files | FR-IO-001 | TRANSFER_ROW_OUT_OF_SCOPE, TRANSFER_FILE_UNSAFE | Import of the same batch key is applied once | Each batch in its own transaction | Row-scope and file-safety tests |
| PC-27 | Audit evidence | Audit Logs | Lifecycle, licensing and business owners | Record redacted decisions and outcomes | Required for privileged lifecycle | No secrets or unauthorized reads | FR-AUDIT-001, FR-AUDIT-003 | AUDIT_CONTEXT_REJECTED, AUDIT_SECRET_KEY | Recording the same correlation key twice keeps one record | Audit write in the same transaction as the decision it records; fail closed if it cannot be written | Allow-list and secret-rejection tests (AuditContextPolicy) |
| PC-28 | Health and recovery evidence | Health and Update Management | Lifecycle administrator | Report restricted readiness and recovery evidence | Required for applicable lifecycle gates | Redact diagnostics and verify approved restore path | FR-HEALTH-001, FR-PLUGIN-007 | HEALTH_EVIDENCE_REDACTED, RESTORE_PATH_UNVERIFIED | Health read is idempotent | Read only; restore verification is a separate approved operation | Redaction and restore-path-verification tests |

## 5. Not in this draft

- Exact numeric limits (size, depth, count) and cryptographic formats.
- Any mechanism approval, including dynamic frontend loading (DEC-014 remains open).
- Test implementation. Test references are names to be assigned in the execution prompt.
- Independent review of this draft (AI reviewer agent, next step).
