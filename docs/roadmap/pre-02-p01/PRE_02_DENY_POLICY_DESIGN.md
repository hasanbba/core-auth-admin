# PRE-02 deny policy design (design only)

Written for: the Project Owner reviewing how the PSD repository is kept out of Apache's public document root.

Status: design proposal only. It is not authorized, it changes no configuration, and it does not accept PRE-02. Execution needs separate owner authorization and approval, as set out in the gates below.

Recorded on: 2026-12-14. Baseline: repository commit `b4dd3e5`, read-only inventory of the Apache configuration under `C:\newserver\xampp2\apache\conf` from the same date.

## 1. Current state (verified read-only)

- Active DocumentRoot is `C:/newserver/xampp2/htdocs` (`httpd.conf`, DocumentRoot line 252). The directory block for it grants `Require all granted` and sets `AllowOverride All`.
- The only deny rule for dotfiles is `<Files ".ht*"> Require all denied`. Nothing denies `htdocs\psd`.
- `extra/httpd-vhosts.conf` has no active VirtualHost. A `psd.test` vhost is therefore not configured.
- `extra/httpd-ssl.conf` is included and defines a `_default_:443` vhost whose DocumentRoot is `htdocs`. Whether SSL is running was not verified.
- `htdocs\psd` exists as a stale public copy. Its top-level names are `AGENTS.md`, `CHANGELOG.md`, `README.md`, `docs/`, `psd.zip`, `scripts/`, `undefined/` and `.vscode/`.
- KI-010 (High) records that earlier HTTP requests to some of these paths returned 200. This design does not repeat those requests.

## 2. Threat

Anyone who can reach the Apache host can read the public copy of the project, including governance documents, scripts and the `psd.zip` archive. Any future sensitive file placed under `htdocs\psd`, such as `.env`, `storage/`, `vendor/` or backups, would be exposed in the same way unless it is denied first.

## 3. Options

| Option | What it does | Assessment |
|---|---|---|
| A. Remove the public copy from the served tree | Back up `htdocs\psd`, then delete or move it outside the document root | Root-cause fix and preferred. Deletion or move needs its own explicit owner confirmation, because it is destructive. |
| B. Apache deny block for `htdocs\psd` | A dedicated `<Directory "C:/newserver/xampp2/htdocs/psd">` block with `Require all denied`, in a separate included file | Protects the path regardless of `.htaccess` or child directories. Needs a shared-config change and an Apache restart. |
| C. `.htaccess` inside `htdocs\psd` | Deny rule placed in the folder itself | Not recommended as the only control. It depends on `AllowOverride` and on the file remaining present, and it does not cover other mappings to the same directory. |

**Recommended combination:** A as the target state, with B as an interim control while A waits for owner approval. Option C is not the primary control.

## 4. Proposed effect of Option B (for future review only)

- One new include file, for example `conf/extra/psd-deny.conf`, referenced by one new `Include` line in `httpd.conf`. Nothing else changes.
- The block denies the canonical path and any `Location /psd` mapping. Denial must hold for `localhost/psd`, direct IP access and any alias that resolves to the same directory.
- Syntax is checked with `httpd -t` before any restart. Syntax checking does not prove effective behaviour, so behaviour must be tested separately.

## 5. Verification plan (future, after authorization)

1. Syntax check with `httpd -t` on the exact configuration.
2. Effective mapping check with `httpd -S` and the effective configuration.
3. Harmless marker fixtures only: a placeholder file inside `htdocs\psd` and a placeholder under a private name. No real secrets, no real `psd.zip` and no real `.env`.
4. Negative requests: `localhost/psd/...` and the IP-based equivalent must be denied.
5. Positive control: an unrelated public fixture in `htdocs` must still be served.
6. Neighbouring apps (`xampp`, `schoolERP`, `CCMS-app` and others) must be unchanged and still reachable.

## 6. Gates and recovery

- **Entry:** separate owner authorization naming the exact file, the exact directory and the restart window. A backup of the current `httpd.conf` and `extra/httpd-vhosts.conf` is taken first, with hashes.
- **Before activation:** review the exact diff, run `httpd -t`, and approve the restart separately.
- **Acceptance:** the verification plan above passes, with actual results recorded.
- **Rollback:** restore the backed-up `httpd.conf`, remove the include file, then run `httpd -t` and restart only under the same approval. Verify actual state after restoring.
- **Neighbouring services:** XAMPP dashboard, phpMyAdmin and other htdocs apps share this Apache. The restart interrupts them, so the window must be approved.

## 7. Open owner decisions

1. Option A (remove or move the stale copy, after backup) or Option B first as an interim control?
2. Confirm that the SSL default vhost (`httpd-ssl.conf`) must also be covered by the same block.
3. Confirm the restart window and who is informed of the interruption.
4. Confirm that the other htdocs apps are out of scope for PRE-02 and will be handled separately.

## 8. What this design does not decide

- It does not accept PRE-02 or DEC-038's exception scope.
- It does not change the DEC-038 risk statement: staging and any sensitive file placement must not depend on this exception until PRE-02 is accepted.
- It does not cover the WEB-01 diagnostic route or IPv6 and relay questions in the PRE-02-P01 package, which stay deferred.
