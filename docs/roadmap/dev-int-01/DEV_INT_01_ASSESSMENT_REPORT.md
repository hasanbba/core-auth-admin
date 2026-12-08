# DEV-INT-01 — Workspace Integration Readiness and Collision Assessment

**Disposition:** Assessment completed for owner review. **No workspace integration is authorized or performed.** The assessment is partial where Windows volume, effective ACL, HTTP, or file-system identity evidence remains unavailable.

## 1. Authority and execution boundary

The Project Owner authorized read-only assessment and preparation of a future integration authorization package. The review clarification allows assessment Markdown in PSD and operational manifests outside served roots. Read-only inspection of the 14-file DEV-LOCAL-02 evidence directory was explicitly authorized. No Composer, PHP, Artisan, application, database, Git, frontend, HTTP, or server configuration operation was run. No source project or destination technical file was intentionally modified.

**Documented procedural deviation:** An interrupted serialization command briefly created `dev-int-01-inventory-working.json` in the PSD root. I detected it, confirmed its resolved path was inside the authorized workspace, and removed that exact temporary file. A later read-only check found it absent. The file contained assessment paths and metadata; it was not part of the final workspace deliverables. This temporary write/removal is disclosed because the original prompt prohibited creating and deleting operational artifacts under the workspace. No claim is made that the task involved zero filesystem mutations. No other temporary review directory was created in PSD.

Owner-approved extraction history remains as accepted: DEV-LOCAL-03-R1 evidence had earlier been extracted temporarily under PSD, removed before this task, and its historical HTTP exposure remains unverified. This task performed no HTTP request or endpoint activation.

## 2. Directly observed roots and coverage

Observation time: **2026-12-08 03:17:11 +06:00**. The execution environment was PowerShell 7.7.0 under `DESKTOP-NHU4C8S\mhamu`. It is not Windows PowerShell 5.1. Both approved roots resolved to their expected literal paths on drive `C:`. Read-only `fsutil file queryfileid` returned:

| Root | File ID | Owner observed | Attributes |
|---|---|---|---|
| PSD destination `C:\newserver\xampp2\htdocs\psd` | `0x0000000000000000000d0000001efc8b` | `DESKTOP-NHU4C8S\mhamu` | Directory |
| Private Laravel source `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project` | `0x00000000000000000049000000121943` | `BUILTIN\Administrators` | Directory |

Both roots are on `C:`. The volume serial could not be queried: `fsutil fsinfo volumeinfo C:` returned Access denied (exit 1). File IDs and resolved paths are evidence, but the physical volume serial and broader host identity remain unverified.

The complete no-follow metadata enumeration reported:

| Tree | Files | Directories | Bytes | Enumeration errors | Reparse points seen |
|---|---:|---:|---:|---:|---:|
| PSD destination | 167 | 15 | 3,095,035 | 0 | 0 |
| Private Laravel source | 9,164 | 1,370 | 50,841,404 | 0 | 0 |
| DEV-LOCAL-02 operation evidence | 14 | 0 | 740,284 | 0 | 0 |

The initial per-file hash traversal was stopped after it stalled without producing progress. A fresh no-follow metadata traversal then completed across each permitted root with no access errors or reparse points. Destination files were all SHA-256 hashed. In the source, 48 non-sensitive, non-vendor/runtime files were hashed, including the two colliding files and reviewed skeleton candidates. Hashing was skipped for 9,103 vendor files, 11 runtime storage files, and two local/configuration paths, `.env.example` and `.npmrc`. No secret/configuration contents were read. The three vendor paths containing “Secret” or “Credential” in their names were classified as excluded vendor code and their contents were not read.

The combined manifests show maximum relative path length 139 characters, no paths over 240 characters, no reserved Windows names or trailing-dot/space names, and two cross-tree case-insensitive duplicate paths. No case-only collision was found. Hard-link and alternate data stream inspection was not performed. These and the incomplete source SHA-256 coverage are documented limits.

Detailed manifests, collision rows, protected destination list, ACL descriptors, root identity, and evidence hashes are outside `htdocs` at:

`C:\Users\mhamu\.codex\visualizations\2026\12\05\01a2484b-f403-77f3-9b3e-fdddecfdd7bc\DEV-INT-01-2026-12-08`

The directory was created and checked not to be under the known XAMPP2 `htdocs` root. Its files are operational evidence and are not included in the PSD workspace.

## 3. ACL and reparse assessment

No reparse point was encountered in the three authorized inventories. The traversal explicitly checked `FileAttributes.ReparsePoint` and did not descend into such entries. This is direct evidence for the observed enumeration only; it does not prove volume-wide or future absence.

`Get-Acl` descriptors were read for the PSD root and its `docs`, `scripts`, `.vscode` directories; the private staging operation root, project root, `vendor`, `storage`, `public`, and evidence directories; and `C:\newserver\projects`/`psd-staging` parent paths. Raw SDDL and ACE records are stored only in the external `acl-observations.json`.

The PSD root and sampled child directories inherit an **Allow Modify** ACE for `NT AUTHORITY\Authenticated Users`, as well as inherited Administrators, SYSTEM, and Users entries. This is a material local integrity concern for a governance/application root. Effective access for every group member was not calculated. Do not change permissions under this task. The candidate parent `C:\newserver\projects` has protected inheritance and observed Allow FullControl entries for SYSTEM, Administrators, and the current owner; the candidate child `C:\newserver\projects\psd` does not currently exist.

The private operation project root reports owner `BUILTIN\Administrators` with inherited FullControl entries for SYSTEM, Administrators, and the named owner. The evidence directory has protected inheritance and FullControl entries for the named owner, Administrators, and SYSTEM. This is ACL descriptor evidence only, not a complete effective-access check.

An attempt to query `Win32_Service` and `Win32_Process` for the current XAMPP2 Apache identity failed because CIM access was denied to this client. The Apache service/process identity, effective file rights for that identity, PHP execution identity, group expansion, deny ACE interactions, hard links, and alternate data streams remain unverified. Windows PowerShell 5.1 owner commands for these gaps are in [OWNER_READ_ONLY_COMMANDS.md](OWNER_READ_ONLY_COMMANDS.md).

## 4. Installed Laravel baseline reconciliation

Read-only current file hashes match the recorded DEV-LOCAL-02 integrity values:

| Item | Current size | Current SHA-256 | Recorded comparison | Result |
|---|---:|---|---|---|
| `composer.json` | 2,678 | `dc30862e917de4ddf6866056c83eeabcac72c078e5ed604ddcecc73147a1ceaa` | S11-A manifest hash | Match |
| `composer.lock` | 315,360 | `ecc225767cbfe97c035a618e68ea94a3e86afa7bca27fe278f206b4fef0e20c4` | S11-A lock hash | Match |
| `vendor/composer/installed.json` | 331,510 | `20235ad193ddfab3becd79eb750bc6f2729137e774b611efc0bb8de9c67a21e7` | Preserved evidence copy | Match |
| `artisan` | 425 | `f91a517c0c5d3a904c3f390933964a5e08ec1fc68146882730daac4aca4ffcec` | Current identity only | Read-only hash |

File-derived data identifies 110 installed packages and Laravel Framework `v13.45.0`; the skeleton requires `laravel/framework` `^13.17` and PHP `^8.3`. Preserved owner execution evidence identifies Laravel skeleton tag `v13.11.0`, 77 runtime plus 33 development packages, and historical PHP `8.4.27`. Resolved dependency constraints include PHP `>=8.4.1`. No runtime command was executed in DEV-INT-01. `.env` is absent; `.env.example` and `.npmrc` were not read or hashed, and must remain excluded pending explicit review. `vendor`, runtime `storage`, and all generated/cache contents are excluded from any candidate integration by default.

The 14 operation evidence files were read and SHA-256 hashed; their exact hashes are in external `operation-evidence-manifest.json`. This does not re-authenticate the historical transcripts or establish current PHP/Composer execution readiness.

## 5. Exact source-to-destination comparison

Every source and destination relative path is represented in the external manifests. There are **two exact-path collisions**, zero case-only collisions, 9,162 source-only paths, and 165 destination-only paths. Both collisions have different byte lengths and SHA-256 values:

| Path | Private source | Existing PSD destination | Proposed disposition |
|---|---|---|---|
| `AGENTS.md` | 1,446 bytes; `fc7f68b818002266982ebc3e423826ce67988c1edb4532bb1b086a17744cd890` | 8,898 bytes; `29c61ee2ee9890ae5af673e972c197ba775ef41529d7d65664e3c96925925c32` | Preserve PSD instructions. Any future combination needs separate line-level owner review. |
| `README.md` | 3,700 bytes; `1ed7f729d514ddbddaac5944a07298c3c896099ae3cab8667030145cf8ff0e47` | 6,948 bytes; `3066e0569ad4ee9afd1410d105e6a566f39ce0343250dab15197b44d4586e77e` | Preserve PSD README. No overwrite. |

Of 9,162 source-only paths, 9,103 are `vendor` dependencies and 11 are runtime `storage` files, both excluded. Two paths, `.env.example` and `.npmrc`, are local/configuration holds and must not be copied without separate review. The remaining 46 paths are potential Laravel skeleton files, each listed in `source-only-review.json`; none is approved for addition by this task.

All **165 destination-only paths** are protected by default. The complete path, size, metadata, and SHA-256 list is `protected-destination-files.json`. This includes PSD documentation, instructions, scripts, local editor settings, roadmaps, accepted evidence reports, and the 635-row PRE-01 validation record. The two colliding PSD files are also preserved. No normative roadmap dependency, requirement, readiness status, or acceptance criterion was altered.

## 6. Alternative development workspace assessment

| Location class | Evidence and advantages | Limits | Assessment |
|---|---|---|---|
| Dedicated `C:\newserver\projects\psd` | Candidate directory is absent. Its parent `C:\newserver\projects` has protected inheritance and a narrow observed ACL. It is outside the known `C:\newserver\xampp2\htdocs` document root. Separates app source from PSD governance docs. | Child identity/ACL/reparse state does not exist yet. Apache aliases and future vhost routing remain unverified. Requires separate creation/integration authorization. | **Recommended candidate**, subject to owner path decision, child ACL plan, and PRE-02 HTTP verification. |
| Existing private staging project | Present on `C:` outside the known `htdocs` root. Current accepted skeleton and lock hashes match recorded evidence. | This is the preserved bootstrap source and should remain a recoverable baseline. It is not a separate development checkout; editing it would change the accepted staging artifact. Aliases remain unverified. | Preserve as immutable source/recovery baseline. Do not integrate in place. |
| Separate drive or user-scoped development root | Could provide a distinct workspace and simplify separation from XAMPP. | No suitable alternate drive or exact user-scoped candidate was inspected. Volume, ACL, backup, reparse, and alias state are unknown. | Future option only; assess a specific path before choosing. |
| Existing `htdocs` PSD workspace | Exact destination is present. Existing PSD governance state is well inventoried and 165 files are destination-only. | Under known XAMPP2 `htdocs`; `localhost/psd` and aliases can expose paths. HTTP is unverified. Inherited Authenticated Users Modify ACE raises local integrity concerns. Two conflicting root-file collisions. | **Not recommended** for private Laravel source. Retain it for governance documentation unless a later protected architecture and owner decision explicitly say otherwise. |

Recommendation: keep the accepted staging installation unchanged and, after separate authorization and gate review, use a dedicated private development checkout candidate such as `C:\newserver\projects\psd`. This does not satisfy production deployment or live-runtime gates. A later Apache virtual host may target only that checkout's approved `public` directory after design review, but a public-only vhost alone does not prove all aliases, `localhost/psd`, static paths, or alternate virtual hosts are safe.

## 7. HTTP exposure protection plan

HTTP exposure is **unverified**. No HTTP request, browser check, marker, diagnostic, or server configuration read was performed in DEV-INT-01. Prior PRE-01/WEB-01 records establish historical observations and unresolved verification; they do not establish current route behavior for the candidate workspace or the temporary R1 extraction.

Before any sensitive files enter a served tree, a separate authorized PRE-02 task must:

1. Establish current Apache process/service identity, active configuration files and include order, effective directory/alias/vhost rules, parent document root, and all alternate mappings.
2. Evaluate `localhost/psd`, `psd.test`, direct static paths, aliases, indexes, dotfiles, config/source, vendor, storage, backups, archives, docs, and development artifacts.
3. Use only harmless unique fixtures, never secrets or real config. Verify expected public access and denied private paths from each reachable route, including IPv4/IPv6 and relevant client paths under its authorization.
4. Review logs and status evidence, clean up only the exact authorized fixtures, verify cleanup and hashes, and obtain owner acceptance.
5. Re-run the relevant exposure checks after any document-root or Apache mapping change.

Preferred design is a development directory outside `htdocs`, plus a separately reviewed vhost whose document root is the approved `public` directory and no alias exposes the parent. Validate that default vhosts and the parent `htdocs` root cannot reach the checkout. No route or configuration is changed by DEV-INT-01.

## 8. Backup, recovery, and rollback design

No backup or rollback artifact was created. A later separately authorized task should select and validate an exact backup path outside every served root, ideally under a protected owner-only location. Before changes, capture the destination's complete file/directory manifest, hashes, ACL and reparse metadata, plus a byte-exact backup. Verify archive integrity, every backup hash, and restore feasibility before any write.

Preserve the accepted private staging source unchanged. Apply only an exact owner-approved path manifest. Prefer additions only; any overwrite needs per-path owner disposition and verified backup. On interruption, path identity drift, ACL/reparse change, or hash mismatch, stop and preserve current state. Roll back only specifically changed paths from verified copies. Remove only exact, hash-identified files created by the authorized operation; leave nonempty directories or unexpected files untouched for owner review.

## 9. Formal gate reconciliation

| Gate | Current formal status | DEV-INT-01 effect |
|---|---|---|
| PRE-01 | PARTIAL — safe web-runtime verification blocked; formal acceptance pending; WEB-01 deferred as recorded | No status change; no web diagnostic. |
| PRE-02 | BLOCKED; HTTP exposure protection not accepted | No HTTP probes/configuration. Remains required before sensitive placement. |
| PRE-03 | BLOCKED; framework compatibility/staging plan not formally accepted for workspace integration | Assessment does not approve this decision. |
| PSD-010 | BLOCKED and unauthorized; separately accepted private bootstrap is evidence only | No installation, merge, or initialization. |
| DEC-014 | Mandatory and pending | Unchanged. |
| DB-A01–03 | Proposed | Unchanged; no database work. |

The task dependency matrix remains PRE-01 → PRE-02 → PRE-03 → PSD-010. No dependency or normative acceptance rule was changed. DEV-SEC-01 remains specific to DEV-LOCAL-02.

## 10. Proposed DEV-INT-02 integration runbook

See the separate [DEV-INT-02 proposed runbook](DEV_INT_02_PROPOSED_RUNBOOK.md) for prerequisites, path dispositions, sequence, stop conditions, and future validation evidence. It is proposal-only; a separate owner authorization is required. No integration is currently authorized.

## 11. Individual acceptance results

| ID | Result | Evidence and limitation |
|---|---|---|
| DEVINT01-AC01 | PARTIAL | Exact resolved roots, `C:` drive, root owners and file IDs recorded. Physical volume serial query failed with Access denied. |
| DEVINT01-AC02 | PASS | No-follow inventories completed for 9,164 source and 167 destination files with zero traversal errors and zero reparse points observed. Hash coverage limits are recorded separately. |
| DEVINT01-AC03 | PARTIAL | No reparse points, inaccessible entries, or overlong/reserved paths observed. Hard-link and alternate-stream checks were not performed. |
| DEVINT01-AC04 | PARTIAL | Root and selected directory ACL descriptors/SDDL recorded; inherited Authenticated Users Modify ACE observed at PSD. Effective access calculation, Apache/PHP identity and group expansion were not possible because CIM access was denied. Owner commands are supplied; they do not count as verification. |
| DEVINT01-AC05 | PASS | Manifest/lock hashes match S11 records; installed metadata reads 110 packages and Framework v13.45.0; skeleton tag v13.11.0 and PHP evidence reconciled without execution. |
| DEVINT01-AC06 | PASS | Every path is included in source/destination manifests, source-only register, exact collision register or protected destination list. Two exact collisions, zero case-only collisions. |
| DEVINT01-AC07 | PASS | Vendor/runtime paths excluded; `.env.example` and `.npmrc` held without reading contents; `.env` absent. No secret values were disclosed. |
| DEVINT01-AC08 | PARTIAL | All four location classes compared. `C:\newserver\projects\psd` parent metadata is promising but child is absent; separate drive/user path and alias state are unknown. |
| DEVINT01-AC09 | PASS | HTTP classified unverified. Protection design and later harmless-probe requirements documented; no probe or configuration action occurred. |
| DEVINT01-AC10 | PASS | Bounded backup and rollback design documented; no backup created. |
| DEVINT01-AC11 | PASS | Current PRE-01/PRE-02/PRE-03/PSD-010, DEC-014, DB-A01–03 and dependency statuses reconciled; none changed. |
| DEVINT01-AC12 | PASS | Proposed DEV-INT-02 sequence, acceptance evidence, authorization text and stop conditions are reviewable. No integration occurred. |
| DEVINT01-AC13 | PARTIAL | No technical changes were intended or performed; selected current hashes and paths were read-only verified. A temporary in-workspace inventory artifact was created and removed as disclosed above. No complete before/after host snapshot proves all external preservation. |

**Totals: 8 PASS, 5 PARTIAL, 0 BLOCKED.** PARTIAL results are not acceptance of integration readiness.

## 12. Remaining blockers and stop boundary

- PRE-01 formal acceptance remains pending and WEB-01 remains deferred.
- PRE-02 HTTP exposure protection is blocked and unverified.
- PRE-03 compatibility/staging decision and PSD-010 remain blocked/unauthorized.
- Effective ACL/access checks for all relevant identities are incomplete. Apache/CIM identity access is denied in this execution context.
- Volume serial is unavailable; hard-link and alternate data stream checks remain outstanding.
- Two root-file collisions require individual owner disposition. Existing PSD content remains protected.
- `C:\newserver\projects\psd` is only a candidate path; it does not exist and has not been authorized for creation or integration.
- DEV-LOCAL-03 temporary extraction historical HTTP exposure remains unverified.

### Evidence artifact locations

Operational manifests were kept outside the known served roots in `C:\Users\mhamu\.codex\visualizations\2026\12\05\01a2484b-f403-77f3-9b3e-fdddecfdd7bc\DEV-INT-01-2026-12-08`. They include source/destination inventories, collision and protected-file registers, path/ACL observations, summary metrics, and the 14-file operation-evidence SHA-256 manifest. ACL descriptors and full path inventories are operational evidence; review them at that external location and do not copy them into public documentation. No final ZIP export was requested or created.

The owner-operated PS 5.1 commands in [OWNER_READ_ONLY_COMMANDS.md](OWNER_READ_ONLY_COMMANDS.md) are focused follow-up checks, not results. In particular, no Apache identity, effective access result, HTTP exposure result, hard-link scan, or alternate-stream scan is asserted here. Do not repeat completed Composer, Artisan, database, or runtime evidence collection.

Stop at owner review. Do not initiate DEV-INT-02 or any workspace integration, relocation, initialization, dependency install, Git, database, frontend, HTTP, or configuration work.
