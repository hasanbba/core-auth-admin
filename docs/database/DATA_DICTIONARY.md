# Proposed Physical Data Dictionary

All objects below are proposed and unimplemented. Sizes and precision are proposed storage bounds, subject to measured workloads, selected Laravel contracts and the verified compatibility matrix. NULL defaults only where explicitly listed. “Required” means supplied by the owning operation, with no business default. Ordinary surrogate IDs use generated integers. Non-surrogate primary keys reuse their owner references. Use exact comparison for canonical bytes and registry keys. Apply leftmost-prefix checks before adding separate indexes for foreign keys. Relationship deletion defaults to RESTRICT and no update cascades. No destructive cascade is proposed.

Validation conventions apply to every row: validate type, storage bounds, allowed status or kind, authoritative owner, immutable identity, and operation authority before persistence. Timestamps come from an approved UTC clock. JSON is bounded, typed and validated by its owner; it carries no executable logic. Sensitivity and mutability below describe minimum handling and all changes are owner-authorized. Historical evidence is append-oriented except for separately authorized retention and erasure.

| Table | Owning module | Purpose | Ownership | Release candidate | Status |
|---|---|---|---|---|---|
| users | User Management | Stable account and administrative eligibility | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| account_identifiers | Authentication and Account Management | Canonical login identity and reservation history | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| account_passwords | Authentication and Account Management | Restricted password verification state | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| roles | Role Management | Explicit role definitions and protected classification | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| permissions | Permission Management | Explicit capability identity and owning plugin when applicable | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| role_permissions | Permission Management | Explicit grant membership for flat roles | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| resource_scopes | Permission Management | Registered typed scope reference with resolver and stable target identity | Core-managed extension | Foundation / Core and Plugin MVP as applicable | Proposed |
| role_assignments | Permission Management | Role and scope on the same user assignment | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| authorization_guard | Core Super Admin | Installation-wide serialization row and authorization revision | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| admin_delegations | Client Administration | Explicit bounded delegation of a capability within one scope | Core-owned | Core and Plugin MVP | Proposed |
| plugins | Plugin Management and Registry | Stable registry identity retained across technical lifecycle changes | Core-owned | Core and Plugin MVP | Proposed |
| plugin_versions | Plugin Management and Registry | Registered package versions and provenance | Core-owned | Core and Plugin MVP | Proposed |
| plugin_dependencies | Plugin Management and Registry | Version-owned required or optional dependency declaration, including absent targets | Core-managed extension | Core and Plugin MVP | Proposed |
| plugin_migration_history | Plugin Management and Registry | Independently recorded plugin migration attempts with provenance | Core-owned | Core and Plugin MVP | Proposed |
| license_records | License Management | Preserved authenticated client license terms and artifact reference | Core-owned | Commercial Core / before licensed distribution | Proposed |
| license_verifications | License Management | Append-oriented verification evidence and trusted outcome | Core-owned | Commercial Core / before licensed distribution | Proposed |
| license_activations | License Management | Operational activation history and proposed effective interval, separate from terms | Core-owned | Commercial Core / before licensed distribution | Proposed |
| license_selections | License Management | Single selected commercial activation for one plugin in this installation | Core-owned | Commercial Core / before licensed distribution | Proposed |
| entitlement_definitions | License Management | Owner-qualified versioned definitions available through the registry | Core-managed extension | Commercial Core / before licensed distribution | Proposed |
| license_entitlements | License Management | Verified values for optional registered license dimensions | Core-managed extension | Commercial Core / before licensed distribution | Proposed |
| entitlement_usage | License Management | Consumption projection for a scoped entitlement measurement period | Core-managed extension | Commercial Core / before licensed distribution | Proposed |
| entitlement_usage_events | License Management | Idempotent consumption or reversal evidence | Core-managed extension | Commercial Core / before licensed distribution | Proposed |
| plugin_restriction_policies | Plugin Management and Registry | Explicit optional additional plugin restriction mode for its owner context | Core-managed extension | Core and Plugin MVP | Proposed |
| plugin_restriction_entries | Plugin Management and Registry | Selected stable registry references for an enabled restriction | Core-managed extension | Core and Plugin MVP | Proposed |
| branch_hierarchy_guard | Optional Branch Management | Plugin-local serialization boundary for branch topology and affected policy checks | Plugin-owned / optional | Reference Plugin | Proposed |
| branches | Optional Branch Management | Stable branch identity, optional parent and local operational capacity | Plugin-owned / optional | Reference Plugin | Proposed |
| branch_codes | Optional Branch Management | Current and retired branch business aliases with controlled reuse | Plugin-owned / optional | Reference Plugin | Proposed |
| branch_memberships | Optional Branch Management | Authoritative direct user membership and eligibility | Plugin-owned / optional | Reference Plugin | Proposed |
| branch_primary_memberships | Optional Branch Management | Optional primary membership relationship owned by the branch plugin | Plugin-owned / optional | Reference Plugin | Proposed |
| crud_definitions | CRUD Engine | Versioned validated resource metadata with a registered owner service | Core-managed extension | Core and Plugin MVP | Proposed |
| setting_definitions | System Settings | Namespaced typed setting definition and validation policy | Core-managed extension | Foundation / Core and Plugin MVP as applicable | Proposed |
| setting_values | System Settings | Validated override for a canonical owner scope | Core-managed extension | Foundation / Core and Plugin MVP as applicable | Proposed |
| audit_events | Audit Logs | Restricted append-oriented evidence of attributable outcomes | Core-owned | Foundation / Core and Plugin MVP as applicable | Proposed |
| media_assets | Media Management | Authorized private media metadata and opaque storage reference | Core-owned | Core and Plugin MVP | Proposed |
| notifications | Notification Management | User notification state tied to safe application context | Core-owned | Core and Plugin MVP | Proposed |
| transfer_jobs | Import and Export | Conditional import/export execution and protected file evidence | Conditional or deferred | Conditional operational release | Proposed |
| maintenance_operations | Update Management | Conditional update, backup and restore evidence including recovery outcome | Conditional or deferred | Conditional operational release | Proposed |
| migration_ledger | Laravel framework | Conditional framework-owned migration ledger, exact Laravel contract pending | Framework infrastructure / conditional | Foundation / Core and Plugin MVP as applicable | Proposed |

## users

Stable account and administrative eligibility. Ownership: Core-owned. Migration and retention owner: User Management. Requirement or infrastructure basis: FR-USER-001, FR-USER-002, FR-USER-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| display_name | display name | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| created_at | created at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## account_identifiers

Canonical login identity and reservation history. Ownership: Core-owned. Migration and retention owner: Authentication and Account Management. Requirement or infrastructure basis: FR-AUTH-001, FR-AUTH-002, FR-AUTH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: Reserved value equals canonical value until controlled release, then is NULL. Identifier kind follows disjoint namespace policy..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| user_id | user reference | BIGINT UNSIGNED | No | Required | FK users(id) | Index user_id,status | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| kind | kind | VARCHAR(12) | No | Required | — | Unique kind,reserved_value | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| display_value | display value | VARCHAR(254) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| canonical_value | canonical value | VARBINARY(512) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| reserved_value | Uniqueness claim, NULL only after authorized release | VARBINARY(512) | Yes | NULL | — | Unique kind,reserved_value | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | Index user_id,status | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| released_at | released at | DATETIME(6) UTC | Yes | NULL | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |

Integrity: Reserved value equals canonical value until controlled release, then is NULL. Identifier kind follows disjoint namespace policy. The constraints document separates declarative checks from owner transaction checks.

## account_passwords

Restricted password verification state. Ownership: Core-owned. Migration and retention owner: Authentication and Account Management. Requirement or infrastructure basis: FR-AUTH-001, FR-AUTH-002, FR-AUTH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| user_id | user reference | BIGINT UNSIGNED | No | Required | PK; FK users(id) | — | Require existing owner reference | Personal reference | Immutable in ordinary use; exact bound or format subject to verification |
| password_hash | Password verifier hash, restricted access | VARCHAR(255) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| changed_at | changed at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## roles

Explicit role definitions and protected classification. Ownership: Core-owned. Migration and retention owner: Role Management. Requirement or infrastructure basis: FR-ROLE-001, FR-ROLE-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| role_key | role key | VARCHAR(160) | No | Required | — | Unique role_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| protected_flag | protected flag | TINYINT UNSIGNED (Boolean) | No | Required | — | — | 0 or 1 | Internal | Owner-controlled; exact bound or format subject to verification |



## permissions

Explicit capability identity and owning plugin when applicable. Ownership: Core-owned. Migration and retention owner: Permission Management. Requirement or infrastructure basis: FR-PERM-001, FR-PERM-002, FR-PERM-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| capability_key | capability key | VARCHAR(160) | No | Required | — | Unique capability_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | Yes | NULL | FK plugins(id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| protected_flag | protected flag | TINYINT UNSIGNED (Boolean) | No | Required | — | — | 0 or 1 | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## role_permissions

Explicit grant membership for flat roles. Ownership: Core-owned. Migration and retention owner: Permission Management. Requirement or infrastructure basis: FR-PERM-001, FR-PERM-002, FR-PERM-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| role_id | role reference | BIGINT UNSIGNED | No | Required | FK roles(id) | Unique role_id,permission_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| permission_id | permission reference | BIGINT UNSIGNED | No | Required | FK permissions(id) | Unique role_id,permission_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |



## resource_scopes

Registered typed scope reference with resolver and stable target identity. Ownership: Core-managed extension. Migration and retention owner: Permission Management. Requirement or infrastructure basis: FR-PERM-001, FR-PERM-002, FR-PERM-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| provider_key | provider key | VARCHAR(160) | No | Required | — | Unique provider_key,scope_type,target_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| scope_type | scope type | VARCHAR(80) | No | Required | — | Unique provider_key,scope_type,target_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| target_key | target key | VARCHAR(160) | No | Required | — | Unique provider_key,scope_type,target_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## role_assignments

Role and scope on the same user assignment. Ownership: Core-owned. Migration and retention owner: Permission Management. Requirement or infrastructure basis: FR-PERM-001, FR-PERM-002, FR-PERM-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| user_id | user reference | BIGINT UNSIGNED | No | Required | FK users(id) | Unique user_id,role_id,scope_id; Index user_id,status | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| role_id | role reference | BIGINT UNSIGNED | No | Required | FK roles(id) | Unique user_id,role_id,scope_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| scope_id | scope reference | BIGINT UNSIGNED | No | Required | FK resource_scopes(id) | Unique user_id,role_id,scope_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | Index user_id,status | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| changed_at | changed at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## authorization_guard

Installation-wide serialization row and authorization revision. Ownership: Core-owned. Migration and retention owner: Core Super Admin. Requirement or infrastructure basis: FR-CSA-001, FR-CSA-002, FR-CSA-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| revision | Monotonic version for stale-write or consistency detection | BIGINT UNSIGNED | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## admin_delegations

Explicit bounded delegation of a capability within one scope. Ownership: Core-owned. Migration and retention owner: Client Administration. Requirement or infrastructure basis: FR-CLIENT-001, FR-CLIENT-002, FR-CLIENT-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| actor_user_id | actor user reference | BIGINT UNSIGNED | No | Required | FK users(id) | Unique actor_user_id,permission_id,scope_id | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| permission_id | permission reference | BIGINT UNSIGNED | No | Required | FK permissions(id) | Unique actor_user_id,permission_id,scope_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| scope_id | scope reference | BIGINT UNSIGNED | No | Required | FK resource_scopes(id) | Unique actor_user_id,permission_id,scope_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## plugins

Stable registry identity retained across technical lifecycle changes. Ownership: Core-owned. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_key | plugin key | VARCHAR(160) | No | Required | — | Unique plugin_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| technical_state | technical state | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| applicability | applicability | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## plugin_versions

Registered package versions and provenance. Ownership: Core-owned. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id) | Unique plugin_id,version_label | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| version_label | version label | VARCHAR(80) | No | Required | — | Unique plugin_id,version_label | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| package_digest | package digest | VARBINARY(64) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| registration_state | registration state | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## plugin_dependencies

Version-owned required or optional dependency declaration, including absent targets. Ownership: Core-managed extension. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_version_id | plugin version reference | BIGINT UNSIGNED | No | Required | FK plugin_versions(id) | Unique plugin_version_id,target_plugin_key | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| target_plugin_key | target plugin key | VARCHAR(160) | No | Required | — | Unique plugin_version_id,target_plugin_key; Index target_plugin_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| version_rule | version rule | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| required_flag | required flag | TINYINT UNSIGNED (Boolean) | No | Required | — | — | 0 or 1 | Internal | Owner-controlled; exact bound or format subject to verification |



## plugin_migration_history

Independently recorded plugin migration attempts with provenance. Ownership: Core-owned. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_version_id | plugin version reference | BIGINT UNSIGNED | No | Required | FK plugin_versions(id) | Unique plugin_version_id,migration_key,attempt_number | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| migration_key | migration key | VARCHAR(160) | No | Required | — | Unique plugin_version_id,migration_key,attempt_number | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| artifact_digest | artifact digest | VARBINARY(64) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Immutable in ordinary use; exact bound or format subject to verification |
| attempt_number | attempt number | BIGINT UNSIGNED | No | Required | — | Unique plugin_version_id,migration_key,attempt_number | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| outcome | Recorded operation or verification result | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| recorded_at | recorded at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |



## license_records

Preserved authenticated client license terms and artifact reference. Ownership: Core-owned. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | Unique plugin_id,id | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id) | Unique plugin_id,id | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| issuer_key | issuer key | VARCHAR(160) | No | Required | — | Unique issuer_key,license_key | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| license_key | license key | VARCHAR(160) | No | Required | — | Unique issuer_key,license_key | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| artifact_ref | Opaque protected file or evidence reference | VARCHAR(255) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Immutable in ordinary use; exact bound or format subject to verification |
| terms | Authenticated commercial terms preserved as received or verified projection | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Restricted | Immutable in ordinary use; exact bound or format subject to verification |
| received_at | received at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |



## license_verifications

Append-oriented verification evidence and trusted outcome. Ownership: Core-owned. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| license_id | license reference | BIGINT UNSIGNED | No | Required | FK license_records(id) | Index license_id,checked_at | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| outcome | Recorded operation or verification result | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| checked_at | checked at | DATETIME(6) UTC | No | Required | — | Index license_id,checked_at | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| verification_ref | Opaque verifier evidence identity | VARCHAR(160) | Yes | NULL | — | — | Validate canonical form, range or allowed owner value | Restricted | Immutable in ordinary use; exact bound or format subject to verification |



## license_activations

Operational activation history and proposed effective interval, separate from terms. Ownership: Core-owned. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: When end exists it follows start. Activation plugin must match the record plugin..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | Unique plugin_id,id | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| license_id | license reference | BIGINT UNSIGNED | No | Required | FK license_records(id); Composite FK license_records(plugin_id,id) | Index license_id,starts_at | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id); Composite FK license_records(plugin_id,id) | Unique plugin_id,id | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| starts_at | Inclusive beginning of proposed effective interval | DATETIME(6) UTC | No | Required | — | Index license_id,starts_at; Index starts_at,outcome | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| ends_at | Exclusive end of effective interval when defined | DATETIME(6) UTC | Yes | NULL | — | — | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| applied_at | applied at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| outcome | Recorded operation or verification result | VARCHAR(24) | No | Required | — | Index starts_at,outcome | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |

Integrity: When end exists it follows start. Activation plugin must match the record plugin. The constraints document separates declarative checks from owner transaction checks.

## license_selections

Single selected commercial activation for one plugin in this installation. Ownership: Core-owned. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: Selected activation belongs to the same plugin. A selected reference alone confers no validity..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | PK; FK plugins(id); Composite FK license_activations(plugin_id,id) | — | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| activation_id | Selected operational activation; NULL means no selected license | BIGINT UNSIGNED | Yes | NULL | FK license_activations(id); Composite FK license_activations(plugin_id,id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| revision | Monotonic version for stale-write or consistency detection | BIGINT UNSIGNED | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |

Integrity: Selected activation belongs to the same plugin. A selected reference alone confers no validity. The constraints document separates declarative checks from owner transaction checks.

## entitlement_definitions

Owner-qualified versioned definitions available through the registry. Ownership: Core-managed extension. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id) | Unique plugin_id,feature_key,definition_version | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| feature_key | feature key | VARCHAR(160) | No | Required | — | Unique plugin_id,feature_key,definition_version | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| definition_version | definition version | VARCHAR(80) | No | Required | — | Unique plugin_id,feature_key,definition_version | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| value_kind | value kind | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| rules | rules | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## license_entitlements

Verified values for optional registered license dimensions. Ownership: Core-managed extension. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| license_id | license reference | BIGINT UNSIGNED | No | Required | FK license_records(id) | Unique license_id,definition_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| definition_id | definition reference | BIGINT UNSIGNED | No | Required | FK entitlement_definitions(id) | Unique license_id,definition_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| verified_value | verified value | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Internal | Owner-controlled; exact bound or format subject to verification |



## entitlement_usage

Consumption projection for a scoped entitlement measurement period. Ownership: Core-managed extension. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: Aggregate usage is nonnegative..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| entitlement_id | entitlement reference | BIGINT UNSIGNED | No | Required | FK license_entitlements(id) | Unique entitlement_id,subject_key,period_key | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| subject_key | subject key | VARCHAR(160) | No | Required | — | Unique entitlement_id,subject_key,period_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| period_key | period key | VARCHAR(80) | No | Required | — | Unique entitlement_id,subject_key,period_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| used_units | used units | DECIMAL(20,6) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |

Integrity: Aggregate usage is nonnegative. The constraints document separates declarative checks from owner transaction checks.

## entitlement_usage_events

Idempotent consumption or reversal evidence. Ownership: Core-managed extension. Migration and retention owner: License Management. Requirement or infrastructure basis: FR-LICENSE-001, FR-LICENSE-002, FR-LICENSE-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| usage_id | usage reference | BIGINT UNSIGNED | No | Required | FK entitlement_usage(id) | Unique usage_id,operation_key | Require existing owner reference | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| operation_key | operation key | VARCHAR(160) | No | Required | — | Unique usage_id,operation_key | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| delta_units | delta units | DECIMAL(20,6) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| occurred_at | occurred at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |



## plugin_restriction_policies

Explicit optional additional plugin restriction mode for its owner context. Ownership: Core-managed extension. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| owner_plugin_id | owner plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id) | Unique owner_plugin_id,context_key | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| context_key | context key | VARCHAR(160) | No | Required | — | Unique owner_plugin_id,context_key | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| enabled_flag | enabled flag | TINYINT UNSIGNED (Boolean) | No | Required | — | — | 0 or 1 | Internal | Owner-controlled; exact bound or format subject to verification |



## plugin_restriction_entries

Selected stable registry references for an enabled restriction. Ownership: Core-managed extension. Migration and retention owner: Plugin Management and Registry. Requirement or infrastructure basis: FR-PLUGIN-001, FR-PLUGIN-002, FR-PLUGIN-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| policy_id | policy reference | BIGINT UNSIGNED | No | Required | FK plugin_restriction_policies(id) | Unique policy_id,plugin_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| plugin_id | plugin reference | BIGINT UNSIGNED | No | Required | FK plugins(id) | Unique policy_id,plugin_id | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |



## branch_hierarchy_guard

Plugin-local serialization boundary for branch topology and affected policy checks. Ownership: Plugin-owned / optional. Migration and retention owner: Optional Branch Management. Requirement or infrastructure basis: FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| revision | Monotonic version for stale-write or consistency detection | BIGINT UNSIGNED | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## branches

Stable branch identity, optional parent and local operational capacity. Ownership: Plugin-owned / optional. Migration and retention owner: Optional Branch Management. Requirement or infrastructure basis: FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: A parent cannot equal its own branch. NULL capacity means unlimited. Cycle and maximum-depth rules use the topology transaction..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| parent_id | parent reference | BIGINT UNSIGNED | Yes | NULL | FK branches(id) | Index parent_id,status | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| label | label | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | Index parent_id,status | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| capacity | Active direct-member limit, NULL means unlimited | BIGINT UNSIGNED | Yes | NULL | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |

Integrity: A parent cannot equal its own branch. NULL capacity means unlimited. Cycle and maximum-depth rules use the topology transaction. The constraints document separates declarative checks from owner transaction checks.

## branch_codes

Current and retired branch business aliases with controlled reuse. Ownership: Plugin-owned / optional. Migration and retention owner: Optional Branch Management. Requirement or infrastructure basis: FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: Current branch ID equals owning branch ID and requires a reserved code. Retired aliases keep a claim until controlled release..

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| branch_id | branch reference | BIGINT UNSIGNED | No | Required | FK branches(id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| canonical_code | canonical code | VARBINARY(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| reserved_code | Uniqueness claim, NULL only after authorized release | VARBINARY(160) | Yes | NULL | — | Unique reserved_code | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| current_branch_id | Current alias selector, NULL for retired alias | BIGINT UNSIGNED | Yes | NULL | — | Unique current_branch_id | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| display_code | display code | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| state | state | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |

Integrity: Current branch ID equals owning branch ID and requires a reserved code. Retired aliases keep a claim until controlled release. The constraints document separates declarative checks from owner transaction checks.

## branch_memberships

Authoritative direct user membership and eligibility. Ownership: Plugin-owned / optional. Migration and retention owner: Optional Branch Management. Requirement or infrastructure basis: FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | Unique user_id,id | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| branch_id | branch reference | BIGINT UNSIGNED | No | Required | FK branches(id) | Unique branch_id,user_id; Index branch_id,status | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| user_id | user reference | BIGINT UNSIGNED | No | Required | FK users(id) | Unique branch_id,user_id; Unique user_id,id; Index user_id,status | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | Index branch_id,status; Index user_id,status | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| changed_at | changed at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## branch_primary_memberships

Optional primary membership relationship owned by the branch plugin. Ownership: Plugin-owned / optional. Migration and retention owner: Optional Branch Management. Requirement or infrastructure basis: FR-BRANCH-001, FR-BRANCH-002, FR-BRANCH-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| user_id | user reference | BIGINT UNSIGNED | No | Required | PK; FK users(id); Composite FK branch_memberships(user_id,id) | — | Require existing owner reference | Personal reference | Immutable in ordinary use; exact bound or format subject to verification |
| membership_id | membership reference | BIGINT UNSIGNED | No | Required | FK branch_memberships(id); Composite FK branch_memberships(user_id,id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |



## crud_definitions

Versioned validated resource metadata with a registered owner service. Ownership: Core-managed extension. Migration and retention owner: CRUD Engine. Requirement or infrastructure basis: FR-CRUD-001, FR-CRUD-002, FR-CRUD-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| owner_plugin_id | owner plugin reference | BIGINT UNSIGNED | Yes | NULL | FK plugins(id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| resource_key | resource key | VARCHAR(160) | No | Required | — | Unique resource_key,revision | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| revision | Monotonic version for stale-write or consistency detection | BIGINT UNSIGNED | No | Required | — | Unique resource_key,revision | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| definition | definition | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Internal | Owner-controlled; exact bound or format subject to verification |



## setting_definitions

Namespaced typed setting definition and validation policy. Ownership: Core-managed extension. Migration and retention owner: System Settings. Requirement or infrastructure basis: FR-SET-001, FR-SET-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| setting_key | setting key | VARCHAR(160) | No | Required | — | Unique setting_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| value_kind | value kind | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| rules | rules | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Internal | Owner-controlled; exact bound or format subject to verification |
| owner_plugin_id | owner plugin reference | BIGINT UNSIGNED | Yes | NULL | FK plugins(id) | — | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |



## setting_values

Validated override for a canonical owner scope. Ownership: Core-managed extension. Migration and retention owner: System Settings. Requirement or infrastructure basis: FR-SET-001, FR-SET-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| definition_id | definition reference | BIGINT UNSIGNED | No | Required | FK setting_definitions(id) | Unique definition_id,context_key | Require existing owner reference | Internal | Owner-controlled; exact bound or format subject to verification |
| context_key | context key | VARCHAR(160) | No | Required | — | Unique definition_id,context_key | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| value | value | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Internal | Owner-controlled; exact bound or format subject to verification |
| changed_at | changed at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## audit_events

Restricted append-oriented evidence of attributable outcomes. Ownership: Core-owned. Migration and retention owner: Audit Logs. Requirement or infrastructure basis: FR-AUDIT-001, FR-AUDIT-002, FR-AUDIT-003. Lifecycle: retain prior evidence, append subsequent events and perform separately authorized purge. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| actor_user_id | actor user reference | BIGINT UNSIGNED | Yes | NULL | FK users(id) | — | Require existing owner reference | Personal reference | Immutable in ordinary use; exact bound or format subject to verification |
| actor_ref | actor ref | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Personal reference | Immutable in ordinary use; exact bound or format subject to verification |
| subject_ref | subject ref | VARCHAR(255) | No | Required | — | Index subject_ref,occurred_at | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| event_key | event key | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| outcome | Recorded operation or verification result | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| correlation_key | correlation key | VARCHAR(160) | No | Required | — | Index correlation_key | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| occurred_at | occurred at | DATETIME(6) UTC | No | Required | — | Index subject_ref,occurred_at | UTC instant and owner sequence | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| context | Bounded redacted audit facts | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Restricted | Immutable in ordinary use; exact bound or format subject to verification |



## media_assets

Authorized private media metadata and opaque storage reference. Ownership: Core-owned. Migration and retention owner: Media Management. Requirement or infrastructure basis: FR-MEDIA-001, FR-MEDIA-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| owner_user_id | owner user reference | BIGINT UNSIGNED | Yes | NULL | FK users(id) | — | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| storage_ref | storage ref | VARCHAR(255) | No | Required | — | Unique storage_ref | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| media_type | media type | VARCHAR(120) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| byte_count | byte count | BIGINT UNSIGNED | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



## notifications

User notification state tied to safe application context. Ownership: Core-owned. Migration and retention owner: Notification Management. Requirement or infrastructure basis: FR-NOTIFY-001, FR-NOTIFY-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| user_id | user reference | BIGINT UNSIGNED | No | Required | FK users(id) | Index user_id,read_at | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| notification_key | notification key | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| payload | payload | JSON (verified engine semantics) | No | Required | — | — | Validate owner schema and bound payload | Restricted | Owner-controlled; exact bound or format subject to verification |
| created_at | created at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |
| read_at | read at | DATETIME(6) UTC | Yes | NULL | — | Index user_id,read_at | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## transfer_jobs

Conditional import/export execution and protected file evidence. Ownership: Conditional or deferred. Migration and retention owner: Import and Export. Requirement or infrastructure basis: FR-IO-001, FR-IO-002, FR-IO-003. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| actor_user_id | actor user reference | BIGINT UNSIGNED | No | Required | FK users(id) | — | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| operation_key | operation key | VARCHAR(160) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| status | Owner-controlled lifecycle eligibility | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| artifact_ref | Opaque protected file or evidence reference | VARCHAR(255) | Yes | NULL | — | — | Validate canonical form, range or allowed owner value | Restricted | Owner-controlled; exact bound or format subject to verification |
| requested_at | requested at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## maintenance_operations

Conditional update, backup and restore evidence including recovery outcome. Ownership: Conditional or deferred. Migration and retention owner: Update Management. Requirement or infrastructure basis: FR-UPDATE-001, FR-UPDATE-002. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| actor_user_id | actor user reference | BIGINT UNSIGNED | Yes | NULL | FK users(id) | — | Require existing owner reference | Personal reference | Owner-controlled; exact bound or format subject to verification |
| operation_kind | operation kind | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| outcome | Recorded operation or verification result | VARCHAR(24) | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| evidence_ref | evidence ref | VARCHAR(255) | Yes | NULL | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| occurred_at | occurred at | DATETIME(6) UTC | No | Required | — | — | UTC instant and owner sequence | Internal | Owner-controlled; exact bound or format subject to verification |



## migration_ledger

Conditional framework-owned migration ledger, exact Laravel contract pending. Ownership: Framework infrastructure / conditional. Migration and retention owner: Laravel framework. Requirement or infrastructure basis: Infrastructure sequencing. Lifecycle: validate creation, mutate only through the owner, and retire or purge under the applicable retention policy. Deletion: RESTRICT references and retain dependent history until authorized reconciliation. Transaction: apply related state and audit evidence atomically when the owning use case requires consistency.

| Column | Meaning | Proposed type | Nullable | Default | Key / relationship | Unique / index participation | Validation | Sensitivity | Mutability / pending assumptions |
|---|---|---|---|---|---|---|---|---|---|
| id | Local surrogate identity | BIGINT UNSIGNED | No | Generated | PK | — | Validate canonical form, range or allowed owner value | Internal | Immutable in ordinary use; exact bound or format subject to verification |
| migration_key | migration key | VARCHAR(160) | No | Required | — | Unique migration_key | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |
| batch_number | batch number | BIGINT UNSIGNED | No | Required | — | — | Validate canonical form, range or allowed owner value | Internal | Owner-controlled; exact bound or format subject to verification |



