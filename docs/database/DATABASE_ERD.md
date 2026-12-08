# Domain Relational ERDs

Proposed relational references are shown within each domain. Referenced tables outside the domain appear as compact endpoint entities. Each edge represents a dictionary FK. Conditional modules are identified in the dictionary. Generic resolver references, plugin dependency target keys, and issuer identity are application-resolved and deliberately have no FK edge. For a nullable FK a child can have zero or one parent. A non-null FK requires one. The effective selection and primary membership rows are optional; their owner identity is unique.

## Identity

```mermaid
erDiagram
    users {
        i id PK
        v160 display_name
        v24 status
        t created_at
    }
    account_identifiers {
        i id PK
        i user_id FK
        v12 kind
        v254 display_value
        b512 canonical_value
        b512 reserved_value
        v24 status
        t released_at
    }
    users ||--o{ account_identifiers : "user_id"
    account_passwords {
        bigint user_id PK
        v255 password_hash
        t changed_at
    }
    users ||--o| account_passwords : "user_id"
```

## Roles and scopes

```mermaid
erDiagram
    roles {
        i id PK
        v160 role_key
        v24 status
        z protected_flag
    }
    permissions {
        i id PK
        v160 capability_key
        i plugin_id FK
        z protected_flag
        v24 status
    }
    plugins |o--o{ permissions : "plugin_id"
    role_permissions {
        i id PK
        i role_id FK
        i permission_id FK
    }
    roles ||--o{ role_permissions : "role_id"
    permissions ||--o{ role_permissions : "permission_id"
    resource_scopes {
        i id PK
        v160 provider_key
        v80 scope_type
        v160 target_key
        v24 status
    }
    role_assignments {
        i id PK
        i user_id FK
        i role_id FK
        i scope_id FK
        v24 status
        t changed_at
    }
    users ||--o{ role_assignments : "user_id"
    roles ||--o{ role_assignments : "role_id"
    resource_scopes ||--o{ role_assignments : "scope_id"
    authorization_guard {
        i id PK
        i revision
    }
    admin_delegations {
        i id PK
        i actor_user_id FK
        i permission_id FK
        i scope_id FK
        v24 status
    }
    users ||--o{ admin_delegations : "actor_user_id"
    permissions ||--o{ admin_delegations : "permission_id"
    resource_scopes ||--o{ admin_delegations : "scope_id"
```

## Registry and migrations

```mermaid
erDiagram
    plugins {
        i id PK
        v160 plugin_key
        v24 technical_state
        v24 applicability
    }
    plugin_versions {
        i id PK
        i plugin_id FK
        v80 version_label
        b64 package_digest
        v24 registration_state
    }
    plugins ||--o{ plugin_versions : "plugin_id"
    plugin_dependencies {
        i id PK
        i plugin_version_id FK
        v160 target_plugin_key
        v160 version_rule
        z required_flag
    }
    plugin_versions ||--o{ plugin_dependencies : "plugin_version_id"
    plugin_migration_history {
        i id PK
        i plugin_version_id FK
        v160 migration_key
        b64 artifact_digest
        i attempt_number
        v24 outcome
        t recorded_at
    }
    plugin_versions ||--o{ plugin_migration_history : "plugin_version_id"
```

## Commercial history and selection

```mermaid
erDiagram
    license_records {
        i id PK
        i plugin_id FK
        v160 issuer_key
        v160 license_key
        v255 artifact_ref
        j terms
        t received_at
    }
    plugins ||--o{ license_records : "plugin_id"
    license_verifications {
        i id PK
        i license_id FK
        v24 outcome
        t checked_at
        v160 verification_ref
    }
    license_records ||--o{ license_verifications : "license_id"
    license_activations {
        i id PK
        i license_id FK
        i plugin_id FK
        t starts_at
        t ends_at
        t applied_at
        v24 outcome
    }
    license_records ||--o{ license_activations : "license_id"
    plugins ||--o{ license_activations : "plugin_id"
    license_records ||--o{ license_activations : "same owner composite"
    license_selections {
        bigint plugin_id PK
        i activation_id FK
        i revision
    }
    plugins ||--o| license_selections : "plugin_id"
    license_activations |o--o{ license_selections : "activation_id"
    license_activations |o--o{ license_selections : "same owner composite"
```

## Entitlements and restrictions

```mermaid
erDiagram
    entitlement_definitions {
        i id PK
        i plugin_id FK
        v160 feature_key
        v80 definition_version
        v24 value_kind
        j rules
        v24 status
    }
    plugins ||--o{ entitlement_definitions : "plugin_id"
    license_entitlements {
        i id PK
        i license_id FK
        i definition_id FK
        j verified_value
    }
    license_records ||--o{ license_entitlements : "license_id"
    entitlement_definitions ||--o{ license_entitlements : "definition_id"
    entitlement_usage {
        i id PK
        i entitlement_id FK
        v160 subject_key
        v80 period_key
        d used_units
    }
    license_entitlements ||--o{ entitlement_usage : "entitlement_id"
    entitlement_usage_events {
        i id PK
        i usage_id FK
        v160 operation_key
        d delta_units
        t occurred_at
    }
    entitlement_usage ||--o{ entitlement_usage_events : "usage_id"
    plugin_restriction_policies {
        i id PK
        i owner_plugin_id FK
        v160 context_key
        z enabled_flag
    }
    plugins ||--o{ plugin_restriction_policies : "owner_plugin_id"
    plugin_restriction_entries {
        i id PK
        i policy_id FK
        i plugin_id FK
    }
    plugin_restriction_policies ||--o{ plugin_restriction_entries : "policy_id"
    plugins ||--o{ plugin_restriction_entries : "plugin_id"
```

## Optional Branch Management

```mermaid
erDiagram
    branch_hierarchy_guard {
        i id PK
        i revision
    }
    branches {
        i id PK
        i parent_id FK
        v160 label
        v24 status
        i capacity
    }
    branches |o--o{ branches : "parent_id"
    branch_codes {
        i id PK
        i branch_id FK
        b160 canonical_code
        b160 reserved_code
        i current_branch_id
        v160 display_code
        v24 state
    }
    branches ||--o{ branch_codes : "branch_id"
    branch_memberships {
        i id PK
        i branch_id FK
        i user_id FK
        v24 status
        t changed_at
    }
    branches ||--o{ branch_memberships : "branch_id"
    users ||--o{ branch_memberships : "user_id"
    branch_primary_memberships {
        bigint user_id PK
        i membership_id FK
    }
    users ||--o| branch_primary_memberships : "user_id"
    branch_memberships ||--o{ branch_primary_memberships : "membership_id"
    branch_memberships ||--o{ branch_primary_memberships : "same owner composite"
```

## CRUD and settings

```mermaid
erDiagram
    crud_definitions {
        i id PK
        i owner_plugin_id FK
        v160 resource_key
        i revision
        j definition
    }
    plugins |o--o{ crud_definitions : "owner_plugin_id"
    setting_definitions {
        i id PK
        v160 setting_key
        v24 value_kind
        j rules
        i owner_plugin_id FK
    }
    plugins |o--o{ setting_definitions : "owner_plugin_id"
    setting_values {
        i id PK
        i definition_id FK
        v160 context_key
        j value
        t changed_at
    }
    setting_definitions ||--o{ setting_values : "definition_id"
```

## Audit and operations

```mermaid
erDiagram
    audit_events {
        i id PK
        i actor_user_id FK
        v160 actor_ref
        v255 subject_ref
        v160 event_key
        v24 outcome
        v160 correlation_key
        t occurred_at
        j context
    }
    users |o--o{ audit_events : "actor_user_id"
    media_assets {
        i id PK
        i owner_user_id FK
        v255 storage_ref
        v120 media_type
        i byte_count
        v24 status
    }
    users |o--o{ media_assets : "owner_user_id"
    notifications {
        i id PK
        i user_id FK
        v160 notification_key
        j payload
        t created_at
        t read_at
    }
    users ||--o{ notifications : "user_id"
    transfer_jobs {
        i id PK
        i actor_user_id FK
        v160 operation_key
        v24 status
        v255 artifact_ref
        t requested_at
    }
    users ||--o{ transfer_jobs : "actor_user_id"
    maintenance_operations {
        i id PK
        i actor_user_id FK
        v24 operation_kind
        v24 outcome
        v255 evidence_ref
        t occurred_at
    }
    users |o--o{ maintenance_operations : "actor_user_id"
```

## Framework

```mermaid
erDiagram
    migration_ledger {
        i id PK
        v160 migration_key
        i batch_number
    }
```
