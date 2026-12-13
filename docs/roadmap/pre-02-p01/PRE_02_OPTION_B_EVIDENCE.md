# PRE-02 Option B interim deny: applied evidence

Written for: the Project Owner reviewing PRE-02 before deciding whether to accept this interim control.

Status: interim control applied on 2026-12-14 under the owner's instruction. This note does not accept PRE-02, does not accept KI-010, and does not authorize Option A (removal of the stale public copy).

## Scope applied

- Option B from `PRE_02_DENY_POLICY_DESIGN.md`: a Directory deny for the stale public copy `htdocs\psd` only.
- Other htdocs applications were left unchanged, as the owner decided.
- No file in the working repository changed. Apache configuration lives outside git.

## Changes

| Item | Path | Detail |
|---|---|---|
| New include | `C:\newserver\xampp2\apache\conf\extra\psd-deny.conf` | `<Directory "C:/newserver/xampp2/htdocs/psd"> Require all denied </Directory>` |
| Main config | `C:\newserver\xampp2\apache\conf\httpd.conf` | One line added after the outer `IfModule mod_proxy.c` block: `Include "conf/extra/psd-deny.conf"` |

Backup taken before the change: `C:\newserver\backups\psd-deny-20261214-042703\` (`httpd.conf`, `extra\httpd-vhosts.conf`).

| File | SHA-256 before | SHA-256 after |
|---|---|---|
| `httpd.conf` | `d4fd5ab28e9faf90b117d3aaba12316b9e6e93c818e8d1611fb4b89cae1538a7` | `341d1be8f00d5e0577270891014759e0210fcee68cfbacbaffad07f37fbf409a` |
| `extra\httpd-vhosts.conf` | `051e17ad3225001c77494aa88dfbe833c944e6ed0a65450a56e1b5699ac0ce3f` | unchanged |
| `extra\psd-deny.conf` | not present | `7b512cf3b787a9ea1d7a8f83ab086bd9e6cb01716be2655c6e3d32b71e6e9bd9` |

The `httpd.conf` change is a single line, confirmed by diff against the backup. Line endings are CRLF, as in the original.

## Problems during the change

1. The first insertion put the `Include` inside the `mod_proxy_ajp` `IfModule`. It was corrected before any restart, and the final placement is outside that block.
2. `httpd -k restart` failed because no Windows service named `Apache2.4` exists. Nothing changed.
3. Stopping the running Apache from a normal shell failed with access denied. Apache runs with higher privileges. The owner restarted it through XAMPP Control Panel as Administrator. No permission was bypassed.

## Verification (HTTP status codes only; no file content was read)

| Request | Result | Before change |
|---|---|---|
| `http://127.0.0.1/psd/AGENTS.md` | 403 | 200 |
| `http://127.0.0.1/psd/` | 403 | 200 |
| `http://127.0.0.1/psd/docs/` | 403 | not recorded |
| `http://localhost/psd/AGENTS.md` | 403 | not recorded |
| `http://127.0.0.1/dashboard/` | 200 | not recorded |
| `http://127.0.0.1/xampp/` | 200 | not recorded |
| `http://127.0.0.1/schoolERP/` | 200 | not recorded |
| `http://127.0.0.1/index.php` | 302 to `/dashboard/` | 302 |

`httpd -t`: Syntax OK.

## HTTPS (port 443) check

Read-only check on the same date. No configuration or service changed.

- `mod_ssl` is loaded (`LoadModule ssl_module` in `httpd.conf`).
- The running Apache process (PID 26256) listens on `0.0.0.0:443`, which means all network interfaces, not only loopback.
- Status codes over HTTPS (`curl -k`, status only): `https://127.0.0.1/psd/AGENTS.md` 403, `https://127.0.0.1/psd/` 403, `https://127.0.0.1/dashboard/` 200.
- The HTTPS deny therefore matches the HTTP result for localhost.

Observations and open points:

- The certificate was not validated (`-k`), so its validity was not checked.
- Access from other machines on the LAN over 443 was not tested. The listener accepts connections on all interfaces.
- The `_default_:443` vhost in `httpd-ssl.conf` was judged by status code only. Its `DocumentRoot` was not confirmed in a separate read.
- Local development of PSD does not need HTTPS. Production is planned for cPanel shared hosting, where the host manages SSL. Keeping the 443 listener on this machine adds exposure without a use here. Disabling it would be a separate change to shared Apache configuration and needs its own owner approval and restart.

## Not verified

- Certificate validity and LAN access over 443 (see above).
- Requests from other hosts or through other aliases.
- Whether the deny covers any future sensitive file placed in `htdocs\psd`. That needs its own design decision.

## Remaining risk

- `htdocs\psd` still exists on disk and is protected only by this Apache rule. Option A (backup, then removal from the served tree) is still open and needs its own owner decision.
- KI-010 stays open.
- PRE-02 stays BLOCKED until the owner accepts this evidence.

## Rollback

Restore `httpd.conf` from the backup folder, delete `extra\psd-deny.conf`, run `httpd -t`, then restart Apache from XAMPP Control Panel as Administrator.
