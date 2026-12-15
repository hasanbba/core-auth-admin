# Core physical schema proposal

The owner accepted the physical subset in principle on 2026-12-08T21:32:37Z. R1 refinements remain pending independent review and owner approval. This is a documentary design for the historical private MariaDB 10.11.16 target. No DDL or database checks executed.

## Existing model and migration ownership

Source: `DATA_DICTIONARY.md` (38 tables and 188 parsed column records), `DATABASE_CONSTRAINTS_AND_INDEXES.md`, `DATABASE_TRANSACTION_DESIGN.md`, `DATABASE_MIGRATION_PLAN.md`, `DATABASE_SECURITY_AND_GOVERNANCE.md`, and roadmap DB-01/PL-D03. Below, the owner controls writes and retention. Each proposed task owns creation in its own scope. Plugin-owned migrations remain package-owned. The Core registry owns Core tables containing plugin-related metadata.

| Dictionary table and purpose | Data, lifecycle and migration owner | Required predecessor tables | Proposed migration task and inclusion |
| --- | --- | --- | --- |
| `users` — Stable account and administrative eligibility | User Management | None | DB-01 step 2, Core identity, policy or audit/settings prerequisite |
| `account_identifiers` — Canonical login identity and reservation history | Authentication and Account Management | users | DB-01 step 3, Core identity, policy or audit/settings prerequisite |
| `account_passwords` — Restricted password verification state | Authentication and Account Management | users | DB-01 step 4, Core identity, policy or audit/settings prerequisite |
| `roles` — Explicit role definitions and protected classification | Role Management | None | DB-01 step 5, Core identity, policy or audit/settings prerequisite |
| `permissions` — Explicit capability identity and owning plugin when applicable | Permission Management | plugins | DB-01 step 7, Core identity, policy or audit/settings prerequisite |
| `role_permissions` — Explicit grant membership for flat roles | Permission Management | permissions, roles | DB-01 step 8, Core identity, policy or audit/settings prerequisite |
| `resource_scopes` — Registered typed scope reference with resolver and stable target identity | Permission Management | None | DB-01 step 9, Core identity, policy or audit/settings prerequisite |
| `role_assignments` — Role and scope on the same user assignment | Permission Management | resource_scopes, roles, users | DB-01 step 10, Core identity, policy or audit/settings prerequisite |
| `authorization_guard` — Installation-wide serialization row and authorization revision | Core Super Admin | None | DB-01 step 11, Core identity, policy or audit/settings prerequisite |
| `admin_delegations` — Explicit bounded delegation of a capability within one scope | Client Administration | permissions, resource_scopes, users | DB-01 step 12, delegation integrity and continuity before protected administration |
| `plugins` — Stable registry identity retained across technical lifecycle changes | Plugin Management and Registry | None | DB-01 step 6, empty stable registry root for two existing FK edges; operational ownership stays with registry |
| `plugin_versions` — Registered package versions and provenance | Plugin Management and Registry | plugins | PL-01, excluded until the owning capability and applicable gates are authorized |
| `plugin_dependencies` — Version-owned required or optional dependency declaration, including absent targets | Plugin Management and Registry | plugin_versions | PL-01, excluded until the owning capability and applicable gates are authorized |
| `plugin_migration_history` — Independently recorded plugin migration attempts with provenance | Plugin Management and Registry | plugin_versions | PL-04, excluded until the owning capability and applicable gates are authorized |
| `license_records` — Preserved authenticated client license terms and artifact reference | License Management | plugins | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `license_verifications` — Append-oriented verification evidence and trusted outcome | License Management | license_records | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `license_activations` — Operational activation history and proposed effective interval, separate from terms | License Management | license_records, plugins | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `license_selections` — Single selected commercial activation for one plugin in this installation | License Management | license_activations, plugins | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `entitlement_definitions` — Owner-qualified versioned definitions available through the registry | License Management | plugins | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `license_entitlements` — Verified values for optional registered license dimensions | License Management | entitlement_definitions, license_records | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `entitlement_usage` — Consumption projection for a scoped entitlement measurement period | License Management | license_entitlements | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `entitlement_usage_events` — Idempotent consumption or reversal evidence | License Management | entitlement_usage | LIC-V, excluded until the owning capability and applicable gates are authorized |
| `plugin_restriction_policies` — Explicit optional additional plugin restriction mode for its owner context | Plugin Management and Registry | plugins | PL-06, excluded until the owning capability and applicable gates are authorized |
| `plugin_restriction_entries` — Selected stable registry references for an enabled restriction | Plugin Management and Registry | plugin_restriction_policies, plugins | PL-06, excluded until the owning capability and applicable gates are authorized |
| `branch_hierarchy_guard` — Plugin-local serialization boundary for branch topology and affected policy checks | Optional Branch Management | None | BR-01, excluded until the owning capability and applicable gates are authorized |
| `branches` — Stable branch identity, optional parent and local operational capacity | Optional Branch Management | None | BR-01, excluded until the owning capability and applicable gates are authorized |
| `branch_codes` — Current and retired branch business aliases with controlled reuse | Optional Branch Management | branches | BR-01, excluded until the owning capability and applicable gates are authorized |
| `branch_memberships` — Authoritative direct user membership and eligibility | Optional Branch Management | branches, users | BR-01, excluded until the owning capability and applicable gates are authorized |
| `branch_primary_memberships` — Optional primary membership relationship owned by the branch plugin | Optional Branch Management | branch_memberships, users | BR-01, excluded until the owning capability and applicable gates are authorized |
| `crud_definitions` — Versioned validated resource metadata with a registered owner service | CRUD Engine | plugins | PL-06, excluded until the owning capability and applicable gates are authorized |
| `setting_definitions` — Namespaced typed setting definition and validation policy | System Settings | plugins | DB-01 step 13, Core identity, policy or audit/settings prerequisite |
| `setting_values` — Validated override for a canonical owner scope | System Settings | setting_definitions | DB-01 step 14, Core identity, policy or audit/settings prerequisite |
| `audit_events` — Restricted append-oriented evidence of attributable outcomes | Audit Logs | users | DB-01 step 15, Core identity, policy or audit/settings prerequisite |
| `media_assets` — Authorized private media metadata and opaque storage reference | Media Management | users | Separate media scope, excluded until the owning capability and applicable gates are authorized |
| `notifications` — User notification state tied to safe application context | Notification Management | users | Separate notification scope, excluded until the owning capability and applicable gates are authorized |
| `transfer_jobs` — Conditional import/export execution and protected file evidence | Import and Export | users | Separate import/export scope, excluded until the owning capability and applicable gates are authorized |
| `maintenance_operations` — Conditional update, backup and restore evidence including recovery outcome | Update Management | users | OPS-02 conditional after OPS-01, excluded until the owning capability and applicable gates are authorized |
| `migration_ledger` — Conditional framework-owned migration ledger, exact Laravel contract pending | Laravel framework | None | DB-01 step 1, native framework ledger under proposed physical name `migrations` |

## DB-01 physical contract

**18 physical tables and 92 columns** (owner baseline, 2026-12-15; supersedes the DEC-054 baseline of 15 tables and 71 columns and matches the implemented migrations recorded in DEC-062), including the native `migrations` ledger. Tables follow the numbered order. Retained ordinary entities use InnoDB, utf8mb4, default `utf8mb4_bin`. Fields marked ASCII use `ascii_bin` and the owner validates canonical lower-case keys, except opaque refs and hashes. VARBINARY comparisons use exact bytes. Text collation is insufficient for identity equality. Service rejects leading/trailing whitespace on machine keys and validates JSON bounds (16 KiB encoded values/rules and 8 KiB audit context), duplicate JSON keys and owner shape. Timestamp fields are UTC `DATETIME(6)` assigned by the owner with no server default. Integer widths and signedness are explicit. SQL NULL is the only nullable default. “None” means caller-supplied with no default. All FK update/delete rules are RESTRICT. PK name is `PRIMARY`. No other generated values, indexes or defaults apply.
Only the framework creates its migration ledger. The separately reviewable deterministic guard INSERT follows creation of authorization_guard and precedes any security-bearing mutation. Empty registry and audit tables carry no plugin or real-user seed. Installation-wide scope is a single explicit row registered by CORE-03 (`core`, `installation`, `local`) before assignments; no NULL wildcard.
For each FK verify orphan insert and parent update/delete reject. For each UQ verify full tuple collision, scope distinction and applicable NULL history rules. For each CK verify valid, invalid and NULL boundaries. Verify named access paths through target metadata and query plans. Table-level materials and state remain proposed.

### 1. migrations

Laravel framework. Conditional framework-owned migration ledger, exact Laravel contract pending.
Laravel 13.46.0 (composer.lock pin; owner decision 2026-12-15) `DatabaseMigrationRepository::createRepository` and `config/database.php` determine this exception. Framework metadata, retained for schema provenance.

| Column | Type | Null | Default/generated | Key and meaning |
| --- | --- | --- | --- | --- |
| id | INT UNSIGNED | No | AUTO_INCREMENT | PRIMARY |
| migration | VARCHAR(255) | No | None | Framework migration filename stem |
| batch | INT signed | No | None | Framework migration batch number |

PK (id); no secondary index or migration uniqueness constraint under the pinned native contract

### 2. users

User Management. Stable account and administrative eligibility.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `display_name` | VARCHAR(160) | No | None | —; Internal — display name |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |
| `created_at` | DATETIME(6) | No | None | —; Internal — created at |

Keys and indexes: CK ck_users_status.
ck_users_status: status in pending/active/disabled/suspended/deactivated.
Retain disabled/deactivated accounts while referenced. Require a separate retention decision and reconcile dependents before erasure.

### 3. account_identifiers

Authentication and Account Management. Canonical login identity and reservation history.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `user_id` | BIGINT UNSIGNED | No | None | FK fk_account_identifiers_user_id → users(id); Personal reference — user reference |
| `kind` | VARCHAR(12) ASCII ascii_bin | No | None | —; Internal — kind |
| `display_value` | VARCHAR(254) | No | None | —; Restricted — display value |
| `canonical_value` | VARBINARY(512) | No | None | —; Restricted — canonical value |
| `reserved_value` | VARBINARY(512) | Yes | NULL | —; Internal — Uniqueness claim, NULL only after authorized release |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |
| `released_at` | DATETIME(6) | Yes | NULL | —; Internal — released at |

Keys and indexes: UQ uq_ai_claim (kind,reserved_value); IX ix_ai_user_status (user_id,status); CK ck_ai_claim_bytes, ck_ai_claim_release.
Additional named checks: ck_ai_kind and ck_ai_nonempty.
ck_ai_claim_bytes: reserved_value is NULL or binary-equal to canonical_value; ck_ai_claim_release: reserved_value is NULL exactly when released_at is present and status is released; otherwise status is pending/active/retired and reserve is present. ck_ai_kind: kind is username/email. ck_ai_nonempty: canonical length > 0..
Retire without deleting canonical claim. Controlled release clears only reserve and records release time. Protect personal history under a separately approved retention schedule.

### 4. account_passwords

Authentication and Account Management. Restricted password verification state.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `user_id` | BIGINT UNSIGNED | No | None | PK; FK fk_account_passwords_user_id → users(id); Personal reference — user reference |
| `password_hash` | VARCHAR(255) ASCII ascii_bin | No | None | —; Restricted — Password verifier hash, restricted access |
| `changed_at` | DATETIME(6) | No | None | —; Internal — changed at |

Keys and indexes: PRIMARY and declared FK only; supporting FK index is PRIMARY, if applicable..
Replace current verifier atomically, retain no verifier history. Never serialize or audit hashes. Erasure is an explicitly approved lifecycle operation.

### 5. roles

Role Management. Explicit role definitions and protected classification.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `role_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — role key |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |
| `protected_flag` | TINYINT UNSIGNED | No | None | —; Internal — protected flag |

Keys and indexes: UQ uq_roles_key (role_key); CK ck_roles_protected, ck_roles_status.
ck_roles_protected: protected_flag in 0/1; ck_roles_status: status in active/disabled.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 6. plugins

Plugin Management and Registry. Stable registry identity retained across technical lifecycle changes.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `plugin_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — plugin key |
| `technical_state` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — technical state |
| `applicability` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — applicability |

Keys and indexes: UQ uq_plugins_key (plugin_key).
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 7. permissions

Permission Management. Explicit capability identity and owning plugin when applicable.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `capability_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — capability key |
| `plugin_id` | BIGINT UNSIGNED | Yes | NULL | FK fk_permissions_plugin_id → plugins(id); Internal — plugin reference |
| `protected_flag` | TINYINT UNSIGNED | No | None | —; Internal — protected flag |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |

Keys and indexes: UQ uq_permissions_key (capability_key); IX ix_permissions_plugin (plugin_id); CK ck_permissions_protected, ck_permissions_status.
ck_permissions_protected: protected_flag in 0/1 and protected implies plugin_id NULL; ck_permissions_status: status in active/disabled.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 8. role_permissions

Permission Management. Explicit grant membership for flat roles.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `role_id` | BIGINT UNSIGNED | No | None | FK fk_role_permissions_role_id → roles(id); Internal — role reference |
| `permission_id` | BIGINT UNSIGNED | No | None | FK fk_role_permissions_permission_id → permissions(id); Internal — permission reference |

Keys and indexes: UQ uq_rp_role_permission (role_id,permission_id); IX ix_rp_permission (permission_id).
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 9. resource_scopes

Permission Management. Registered typed scope reference with resolver and stable target identity.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `provider_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — provider key |
| `scope_type` | VARCHAR(80) ASCII ascii_bin | No | None | —; Internal — scope type |
| `target_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — target key |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |

Keys and indexes: UQ uq_scope_address (provider_key,scope_type,target_key); CK ck_scope_status.
ck_scope_status: status in active/disabled.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 10. role_assignments

Permission Management. Role and scope on the same user assignment.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `user_id` | BIGINT UNSIGNED | No | None | FK fk_role_assignments_user_id → users(id); Personal reference — user reference |
| `role_id` | BIGINT UNSIGNED | No | None | FK fk_role_assignments_role_id → roles(id); Internal — role reference |
| `scope_id` | BIGINT UNSIGNED | No | None | FK fk_role_assignments_scope_id → resource_scopes(id); Internal — scope reference |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |
| `changed_at` | DATETIME(6) | No | None | —; Internal — changed at |

Keys and indexes: UQ uq_ra_user_role_scope (user_id,role_id,scope_id); IX ix_ra_user_status (user_id,status), ix_ra_role (role_id), ix_ra_scope (scope_id); CK ck_ra_status.
ck_ra_status: status in active/revoked.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 11. authorization_guard

Core Super Admin. Installation-wide serialization row and authorization revision.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | None; injected fixed value 1 | PK; Internal — Local surrogate identity |
| `revision` | BIGINT UNSIGNED | No | None | —; Internal — Monotonic version for stale-write or consistency detection |

Keys and indexes: CK ck_auth_guard_singleton, ck_auth_guard_revision.
ck_auth_guard_singleton: id equals 1; ck_auth_guard_revision: revision >= 1.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 12. admin_delegations

Client Administration. Explicit bounded delegation of a capability within one scope.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `actor_user_id` | BIGINT UNSIGNED | No | None | FK fk_admin_delegations_actor_user_id → users(id); Personal reference — actor user reference |
| `permission_id` | BIGINT UNSIGNED | No | None | FK fk_admin_delegations_permission_id → permissions(id); Internal — permission reference |
| `scope_id` | BIGINT UNSIGNED | No | None | FK fk_admin_delegations_scope_id → resource_scopes(id); Internal — scope reference |
| `status` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Owner-controlled lifecycle eligibility |

Keys and indexes: UQ uq_ad_actor_permission_scope (actor_user_id,permission_id,scope_id); IX ix_ad_permission (permission_id), ix_ad_scope (scope_id); CK ck_ad_status.
ck_ad_status: status in active/revoked.
Revoke by status and retain attributable change evidence; history lives in audit.

### 13. setting_definitions

System Settings. Namespaced typed setting definition and validation policy.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `setting_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — setting key |
| `value_kind` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — value kind |
| `rules` | LONGTEXT utf8mb4_bin (JSON validity CHECK) | No | None | —; Internal — rules |
| `owner_plugin_id` | BIGINT UNSIGNED | Yes | NULL | FK fk_setting_definitions_owner_plugin_id → plugins(id); Internal — owner plugin reference |

Keys and indexes: UQ uq_sd_key (setting_key); IX ix_sd_plugin (owner_plugin_id); CK ck_sd_rules_json.
ck_sd_rules_json: JSON-valid object, object shape in owner service.
Restrict destructive deletion, preserve references and audit owner changes. The approved retention schedule remains a pre-enablement condition.

### 14. setting_values

System Settings. Validated override for a canonical owner scope.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `definition_id` | BIGINT UNSIGNED | No | None | FK fk_setting_values_definition_id → setting_definitions(id); Internal — definition reference |
| `context_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Restricted — context key |
| `value` | LONGTEXT utf8mb4_bin (JSON validity CHECK) | No | None | —; Internal — value |
| `changed_at` | DATETIME(6) | No | None | —; Internal — changed at |

Keys and indexes: UQ uq_sv_definition_context (definition_id,context_key); CK ck_sv_value_json.
ck_sv_value_json: JSON-valid value, definition-specific schema in owner service.
Logical replacement per definition/context. Sensitive values and credentials are prohibited. Owner validates before write and invalidates derived state after commit.

### 15. audit_events

Audit Logs. Restricted append-oriented evidence of attributable outcomes.

| Column | Physical type | Nullable | Default/generated | Keys and classification |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | No | AUTO_INCREMENT | PK; Internal — Local surrogate identity |
| `actor_user_id` | BIGINT UNSIGNED | Yes | NULL | FK fk_audit_events_actor_user_id → users(id); Personal reference — actor user reference |
| `actor_ref` | VARCHAR(160) ASCII ascii_bin | No | None | —; Personal reference — actor ref |
| `subject_ref` | VARCHAR(255) ASCII ascii_bin | No | None | —; Internal — subject ref |
| `event_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — event key |
| `outcome` | VARCHAR(24) ASCII ascii_bin | No | None | —; Internal — Recorded operation or verification result |
| `correlation_key` | VARCHAR(160) ASCII ascii_bin | No | None | —; Internal — correlation key |
| `occurred_at` | DATETIME(6) | No | None | —; Internal — occurred at |
| `context` | LONGTEXT utf8mb4_bin (JSON validity CHECK) | No | None | —; Restricted — Bounded redacted audit facts |

Keys and indexes: IX ix_audit_actor (actor_user_id), ix_audit_subject_time (subject_ref,occurred_at,id), ix_audit_correlation (correlation_key); CK ck_audit_context_json, ck_audit_outcome.
ck_audit_context_json: JSON-valid redacted object, object shape in owner service; ck_audit_outcome: outcome in success/denied/failure.
Append only during ordinary operations. Purge only via separately authorized retention with legal hold and restricted export. Required privileged mutation audit shares the transaction.

## Schema delta and ownership decisions

| ID | Baseline | Proposed delta and classification |
| --- | --- | --- |
| PHY-01 | Existing 38-table dictionary, DB-01 Core subset unspecified | Select the 18 tables above (owner baseline, 2026-12-15; supersedes the DEC-054 baseline of 15 tables and 71 columns; DEC-062 approved the recorded deviations). No business table or business column additions. Carry `plugins` as an empty Core FK prerequisite, accepted in principle. PL-01 consumes the existing root. No plugin PHP or migrations run. |
| PHY-02 | Conditional migration_ledger with BIGINT/unique migration_key/batch_number | Replace candidate with pinned native migrations contract and explicit default table character set at target level. Framework remains ledger writer. Do not add a parallel table or custom name constraint. |
| PHY-03 | Generic character types, owner-enforced enums, CHECK candidates CK-01/02 | Set DB-01 collations and ASCII machine keys above. Promote CK-01/02, enumerated state and boolean constraints, singleton guard and JSON validity checks. Precisely named FK access indexes and composite audit order support reproducibility. Retain dictionary unique tuples. |
| PHY-04 | Authorization guard generated id | Change generation to immutable fixed id=1 with seeded revision=1. Require guard for grant, status, role and provider changes. |
| PHY-05 | Runtime recovery/session assurance persistence unresolved | No added session, invitation, reset or MFA tables in DB-01. Later dedicated identity support design and approval precede CORE-02 enablement. |
| PHY-06 | DB-A01–03 proposed | Zero changes to the deferred additions, late-bound taxonomy, plugin/branch/licensing owner tables and cross-owner contract. PL-D03 reviews future registry migrations and separate DB-A proposals. ROAD-F04 owner mapping above stands independently. |

## Concurrency, audit and partial failure

TX-01 uses one transaction for claims. Lock the protection guard first when changing security eligibility, then user rows in ascending id order, then candidate claims in `(kind, canonical bytes)` order. The unique claim is authoritative on absent-key races. Same-account one-active-per-kind and pending swap are owner-service invariants under the user lock. Exactly one current verified email is required before active state. Accidental duplicate insert rolls back and produces a generic conflict.
TX-02/03 uses guard row 1 first, then sorted user, role, permission, scope, assignment and delegation IDs, then redacted audit insert and revision increment in the same commit. Required missing guard or audit failure rolls back. Re-evaluate authority and last eligible effective administrator with current reads under guard. Reads must observe committed status and revision. No plugin scope or license state may substitute for that guard. Retry a deadlock or lock timeout at most twice after rollback, using bounded jitter, a fresh snapshot and authenticated recheck. No external side effect occurs during retry. Return a safe conflict if exhausted.
DDL is checkpointed separately from data mutations. MariaDB implicit commits invalidate a whole-run rollback assumption. Isolate each object group, compare immediately to the approved signature and stop on failure. Use approved snapshot restore or exact owner-reviewed recovery against isolated target; never blindly rerun an incomplete object or edit the ledger to create a false success. See [DB-01 handoff](../roadmap/CORE_DES_01_DB_01_HANDOFF.md).

## R1 guard initialization and assurance persistence delta

The accepted-in-principle DB-01 subset is 18 tables and 92 columns (owner baseline, 2026-12-15; supersedes the DEC-054 baseline of 15 tables and 71 columns). CD-IR-F01 proposes a separate deterministic DML checkpoint immediately after the authorization_guard table is created and before any security-bearing DML, assignment initialization or bootstrap. Verify exactly one row, id 1 and revision 1, under the dedicated initialization identity. Immediately after creation the table must be empty before the one INSERT. After that INSERT, missing row, unexpected row or unexpected revision means halt. Enforce the fixed key with the approved CHECK and do not repair by re-seeding a populated installation. A successful repeat compares rather than reinserting. Runtime guards deny missing row. No functional assurance dataset is initialized by DB-01.

The existing 38-table dictionary contains no owner-specific assurance stores for consumable proofs, challenge counters, approval state or sessions. Reuse users, account_identifiers, account_passwords, role_assignments, permissions, resource_scopes, authorization_guard and audit_events for their current roles. Reuse no generic settings JSON for security mode, no business role row for activation evidence, and no audit row as a consumable proof ledger. The following **12 proposed additions** are explicitly outside DB-01. Future design acceptance and separate migrations are required. Later consumers are logical owners, not a migration authorization.

### Common physical conventions for the proposed additions

InnoDB, lower-case names, utf8mb4_bin for human display data (none required in proofs), ascii_bin for machine tokens, exact binary for digests. Unless nullable explicitly, all fields are NOT NULL with no default. Internal keys named id are BIGINT UNSIGNED AUTO_INCREMENT unless stated otherwise; FK ids BIGINT UNSIGNED. All date fields are UTC DATETIME(6), no database clock default. Boolean flags are TINYINT UNSIGNED with CHECK 0/1. Keys below are precise ordered columns. FKs restrict update/delete. Version counters BIGINT UNSIGNED, domain/status fields VARCHAR(24) ASCII, subject/user IDs reference users(id), scope_id references resource_scopes(id), request_id references protected_approval_requests(id), and unsigned means explicit. Opaque tx identifiers BINARY(32) where specified. No raw password, recovery code, session cookie or private key stored. Authenticated public verifier key material may be retained under access controls. All proof lookup digests use purpose-specific HMAC keys under protected key management, with a key version per digest namespace. Status values enforced by named CHECK or canonical owner service as indicated. Store only bounded versioned canonical JSON where expressly specified, validate JSON/object schema and forbid embedded secrets.

| Proposed table and owner | Columns and exact physical keys | Transaction, confidentiality, retention, verification |
| --- | --- | --- |
| core_assurance_state · Core Super Admin / CORE-04 | id BIGINT UNSIGNED PK fixed 1 FK authorization_guard(id), installation_id BINARY(16) UNIQUE, mode VARCHAR(24) CHECK SINGLE_CONTROL/DUAL_CONTROL, mode_version BIGINT UNSIGNED, bootstrap_status VARCHAR(24) CHECK pending/consumed, bootstrap_digest BINARY(32) nullable, initialized_at DATETIME(6) nullable, changed_at DATETIME(6). Bound consumed state to initialized_at and empty digest. | Guard-first lock. Immutable installation identity. Owner-only reading; no setup grant from missing row. Retain forever alongside audit; prove concurrent bootstrap only consumes once and no reinitialization. |
| protected_approval_requests · Core Super Admin / CORE-04 | id, initiator_user_id, initiator_challenge_id BIGINT UNSIGNED FK webauthn_challenges(id) UNIQUE, initiator_uv_at DATETIME(6), scope_id, operation_key VARCHAR(160), target_ref VARBINARY(255), subject_set LONGTEXT bounded canonical JSON, change_body LONGTEXT bounded canonical JSON, request_digest BINARY(32) UNIQUE, serialization_version SMALLINT UNSIGNED, target_version BIGINT UNSIGNED, guard_revision BIGINT UNSIGNED, mode_version BIGINT UNSIGNED, status VARCHAR(24) CHECK pending/consumed/revoked/expired, created_at, expires_at, consumed_at nullable. Index (status,expires_at), (initiator_user_id,status). CHECK ordered timestamps and consumed timestamp only for consumed status. | Immutable bind to approved change, never store raw assurance. A refreshed initiating challenge replaces only the proof reference and UV timestamp under the request lock, without altering the request digest or expiry. A refreshed initiating challenge replaces only the proof reference and UV timestamp under the request lock, without altering the request digest or expiry. Lock under guard and consume with update/revision/audit. Retain 90 days after terminal state, then purge reviewed operational evidence while retaining redacted audit. Verify tamper, replay, expiry and wrong subject. |
| protected_approvals · Core Super Admin / CORE-04 | id, request_id FK, approver_user_id, challenge_id BIGINT UNSIGNED FK webauthn_challenges(id), approved_at, uv_verified_at DATETIME(6), revoked_at nullable, UNIQUE(request_id,approver_user_id), UNIQUE(challenge_id). | Store only proof reference. Owner enforces actor distinction with request and subject rows. Lock request before append. Re-proof after 5 minutes by replacing inactive proof reference under request lock and audit (keeps same unique row); never extend expiry. Revoke on mode/revision change. 90-day terminal retention; verify duplicate approvals and freshness. |
| webauthn_credentials · Authentication / CORE-02 | id, user_id, credential_hash BINARY(32) UNIQUE, credential_id VARBINARY(1024), cose_public_key VARBINARY(2048), rp_id VARCHAR(253) ASCII, sign_count BIGINT UNSIGNED, status VARCHAR(24) CHECK active/revoked/suspended, created_at, checked_at nullable, revoked_at nullable; index (user_id,status). | Hash of exact credential_id indexes and binary equality confirms collision; public key not private credential. Guard-first if effective-administrator state may change. Retain revoked records 90 days after audit reconciliation. Verify UV/origin, credential swap, sign count and re-enrollment. |
| webauthn_challenges · Authentication / CORE-02 | id, user_id, digest BINARY(32) UNIQUE, digest_key_version SMALLINT UNSIGNED, session_ref BINARY(32) nullable, purpose VARCHAR(24), operation_digest BINARY(32) nullable, created_at, expires_at, consumed_at nullable; index (user_id,purpose,expires_at). | Compare scoped digest, consume once under lock with proof-affecting operation. Five-minute expiry. Remove expired unreferenced rows after 24h; retained approvals keep referenced challenge evidence for up to approval retention. Verify replay, wrong session/origin and unavailable provider. |
| owner_recovery_keys · Core Super Admin / CORE-04 with CORE-02 verifier | id, custodian_ref VARBINARY(160), key_fingerprint BINARY(32) UNIQUE, verifier_key VARBINARY(2048), algorithm VARCHAR(24), status VARCHAR(24) CHECK active/revoked, issued_at, revoked_at nullable. Index (custodian_ref,status). | Platform verifies reviewed signatures and distinct custodian identities. Never store private keys. Changes require current in-mode policy. Retain revoked fingerprints and audit authority history; verify rotation invalidates old proofs. |
| owner_recovery_entitlements · Core Super Admin / CORE-04 | id, user_id, mode_version BIGINT UNSIGNED, captured_revision BIGINT UNSIGNED, grant_set LONGTEXT bounded canonical JSON, entitlement_digest BINARY(32) UNIQUE, attestation_blob VARBINARY(4096), created_at, revoked_at nullable; index (user_id,revoked_at). | Restricted registry of previously eligible authority, signatures bind installation/mode/subject and exact original grant tuple IDs. Revoke on intentional privilege loss; current set intersection is mandatory. Retain superseded snapshots 90 days; legal/audit holds separate. Verify no authority is acquired after grant removal. |
| recovery_proofs · Authentication / CORE-02 with CORE-04 | id, user_id, entitlement_id BIGINT UNSIGNED nullable FK owner_recovery_entitlements(id), proof_digest BINARY(32) UNIQUE, digest_key_version SMALLINT UNSIGNED, purpose VARCHAR(24) CHECK backup_code/assisted/offline, request_digest BINARY(32) nullable, approved_credential_hash BINARY(32) nullable, created_at, expires_at nullable, consumed_at nullable, revoked_at nullable; index (user_id,purpose,revoked_at). | Backup codes are replacement/enrollment proof only, never grant authority; superseded batch revoked atomically. Offline and assisted proofs are purpose-bound and expire within 30m; offline proof requires entitlement and credential binding. Guard consume/revoke with state/audit and session invalidation. Remove expired or consumed opaque material after 90 days. |
| identity_action_proofs · Authentication / CORE-01/02 | id, user_id, identifier_id BIGINT UNSIGNED FK account_identifiers(id), purpose VARCHAR(24) CHECK invite/reset/verify/change_email, digest BINARY(32) UNIQUE, digest_key_version SMALLINT UNSIGNED, created_at, expires_at, consumed_at nullable, revoked_at nullable; index (user_id,purpose,expires_at). | Lock user, revoke old outstanding proof of same purpose before issuance, bind place and purpose, consume with intended credential/identity change. TTL invite 24h, reset/change 30m, verify 30m outside invite. Retain terminal digest at most 24h then reap. |
| account_security_epochs · Authentication / CORE-02 | user_id PK FK users(id), session_epoch BIGINT UNSIGNED, changed_at DATETIME(6). | Atomic increment for security changes or recoveries with guard across administrator eligibility, session issuance validates current epoch. Retain while account exists. Missing epoch means deny. |
| account_session_registry · Authentication / CORE-02 | id, user_id, session_digest BINARY(32) UNIQUE, digest_key_version SMALLINT UNSIGNED, epoch BIGINT UNSIGNED, assurance VARCHAR(24), issued_at, last_seen_at, idle_expires_at, absolute_expires_at, revoked_at nullable; index (user_id,revoked_at,issued_at), (absolute_expires_at). | Server revocation metadata only; separate encrypted Laravel session payload storage remains a deployment decision. Serialize issuance/max count against epoch row before session acceptance. Retain terminal stamps 24h, audit selected outcomes without raw handles. Verify immediately revoked on next decision and cross-worker max count. |
| authentication_rate_buckets · Authentication / CORE-02 | purpose VARCHAR(24), key_kind VARCHAR(24), key_digest BINARY(32), window_start DATETIME(6), digest_key_version SMALLINT UNSIGNED, attempts INT UNSIGNED, window_end DATETIME(6), composite PK(purpose,key_kind,key_digest,window_start), index (window_end); CHECK end later than start and attempts positive. | Canonical installation and endpoint purpose included in digest. HMAC source key avoids raw addresses in counters. Update scoped buckets atomically and bound contention. Reap 24h after window end; preserve redacted aggregate telemetry only. Verify cross-worker racing cap, expiration and store outage. |

Ordering: core_assurance_state, webauthn_credentials/challenges, owner_recovery_keys/entitlements, protected_approval_requests/approvals, recovery_proofs, identity_action_proofs, account_security_epochs/session registry and rate buckets. Owner review must confirm precisely named constraints, DDL and storage privileges in the separately authorized change. CORE-01 needs its identity proof write contract before enabling invitation/contact change. CORE-02 needs all privileged authentication, session, limiter and proof stores before enabling sessions or recovery. CORE-03 requires epochs, current assurance/registry and guard freshness before projection or policy reliance. CORE-04 requires bootstrap, mode and approval/recovery stores before protected administration. V-CORE tests races, revocation, recovery, outage and durability. DB-01 prospectively validates only its approved physical subset and guard initialization.

