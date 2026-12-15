# Plugin Manifest v1 and Contract Specification (PL-D01 working draft)

Status: WORKING DRAFT FOR INDEPENDENT REVIEW. Not accepted. No executable contract, mechanism or plugin code is approved by this document. Exact numeric limits and cryptographic formats remain pending evidence and approval, as stated in PLUGIN_STRUCTURE_AND_MANIFEST.md.

Scope: PL-D01 deliverables 1 (manifest and version specification) and the detailed PC-01 row (deliverable 2, first contract only). PC-02 to PC-28 are not specified here.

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

## 4. Not in this draft

- PC-02 to PC-28 (27 contracts). Each needs the same attributes as section 3.
- Exact numeric limits (size, depth, count) and cryptographic formats.
- Any mechanism approval, including dynamic frontend loading (DEC-014 remains open).
- Test implementation.
