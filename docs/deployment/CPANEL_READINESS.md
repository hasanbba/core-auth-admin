# cPanel Deployment Readiness Checklist

Status: **checklist only**. No cPanel host has been verified. The production host, its PHP version, its extensions and its database privileges are unverified. A deployment needs a separate owner-approved task (see `AGENTS.md`).

Written for: the operator who will run the first deployment.

## 1. Host requirements (verify on the actual host)

- PHP 8.3 or later (`composer.json` requires `^8.3`). Development runs PHP 8.4.27.
- PHP extensions Laravel needs: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `intl` if used by a dependency.
- MariaDB or MySQL. Development runs MariaDB 10.11. Confirm CHECK constraints are enforced on the host version, because the schema relies on them.
- Document root can be set to `public/`. If the host cannot do this, stop. Do not deploy the project into a web-readable folder.
- Shell access or the cPanel "Terminal" for `php artisan` commands, or a way to run them locally and upload the result.

## 2. What goes on the server

Upload the following. Everything else stays off the server or out of the public root.

| Path | Public? | Notes |
|---|---|---|
| `public/` (document root) | Yes | Contains `index.php`, the compiled `public/build/` and the `.htaccess` file. |
| `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `vendor/` | No | Above the document root. |
| `storage/` | No | Must be writable by the web server user. |
| `.env` | No | Created on the server. Never uploaded from development. |

- `public/build/` is git-ignored. Build it on the development machine with `npm run build` and upload the output. The host does not need Node.js.
- `vendor/` is git-ignored. Install it on the server with `composer install --no-dev --optimize-autoloader`, or upload a vendor folder built with the same flags.
- The `sessions` table migration is included. Do not add a `cache` or `jobs` table; the code does not use them.

## 3. Environment file (`.env` on the server)

Start from `.env.example`. Set these values:

| Key | Production value | Why |
|---|---|---|
| `APP_ENV` | `production` | Disables local-only behaviour. |
| `APP_DEBUG` | `false` | Debug pages leak configuration. |
| `APP_URL` | The real HTTPS URL | Used for generated links. |
| `APP_KEY` | Generated on the server with `php artisan key:generate` | Never copy the development key. |
| `DB_CONNECTION` | `mariadb` | Matches the migrations. |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Production values | See section 4. |
| `SESSION_DRIVER` | `database` | Required for immediate session revocation. |
| `SESSION_SECURE_COOKIE` | `true` | Send the session cookie only over HTTPS. |
| `CACHE_STORE` | `file` | No cache table is shipped. |
| `QUEUE_CONNECTION` | `sync` | No jobs table is shipped. |
| `LOG_LEVEL` | `warning` or `error` | Avoid logging request details. |
| `PSD_ADMIN_*` | Set only for the seeding run | Remove the password afterwards. |

Keep `.env` at permissions that stop other users reading it. Never commit it.

## 4. Database

1. Create the database and a dedicated application user in cPanel's MySQL tool.
2. Grant that user only the privileges it needs on that database. Do not use the root or account-owner login.
3. Do not share development and production databases. Keep `psd_test_db` for tests only.
4. Take a backup before every migration.

## 5. First-run commands

Run these in the document root's parent folder, with PHP 8.3+ selected:

```bash
php artisan migrate --force
php artisan db:seed --force     # DatabaseSeeder: admin user, RBAC, settings
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- `db:seed` needs `PSD_ADMIN_PASSWORD` set (at least 12 characters). It stops with an error if the password is missing.
- After seeding, remove `PSD_ADMIN_PASSWORD` from `.env` and run `php artisan config:cache` again.
- After any `.env` change, run `php artisan config:clear` and then `config:cache` again.

## 6. Permissions

- `storage/` and `bootstrap/cache/` are writable by the web server user. Nothing else needs write access.
- Folders are not world-writable. Files are not executable.
- `.env` is readable only by the account that runs PHP.

## 7. Verify before opening to users

Run each check on the real host and record the result.

- [ ] `https://<domain>/` opens the login page and loads `public/build` assets.
- [ ] `https://<domain>/.env`, `/composer.json`, `/vendor/`, `/storage/`, `/app/`, `/docs/` and `/bootstrap/cache/` all return 403 or 404.
- [ ] Login with the admin account works. A wrong password is rejected. Five failures for one account lock sign-in for 900 seconds.
- [ ] The dashboard, users, audit log and settings pages open for the admin.
- [ ] Changing the site name updates the admin shell and the login page brand.
- [ ] Logging out, then logging in, works. The session cookie has the `Secure` and `HttpOnly` flags (check in the browser's developer tools).
- [ ] The admin's initial password is changed, which also revokes other sessions.
- [ ] `APP_DEBUG=false` is confirmed: a deliberate bad URL shows a generic error page, not a stack trace.

## 8. Rollback

- Before deploying, keep the previous `public/` and `vendor/` folders and a database backup.
- If a deployment fails, restore the previous folders and database backup together. Restoring only one of them can leave the app inconsistent.

## 9. Open items (not yet verified)

- The production host, PHP version and extensions are not confirmed.
- Forgot-password flow is not built (needs a mail provider decision).
- Decided by the owner: existing super administrators are not forced to change their password on upgrade. Only new or admin-reset accounts are forced.
- HTTP exposure checks in section 7 have not been run on any host.
- The browser tab title and the site-name change in a live browser are not verified (see the last report).
