# Plugin Manifest v1 and Contract Specification (PL-D01 working draft)

Status: ACCEPTED BY OWNER (2026-12-15) as the PL-D01 specification. Acceptance approves no executable contract, mechanism, plugin code or implementation. The open items in section 5 remain as conditions. No executable contract, mechanism or plugin code is approved by this document. Exact numeric limits and cryptographic formats remain pending evidence and approval, as stated in PLUGIN_STRUCTURE_AND_MANIFEST.md.

Scope: PL-D01 deliverables 1 (manifest and version specification) and deliverable 2 for all 28 contracts. Section 3 covers PC-01 in detail. Section 4 gives the same attributes for PC-02 to PC-28, with the same status as section 3: source text is quoted from PLUGIN_EXTENSION_CONTRACTS.md, and error, idempotency, transaction and test entries are proposals for independent review.

Written for: the project owner and the independent AI reviewer agent, to check the rules before PL-D01 acceptance.

## 1. Version policy (owner decision, 2026-12-15)

Source: PL_D01_SCOPE.md status line, which records the owner policy as "Semantic versioning + compatibility range".

- `package_version` follows Semantic Versioning 2.0.0 (MAJOR.MINOR.PATCH, with optional pre-release and build metadata). Build metadata does not affect precedence (as defined by SemVer 2.0.0).
- `core_compatibility` uses a version range (owner policy: "compatibility range"). As proposed, the range states the supported Core application version and the supported extension API version; the content of the range (Core and API) is proposed, from the source row "Core application and extension API constraints" (PLUGIN_STRUCTURE_AND_MANIFEST.md).
- This policy does not govern dependency version ranges (section 2, required and optional dependencies). Their form is proposed and awaits review; no support range is approved from architecture alone.
- (proposed) `schema_version` is the manifest format version. It is an integer. A Core release accepts only the manifest versions it declares as supported and rejects any other value with a structured error (no partial parse).
- (proposed) A change to the extension API that breaks an existing contract increments the API MAJOR version. (proposed) A plugin declares the API range it supports; the registry refuses activation when the range does not include the installed Core API.

## 2. Manifest v1 field rules

The Required column is taken unchanged from PLUGIN_STRUCTURE_AND_MANIFEST.md. The rule column mixes source restatements (unmarked) with proposed rules (marked "proposed") for independent review. Counts apply to top-level metadata categories only (source wording, PLUGIN_STRUCTURE_AND_MANIFEST.md).

| Field | Required | Validation rule | Status |
|---|---|---|---|
| schema_version | Yes | Supported manifest version, strictly parsed; integer form and rejection of other values are proposed. | Source required status; proposed rule |
| plugin_id | Yes | Canonical stable identifier, proposed as lowercase `publisher.product`; reserved Core IDs rejected and case-fold duplicates rejected (proposed). | Source required status; proposed rule |
| display_name | Yes | Bounded plain text; no markup (proposed). | Source required status; proposed rule |
| publisher_id | Yes | Must match trusted package evidence, not only the manifest. | Source |
| package_version | Yes | Canonical version with precedence per SemVer 2.0.0 (owner policy, section 1); invalid grammar rejected. | Source |
| core_compatibility | Yes | Core application and extension API ranges (section 1); empty or unbounded ranges rejected (proposed). | Source required status; proposed rule |
| runtime_compatibility | Yes | Declared PHP version, extensions, database and capabilities; checked against the target environment (proposed). | Source required status; proposed rule |
| licensing_applicability | Yes | Explicit required or not required (value token `not_required` proposed); trusted and verified separately. | Source required status; proposed rule |
| integrity_ref | Yes | Relative reference bound to the package inventory and integrity evidence. | Source |
| required_dependencies | No | Stable plugin IDs with supported constraints (the version range form is proposed; see section 1); cycles rejected by the dependency resolver (PC-03, proposed). | Source required status; proposed rule |
| optional_dependencies | No | As required, plus safe omitted behaviour when the dependency is absent (source wording; the omitted behaviour itself is proposed). | Source required status; proposed rule |
| conflicts | No | Stable IDs or capabilities with a reason. | Source |
| contributions | No | Versioned named categories; bounded declarative references. | Source |
| backend_entry | No | Approved internal class reference inside the validated namespace mapping. | Source |
| migrations | No | Versioned ordered stable keys, paths and integrity references, with checksum evidence per migration (source wording). | Source |
| frontend_assets | No | Compiled asset metadata and contract requirements. | Source |
| entitlement_definitions | No | Stable owner-qualified typed definitions. | Source |
| scope_definitions | No | Owner-qualified scope kinds and resolver contributions. | Source |
| prerequisites | No | Declarative provider capability checks. | Source |
| description | No | Bounded plain text. | Source |

Global rules for every manifest (source rules restated; none of these global rules is new):
- Reject unknown top-level fields, duplicate keys, unsupported schema versions, and ambiguous or conflicting security metadata.
- Metadata must contain no executable PHP, JavaScript or SQL.
- Strict validation covers presence, encoding, size, syntax, types, paths, duplicates, version grammar, reserved identifiers, dependencies, references and applicable licensing (source requirement, PLUGIN_STRUCTURE_AND_MANIFEST.md).
- Any future optional extension area needs its own versioned contract (source requirement).
- Never derive executable or SQL identifiers directly from untrusted input; preserve exact filesystem case across Windows and Linux; registry rejects cross-publisher impersonation, duplicates and case-fold collisions (source requirements, PLUGIN_STRUCTURE_AND_MANIFEST.md).
- Security facts (publisher, integrity, licensing) are checked against trusted package evidence. The manifest's own claim alone is never sufficient.

## 3. Contract PC-01: package validation

| Attribute | Proposed value |
|---|---|
| Contract (source) | PC-01 Package validation |
| Owner | Plugin Management (source: PLUGIN_EXTENSION_CONTRACTS.md) |
| Consumer | Intake and lifecycle (source: PLUGIN_EXTENSION_CONTRACTS.md) |
| Obligation (source) | Verify immutable inventory and provenance |
| Applies when (source) | Required for installation |
| Mechanism constraint | No package code execution; bind approval to digest (source text) |
| Trace | FR-PLUGIN-002, FR-PLUGIN-003 (source) |
| Input (proposed) | Package archive and its declared manifest, before any extraction into a live root |
| Output (proposed) | Accepted validation result bound to a digest, or a structured rejection |
| Error model (proposed) | Stable error codes: MANIFEST_SCHEMA_UNSUPPORTED, MANIFEST_INVALID, PACKAGE_INTEGRITY_MISMATCH, PUBLISHER_MISMATCH, VERSION_INVALID, COMPATIBILITY_UNSATISFIED, PUBLISHER_REVOKED, PACKAGE_PATH_UNSAFE, RESOURCE_LIMIT_EXCEEDED. Errors carry the field or file name, not raw input values, and no secrets. |
| Idempotency (proposed) | Validation reads the package and the current trust state. For the same package digest, Core and API versions and trust state, it returns the same result. Repeating validation of an accepted digest makes no database write; a rejection writes only a redacted audit entry (repeated rejections are not deduplicated; see the audit note below). Staging and quarantine files are written only as controlled private staging under STD-PLG-005 and are removed or quarantined per PLUGIN_PACKAGE_SECURITY.md. |
| Transaction boundary (proposed) | No database write during validation, except the redacted audit record written for a rejected package. Any record of acceptance is written only by the lifecycle operation that consumes the result, inside its own transaction (PC-04 and PC-05). |
| Compatibility (proposed) | The validator supports manifest schema versions it declares. Adding a new manifest version does not change the result for an existing digest. |
| Test reference (proposed) | Test case specification PC01-T01 to PC01-T17 below. Specification only; no test code exists yet. |

Open for review:
- The error codes above are proposals. The source does not define them.
- The idempotency and transaction rules are proposals consistent with the source constraint "no package code execution".

### PC-01 test case specification (proposed)

Each case is specified only. A case passes when the validator returns the stated result and writes nothing outside the allowed staging and audit paths. Test code is out of scope for this draft; names here are identifiers for the later execution prompt.

| ID | Input condition | Expected result | Error code | Trace |
|---|---|---|---|---|
| PC01-T01 | Valid package, digest matches inventory, publisher trusted, manifest valid, compatible Core and API | Accepted result bound to the package digest | none | FR-PLUGIN-002, FR-PLUGIN-003 |
| PC01-T02 | Manifest schema_version not in the supported list | Rejected | MANIFEST_SCHEMA_UNSUPPORTED | FR-PLUGIN-002 |
| PC01-T03 | Manifest with unknown top-level field, duplicate key, or malformed JSON | Rejected, no partial parse | MANIFEST_INVALID | FR-PLUGIN-002 |
| PC01-T04 | Manifest contains executable PHP, JavaScript or SQL in metadata | Rejected; no code runs | MANIFEST_INVALID | STD-PLG-002 |
| PC01-T05 | Archive file content differs from the inventory digest | Rejected | PACKAGE_INTEGRITY_MISMATCH | FR-PLUGIN-003 |
| PC01-T06 | Manifest publisher_id does not match trusted package evidence | Rejected even if manifest claims are valid | PUBLISHER_MISMATCH | FR-PLUGIN-003 |
| PC01-T07 | package_version is not valid SemVer 2.0.0 | Rejected | VERSION_INVALID | FR-PLUGIN-002 |
| PC01-T08 | core_compatibility range excludes the installed Core or API version | Rejected | COMPATIBILITY_UNSATISFIED | FR-PLUGIN-002 |
| PC01-T09 | core_compatibility is empty or unbounded (proposed rule) | Rejected | MANIFEST_INVALID (to confirm) | FR-PLUGIN-002 |
| PC01-T10 | Accepted package digest validated twice with unchanged Core, API and trust state | Identical accepted result; no database row change | none | FR-PLUGIN-003 |
| PC01-T11 | Same digest validated after the publisher is revoked in the trust store | Rejected; result changes, as trust state is an input | PUBLISHER_REVOKED | STD-PLG-004 |
| PC01-T12 | Error payload for each case above | Contains field or file name only; no raw input values, secrets or stack traces | all codes | docs/standards/SECRETS_LOGGING_AND_AUDIT_STANDARDS.md |
| PC01-T13 | Archive with path traversal, symlink, duplicate or case-colliding entries | Rejected in private staging; live root untouched | PACKAGE_PATH_UNSAFE | STD-PLG-005 |
| PC01-T14 | Missing required dependency declared in manifest | PC-01 does not resolve dependencies; the case is passed to PC-03 and PC-01 records no acceptance of dependency state | none (PC-03 owns the error) | STD-PLG-003 |
| PC01-T15 | Malformed dependency declaration (for example a non-canonical plugin ID or an empty version range) | Rejected before any dependency is resolved | MANIFEST_INVALID | STD-PLG-002 |
| PC01-T16 | Archive or manifest exceeding a bounded size, entry count or nesting depth (limits pending OD-024) | Rejected before extraction completes; partial staging removed | RESOURCE_LIMIT_EXCEEDED | STD-PLG-005 |
| PC01-T17 | Archive containing a file that is not declared in the package inventory, or an unexpected executable file | Rejected in private staging; live root untouched | PACKAGE_INTEGRITY_MISMATCH (to confirm) | STD-PLG-005; PLUGIN_PACKAGE_SECURITY.md (declared inventory check) |

Open for review:
- Error codes marked "(to confirm)" are not yet assigned to a case by the source; the reviewer must confirm the mapping.
- Owner decision (2026-12-15): PC01-T14 stays in PC-01 as a hand-off case; the missing-dependency outcome belongs to PC-03. Malformed dependency declarations are tested in PC01-T15.
- Citation conflict (resolved by owner, 2026-12-15): docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md line 3 states "Exact archive limits, signature formats and publisher policy remain open under OD-018." This draft cites OD-024 for archive and capacity limits, because OD-018 is publisher trust policy (OPEN_REQUIREMENTS_DECISIONS.md). PLUGIN_PACKAGE_SECURITY.md line 3 now cites OD-024 for archive limits and OD-018 for publisher policy.
- OD-018 governs trust for PC01-T06 and PC01-T11.
- Repeated rejections write one redacted audit row per attempt. The validation result is the same, but audit rows are not deduplicated; owner decision (chat, 2026-12-15): one row per attempt is kept as the audit trail.
- PC01-T13 relies on STD-PLG-005 (private staging). Real archive handling is not implemented, so this case is a requirement, not evidence.
- Case-level traces (T04 to STD-PLG-002, T11 to STD-PLG-004, T12 to the secrets and logging standard, T13 to STD-PLG-005) differ from the PC-level trace that section 6 sets as STD-PLG-001 (Source B). They are case-level traces for this test set, not a change to the PC-level trace.
- Matrix requirement for PC-01 ("positive and rejected or missing dependency"): T14 covers the missing-dependency boundary only as a hand-off to PC-03. The rejected or missing-dependency outcome is therefore not tested for PC-01. Owner decided that the missing-dependency outcome belongs to PC-03, so this PC-01 requirement stays unmet (see T14 note above).
- Error codes for a revoked publisher, unsafe paths and resource-limit breaches are proposed (PUBLISHER_REVOKED, PACKAGE_PATH_UNSAFE, RESOURCE_LIMIT_EXCEEDED; recorded in DECISION_REGISTER.md as DEC-063, 2026-12-15). They need reviewer confirmation. The source describes these outcomes but does not name them, and numeric limits remain open under OD-024 (capacity targets).
- Fixtures: T01 and T05 name no concrete fixture package or expected error payload. A fixture spec is needed before execution.

## 4. Contracts PC-02 to PC-28 (deliverable 2, table form of the section 3 attributes)

Source columns (contract, owner, consumer, obligation, applies, constraint, trace) are copied from PLUGIN_EXTENSION_CONTRACTS.md. The last five columns (error codes, idempotency, transaction, test reference, compatibility) are proposals. STD-PLG trace mapping is in section 6; the owner decision there is that Source B governs. The Input and Output rows of section 3 are specified for PC-01 only.

| PC | Contract | Owner | Consumer | Obligation | Applies | Constraint | Trace | Error codes (proposed) | Idempotency (proposed) | Transaction boundary (proposed) | Test reference (proposed) | Compatibility (proposed) |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| PC-02 | Registry discovery | Plugin Management | Core and installed plugins | Resolve available contribution metadata | Required | No authorization from discovery; generation checks | FR-PLUGIN-011, FR-PLUGIN-013 | DISCOVERY_SOURCE_INVALID, MANIFEST_UNREADABLE | Read-only; same inputs give the same registry view | No write; cache invalidation only through the lifecycle commit | Discovery fixture set and a check that discovery never grants access | Discovery output is versioned with the Core and API version; unsupported metadata is skipped with a warning, not accepted. |
| PC-03 | Dependency resolver | Plugin Management | Operations and dispatch | Evaluate required/optional capabilities | Required | Block unsafe dependency or conflict | FR-PLUGIN-005 | DEPENDENCY_UNSATISFIED, DEPENDENCY_CYCLE, CONFLICT_PRESENT | Pure function of the registry snapshot and Core version | No write; result consumed by PC-04 inside its transaction | Cycle, missing, conflicting and optional-absent fixtures | Evaluates against the Core version and the installed registry snapshot; a rule change requires a new resolver version. |
| PC-04 | Lifecycle authority | Plugin Management | Administrators | Authorize and coordinate state transitions | Required | Separate scoped powers and explicit purge | FR-PLUGIN-004, FR-PLUGIN-008 | LIFECYCLE_TRANSITION_DENIED, STATE_CONFLICT, PURGE_NOT_CONFIRMED | A repeated transition to the current state is a no-op with an audit note | Each transition is one transaction under the authorization guard (PHY-04); plugin lifecycle locking is deferred to PL-01 | State-machine tests and a purge-confirmation test | Transition rules are versioned with the lifecycle state set; unknown states are rejected. |
| PC-05 | Migration coordinator | Plugin Management | Lifecycle and plugin owners | Order migration evidence and recovery | Optional for data-owning plugins | Trusted migration only; preserve owner boundaries | FR-PLUGIN-006, FR-PLUGIN-007 | MIGRATION_CHECKSUM_MISMATCH, MIGRATION_ORDER_INVALID, MIGRATION_FAILED | Migrations are applied once by stable key; rerun checks checksum and skips | Each migration in its own transaction where the engine allows; failure records evidence and stops | Ordering, checksum and failure-recovery tests | Migration keys are stable across plugin versions; a changed checksum for an applied key is a conflict, not an update. |
| PC-06 | Route contribution | Core HTTP | Plugin and SPA | Validated owner-prefixed routes | Optional | Server middleware, CSRF and policy | FR-API-001, FR-PERM-005 | ROUTE_PREFIX_INVALID, ROUTE_COLLISION | Registering the same route twice with the same owner is a no-op | No database write | Prefix collision and CSRF-on-write tests | Route prefixes are owner-qualified and stable; a changed prefix is a breaking change. |
| PC-07 | Permission contribution | Permission Management | Plugin and authorization | Declare stable capability definitions | Optional | No permission auto-grants or protected Core names | FR-PERM-001, FR-PERM-005 | CAPABILITY_RESERVED, CAPABILITY_DUPLICATE | Declaration is idempotent for the same definition | Definitions are stored separately from assignments; no automatic grant | Reserved-name and no-auto-grant tests | Capability keys are stable; renaming is a breaking change needing a new key and a migration note. |
| PC-08 | Scope provider | Permission Management | Plugin owners and policies | Resolve typed owned resources | Optional | Missing required resolver denies safely | FR-PERM-005, FR-BRANCH-007 | SCOPE_RESOLVER_MISSING, SCOPE_RESOURCE_UNKNOWN | Same resource and scope give the same decision | Read within the request; no write | Missing-resolver denial and unrelated Core continuity tests | Scope resolver contract version is declared; an unsupported version denies access. |
| PC-09 | Menu contribution | Menu Management | Admin shell | Publish namespaced eligible navigation | Optional | Visibility never grants access | FR-MENU-001, FR-MENU-002 | MENU_ITEM_INVALID, MENU_NAMESPACE_CONFLICT | Projection is recomputed from the same inputs | Read only; each action still authorized on the server | Hidden-link-still-403 test | Menu item keys are stable across versions; visibility rules are versioned with the API. |
| PC-10 | Setting definition | System Settings | Plugins and administration | Validate typed owner-scoped settings | Optional | Protect secrets and required license terms | FR-SET-001 | SETTING_TYPE_INVALID, SETTING_SECRET_EXPOSED | Setting write with the same value is a no-op | Write inside the owner transaction; secret fields excluded from responses | Type validation and secret-redaction tests | Setting definitions are versioned; a type change requires a migration rule. |
| PC-11 | CRUD resource/action | CRUD Engine | Resource owners and SPA | Register definitions and owner handlers | Optional | Scope each object, field and bulk write | FR-CRUD-001, FR-CRUD-002 | CRUD_DEFINITION_INVALID, CRUD_HANDLER_MISSING | Definition registration is idempotent | Bulk writes in one transaction per batch with per-row scope check | Per-row scope and bulk-partial-failure tests | Definition contract version is declared; unsupported definition versions are rejected at registration. |
| PC-12 | Domain event | Core event boundary | Publisher and subscriber | Notify of committed domain facts | Optional | Redaction, availability and actor context | FR-AUDIT-001 | EVENT_PAYLOAD_INVALID, EVENT_SUBSCRIBER_UNAVAILABLE | Subscribers receive each committed event at least once and must be idempotent | Events are dispatched after commit, never before | Post-commit dispatch and redaction tests | Event payload schema is versioned; subscribers declare the versions they accept. |
| PC-13 | Extension hook | Owning application service | Registered plugin | Evaluate bounded synchronous extension | Optional | Validate response and never override mandatory policy | FR-PLUGIN-011 | HOOK_RESPONSE_INVALID, HOOK_TIMEOUT | Hook result is validated before use; a rerun gives the same result for the same input | Hook runs inside the owner transaction only when read-only | Mandatory-policy-not-overridden test | Hook contract version is declared; a response that does not match the version is rejected. |
| PC-14 | Service capability | Owning Core or plugin service | Declared consumer | Use a versioned operation interface | Optional | Authorize operation and resource | FR-PLUGIN-005 | CAPABILITY_VERSION_UNSUPPORTED, CAPABILITY_UNAVAILABLE | Versioned call returns the same result for the same version | Inherits the caller transaction | Version-mismatch and unauthorized-call tests | Each capability operation has a version; calls to an unsupported version fail closed. |
| PC-15 | Background job | Owning Core service | Plugin worker | Run retryable deferred operation | Optional | Reauthorize and validate eligibility at execution | FR-PERM-005 | JOB_AUTHORITY_REVOKED, JOB_RETRY_EXHAUSTED | Job carries a stable key so a retry does not duplicate effects | Authority is checked inside the job transaction (see SEC-01 scenario S-022) | Revoked-authority-before-run test | Job payload schema is versioned; a job with an unsupported payload version is not executed. |
| PC-16 | Schedule contribution | Core scheduler | Plugin runner | Run bounded authorized periodic task | Optional | Explicit service authority and concurrency guard | NFR-DEPLOY-001 | SCHEDULE_OVERLAP, SCHEDULE_AUTHORITY_MISSING | A run that finds the previous run active is skipped | Concurrency guard by lock or lease | Overlap-skip test | Schedule definitions are versioned; a changed schedule takes effect only at the next lifecycle commit. |
| PC-17 | Frontend page and asset | Core admin shell | Plugin and page resolver | Resolve page, layout and compiled asset revisions | Optional; DEC-014 gate | Authorized page data and validated assets | FR-SPA-006 | ASSET_REVISION_UNKNOWN, PAGE_NOT_AUTHORIZED | Page resolution is a pure read | No write; blocked until DEC-014 mechanism is approved | Blocked-until-DEC-014 check; asset validation tests | Asset revision is part of the contract; a page requests only a revision it supports. |
| PC-18 | License verifier | License Management | Lifecycle, plugin dispatch and client admin | Apply issuer evidence and current entitlement | Required when licensing applies | No self-issue, valid scope and time | FR-LICENSE-002, FR-LICENSE-004 | LICENSE_SIGNATURE_INVALID, LICENSE_EXPIRED, LICENSE_SCOPE_MISMATCH | Verification is a pure read of evidence and current time | No write during verification; issuance is a separate owner flow | Self-issue, expired and wrong-scope tests | Issuer evidence format is versioned; unsupported formats are rejected. |
| PC-19 | Entitlement definition and gate | License Management | Registry, policy and plugin owners | Validate registered limits and enforce optional restrictions | Optional definition; mandatory when applicable | Missing required data denies and preserves history | FR-ENT-001, FR-ENT-002 | ENTITLEMENT_DATA_MISSING, ENTITLEMENT_LIMIT_REACHED | Gate result is a pure read of the current entitlement | Quota decrement in its own transaction (ENT-01) | Missing-data-denies and history-preserved tests | Entitlement definitions are versioned; a removed entitlement keeps its history. |
| PC-20 | Locale catalog | Localization | Plugin pages and services | Publish owner namespace and fallback | Optional | Encode rendered values | FR-I18N-001 | LOCALE_KEY_INVALID, LOCALE_FALLBACK_MISSING | A catalog lookup with the same key and locale returns the same text | No write | Fallback and output-encoding tests | Locale keys are stable; a removed key falls back to the default locale. |
| PC-21 | Media reference | Media Management | Plugin resource owner | Private file ownership and access | Optional | Validate uploads and authorize retrieval | FR-MEDIA-001 | MEDIA_TYPE_REJECTED, MEDIA_ACCESS_DENIED | Retrieval is a pure authorized read | Upload record in the owner transaction; file stored privately | Upload-validation and per-download-authorization tests | Media reference format is versioned; stored references stay readable across compatible versions. |
| PC-22 | Notification contribution | Notification Management | Plugin business service | Validate message and recipient | Optional | Redact payload and scope audience | FR-NOTIFY-001 | NOTIFICATION_RECIPIENT_INVALID, NOTIFICATION_PAYLOAD_REDACTED | Sending the same notification key twice sends once | Outbox record in the owner transaction | Audience-scope and redaction tests | Notification payload schema is versioned; unsupported versions are rejected. |
| PC-23 | Dashboard widget | Administration Dashboard | Plugin UI | Register reusable authorized widget | Optional | Scope queries and cached data | FR-DASH-001 | WIDGET_DEFINITION_INVALID, WIDGET_DATA_UNAUTHORIZED | Registration is idempotent | Read only; cache keyed by actor and scope | Scoped-query and cache-key tests | Widget definition contract version is declared; an unsupported widget is hidden, not broken. |
| PC-24 | Theme contribution | Theme Management | Plugin UI and later public theme | Use published surfaces and metadata | Optional and public scope deferred | No executable theme configuration or auth bypass | FR-THEME-001 | THEME_METADATA_INVALID, THEME_EXECUTABLE_REJECTED | Metadata validation is a pure function | No write; public scope deferred (PUB-D) | No-executable-config test | Theme metadata schema is versioned; public scope is deferred (PUB-D). |
| PC-25 | API contribution | API Foundation | Plugin service | Expose authorized versioned endpoint | Optional | Validate and rate-limit when applicable | FR-API-001 | API_VERSION_UNSUPPORTED, API_RATE_LIMITED | Same request key returns the same response within the version | Inherits request transaction | Version and rate-limit tests | API version is part of the path or header; a published version is never changed in place. |
| PC-26 | Transfer profile | Import and Export | Plugin data owner | Register controlled import/export operations | Optional | Scope each row and protect files | FR-IO-001 | TRANSFER_ROW_OUT_OF_SCOPE, TRANSFER_FILE_UNSAFE | Import of the same batch key is applied once | Each batch in its own transaction | Row-scope and file-safety tests | Transfer profile format is versioned; unsupported profiles are refused. |
| PC-27 | Audit evidence | Audit Logs | Lifecycle, licensing and business owners | Record redacted decisions and outcomes | Required for privileged lifecycle | No secrets or unauthorized reads | FR-AUDIT-001, FR-AUDIT-003 | AUDIT_CONTEXT_REJECTED, AUDIT_SECRET_KEY | Recording the same correlation key twice keeps one record | Audit write in the same transaction as the decision it records; fail closed if it cannot be written | Allow-list and secret-rejection tests (AuditContextPolicy) | Audit record schema is versioned; older records stay readable. |
| PC-28 | Health and recovery evidence | Health and Update Management | Lifecycle administrator | Report restricted readiness and recovery evidence | Required for applicable lifecycle gates | Redact diagnostics and verify approved restore path | FR-HEALTH-001, FR-PLUGIN-007 | HEALTH_EVIDENCE_REDACTED, RESTORE_PATH_UNVERIFIED | Health read is idempotent | Read only; restore verification is a separate approved operation | Redaction and restore-path-verification tests | Health evidence schema is versioned; restore-path versions must match the backup version. |

### Missing-dependency cases (proposed, one per contract PC-02 to PC-28)

Each row is a specification only. The matrix requires a rejected or missing-dependency outcome for every PC. These rows cover PC-02 to PC-28; PC-01 is covered only by PC01-T14 and PC01-T15, so its matrix requirement stays unmet (see section 3). The proposed code REQUIRED_DEPENDENCY_MISSING is one shared code for all 27 rows (proposed, not in the source); a per-contract code would be needed only if a reviewer asks for one.

| PC | Contract | Expected outcome when a required dependency is missing | Error code |
|---|---|---|---|
| PC-02 | Registry discovery | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-03 | Dependency resolver | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-04 | Lifecycle authority | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-05 | Migration coordinator | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-06 | Route contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-07 | Permission contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-08 | Scope provider | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-09 | Menu contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-10 | Setting definition | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-11 | CRUD resource/action | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-12 | Domain event | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-13 | Extension hook | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-14 | Service capability | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-15 | Background job | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-16 | Schedule contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-17 | Frontend page and asset | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-18 | License verifier | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-19 | Entitlement definition and gate | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-20 | Locale catalog | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-21 | Media reference | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-22 | Notification contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-23 | Dashboard widget | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-24 | Theme contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-25 | API contribution | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-26 | Transfer profile | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-27 | Audit evidence | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |
| PC-28 | Health and recovery evidence | Required dependency missing: operation rejected with a structured error, no partial state written | REQUIRED_DEPENDENCY_MISSING (proposed) |

## 5. Not in this draft

Exclusions carried from PL_D01_SCOPE.md section 3:

- No executable contract or mechanism approval. The roadmap does not approve dynamic loading or any mechanism (DEC-014 stays open; POC-RUN, POC-DEC and SPA-EXT stay blocked).
- No plugin code, plugin migration, registry table, or lifecycle implementation (PL-01 to PL-06 stay out).
- No change to protected security documents, and no change to the accepted DES-01 schema record.
- No acceptance of PL-01 or of any plugin table.
- No acceptance by the assistant. Acceptance is recorded only from the owner's words.

Open items that are not exclusions, still to be decided or completed before acceptance:

- Exact numeric limits (size, depth, count) and cryptographic formats remain pending evidence and approval.
- Test implementation is not part of this draft; test references are specifications (section 3), not test code.
- Independent review of this draft by an AI reviewer agent is a next step, and owner acceptance follows it. The whole-draft review (2026-12-15) returned NOT READY; its open findings are listed in this section.
- PC-17 is specified as a contract shape only. Any asset-revision behaviour stays gated by DEC-014.
- PC01-T09 keeps MANIFEST_INVALID marked "(to confirm)" until a reviewer confirms it.
- The PC-02 to PC-28 missing-dependency rows use the proposed code REQUIRED_DEPENDENCY_MISSING (section 4); reviewer confirmation and owner decision remain open.
- Reviewer confirmation is needed for PUBLISHER_REVOKED, PACKAGE_PATH_UNSAFE and RESOURCE_LIMIT_EXCEEDED (recorded as DEC-063).
- PC-02 and PC-05 stay Later (owner decision, 2026-12-15); the sequencing note is in PL_D01_SCOPE.md.
- Test references for PC-02 to PC-28 are descriptions. Identifiers (PC01-T01 style) are to be written with the first implementation (owner decision, 2026-12-15).
- Manifest field status: the section 2 table has a Status column (owner decision, 2026-12-15).

## 6. Deliverable 3: STD-PLG trace mapping

Two sources exist in docs/standards/STANDARDS_TRACEABILITY_MATRIX.md and both are shown. Source A: the FR IDs cited in each PC row, looked up in the FR table (STD-PLG entries). Source B: the matrix own PC-01..PC-28 table. The threat column comes from Source B. AGENTS.md requires conflicts to be reported for resolution, not chosen silently; the owner resolved them as stated below. The 8 conflict rows were decided by the owner (Source B governs, 2026-12-15); the FR-table alignment is a follow-up.

A "none" in Source A means the FR row lists no STD-PLG entry; it does not mean no standard applies. Non-PLG standards for each PC are listed in the matrix PC table.

Verification record: a PowerShell cross-check parsed both sources from the matrix and the contracts table. Result: 20 rows agree (no STD-PLG on either side) and 8 conflict, as shown below. The 27 PC rows in section 4 were compared with the source in the same PowerShell cross-check (method: parse the trace column of PLUGIN_EXTENSION_CONTRACTS.md and the FR and PC tables of the matrix; compare copied text exactly). No independent review record is held in the repository yet; that record is pending.

| PC | FR trace (source) | Source A: STD-PLG via FR rows | Source B: STD-PLG in PC table | Threat (matrix PC table) | Status |
|---|---|---|---|---|---|
| PC-01 | FR-PLUGIN-002, FR-PLUGIN-003 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | STD-PLG-001 | PT-01 | Owner decision 2026-12-15: Source B governs |
| PC-02 | FR-PLUGIN-011, FR-PLUGIN-013 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | STD-PLG-001 | PT-01 | Owner decision 2026-12-15: Source B governs |
| PC-03 | FR-PLUGIN-005 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | STD-PLG-001 | PT-01 | Owner decision 2026-12-15: Source B governs |
| PC-04 | FR-PLUGIN-004, FR-PLUGIN-008 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | STD-PLG-001 | PT-01 | Owner decision 2026-12-15: Source B governs |
| PC-05 | FR-PLUGIN-006, FR-PLUGIN-007 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | none | TH-DAT-001 | Owner decision 2026-12-15: Source B governs |
| PC-06 | FR-API-001, FR-PERM-005 | none | none | TH-ACZ-001 | sources agree |
| PC-07 | FR-PERM-001, FR-PERM-005 | none | none | TH-ACZ-001 | sources agree |
| PC-08 | FR-PERM-005, FR-BRANCH-007 | none | none | TH-ACZ-001 | sources agree |
| PC-09 | FR-MENU-001, FR-MENU-002 | none | none | TH-FRO-001 | sources agree |
| PC-10 | FR-SET-001 | none | none | TH-ACZ-001 | sources agree |
| PC-11 | FR-CRUD-001, FR-CRUD-002 | none | none | TH-ACZ-001 | sources agree |
| PC-12 | FR-AUDIT-001 | none | none | TH-ACZ-001 | sources agree |
| PC-13 | FR-PLUGIN-011 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | STD-PLG-001 | PT-01 | Owner decision 2026-12-15: Source B governs |
| PC-14 | FR-PLUGIN-005 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | none | TH-DAT-001 | Owner decision 2026-12-15: Source B governs |
| PC-15 | FR-PERM-005 | none | none | TH-ACZ-001 | sources agree |
| PC-16 | NFR-DEPLOY-001 | none | none | TH-ACZ-001 | sources agree |
| PC-17 | FR-SPA-006 | none | none | TH-FRO-001 | sources agree |
| PC-18 | FR-LICENSE-002, FR-LICENSE-004 | none | none | PT-10 | sources agree |
| PC-19 | FR-ENT-001, FR-ENT-002 | none | none | PT-10 | sources agree |
| PC-20 | FR-I18N-001 | none | none | TH-FRO-001 | sources agree |
| PC-21 | FR-MEDIA-001 | none | none | TH-OPE-001 | sources agree |
| PC-22 | FR-NOTIFY-001 | none | none | TH-OPE-001 | sources agree |
| PC-23 | FR-DASH-001 | none | none | TH-FRO-001 | sources agree |
| PC-24 | FR-THEME-001 | none | none | TH-FRO-001 | sources agree |
| PC-25 | FR-API-001 | none | none | TH-OPE-001 | sources agree |
| PC-26 | FR-IO-001 | none | none | TH-DAT-001 | sources agree |
| PC-27 | FR-AUDIT-001, FR-AUDIT-003 | none | none | TH-OPE-001 | sources agree |
| PC-28 | FR-HEALTH-001, FR-PLUGIN-007 | STD-PLG-001, STD-PLG-004, STD-PLG-006 | none | TH-OPE-001 | Owner decision 2026-12-15: Source B governs |

Summary: 20 rows where sources agree; 8 rows decided. Owner decision (2026-12-15): Source B, the matrix PC table, governs the STD-PLG trace for PC-01..PC-28. Follow-up (not done here, needs its own approval): align the FR-PLUGIN rows in STANDARDS_TRACEABILITY_MATRIX.md to Source B, except FR-PLUGIN-005, which is excepted as recorded below. The FR table still lists STD-PLG-001, 004 and 006 on the rows that are not excepted. FR-PLUGIN-001, 009, 010 and 012 also list STD-PLG entries, but no PC row traces to them, so Source B gives them no target; they are not aligned by this follow-up and need owner direction.

Exception record (owner decision, 2026-12-15): FR-PLUGIN-005 is shared by PC-03 (Source B STD-PLG-001) and PC-14 (no STD-PLG). The FR table is kept unchanged; these two PC-level values are recorded as exceptions to that FR row.

## 7. Release phase (owner answer to Q1, given in chat on 2026-12-15)

Owner answer (recorded in PL_D01_SCOPE.md section 7, 2026-12-15): specify all 28 contracts now. Contracts outside the first release are marked "Later", not removed. The phase targets come from ARCHITECTURE_AND_DECISION_TRACEABILITY.md (PC to PL mapping). First release (PL-01 to PL-03) needs PC-01, PC-03 and PC-04, because those map to PL-02, PL-01 and PL-03.

| PC | Contract | Target phase (roadmap) | Release status |
|---|---|---|---|
| PC-01 | Package validation | PL-02 | First release (PL-01 to PL-03) |
| PC-02 | Registry discovery | PL-06 | Later |
| PC-03 | Dependency resolver | PL-01 | First release (PL-01 to PL-03) |
| PC-04 | Lifecycle authority | PL-03 | First release (PL-01 to PL-03) |
| PC-05 | Migration coordinator | PL-04 | Later |
| PC-06 | Route contribution | PL-06 | Later |
| PC-07 | Permission contribution | PL-06 | Later |
| PC-08 | Scope provider | PL-06 | Later |
| PC-09 | Menu contribution | PL-06 | Later |
| PC-10 | Setting definition | PL-06 | Later |
| PC-11 | CRUD resource/action | CRUD-B | Later |
| PC-12 | Domain event | PL-06 | Later |
| PC-13 | Extension hook | PL-06 | Later |
| PC-14 | Service capability | PL-06 | Later |
| PC-15 | Background job | PL-06 | Later |
| PC-16 | Schedule contribution | PL-06 | Later |
| PC-17 | Frontend page and asset | PL-D01 to POC-PREP to POC-RUN to POC-DEC to SPA-EXT (DEC-014 gate) | Later |
| PC-18 | License verifier | LIC-V | Later |
| PC-19 | Entitlement definition and gate | ENT-01 | Later |
| PC-20 | Locale catalog | MOD-02 | Later |
| PC-21 | Media reference | MOD-01 | Later |
| PC-22 | Notification contribution | MOD-01 | Later |
| PC-23 | Dashboard widget | PL-06 | Later |
| PC-24 | Theme contribution | PL-06 | Later |
| PC-25 | API contribution | API-01 | Later |
| PC-26 | Transfer profile | MOD-02 | Later |
| PC-27 | Audit evidence | PL-06 | Later |
| PC-28 | Health and recovery evidence | PL-06 | Later |

Note: PC-02 (PL-06) and PC-05 (PL-04) are Later, even though PC-01, PC-03 and PC-04 are in the first release. Both are still specified now, because the owner answer requires all 28 contracts; they are deferred only for release, not for specification. Release status does not change any contract text in sections 3 and 4.
