# PRE-03 staging and framework compatibility plan

**Status: ACCEPTED by the owner on 2026-12-14 (DEC-040). Staging database approval remains a separate authorization.**

This plan defines a non-web staging location, backup, and name-collision rules for PSD framework work. It authorizes no execution. Creating the staging folder, copying files, changing Apache, creating a database, or restarting a service each require a separate explicit owner authorization that names the exact target.

## 1. Approved baseline (owner decision DEC-039, 2026-12-14)

| Component | Version | Source |
|---|---|---|
| PHP | 8.4.27 | `scripts\php.ps1` (PSD runtime) |
| Composer | 2.10.3 | `scripts\composer.ps1` |
| Laravel framework | 13.46.0 | `composer.lock` |
| Inertia Laravel | 3.8.0 | `composer.lock` |
| Inertia Vue 3 | 3.11.0 | `package.json` |
| Vue | 3.5.47 | `package.json` |
| Bootstrap | 5.3.9 | `package.json` |
| Vite | 8.x (exact lock version to be confirmed) | `package-lock.json` |
| Node / npm | v24.15.0 / 11.12.1 | Observed 2026-12-14 |

Laravel 13.46.0 supersedes the 13.45.0 record in PSD-013. The change is recorded as a baseline decision, not as an unverified drift.

## 2. Staging location

- **Proposed path:** `C:\newserver\staging\psd-stg-<YYYYMMDD-HHMM>` (for example `psd-stg-20261214-1530`).
- **Not web-reachable:** the path must not be under `C:\newserver\xampp2\htdocs`, the Apache DocumentRoot, or any alias or vhost target. Before use, verify that a HEAD request to the staging path returns no content.
- **Not the working tree:** `C:\newserver\projects\psd` is never staged into or overwritten.
- **Environment:** use the PSD wrappers only (`scripts\php.ps1`, `scripts\composer.ps1`, `scripts\psd-env.ps1`). Do not change PATH, registry, profiles, or execution policy.

## 3. Name-collision rules

1. Generate the name with a timestamp. Never reuse an existing name.
2. Before creating, check that the target path does not exist. If it exists, stop and report it. Do not overwrite or merge.
3. Record the chosen path, creation time, and source commit hash in the evidence record.
4. A staging folder is never deleted automatically. Removing one requires a separate owner instruction naming its exact path.

## 4. Backup before any staging step

1. Record the working tree state: `git status`, `git rev-parse HEAD`, and the committed tree hash.
2. Copy the tracked source (`git archive HEAD`) into `C:\newserver\backups\psd-<timestamp>`. Exclude `.env`, `storage\`, and `vendor\`. Do not back up `.env` into any location outside the owner's control.
3. Write a SHA-256 manifest for the backup. Keep the backup outside `htdocs`.
4. Verify the backup by counting entries and checking a sample of hashes before proceeding.

## 5. Staging build steps (each step needs authorization)

1. Create the staging folder from the committed tree, not from the working tree.
2. Install from the lock files only: `composer install` with the committed `composer.lock`, and `npm ci` with `package-lock.json`. Do not run `composer update` or `npm install`.
3. Run `composer validate` and `php artisan about`, and confirm the framework version is 13.46.0.
4. Run `npm run build` and confirm the manifest and assets are produced.
5. Run the test suite against a **separate** test database only. The staging database name and credentials must be approved separately. Do not create a database without that approval.

## 6. Verification checklist

| Check | Expected result |
|---|---|
| Framework version | 13.46.0 |
| Staging path reachable via `localhost` or `127.0.0.1` | No content (HTTP 404 or refused) |
| Composer and npm installs | Use lock files, no version drift |
| Tests | Run on the approved test database only |
| Working tree (`projects\psd`) | Unchanged |
| `htdocs\psd` (stale copy) | Unchanged, per KI-010 |

## 7. Rollback

- Stop the staging process. Do not change Apache, PATH, or services.
- Keep the staging folder for evidence until the owner decides. Remove it only on explicit instruction.
- Restore from the backup only under an approved procedure, after verifying the current state.

## 8. Out of scope

- Production deployment and cPanel configuration.
- Apache changes, virtual hosts, and the `htdocs\psd` exposure (KI-010). These belong to PRE-02, which is waived only for PRE-03 under DEC-038.
- Creating or altering any database, user, or grant.
- DES-02, DES-03, CORE-01, or any dependent task.

## 9. Open items before acceptance

1. Vite lock version confirmed as 8.4.1 from `package-lock.json` on 2026-12-14, matching the PSD-013 record.
2. Choose the approved staging database name and account, separately from `psd_db` and `psd_test_db`.
3. Backup destination fixed by the owner: `C:\newserver\backups\psd-<timestamp>`. It is outside `htdocs` and the working tree.
