# Plugin Database Architecture

Core owns registry and approved shared extension metadata. Plugins own their business tables, schema evolution and retention. Reserve a collision-safe namespace mapped to the stable plugin identifier. Core tables must not require optional plugin records. Prefer stable service references at cross-plugin boundaries and optional one-way FKs to durable Core owners only when availability and deletion policy are defined.

Registry entries distinguish stable identity, version provenance, technical lifecycle and licensing applicability. A version-owned dependency declaration refers to the stable target key even before the target is installed. Resolve compatibility and availability independently. No fixed plugin list. Namespaced typed definitions and retired metadata allow safe history. A missing required dependency fails safely.

Track plugin migration package/version, stable migration identity, checksum, attempts, results and evidence independently from Core framework migration bookkeeping. The proposed ledger records attempts rather than promising atomic DDL rollback. Installer, exact namespace derivation, signature format, migration trust, state machine, and registry contracts remain PSD-006. A failed attempt prevents treating the new schema or plugin as operational until verified repair. On reinstall validate retained migration history and data compatibility before enabling. Ordinary uninstall preserves business rows, references and evidence. Explicit purge uses governance and dependency checks.

