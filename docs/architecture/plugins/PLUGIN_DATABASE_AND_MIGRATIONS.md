# Database Reconciliation and Plugin Migrations

Preserve the accepted PSD-005 documentation and its proposed inventory of 38 tables and 188 columns. DEC-028 approves the dedicated selection direction; DEC-029 approves transactional integrity and ordered locking. Specific physical structures and isolation choices remain proposed. Core owns registry and shared extension records. Plugins own collision-safe physical namespaces, business schema, migration plan and retention. No Core required FK to an optional plugin. Cross-owner use goes through published contracts.

Registry uses proposed plugins, plugin_versions, plugin_dependencies and plugin_migration_history boundaries. Migration identity is stable per plugin and binds version, checksum, ordering and status. Validate ordered trusted migrations against schema and dependency plan before execution. Record attempts and outcomes independently of Laravel's Core ledger. Quarantine drift, mismatched checksum and partial failures. Restore or forward-repair only with approved recovery evidence. Deactivation, expiry and ordinary uninstall retain data. Reinstall must reconcile prior revisions.

## Proposed database amendment candidates

| ID | Responsibility and reuse considered | Remaining gap and recommendation |
|---|---|---|
| DB-A01 | Temporary lifecycle plans and checkpoints might reuse conditional maintenance_operations, migration history and protected audit. | Current design lacks confirmed durable plugin operation identity, phase, idempotency and resumable checkpoints. Evaluate extending the existing operations boundary first. Propose a separate persistence object only if recovery and concurrency evidence warrants it. |
| DB-A02 | Trusted inventory and contribution snapshots may reuse plugin_versions, protected artifacts and registry-derived cache. | Publisher verification, per-version definitions, snapshot generations and provenance may need explicit references. Evaluate structured immutable metadata and cache with recovery validation before new storage. |
| DB-A03 | Registry reconciliation may use audit_events with protected evidence and version metadata. | Repeated mismatch/resolution evidence and expected versus observed generation may need dedicated semantics. Prefer structured audit and existing owner operation tracking unless query or recovery needs justify durable additional data. |

All candidates require separate review and authorization. No schema objects, inventory counts or protected database documents change in PSD-006.
