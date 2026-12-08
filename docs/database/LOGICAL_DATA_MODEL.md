# Logical Data Model

Use normalized owner data and explicit relations for identity claims, role memberships, plugin versions and dependencies, commercial history and effective selection, and branch memberships. Separate immutable or append-oriented evidence from mutable projections. JSON holds typed extension metadata and authenticated commercial snapshots as appropriate. It does not determine FK targets or replace permission assignments. Dashboard and health are scoped derived reads. Entitlement usage is an intentional transactionally maintained projection coupled to unique usage events for retry safety.

## Domain tables and rules

- **Authentication and Account Management:** `account_identifiers`, `account_passwords`. Reservation is separate from operational account status.
- **User Management:** `users`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Role Management:** `roles`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Permission Management:** `permissions`, `role_permissions`, `resource_scopes`, `role_assignments`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Core Super Admin:** `authorization_guard`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Client Administration:** `admin_delegations`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Plugin Management and Registry:** `plugins`, `plugin_versions`, `plugin_dependencies`, `plugin_migration_history`, `plugin_restriction_policies`, `plugin_restriction_entries`. Owner service coordinates lifecycle, authorization, retention and audit.
- **License Management:** `license_records`, `license_verifications`, `license_activations`, `license_selections`, `entitlement_definitions`, `license_entitlements`, `entitlement_usage`, `entitlement_usage_events`. History survives replacement and expiry.
- **Optional Branch Management:** `branch_hierarchy_guard`, `branches`, `branch_codes`, `branch_memberships`, `branch_primary_memberships`. Optional plugin with one-way references to Core.
- **CRUD Engine:** `crud_definitions`. Owner service coordinates lifecycle, authorization, retention and audit.
- **System Settings:** `setting_definitions`, `setting_values`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Audit Logs:** `audit_events`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Media Management:** `media_assets`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Notification Management:** `notifications`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Import and Export:** `transfer_jobs`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Update Management:** `maintenance_operations`. Owner service coordinates lifecycle, authorization, retention and audit.
- **Laravel framework:** `migration_ledger`. Owner service coordinates lifecycle, authorization, retention and audit.

Core scope targets and late-bound dependency targets use typed, stable application-resolved references with explicit unavailability semantics. Restrict destructive deletion across owners. For optional policy values, distinguish unset from configured empty or zero. Purposeful snapshots retain historical identity without reconstructing it from mutable display names. See [constraints](DATABASE_CONSTRAINTS_AND_INDEXES.md) and [dictionary](DATA_DICTIONARY.md).

