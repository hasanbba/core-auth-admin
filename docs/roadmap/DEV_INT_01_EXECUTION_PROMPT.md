# DEV-INT-01 — Workspace Integration Readiness and Collision Assessment

## Codex execution prompt

### 1. Task identity and authority

Execute **DEV-INT-01 — Workspace Integration Readiness and Collision Assessment** as a read-only technical assessment and preparation of an integration authorization package. The Project Owner has explicitly authorized this bounded task. This task does not authorize any workspace integration or file mutation.

The PSD workspace is `C:\newserver\xampp2\htdocs\psd`. The private Laravel staging project is `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project`. The exact proposed destination, if later approved, is the existing PSD workspace root. Confirm path identity before inspecting either tree. Do not assume the contents or metadata are unchanged since earlier observations.

DEV-SEC-01 applies only to its original DEV-LOCAL-02 operation. It provides no authority for DEV-INT-01 or future integration. DEV-LOCAL-03 and DEV-LOCAL-03-R1 are closed as documentation reconciliation tasks with their evidence limitations. The owner has accepted the historical extraction deviation: evidence ZIP extraction occurred temporarily under the PSD workspace and that directory was removed. Historical HTTP exposure of that temporary extraction remains unverified. Future evidence extraction must remain outside all served document roots.

### 2. Objectives

1. Recursively inventory the private project and PSD governance workspace using read-only filesystem operations.
2. Establish each path's physical identity, volume, attributes, ownership, effective ACL, inheritance, and reparse/junction/symlink state.
3. Read-only verify the installed Laravel skeleton/framework and dependency baseline using existing files and reports only. Do not execute PHP, Composer, Artisan, application code, or package scripts.
4. Produce exact source-to-destination path comparison, classifying every path as collision, source-only candidate, destination-only protected content, excluded, or unresolved.
5. Explicitly identify governance files, scripts, requirements, acceptance records, evidence and local settings that must be preserved.
6. Assess alternative development workspace locations outside served roots. Do not move or copy files.
7. Prepare an HTTP exposure protection plan for the current `htdocs`-nested destination and alternative locations. HTTP exposure remains unverified until authorized harmless probes are performed under a separate task.
8. Prepare backup, recovery and rollback design without creating backups or touching files.
9. Reconcile the current formal readiness gates and prepare a proposed future execution runbook, validation criteria and exact owner authorization package.

### 3. Read-only boundary

Permitted actions are file/path metadata reads, file content reads required to identify and compare the installed baseline, hashing, directory enumeration, ACL queries, reparse-point inspection, volume/physical-path resolution, and documentation preparation within the authorized scope. Do not change access times intentionally where avoidable; do not open files in write mode.

Do not:

- Merge, move, relocate, copy, overwrite, rename, delete, or create any source, destination, backup, fixture, marker, archive, or diagnostic file.
- Change ACLs, ownership, attributes, reparse points, Apache/PHP/MariaDB/firewall/hosts settings, PATH, registry, profiles, execution policy, services, or environment configuration.
- Activate any HTTP endpoint, run a web server, send HTTP requests, or use a browser to probe the installation.
- Run Composer, PHP, Artisan, application code, dependency scripts, npm, Git, database clients, migrations, tests, or package installation/resolution.
- Create `.env`, keys, databases, backup artifacts, or generated files.
- Read or print secrets. Identify secret-like files by path and metadata only; hash only if policy permits without disclosing content. Redact usernames or unrelated host paths from deliverables where unnecessary.
- Extract the prior evidence ZIP into the workspace or any served document root. Raw evidence remains outside those roots.
- Change normative roadmap dependencies, gate definitions, statuses, or acceptance criteria.

All filesystem access must remain within the two exact roots named above and any specific ancestor metadata needed to establish their identities. Do not recursively inspect unrelated sibling applications. If privilege or sandbox restrictions prevent true Windows host verification, do not use escalation or alternate access to bypass them. Record exactly what was inspected, identify missing host evidence, and prepare focused read-only PowerShell commands for owner execution.

### 4. Source and destination identity and inventory

Before recursion, record normalized and resolved paths, volume/drive identity, root file IDs where available, root attributes, owner, ACL inheritance state, reparse status, and observation timestamp with timezone. Verify the private path is within the expected `C:\newserver\projects\psd-staging\...\project` root and the destination is exactly the existing PSD project root.

Enumerate directories without following reparse points. Record every reparse point, junction, symlink, mount point, reparse tag, inaccessible path, traversal error, and unexpected boundary. If the inventory tool follows a redirection by default, stop and use a documented safe method. A traversal that skips or cannot classify a reparse point is PARTIAL/BLOCKED for the affected acceptance criterion.

Create a read-only manifest per file with relative path, length, SHA-256, attributes, file identity where available, last-write timestamp, and classification. Exclude content from secrets and private credentials; indicate only the redacted path/classification and why the contents were not read. Preserve raw hashes only where they do not expose sensitive material or enable secret disclosure.

Perform exact case-aware and case-insensitive collision comparison to account for future Windows/Linux differences. Also identify case-only collisions, reserved names, alternate data streams if safely queryable, hard links if safely queryable, and path lengths. Do not follow links when computing either inventory. Record all destination-only content as protected by default.

### 5. Effective ACL and exposure assessment

Inspect owner, explicit and inherited ACEs, inheritance protection, deny rules, and relevant principals for both trees and each path containing sensitive, executable, configuration, evidence, or backup material. Determine effective read/write/list/execute rights for the project owner, Administrators, SYSTEM, Apache service/process identity, PHP execution identity if distinct, and any other relevant local service or user identities. Separate ACL text observed from effective access actually evaluated. If privileges, group membership expansion, service identity, or Windows access-check tooling cannot be verified, label it unverified and request owner-run evidence.

Do not make HTTP requests or claim HTTP protection. Use existing owner-provided evidence only, with dates and source identified. Assess routes and exposure hypotheses from approved static documents only: the `htdocs` parent document root, `localhost/psd`, planned `psd.test`, aliases, alternate vhosts, directory rules, and direct static paths. Do not re-read broad server configuration outside explicit owner authorization. Provide a practical plan with options such as moving the future development checkout outside `htdocs`, denying the PSD workspace at a reviewed Apache boundary, and serving only an approved `public` directory. Explain that a public-only vhost does not by itself protect `localhost/psd` or other aliases. List harmless fixture tests required in a later separately authorized PRE-02 task.

### 6. Installed Laravel baseline verification

Read only the minimum private staging files needed to verify the accepted baseline, including `composer.json`, `composer.lock`, required skeleton entry points, and existing operation evidence. Compare source hashes against recorded DEV-LOCAL-02 hashes when available. Verify skeleton version v13.11.0 and Laravel Framework v13.45.0 from lock/evidence metadata, 77 runtime and 33 development packages, and known compatibility constraints. Report whether current file hashes match recorded values. Do not execute commands to refresh installed package state. Distinguish file-derived facts, previously executed owner evidence, and current Codex inspection.

Inventory local configuration and secret-like artifacts by path metadata only. Do not expose values. State which installation artifacts are missing or unexpected based on the existing owner-accepted manifest. Do not infer runtime readiness from source files alone.

### 7. Collision and preservation assessment

Produce a row for every source path with: source relative path, destination relative path, source hash/size, destination hash/size if present, case collision, classification, proposed future disposition, required owner decision, and risk. Destination-only files must be designated preserve. No disposition may authorize writes in this task.

Preserve at minimum: all existing PSD governance documentation; `AGENTS.md`; PowerShell wrappers and verifier; `.vscode` workspace settings; the original PRE-01 validation register and all 635 records; roadmap dependency/acceptance matrices; decision, security and standards records; and prior DEV-LOCAL-03/R1 reports and exports. Do not change the authoritative task register or its dependencies in this assessment.

Separate candidate Laravel skeleton files from vendor, caches, local configuration, secrets, evidence, and generated material. Identify any filename collision and state whether each file is proposed for exclusion, owner review, or potential future addition. No file is approved for overwrite by this assessment.

### 8. Alternative workspace locations

Evaluate candidate classes without creating directories:

- A dedicated private path outside every web document root, such as a dedicated child under `C:\newserver\projects\`.
- Existing private staging as the ongoing development checkout, with only approved release artifacts later deployed through a distinct process.
- A separate drive or user-scoped development root if volume ownership and backup controls are suitable.
- Existing `htdocs` destination only if PRE-02 proves all parent/alias/host routes deny private content and the owner accepts the residual exposure model.

For each, compare HTTP reachability, ACL inheritance, reparse risk, XAMPP coupling, backup/recovery, tooling compatibility, and future deployment workflow. Treat examples as proposals pending identity and owner review.

### 9. Backup and rollback plan

Prepare a non-executable design only. Specify how a later task will capture a byte-exact destination snapshot outside all served roots, validate backup paths and hashes, retain source staging unchanged, identify exact integration-owned additions, restore only specifically approved overwritten files, and remove only exact additions created by that operation. Define safe stop behavior for partial copy, interruption, identity drift, or hash mismatch. No backup, archive, or rollback artifact is created in DEV-INT-01.

### 10. Readiness gate reconciliation

Preserve current records exactly:

- PRE-01: **PARTIAL — safe web-runtime verification blocked**; formal acceptance pending; WEB-01 formal deferral as recorded.
- PRE-02: **BLOCKED**; HTTP exposure protection not accepted.
- PRE-03: **BLOCKED**; framework compatibility/staging plan not formally accepted for workspace integration.
- PSD-010: **BLOCKED and unauthorized** for fresh installation/integration. The separately accepted private bootstrap is evidence only.
- DEC-014: mandatory and pending.
- DB-A01–03: proposed.

DEV-INT-01 is an assessment task only. It does not satisfy these gates, alter dependencies, or authorize PSD-010. If current status differs in an authoritative task register or accepted report, stop and record the conflict without choosing a new status.

### 11. Deliverables

Prepare a review package in authorized Markdown documentation only:

1. DEV-INT-01 assessment report with authorization, boundaries, exact inspection methods, timestamps, results, limitations, and stop statement.
2. Source and destination inventory manifests and reparse/ACL summary, redacted as required.
3. Installed baseline verification with exact hashes and source provenance.
4. Complete collision report and protected destination file list.
5. Alternative-location comparison and practical HTTP exposure protection plan.
6. Non-executable backup and rollback plan.
7. Gate reconciliation matrix referencing authoritative documents.
8. Proposed DEV-INT-02 integration execution runbook and explicit validation/acceptance criteria.
9. Proposed owner authorization text identifying exact roots, exact manifest, write scope, backup location, window, rollback conditions, and prerequisites. It must be labeled pending owner approval.
10. A list of focused owner-operated read-only PowerShell commands for any unavailable effective ACL, reparse, file identity, or physical path checks. Commands must not mutate, probe HTTP, reveal secret values, or recurse outside the two authorized roots.

Keep operational inventory artifacts outside all served roots. Do not place raw host logs or private evidence in the PSD governance tree. Documentation changes must be limited to the DEV-INT-01 report, its inventory/report artifacts that are safe to include, and required links/status text in existing governance records. Preserve all unrelated changes.

### 12. Validation and acceptance criteria

Assess each criterion individually as PASS, PARTIAL, or BLOCKED, with evidence and limitations:

| ID | Acceptance criterion |
|---|---|
| DEVINT01-AC01 | The exact source and destination roots are identified and their path/volume identity is evidenced. |
| DEVINT01-AC02 | Both trees have complete recursive manifests or exact traversal gaps are documented; no reparse point is followed silently. |
| DEVINT01-AC03 | Reparse points, junctions, symlinks, mount points, inaccessible entries, and hard-link/stream limitations are recorded. |
| DEVINT01-AC04 | Effective ACL coverage is established for relevant user and service identities, or owner-run commands are provided for exact gaps. |
| DEVINT01-AC05 | Installed Laravel baseline is read-only reconciled with existing evidence and current hashes. |
| DEVINT01-AC06 | Every source-to-destination collision and destination-only protected path is individually represented. |
| DEVINT01-AC07 | Secret/config/evidence/vendor/cache/generated artifacts are identified without disclosing values and assigned proposed dispositions. |
| DEVINT01-AC08 | Alternative development workspace locations are compared against HTTP, ACL, reparse, backup, tooling, and deployment concerns. |
| DEVINT01-AC09 | HTTP exposure is accurately classified; practical protection design and later harmless-test requirements are documented without probing. |
| DEVINT01-AC10 | Backup and rollback plan is complete, bounded, non-destructive, and creates no backup during assessment. |
| DEVINT01-AC11 | PRE-01/PRE-02/PRE-03/PSD-010 and DEC-014/DB-A01–03 statuses are accurately reconciled without changing normative dependencies. |
| DEVINT01-AC12 | Proposed integration runbook, test plan, acceptance package, authorization text, and stop conditions are reviewable; no integration occurred. |
| DEVINT01-AC13 | All task changes are authorized documentation only; source, destination, server, database, PATH, and other protected state are unchanged. |

Do not count an unrun or unavailable check as PASS. Do not infer a complete ACL evaluation from `Get-Acl` output alone. Do not call an inventory complete if access errors, unsafe reparse points, or excluded trees remain unresolved.

### 13. Stop conditions

Stop inspection of the affected path on unexpected physical identity, volume, reparse redirection, access denial, unexpected owner, ambiguous ACL, evidence of exposure, path outside the exact approved roots, unexpected executable/configuration content, hash mismatch, or conflicting authoritative gate status. Preserve read-only evidence and continue only with independent safe work. Do not resolve any blocker by changing permissions, relocating files, testing HTTP, or modifying server configuration.

Finish after the assessment package is reviewable. Do not integrate, stage, merge, deploy, activate, or begin any subsequent implementation. Return exact remaining blockers and owner authorization text for a future bounded task.
