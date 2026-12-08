# DEV-INT-02-PREP — Focused Verification and Integration Preparation

**Disposition:** Preparation completed for owner review. **DEV-INT-02 is not authorized and the permanent destination remains absent.** The package is conditionally ready for a separate owner decision, with the gaps in this report unresolved.

## 1. Authority, model, and preserved history

The Project Owner approved `C:\newserver\projects\psd` as the permanent future development workspace, approved separating private development from live-runtime readiness in principle, approved the corrected file-classification direction, accepted DEV-INT-01 with limitations, and authorized this focused read-only preparation. This does not authorize destination creation, ACL changes, copying, cutover, or application/runtime work.

The three locations are: **A**, accepted private Laravel installation at `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project`; **B**, current PSD governance workspace at `C:\newserver\xampp2\htdocs\psd`; **C**, approved future destination at `C:\newserver\projects\psd`. Both A and B remain preserved. B remains the governance workspace until a separately authorized integration and cutover.

DEV-INT-01 remains historically **8 PASS / 5 PARTIAL / 0 BLOCKED**. The owner-supplied independent review remains **5 PASS / 8 PARTIAL / 0 BLOCKED**. The owner accepted DEV-INT-01 with its limitations. Neither score is replaced by this task's new result. The previous temporary inventory-file creation/removal in B remains disclosed; its later absence check is recorded, while historical HTTP accessibility remains unknown. The earlier evidence-package extraction deviation under B also remains part of the accepted history; no claim is made that it was never accessible over HTTP. No analogous temporary artifact was created in B during this preparation.

## 2. Verification outcome

Execution used PowerShell 7.7.0 as `DESKTOP-NHU4C8S\mhamu`, not Windows PowerShell 5.1. Before preparing external files, the output directory and its existing ancestors were checked: the directory is outside the known `C:\newserver\xampp2\htdocs` document root, the checked chain contained no reparse point, and directory creation succeeded. No probe file was used. The exact output directory is:

`C:\Users\mhamu\.codex\visualizations\2026\12\05\01a2484b-f403-77f3-9b3e-fdddecfdd7bc\DEV-INT-02-PREP-2026-12-08`

The destination C does not exist. `C:\`, `C:\newserver`, and `C:\newserver\projects` were present and not reparse points; the `psd-staging` ancestors of A and the `xampp2\htdocs` ancestors of B were also checked and not reparse points. Source A and B are on drive `C:`. Read-only file IDs were `0x00000000000000000049000000121943` for A and `0x0000000000000000000d0000001efc8b` for B. The file system is NTFS; `.NET DriveInfo` reported 478,493,536,256 total bytes and 228,175,343,616 available bytes at observation time. The physical volume serial remains unverified: `fsutil fsinfo volumeinfo C:` and `fsutil volume diskfree C:` returned Access denied (exit 1), and CIM drive queries were denied.

Source A's root owner is `BUILTIN\Administrators`; its sampled root ACL includes SYSTEM, Administrators, and the named owner with inherited FullControl. B is owned by the named owner and still has an inherited Allow Modify ACE for Authenticated Users, as previously reported. The parent of C, `C:\newserver\projects`, is owned by the named owner, has protected inheritance, and has direct FullControl entries for SYSTEM, Administrators, and the named owner. C itself has no ACL because it does not exist. These are observed ACL entries, not a full effective-access computation. No permissions were changed.

Relevant XAMPP2 Apache configuration files were read selectively. The on-disk main configuration names `C:/newserver/xampp2/htdocs` as DocumentRoot; the reviewed vhost file contains only commented example hosts; the reviewed XAMPP/userdir/default include files showed no mapping to `C:\newserver\projects` or `psd`. This is a static-file observation, not proof of the active configuration. The `Apache2.4` service query returned service-not-found (SC 1060), `Get-Process httpd` returned no such process, and Apache process-owner CIM inspection remained unavailable. Active Apache/PHP identity and effective access therefore remain unverified. No HTTP request, diagnostic, or endpoint was used.

For an offline copy into C, a live HTTP denial test is not proposed as an automatic prerequisite: C is outside the known document root, the reviewed on-disk configs have no mapping to C, no web server/runtime is to be activated by DEV-INT-02 Track A, and the operation only creates a private file tree. This does not establish that every active alias is absent or waive PRE-02. The proposed Track A authorization must require a restricted destination ACL and prohibit server mapping/activation; PRE-02 remains mandatory before any HTTP/runtime use.

## 3. File classification and expected consolidation

The accepted A inventory contains 9,164 files. The corrected, content- and SHA-256-reviewed Source A copy set is **56 files / 449,945 bytes**: 43 remaining Laravel skeleton candidates, 11 approved storage scaffold files, and two reviewed configuration templates. All 56 are hashed and listed individually in the external integration manifest with source path, relative destination path, size, hash, class, disposition, collision status, directory and verification state.

The 11 storage files are scaffolding only. Ten are empty-directory/cache or upload placeholders; `storage/framework/.gitignore` contains reviewed generated-cache exclusion patterns rather than the simple `*` placeholder. It is included with class `RUNTIME_CACHE_EXCLUSION_RULES`. No runtime log, session, cache payload, uploaded file, or other application data was observed in Source A's storage inventory. Exclude all runtime data if it appears before execution.

Exclude Source A's 9,103 `vendor/` files (preserve the accepted installation in A), generated `bootstrap/cache/packages.php` and `bootstrap/cache/services.php`, and upstream `CLAUDE.md`. Keep PSD `AGENTS.md` authoritative. `.env.example` was reviewed without printing values; secret-named fields were empty or placeholder-valued, and its SHA-256 is recorded. `.npmrc` contains only `ignore-scripts=true` and `audit=true`. Both are reviewed copy candidates; no `.env` was read or created. **Held:** zero files. The two Source A collisions are handled separately by retaining Source B's `AGENTS.md` and `README.md`.

Source B's refreshed no-follow, SHA-256 inventory contains **174 files**: 162 unchanged, 4 modified, 8 added, and 0 missing against the verified DEV-LOCAL-03-R1 166-entry manifest. The exact archive was checked at 714,222 bytes with SHA-256 `0bddfe0186d30438e09dde54e728336a29a5af2878dc483d7e73df7f14c0217f`; its integrity record reports 166/166 manifest matches and CRC PASS. The four modified baseline files are `CHANGELOG.md`, `docs/PROJECT_STATUS.md`, roadmap `README.md`, and `TASK_REGISTER.md`. Eight post-baseline additions are the DEV-INT-01 prompt and three DEV-INT-01 records, plus the four DEV-INT-02-PREP records. No baseline file is missing. The PSD hashes for `AGENTS.md`, `README.md`, and `docs/standards/SECRETS_LOGGING_AND_AUDIT_STANDARDS.md` match the accepted archive manifest. The security standards document was reviewed as governance text; the filename did not cause it to be treated as secret-bearing.

The exact future consolidation manifest contains **230 unique files** (56 from A plus 174 from B) and **50 required relative directories**. It retains every current B file, resolves both root collisions to B, and contains zero case-insensitive duplicates in the resolved copy set, zero file/directory collisions, zero traversal or reserved/trailing-dot/trailing-space paths. The full A/B path comparison found exactly the two same-case source collisions, `AGENTS.md` and `README.md`, both resolved to B; it found no case-only collision. C is absent, so unexpected destination entries do not apply. Targeted checks of PSD's `.vscode/settings.json` and the `scripts/` wrappers found no hard-coded old htdocs or staging-root path; the observed wrappers use project-relative behavior. No path adaptation is currently identified; recheck the accepted files against the final manifest before execution.

Read-only hard-link and alternate-data-stream checks completed on all 230 proposed files (all 56 A candidates and all 174 B files): zero non-default hard-link relationships, zero named alternate streams, and zero command errors. No vendor file was scanned for these checks. Neither link relationships nor streams were changed.

## 4. Private integration decision proposal and live gates

The proposed decision in [PRIVATE_INTEGRATION_PREREQUISITE_DECISION.md](PRIVATE_INTEGRATION_PREREQUISITE_DECISION.md) treats private file consolidation as a distinct, offline Track A operation. It asks the owner to approve a one-task exception from the execution runbook's prior all-gates-before-write condition. It does **not** amend or bypass the normative task dependency matrix. It permits only an exact, manifest-bound copy into newly created C with a restricted ACL and verified external backup; it excludes initialization, dependency execution, Git, database, frontend, server, and HTTP work. The proposal expressly leaves PRE-01, PRE-02, PRE-03 and PSD-010 statuses unchanged and requires their gates before the relevant runtime or implementation tasks.

Current formal statuses remain: PRE-01 PARTIAL (acceptance pending; WEB-01 deferred); PRE-02 BLOCKED; PRE-03 BLOCKED; PSD-010 BLOCKED and unauthorized; DEC-014 mandatory and pending; DB-A01–03 proposed. No requirement, roadmap dependency, or original PRE-01 register row was changed.

## 5. Acceptance criteria and review findings

| Criterion | Result | Evidence / limitation |
|---|---|---|
| AC01 | PASS | Owner decisions, approved target, separate tracks, and accepted DEV-INT-01 limitations recorded. |
| AC02 | PARTIAL | C absent; all relevant existing ancestors and parent ACL/owner, NTFS and free capacity verified. Physical volume serial unavailable. |
| AC03 | PARTIAL | Relevant ACL descriptors and reparse observations collected. Effective access for all identities, especially Apache, remains unknown. |
| AC04 | PASS | Hard-link and ADS checks succeeded on all 230 proposed files with no findings/errors. |
| AC05 | PASS | Corrected 56-file A candidate set verified; vendor/generated/upstream instruction exclusions recorded; 11 storage scaffold files reviewed. |
| AC06 | PASS | `.env.example` and `.npmrc` content, safety disposition and SHA-256 recorded. |
| AC07 | PASS | 166-entry accepted R1 baseline reconciled with all 174 current B files; 162 unchanged, 4 modified, 8 added, 0 missing. |
| AC08 | PASS | 174 current B hashes and both root-collision dispositions verified; three requested protected hashes match baseline. |
| AC09 | PASS | Machine-readable 230-file A/B manifest and 50-directory structure produced; C remains absent. |
| AC10 | PASS | Collision, prefix, case-insensitive, traversal, reserved-name and trailing-character checks completed without unresolved hazards. |
| AC11 | PASS | Narrow Track A prerequisite decision proposed; adoption remains pending and the normative matrix is unchanged. |
| AC12 | PASS | External backup and bounded rollback design prepared; no backup created. |
| AC13 | PASS | Staged PowerShell 5.1-compatible runbook and focused owner checks prepared; future commands not executed. |
| AC14 | PARTIAL | INT-IR-F01–F15 are listed individually, but their full finding text and dispositions were unavailable in the inspected workspace/evidence. No findings were invented or marked reconciled. |
| AC15 | PASS | No destination, source, permissions, server, runtime, database, Git, frontend or HTTP changes. Preparation artifacts remained external; only authorized governance documentation was updated. |

**Totals: 12 PASS, 3 PARTIAL, 0 BLOCKED.** The separate DEV-INT-01 and independent-review counts remain as accepted historical results.

The only records found for INT-IR-F01 through INT-IR-F15 were their IDs in the owner's instruction. The full independent-review findings register is needed to reconcile those findings individually. This gap does not justify repeating already accepted technical evidence.

## 6. Remaining verification gaps and readiness

- **Owner evidence needed before final DEV-INT-02 authorization:** full INT-IR-F01–F15 finding text and accepted dispositions, or an explicit owner decision to carry each as unresolved with no execution impact.
- Physical volume serial could not be read in this context. A focused owner PowerShell 5.1 command is provided. NTFS and capacity were independently observed through .NET.
- Apache service/process identity and active configuration could not be established. Selected installed config files show no mapping to C; this does not prove the active merged configuration. This gap blocks live-runtime use, but the proposed offline-only Track A can proceed without an HTTP diagnostic if its limited decision is separately approved and the destination ACL remains private.
- Effective access for every principal was not computed. Destination parent ACLs show direct current-user FullControl and protected inheritance; new destination ACL must be set and read back under separate execution authorization before any copy.
- Independent-review finding details are missing as above. Read-only commands are in [OWNER_READ_ONLY_COMMANDS.md](OWNER_READ_ONLY_COMMANDS.md); no owner re-run of PHP, Composer, Laravel, Artisan, database, or HTTP evidence is requested.

**DEV-INT-02 status: conditionally ready for owner authorization; not ready to execute under current authorization.** The destination is approved but its creation and population are not. The private prerequisite decision must be accepted and the INT-IR finding gap dispositioned before execution. Any future live-runtime or application implementation must satisfy its existing gates separately.

## 7. External artifact inventory

Detailed machine-readable evidence is outside served roots at the external path above. The required files are `integration-manifest.json` (230 copy rows, including 56 A and 174 B), `excluded-files.json` (9,103 vendor rows plus named exclusions and collision disposition), `held-files.json` (0 held), `governance-reconciliation.json` (166-to-174 comparison), `filesystem-verification.json`, `path-collision-safety.json`, and `acceptance-results.json` (15 criteria and 15 individually listed unresolved review IDs). Supporting records include `laravel-review.json`, `link-stream-review.json`, and `governance-key-hashes.json`. `artifact-index.json` records byte counts and SHA-256 digests for the complete output set.

Stop at owner review. Do not create C, copy or integrate files, modify permissions, activate a server, or start any subsequent implementation task.
