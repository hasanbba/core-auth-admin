# PSD-012 readiness design (design only)

Written for: the Project Owner reviewing how the development hostname, Apache virtual host and database targets should be set up before any change is authorized.

Status: design proposal only. It is not authorized, it changes no configuration, hosts file, database or service, and it accepts nothing. Execution needs a separate owner authorization that names exact paths, hostnames, accounts and the restart window.

Recorded on: 2026-12-14. Baseline: commit `17fea7e`, plus the read-only checks recorded below.

## 1. Predecessors

| Predecessor | Status | Source |
|---|---|---|
| PSD-010 Laravel fresh installation | ACCEPTED | DEC-046 |
| PRE-02 Protect project root | ACCEPTED as interim control (Apache deny for `htdocs\psd`) | DEC-049 |

Both hard predecessors are satisfied. PSD-012 still needs its own owner authorization before execution.

## 2. Current state (read-only, 2026-12-14)

- Apache: no active VirtualHost in `extra/httpd-vhosts.conf`. The shared document root is still `htdocs`, with the interim deny for `htdocs\psd`.
- Windows hosts file: no `psd` entry was found.
- `.env` contains the application keys `APP_NAME`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT` and `DB_DATABASE`. Values were not read or recorded.
- The application project is at `C:\newserver\projects\psd`, outside `htdocs`. Its public entry point is `public/`.

## 3. Proposed hostname and public root

- **Hostname (proposal):** `psd.test`, the name already referenced in `AGENTS.md`. The reserved `.test` suffix avoids clashes with real domains.
- **Public root (proposal):** `C:\newserver\projects\psd\public`, the Laravel public directory. The repository root must not be a document root.

## 4. Proposed Apache virtual host (not applied)

A dedicated include file, for example `conf/extra/psd-vhost.conf`, referenced by one `Include` line. The content would look like this:

```
<VirtualHost 127.0.0.1:80>
    ServerName psd.test
    DocumentRoot "C:/newserver/projects/psd/public"
    <Directory "C:/newserver/projects/psd/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Notes:
- Bind to `127.0.0.1` only, so the vhost is not exposed to the LAN.
- The repository root outside `public` stays outside any document root.
- `Require all granted` applies only to `public`. The interim deny for `htdocs\psd` is unchanged.
- Adding a `VirtualHost` changes how existing requests to port 80 are routed. A `NameVirtualHost`-style ordering check is needed before activation. The existing `_default_` behaviour must be confirmed.

## 5. Proposed hosts entry (not applied)

```
127.0.0.1    psd.test
```

Editing the Windows hosts file is a system-level change and needs its own explicit approval.

## 6. Proposed database targets (not applied)

Separate accounts for separate purposes, least privilege each:

| Purpose | Account (existing name) | Rights |
|---|---|---|
| Application runtime | `psd_app` | Only the rights the application needs on the application database |
| Migrations | `psd_migrator` | Schema changes, used only for approved migrations |
| Tests | `psd_test_runner` | Only the test database `psd_test_db` |

- Application and test databases stay separate. Destructive tests run only against `psd_test_db`.
- Passwords stay in `.env` or `.env.psd-mariadb-test`, and are never printed, logged or committed.
- The database rights actually granted are not verified by this design. That verification is a PSD-012 acceptance item.

## 7. Verification plan (future, after authorization)

1. `httpd -t` on the exact configuration, then a restart only under the approved window.
2. `httpd -S` to confirm the `psd.test` vhost maps to `public`.
3. HTTP check: `http://psd.test/` answers, and `http://psd.test/../` or repository paths are not served.
4. The interim deny for `htdocs\psd` still returns 403, and neighbouring apps still answer.
5. Web and CLI targets report the same application identity (`APP_NAME`, `APP_URL`).
6. Application and test database users are distinct. The application user cannot drop or migrate the test database, and the test user cannot reach the application database. Verified with harmless queries only.

## 8. Gates and rollback

- **Entry:** separate owner authorization naming hostname, vhost file, hosts change, database accounts and the restart window. Backups of `httpd.conf`, `httpd-vhosts.conf` and the hosts file are taken first, with hashes.
- **Before activation:** review the exact diff, run `httpd -t`, and approve the restart separately.
- **Acceptance:** verification plan above passes, with actual results recorded.
- **Rollback:** restore the backed-up files, remove the new include, restore the hosts file, then run `httpd -t` and restart under the same approval.

## 9. Owner decisions (2026-12-14)

1. **Hostname:** `psd.test`.
2. **Hosts file:** a single entry `127.0.0.1 psd.test` is approved for local development.
3. **Database accounts:** the existing `psd_app`, `psd_migrator` and `psd_test_runner` are used. No new account is created.
4. **Apache restart:** the window is not yet set. The owner will state the time later.

These decisions are input to PSD-012 execution. They do not authorize execution. Execution still needs a separate authorization that names the exact paths and the restart window.

## 10. What this design does not decide

- It does not accept PSD-012.
- It does not change the interim deny (DEC-049), the stale-copy decision (Option A) or the 443 listener decision.
- It does not authorize any database account creation or grant change.
