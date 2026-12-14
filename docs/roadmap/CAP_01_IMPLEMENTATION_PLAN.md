# CAP-01 implementation plan: move to the core.* capability catalogue

- **Status:** Phases 1 to 3 implemented (DEC-061). Phase 4 (CSV message) and the development-database rollback check (Phase 5) remain open.
- **Decisions:** DEC-059 (catalogue identifiers accepted), DEC-060 (the three owner decisions below).
- **Authority:** `docs/architecture/CORE_PROTECTED_CAPABILITIES_AND_DELEGATION_PROPOSAL.md`, section CAP-01.
- **Audience:** Developers and reviewers of the PSD core.

## 1. Current state (verified read-only on 2026-12-14)

- `database/seeders/RbacSeeder.php` seeds eight keys: `users.view`, `users.manage`, `roles.manage`, `audit.view`, `settings.view`, `settings.manage`, `plugins.view`, `plugins.manage`.
- About 32 references in `app/`, `routes/`, `resources/js/` and `tests/` use those keys. Affected files include `UserController`, `RoleController`, `SettingsController`, `AuditController`, `PluginController`, `RoleCsvImport`, `HandleInertiaRequests`, `AppServiceProvider`, the Roles Vue pages and about six feature tests.

## 2. Mapping (approved in principle with DEC-059)

| Current key | New key(s) | Class | Notes |
|---|---|---|---|
| `users.view` | `core.user.read` | D | Direct rename. |
| `users.manage` | `core.user.create`, `core.user.update`, `core.user.status.manage`, `core.user.invite` | D | Split. Existing holders receive all four, so their access does not shrink (DEC-060). |
| `roles.manage` | `core.role.define`, `core.role.assign` | D | Split. Existing holders receive both (DEC-060). |
| `audit.view` | `core.audit.read` | P | Protected. See decision 2 in DEC-060. |
| `settings.view` | `core.settings.read` | D | Direct rename. |
| `settings.manage` | `core.settings.write` (D), `core.settings.protected.write` (P) | Split | Existing holders receive the D key. The P key is granted only to Super Admin (DEC-060). |
| `plugins.view`, `plugins.manage` | Unchanged | Not in catalogue | Kept under their current names until a trusted plugin registry is approved (DEC-060). |

Not seeded in this work: `core.authority.manage`, `core.authority.approve`, `core.delegation.manage`, `core.identity.release`, `core.recovery.assist`. They belong to CAP-02 and CAP-03.

## 3. Owner decisions (DEC-060)

1. **Plugin keys:** `plugins.view` and `plugins.manage` stay as they are.
2. **`core.audit.read` (P):** Super Admin keeps audit access. A general role cannot receive it. This is enforced by refusing to attach a P key to any role other than the protected Super Admin role.
3. **Splitting `users.manage` and `roles.manage`:** Existing holders keep the same effective access after the split.

## 4. Phases (each needs its own owner authorization before it starts)

**Phase 0. Tests first.** Add tests that describe the target behaviour: each route and page requires the correct new key, a missing key is refused on the server, and a general role cannot receive a P key.

**Phase 1. Migration.** One reversible migration that:
- renames `users.view`, `audit.view`, `settings.view` in `permissions.capability_key`;
- creates the new D keys and copies `role_permissions` links from the old keys (for example `users.manage` → four new keys);
- creates the P key and links it only to the protected Super Admin role;
- writes `down()` to restore the earlier keys and links.

The migration must not delete any data. It runs first on `psd_test_db`, then on the dev database, with a verified connection before each run.

**Phase 2. Seeder.** Update `RbacSeeder::CAPABILITIES` and the Super Admin role so it holds every key.

**Phase 3. Application code.** Update the `can:` middleware on routes, `Authorizer`, the controllers listed in section 1, `RoleCsvImport`, `HandleInertiaRequests` and the Roles Vue pages. Remove every use of an old key. No alias is kept, because the proposal forbids catalogue-key aliases.

**Phase 4. CSV compatibility.** Role CSV files that contain old keys are refused with a clear message that names the new key. The owner decides later whether a conversion step is needed.

**Phase 5. Verification.** Run the full test suite on `psd_test_db`. Run the migration and its rollback on the dev database. Record the commands and results in a verification note.

**Phase 6. Documentation.** Update the register and the CAP-01 status once Phase 5 passes.

## 5. Risks and controls

- **Access loss:** The split in Phase 1 must not remove access from any existing role. Phase 0 tests check this before the migration runs.
- **Lockout:** The last active Super Admin must keep every key. Existing continuity tests (`SuperAdminContinuityTest`) must still pass.
- **Protected key misuse:** A P key attached to a general role is refused by the server, not only hidden in the interface.
- **Data loss:** The migration is reversible and runs only after a verified backup of the affected tables.

## 6. What is not part of this plan

- CAP-02 (control modes) and CAP-03 (protected approval transaction).
- WebAuthn and the assurance storage that a P key would need in future.
- Any production or hosting deployment.
