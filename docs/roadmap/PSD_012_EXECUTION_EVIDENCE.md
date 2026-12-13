# PSD-012 execution evidence (development hostname and targets)

Written for: the Project Owner reviewing PSD-012 before deciding whether to accept it.

Status: execution performed under the owner's authorization on 2026-12-14 at 04:43. This note does not accept PSD-012. Acceptance is a separate owner decision.

Design reference: `docs/roadmap/PSD_012_READINESS_DESIGN.md`. Owner decisions: section 9 of that document.

## Authorization

- Hostname `psd.test`.
- Hosts file: one entry `127.0.0.1    psd.test`.
- Existing database accounts only: `psd_app`, `psd_migrator`, `psd_test_runner`.
- Apache restart at 04:43, performed by the owner through XAMPP Control Panel as Administrator.

## Changes

| Item | Path | Detail |
|---|---|---|
| New vhost | `C:\newserver\xampp2\apache\conf\extra\psd-vhost.conf` | `ServerName psd.test`, `DocumentRoot C:/newserver/projects/psd/public`, bound to `127.0.0.1:80` |
| New fallback vhost | `C:\newserver\xampp2\apache\conf\extra\psd-fallback.conf` | `ServerName 127.0.0.1`, `DocumentRoot C:/newserver/xampp2/htdocs`, bound to `127.0.0.1:80` |
| Main config | `C:\newserver\xampp2\apache\conf\httpd.conf` | Three `Include` lines in order: `psd-deny.conf`, `psd-fallback.conf`, `psd-vhost.conf` |
| Hosts file | `C:\Windows\System32\drivers\etc\hosts` | One line added by the owner: `127.0.0.1    psd.test` |

Backups (hashes recorded at the time):
- `C:\newserver\backups\psd-012-20261214-044310\` (state before the vhost include)
- `C:\newserver\backups\psd-012-fallback-20261214-044654\` (state before the fallback include)

Final SHA-256 values:

| File | SHA-256 |
|---|---|
| `httpd.conf` | `edf7b9e81c8d18df2aaf6658aa756c974bab331f2817ee2e3d253c4d1b4f23f9` |
| `extra\psd-deny.conf` | `7b512cf3b787a9ea1d7a8f83ab086bd9e6cb01716be2655c6e3d32b71e6e9bd9` |
| `extra\psd-fallback.conf` | `92268c391f2649d4117f64415f0b54e6741d3fc2e150ce5afed28ec394371d17` |
| `extra\psd-vhost.conf` | `805cc4a9644663ca5f61b583412240d6e5a2b122d31bfe79f754e30bb2ad7671` |
| Windows `hosts` | `59b6aecb41c7743eb0a1ae252a7ea88ef61af456771e91095d2f10a153f4cda9` |

## Problem found and corrected

After the first restart, the new `psd.test` vhost became the default for `127.0.0.1:80`, because a named vhost on that address was listed before the main server. Requests to `127.0.0.1` by IP were then served from the PSD `public` directory. The XAMPP dashboard and neighbouring apps returned 301 or 404 by IP.

Fix: the `psd-fallback.conf` vhost with `DocumentRoot` `htdocs` was added before `psd-vhost.conf`, so it becomes the default for `127.0.0.1:80`. After the owner restarted Apache, the IP results were restored (see below).

No PSD file was served through this regression, but IP-based access to other apps was broken for a short time.

## Verification (HTTP and HTTPS status codes only; no file contents were read)

| Request | Result |
|---|---|
| `http://psd.test/` | 200 |
| `http://psd.test/psd/AGENTS.md` | 404 (no PSD file served) |
| `http://127.0.0.1/dashboard/` | 200 |
| `http://127.0.0.1/xampp/` | 200 |
| `http://127.0.0.1/schoolERP/` | 200 |
| `http://127.0.0.1/psd/AGENTS.md` | 403 |
| `http://127.0.0.1/psd/` | 403 |
| `http://localhost/dashboard/` | 200 |
| `http://localhost/psd/AGENTS.md` | 403 |
| `https://127.0.0.1/psd/AGENTS.md` | 403 |
| `https://127.0.0.1/dashboard/` | 200 |

Apache syntax (`httpd -t`): Syntax OK after each change.
Apache vhost map (`httpd -S`): `127.0.0.1:80` default is `psd-fallback.conf`; `psd.test` is `psd-vhost.conf`.

## Database accounts (read-only grant check)

The check connected with the credentials in the existing environment files and printed only the user, the database and the grants. No password or hash was printed or recorded.

| Account | Database used | Grants |
|---|---|---|
| `psd_app@127.0.0.1` | `psd_db` (from `.env`) | `SELECT, INSERT, UPDATE, DELETE` on `psd_db` only |
| `psd_test_runner@localhost` | `psd_test_db` (from `.env.psd-mariadb-test`) | `ALL PRIVILEGES` on `psd_test_db` only |

Both accounts hold only global `USAGE` plus their own database. The application account has no DDL rights. The test account is limited to the test database.

## Migration account (`psd_migrator`, owner terminal check)

The owner ran `SHOW GRANTS FOR CURRENT_USER();` as `psd_migrator@127.0.0.1` and shared only the grant lines. The password hash in the output is not recorded here.

| Account | Grants |
|---|---|
| `psd_migrator@127.0.0.1` | Global `USAGE` only, plus `ALL PRIVILEGES` on `psd_db` only |

- The migration account has no rights on `psd_test_db`, which keeps tests separate from migration rights.
- `ALL PRIVILEGES` on `psd_db` includes schema-changing rights (CREATE, ALTER, DROP). That is expected for a migration account, and it is limited to `psd_db`.
- Not checked: whether the account can reach other databases through a different host entry. Only `127.0.0.1` was reported.

## Not verified

- `psd_migrator` grants were checked later by the owner in a terminal (`SHOW GRANTS FOR CURRENT_USER();`, output only; see the section below).
- Web and CLI identity: `APP_NAME` and `APP_URL` were not compared from both contexts.
- Certificate validity and LAN access over 443 (see `PRE_02_OPTION_B_EVIDENCE.md`).
- Hostnames other than `psd.test`.
- Whether the `psd_app` account can reach `psd_test_db` was not tested by a query. The grants above show no such right.

## Remaining risk

- `htdocs\psd` still exists on disk and is protected only by the Apache deny (DEC-049). Option A (removal after backup) is not decided.
- KI-010 stays open.
- Development URL `psd.test` is available only on this machine and only through the hosts entry.
- Rollback: restore `httpd.conf` from the backup, remove `psd-vhost.conf` and `psd-fallback.conf`, restore the hosts file from its backup, run `httpd -t`, then restart Apache as Administrator.
