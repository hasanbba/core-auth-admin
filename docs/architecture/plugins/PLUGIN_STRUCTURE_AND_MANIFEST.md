# Plugin Structure and Manifest

## Conceptual layout

| Context | Proposed layout and ownership |
|---|---|
| Developer source | Manifest and source; optional backend, migrations, contribution definitions, translations, frontend source, tests and docs. Use Laravel-compatible packaging conventions where appropriate. |
| Distribution | Root manifest, immutable inventory and integrity evidence; only declared production files and precompiled assets where applicable. Development dependencies remain outside. |
| Installed | Private versioned publisher/plugin/version tree, registry-selected version; no arbitrary package path interpolation. |
| Staging | Private restricted operation-specific staging, outside live and public roots. |
| Publication | Only approved compiled public assets with publisher/plugin/version namespace; no PHP or private metadata in public files. |
| Recovery and retained history | Private recovery evidence and backups separated from installation. Historical identity and retained data metadata survive ordinary uninstall. |

These are logical locations. Actual roots require HTTP exposure and provider verification.

## Identity and namespaces

Propose canonical lowercase publisher-qualified plugin IDs such as `publisher.product`, distinct from mutable display names and versions. Registry reserves Core IDs and rejects cross-publisher impersonation, duplicates and case-fold collisions. PHP namespaces are publisher controlled but validated against the active mapping. Registry owns a collision-safe mapping to bounded database namespace. Route names, permissions, settings, events, features, asset keys, and frontend pages are owner-qualified. Migration identity combines plugin and stable migration key, with checksum evidence. Preserve exact filesystem case across Windows/Linux. Never derive executable or SQL identifiers directly from untrusted input.

## Proposed manifest v1

Counts apply to top-level metadata categories only. Security evidence is checked against trusted package context, not self-asserted manifest statements.

| Field | Required | Type and constraint |
|---|---|---|
| schema_version | Yes | Supported manifest version, strictly parsed |
| plugin_id | Yes | Canonical stable registry identifier |
| display_name | Yes | Bounded plain text |
| publisher_id | Yes | Stable identity matching trusted evidence |
| package_version | Yes | Canonical version with declared precedence rules |
| core_compatibility | Yes | Core application and extension API constraints |
| runtime_compatibility | Yes | PHP, extensions, database and capabilities declarations |
| licensing_applicability | Yes | Explicit required or not required, trusted and verified |
| integrity_ref | Yes | Relative inventory reference bound to package evidence |
| required_dependencies | No | Stable IDs and supported constraints |
| optional_dependencies | No | Stable IDs, constraints and safe omitted behavior |
| conflicts | No | Stable IDs/capabilities and reason |
| contributions | No | Versioned named categories and bounded declarative references |
| backend_entry | No | Approved internal class reference within validated mapping |
| migrations | No | Versioned ordered stable keys, paths and integrity references |
| frontend_assets | No | Compiled asset metadata and contract requirements |
| entitlement_definitions | No | Stable owner-qualified typed definitions |
| scope_definitions | No | Owner-qualified scope kinds and resolver contributions |
| prerequisites | No | Declarative provider capability checks |
| description | No | Bounded plain text |

Strictly validate presence, encoding, size, syntax, types, paths, duplicates, version grammar, reserved identifiers, dependencies, references and applicable licensing. Reject unsupported schema versions, duplicate keys, unknown top-level fields and ambiguous or conflicting security metadata. Any future optional extension area needs its own versioned contract. Metadata must contain no executable PHP, JavaScript or SQL. Keep exact numerical limits and cryptographic formats pending evidence and approval.
