# Database Architecture

Use a modular monolith with one database per installation and separate test credentials, name and exact-target guards. No cross-client joins or in-database tenancy discriminator are needed in client-owned operational data. A client backup and restore is an installation-scoped operation. Keep private files, issuer material and public assets outside ordinary database records. Administration boundaries are application policy and database privilege separation.

## Approved directions and proposed standards

MariaDB 10.11.16 is the owner-reported reference. InnoDB, utf8mb4 text, installation isolation and UTC instants are approved directions. Existing SQL settings and provider capabilities remain unverified. MySQL compatibility requires a representative tested version. Compare JSON enforcement/storage, check constraints, collation, index-byte limits, DDL transaction behavior, nullable uniqueness and concurrency. Keep access-sensitive relationships relational and verify cross-engine behavior before claiming portability.

Use lowercase snake_case and stable owner namespaces. Table names in the dictionary are proposals. Reserve a collision-safe plugin namespace before a plugin claims physical identifiers. Compact generated integer identities suit local joins. Justify UUID/ULID exceptions for interchange or independently generated IDs and verify Laravel encoding and index cost. Stable public, plugin and feature identities are separate from local keys. Canonical identifier bytes enforce equality independent of display collation. General text uses utf8mb4 with a verified collation. UTC DATETIME precision, exact decimal quota units, bounded strings and typed JSON are proposed. Compare bytes and Unicode normalization explicitly before selecting identifier lengths.

Core-owned records support reusable framework behavior. Core-managed extension records persist approved contributions without requiring ownership of plugin business data. Plugin-owned records belong to independently tracked migrations. Conditional operational records depend on delivery choices. Framework infrastructure belongs to the resolved framework. See [dictionary](DATA_DICTIONARY.md).

## Core module persistence coverage

| Core module | Persistence decision |
|---|---|
| Authentication and Account Management | Canonical identifiers and restricted credential verifiers. Sessions and recovery driver choices concern later security policy. |
| User Management | Stable account and lifecycle state. Preserve legally permitted references. |
| Role Management | Flat explicit roles. Role templates remain optional and require no inheritance storage. |
| Permission Management | Capability, assignment, explicit scope and role grant relationships. |
| Core Super Admin | Shared authorization guard and protected role/capability classification. No standalone privileged account store. |
| Client Administration | Bounded delegation. Installation identity is the deployment boundary. Client settings use typed settings. |
| Administration Dashboard | Derived scoped reads and registered widget metadata. No dashboard fact table. |
| Audit Logs | Protected attributable event evidence and historical references. |
| System Security | Uses identity and audit records and selected runtime security controls. No generic secret or policy table. |
| System Settings | Typed namespaced definitions and scoped values. Deployment secrets stay outside. |
| Plugin Management and Registry | Stable plugin identities, version and dependency records, migration history and optional restriction policy. |
| CRUD Engine | Versioned declarative metadata. Resource records remain with owners. |
| Theme Management | Registry and typed preferences, compiled assets outside database. Public themes deferred. |
| Menu Management | Derived eligible contributions and optional settings. Menu visibility never grants access. |
| Media Management | Authorized asset metadata and private storage references. |
| Notification Management | Recipient and read state. Delivery expansion depends on approved channels. |
| Language and Localization | Catalog files and typed locale preference. No translation store assumed. |
| Import and Export | Conditional job metadata and protected files. Business writes use owner services. |
| Backup and Restore | Conditional maintenance evidence. Backups stored privately outside application records. |
| System Health Monitoring | Derived health read model and protected operational evidence. No time-series store assumed. |
| Update Management | Conditional operation evidence, registry versions and migration history. Recovery gate applies. |
| License Management | Verified terms, activation history, selection and applicable entitlement definitions. |
| API Foundation | Derives resource access from application policy. No token tables before approved integration policy. |
| SEO Foundation | Owner public metadata when needed. Private authorization applies independently of indexing. |

Framework migrations, optional database sessions, jobs, failed jobs and cache depend on resolved Laravel drivers and host controls. Only a conditional migration ledger is proposed. Do not introduce parallel custom framework tables for services that a selected driver already supplies.


Design state: no database object exists as a result of PSD-005. See [future validation](DATABASE_VALIDATION_PLAN.md) for host and runtime gates.
