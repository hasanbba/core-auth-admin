# DES-01 Accepted Schema Boundary (acceptance record, pending owner decision)

Status: RECORD PREPARED, NOT ACCEPTED. DES-01 remains open until the owner accepts it. This record does not accept the schema.

Written for: the project owner and the independent reviewer, to decide DES-01 acceptance.

## 1. Baseline

- 18 physical tables and 92 columns, including the native `migrations` ledger. Owner baseline decision, 2026-12-15 (see docs/database/CORE_PHYSICAL_SCHEMA_PROPOSAL.md).
- Source of this listing: information_schema of psd_db, read-only, 2026-12-15. The same table and column set was confirmed on psd_test_db (table list and PHY metadata). Only names and types are listed here.

## 2. Exceptions to the proposal (approved in DEC-062, not passes)

- sessions, password_reset_tokens: approved as required (owner, 2026-12-14). Supersedes PHY-05 deferral for these two tables only.
- plugin_versions and its follow-up migrations: approved as required by implemented plugin code. PL-01 remains open; this does not accept PL-01.
- Columns plugins.administrative_intent, plugins.display_name, account_passwords.must_change, roles.deleted_at, users.avatar_path: approved as required by implemented code.
- PHY-03 fixes: must_change CHECK and tinyint unsigned (migrations 2026_12_14_000008 and _000010); password_reset_tokens DATETIME(6) (000008); roles.deleted_at DATETIME(6) (000009). Owner revised fix 3 on 2026-12-15 to keep DATETIME(6), so it is a fix, not a deviation.

## 3. Migrations dated 11 to 14 December (DEC-057 exception list)

DEC-057 says no migration beyond accepted scope proceeds until DES-01 is accepted. The owner decided (2026-12-15) to list these migrations as exceptions, not to roll them back. The list below is the exact set of migration files dated 11 to 14 December, checked against database/migrations on 2026-12-15:

- 2026_12_11_000001_add_must_change_to_account_passwords_table
- 2026_12_11_000002_create_sessions_table
- 2026_12_11_000003_add_administrative_intent_to_plugins_table
- 2026_12_12_000001_create_plugin_versions_table
- 2026_12_12_000002_allow_uninstalled_retained_in_plugin_versions
- 2026_12_13_000001_create_password_reset_tokens_table
- 2026_12_13_000002_add_display_name_to_plugins_table
- 2026_12_14_000001_add_deleted_at_to_roles_table
- 2026_12_14_000002_add_avatar_path_to_users_table
- 2026_12_14_000003_rename_capability_keys_to_core_catalogue
- 2026_12_14_000004_insert_authorization_guard_row
- 2026_12_14_000005_restrict_password_reset_token_user_foreign_key
- 2026_12_14_000006_add_restrict_foreign_key_to_sessions_user
- 2026_12_14_000007_remove_defaults_and_set_sessions_collation
- 2026_12_14_000008_tighten_phy03_checks_and_precision
- 2026_12_14_000009_widen_roles_deleted_at_and_session_activity
- 2026_12_14_000010_align_must_change_to_unsigned_tinyint

## 4. Known open items (must be closed or recorded before acceptance)

- PHY-04: the AuthorizationGuard deadlock and lock-wait retry has no runtime test (see DES_01_PHY03_FIX_PROPOSAL.md section 6c).
- PHY-06: PARTIAL. Plugin tables await PL-D03 and PL-01.
- Not verified: 16 columns across sessions, plugin_versions and password_reset_tokens were not re-counted line by line; collations of every table were not read.

## 5. Column listing (names and types, read-only from psd_db)

Tables: 18 (includes the migrations ledger). Columns: 92.

### `account_identifiers` (8 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `user_id` | bigint(20) unsigned | NO | MUL |
| `kind` | varchar(12) | NO | MUL |
| `display_value` | varchar(254) | NO | - |
| `canonical_value` | varbinary(512) | NO | - |
| `reserved_value` | varbinary(512) | YES | - |
| `status` | varchar(24) | NO | - |
| `released_at` | datetime(6) | YES | - |

### `account_passwords` (4 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `user_id` | bigint(20) unsigned | NO | PRI |
| `password_hash` | varchar(255) | NO | - |
| `changed_at` | datetime(6) | NO | - |
| `must_change` | tinyint(3) unsigned | NO | - |

### `admin_delegations` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `actor_user_id` | bigint(20) unsigned | NO | MUL |
| `permission_id` | bigint(20) unsigned | NO | MUL |
| `scope_id` | bigint(20) unsigned | NO | MUL |
| `status` | varchar(24) | NO | - |

### `audit_events` (9 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `actor_user_id` | bigint(20) unsigned | YES | MUL |
| `actor_ref` | varchar(160) | NO | - |
| `subject_ref` | varchar(255) | NO | MUL |
| `event_key` | varchar(160) | NO | - |
| `outcome` | varchar(24) | NO | - |
| `correlation_key` | varchar(160) | NO | MUL |
| `occurred_at` | datetime(6) | NO | - |
| `context` | longtext | NO | - |

### `authorization_guard` (2 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `revision` | bigint(20) unsigned | NO | - |

### `migrations` (3 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | int(10) unsigned | NO | PRI |
| `migration` | varchar(255) | NO | - |
| `batch` | int(11) | NO | - |

### `password_reset_tokens` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `user_id` | bigint(20) unsigned | NO | MUL |
| `token_hash` | char(64) | NO | UNI |
| `expires_at` | datetime(6) | NO | - |
| `created_at` | datetime(6) | NO | - |

### `permissions` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `capability_key` | varchar(160) | NO | UNI |
| `plugin_id` | bigint(20) unsigned | YES | MUL |
| `protected_flag` | tinyint(3) unsigned | NO | - |
| `status` | varchar(24) | NO | - |

### `plugins` (6 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `plugin_key` | varchar(160) | NO | UNI |
| `display_name` | varchar(120) | YES | - |
| `technical_state` | varchar(24) | NO | - |
| `applicability` | varchar(24) | NO | - |
| `administrative_intent` | varchar(16) | NO | - |

### `plugin_versions` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `plugin_id` | bigint(20) unsigned | NO | MUL |
| `version_label` | varchar(80) | NO | - |
| `package_digest` | varbinary(64) | NO | - |
| `registration_state` | varchar(24) | NO | - |

### `resource_scopes` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `provider_key` | varchar(160) | NO | MUL |
| `scope_type` | varchar(80) | NO | - |
| `target_key` | varchar(160) | NO | - |
| `status` | varchar(24) | NO | - |

### `roles` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `role_key` | varchar(160) | NO | UNI |
| `status` | varchar(24) | NO | - |
| `protected_flag` | tinyint(3) unsigned | NO | - |
| `deleted_at` | datetime(6) | YES | - |

### `role_assignments` (6 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `user_id` | bigint(20) unsigned | NO | MUL |
| `role_id` | bigint(20) unsigned | NO | MUL |
| `scope_id` | bigint(20) unsigned | NO | MUL |
| `status` | varchar(24) | NO | - |
| `changed_at` | datetime(6) | NO | - |

### `role_permissions` (3 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `role_id` | bigint(20) unsigned | NO | MUL |
| `permission_id` | bigint(20) unsigned | NO | MUL |

### `sessions` (6 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | varchar(255) | NO | PRI |
| `user_id` | bigint(20) unsigned | YES | MUL |
| `ip_address` | varchar(45) | YES | - |
| `user_agent` | text | YES | - |
| `payload` | longtext | NO | - |
| `last_activity` | bigint(20) | NO | MUL |

### `setting_definitions` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `setting_key` | varchar(160) | NO | UNI |
| `value_kind` | varchar(24) | NO | - |
| `rules` | longtext | NO | - |
| `owner_plugin_id` | bigint(20) unsigned | YES | MUL |

### `setting_values` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `definition_id` | bigint(20) unsigned | NO | MUL |
| `context_key` | varchar(160) | NO | - |
| `value` | longtext | NO | - |
| `changed_at` | datetime(6) | NO | - |

### `users` (5 columns)

| Column | Type | Nullable | Key |
|---|---|---|---|
| `id` | bigint(20) unsigned | NO | PRI |
| `display_name` | varchar(160) | NO | - |
| `avatar_path` | varchar(255) | YES | - |
| `status` | varchar(24) | NO | - |
| `created_at` | datetime(6) | NO | - |

