# Interim Apache deny removal: evidence

Written for: the Project Owner reviewing the removal of the DEC-049 interim control.

Status: applied on 2026-12-14. The owner chose this option, and the owner restarted Apache through XAMPP Control Panel as Administrator. This note does not change any accepted decision by itself.

## Reason

The folder `C:\newserver\xampp2\htdocs\psd` was moved out of the served tree under DEC-051. The deny block for that folder no longer had a target, so it was removed.

## Change

| Item | Detail |
|---|---|
| `httpd.conf` | Removed one line, `Include "conf/extra/psd-deny.conf"`. Nothing else changed (confirmed by diff against the backup). |
| `conf\extra\psd-deny.conf` | Moved (not deleted) to the backup folder. |
| Backup | `C:\newserver\backups\psd-deny-removal-20261214-050017\` (`httpd.conf`, `extra\psd-deny.conf`). |

`httpd -t` after the change: Syntax OK.

Hashes of the backup `httpd.conf` before the change: `edf7b9e81c8d18df2aaf6658aa756c974bab331f2817ee2e3d253c4d1b4f23f9`.

## Verification (after restart; HTTP and HTTPS status codes only)

| Request | Result |
|---|---|
| `http://psd.test/` | 200 |
| `http://psd.test/psd/AGENTS.md` | 404 |
| `http://127.0.0.1/dashboard/` | 200 |
| `http://127.0.0.1/xampp/` | 200 |
| `http://127.0.0.1/schoolERP/` | 200 |
| `http://127.0.0.1/psd/AGENTS.md` | 404 |
| `http://127.0.0.1/psd/` | 404 |
| `http://localhost/dashboard/` | 200 |
| `http://localhost/psd/AGENTS.md` | 404 |
| `https://127.0.0.1/psd/AGENTS.md` | 404 |
| `https://127.0.0.1/dashboard/` | 200 |

Vhost map (`httpd -S`): `127.0.0.1:80` default is `psd-fallback.conf`; `psd.test` is `psd-vhost.conf`.
The folder `htdocs\psd` does not exist.

## Risk after removal

- If someone recreates `C:\newserver\xampp2\htdocs\psd`, its contents become public again. No deny rule protects that path now.
- The deny rule can be reinstated from the backup if the folder is ever recreated.

## Rollback

Copy `psd-deny.conf` from the backup into `conf\extra\`, restore the `Include` line in `httpd.conf` (or copy the backed-up `httpd.conf`), run `httpd -t`, and restart Apache as Administrator.
