# PRE-02 Option A: stale public copy moved out of the served tree

Written for: the Project Owner reviewing KI-010 closure.

Status: the stale copy was moved on 2026-12-14 under the owner's choice (backup move, not deletion). This note does not close KI-010. Closure is a separate owner decision.

## Decision

The owner chose to move `C:\newserver\xampp2\htdocs\psd` to a non-public backup folder, not delete it.

## Action

| Item | Detail |
|---|---|
| Source | `C:\newserver\xampp2\htdocs\psd` (177 files, 19 directories, 4.2 MB) |
| Destination | `C:\newserver\backups\htdocs-psd-stale-20261214-045206\psd` |
| Method | Directory move on the same drive. No file was deleted or edited. |
| Manifest before and after | `manifest-before.txt` and `manifest-after.txt` in the same backup folder. Identical (file sizes and paths). |
| Archive hash | `psd.zip` SHA-256 `46b9f34ed07650e4fb45b4bf63c9cc...`, verified after the move (`OK`). |

The stale copy was not the working project. The working repository is `C:\newserver\projects\psd`. The stale copy differed from it in `AGENTS.md`, `README.md` and `CHANGELOG.md`.

No `.env`, key or certificate file was found in the copy during inventory.

## Verification (HTTP status codes only)

| Request | Result |
|---|---|
| `http://127.0.0.1/psd/AGENTS.md` | 404 |
| `http://127.0.0.1/psd/` | 404 |
| `http://localhost/psd/AGENTS.md` | 404 |
| `https://127.0.0.1/psd/AGENTS.md` | 404 |
| `http://psd.test/` | 200 |
| `http://127.0.0.1/dashboard/` | 200 |
| `http://localhost/dashboard/` | 200 |

## Not changed

- The Apache deny block for `htdocs\psd` (DEC-049) is still in `psd-deny.conf`. It now points to a folder that does not exist. Removing it would be a configuration change with an Apache restart, and it is not done. It is harmless to keep.
- No Apache configuration was changed in this step.
- KI-010 remains open until the owner accepts its closure.

## Remaining points

- The backup folder holds the stale copy, including `psd.zip`. Its access should be restricted to the owner.
- Deleting the backup is a separate, irreversible decision and is not part of this step.
- Removing the now-unused deny block needs its own owner approval and restart.

## Backup folder access restriction (2026-12-14)

Requested by the owner after the move.

- Before: inherited from `C:\newserver\backups`, which gave `BUILTIN\Users` read and `Authenticated Users` modify.
- Action: inheritance removed, then explicit full control only for the owner account, `SYSTEM` and `BUILTIN\Administrators`, applied to all 200 items (folder, subfolders and files).
- A first recursive attempt left the child file with an empty ACL, which would have blocked even the owner. It was corrected by an explicit per-item grant. No item has an empty ACL now.
- Verified after the correction: 0 access entries for any other principal; the owner can read the file. The tree holds 180 files: 177 stale-copy files plus `manifest-before.txt`, `manifest-after.txt` and `psd.zip.sha256`.
- Not verified: access by a separate standard user account. No such account was tested.

## Rollback

Move `C:\newserver\backups\htdocs-psd-stale-20261214-045206\psd` back to `C:\newserver\xampp2\htdocs\psd`. The manifest in the same folder lists the expected contents.
