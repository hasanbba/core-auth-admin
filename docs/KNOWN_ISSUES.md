# PSD Known Issues and Unverified Items

These records distinguish environment limitations from planned work. Pending architecture is not automatically a defect.

## Private runtime boundaries

HTTP-IR-F01–F05 closed within the DEV-HTTP-01 scope. HTTP-IR-F06 remains an accepted limitation of the finite endpoint sample. Complete network isolation and Apache exposure protection remain unverified. Wildcard MariaDB listeners, possible generic firewall applicability and passwordless root remain private-development residual risks. DML-only application accounts require a separately approved privilege model for migrations and plugin schema operations.

## PSD-013 accepted findings and coverage limitations

PSD-013 is formally accepted within private development scope. The private preview guard is not production authentication, complete network isolation or a replacement for deployment security controls. The accepted findings remain recorded without reopening resolved items:

- **FIX-IR-F01:** Authentication navigation was verified in source; authenticated and registration-available branches were not dynamically tested. Dynamic coverage is deferred to Stage 4.
- **FIX-IR-F02:** The existing Laravel health page attempted Bunny Fonts and Tailwind CDN requests. Open and non-blocking for the private SPA; address before relevant production security acceptance.
- **FIX-IR-F03:** The ordinary compiled welcome Blade view was refreshed. Accepted runtime behavior.
- **FIX-IR-F04:** The initial fallback harness limitation was resolved by the corrected retest.
- **FIX-IR-F05:** Protected-path preservation is supported by summary evidence; the complete individual comparison ledger was not independently replayable.
- **FIX-IR-F06:** Dark-mode CSS exists, but dynamic dark-mode browser coverage remains unestablished.

Retained coverage limitations: no complete independent replay of historical runtime execution; no claim of full production network isolation; no claim of production authentication or authorization implementation; no claim of dynamic plugin frontend loading feasibility; no certification of all accessibility or cross-browser requirements.

## KI-001 — Default PHP resolves to XAMPP1

- **Severity:** Low
- **Status:** Intentional; mitigated
- **Description:** Unqualified `php` selects XAMPP1 PHP 8.3.35, while PSD targets XAMPP2 PHP 8.4.27.
- **Impact:** Direct unqualified commands outside an activated PSD shell can use the wrong runtime.
- **Mitigation:** Use `scripts/php.ps1`, `scripts/composer.ps1`, or the process-local PSD activation script.
- **Planned resolution stage:** Ongoing environment use; do not change global PATH.

## KI-002 — Apache process executable path unavailable

- **Severity:** Low
- **Status:** Partially verified
- **Description:** Apache 2.4.65 and live PHP 8.4.27 `apache2handler` using XAMPP2 `php.ini` were verified over loopback, but Windows did not return the running process executable path.
- **Impact:** The live web runtime is verified; binary path attribution is incomplete.
- **Mitigation:** Preserve the runtime evidence and recheck process-path access only if needed for a later operational change.
- **Planned resolution stage:** Later service administration if required.

## KI-003 — MariaDB process executable path unavailable

- **Severity:** Low
- **Status:** Partially verified
- **Description:** Owner-provided phpMyAdmin evidence identifies MariaDB 10.11.16 at 127.0.0.1:3306 and reports the XAMPP2 base/data directories. The process executable path remains unavailable.
- **Impact:** Server identity is supported by owner evidence; OS process attribution is incomplete.
- **Mitigation:** Attribute server metadata to the owner-provided phpMyAdmin evidence; do not claim independent Codex SQL authentication.
- **Planned resolution stage:** Later database administration if process attribution is needed.

## KI-004 — Direct Codex database authentication not established

- **Severity:** Medium
- **Status:** Pending
- **Description:** Codex has not established an authorized SQL session.
- **Impact:** Server SQL variables and database visibility cannot be independently queried from this environment.
- **Mitigation:** Use owner-provided phpMyAdmin output or an explicitly authorized read-only database session; never guess credentials.
- **Planned resolution stage:** Database verification task.

## KI-005 — Some MariaDB settings remain unverified

- **Severity:** Low
- **Status:** Pending evidence
- **Description:** Complete global/session SQL mode, current packet sizes, default storage engine, and `innodb_file_per_table` were not fully visible in supplied screenshots.
- **Impact:** These operational settings are not established by the current handover.
- **Mitigation:** Query the listed variables through an authorized read-only SQL session or provide phpMyAdmin output.
- **Planned resolution stage:** Database verification task.

## KI-006 — `psd.test` is not configured

- **Severity:** Medium
- **Status:** Pending
- **Description:** The local hosts mapping and Apache virtual host were not configured.
- **Impact:** The project-specific domain is not ready for application use.
- **Mitigation:** Configure only in an approved task; point the document root to `public` and address parent-root exposure.
- **Planned resolution stage:** Local web configuration task after Laravel staging and public-root safeguards are planned.

## KI-007 — Application and test databases are not visible

- **Severity:** Medium
- **Status:** Not created/visible in owner evidence
- **Description:** Owner-provided phpMyAdmin results returned zero rows for `psd_db` and `psd_test_db` for the authenticated account. This does not prove no other account can see them.
- **Impact:** The app/test database targets are not yet available in that phpMyAdmin view.
- **Mitigation:** Keep application and test targets separate; create them only in a separately approved database task.
- **Planned resolution stage:** Database provisioning task.

## KI-008 — Exact Laravel and frontend dependency versions unresolved

- **Severity:** Low
- **Status:** Resolved in private development scope by PSD-013
- **Description:** Laravel 13.45.0, Inertia Laravel 3.8.0, Inertia Vue 3.11.0, Vue 3.5.47, Bootstrap 5.3.9, Vite 8.4.1, Vue Vite plugin 6.1.1 and Laravel Vite plugin 3.2.1 are accepted with reviewed lockfiles. Earlier provisional wording is superseded.
- **Impact:** Exact transitive constraints are confirmed for the accepted private baseline; deployment compatibility remains unverified.
- **Mitigation:** Keep the reviewed lockfiles and reconcile any dependency change through a separately approved task.
- **Planned resolution stage:** Resolved for the private foundation; revisit for deployment.

## KI-009 — Dynamic plugin frontend loading unproven

- **Severity:** Medium
- **Status:** Pending proof of concept
- **Description:** Runtime plugin component registration and asset delivery without rebuilding core assets have not been demonstrated.
- **Impact:** This capability cannot be promised to plugin authors or cPanel clients yet.
- **Mitigation:** Build a dedicated proof of concept covering resolution, shared dependencies, activation, compatibility, and production delivery.
- **Planned resolution stage:** Plugin/SPA architecture validation.

## KI-010 — Parent Apache document-root exposure risk

- **Severity:** High
- **Status:** Closed by owner acceptance on 2026-12-14 (DEC-052). Mitigated by the interim Apache deny (DEC-049) and the move of the stale copy out of the served tree (DEC-051).
- **Description:** PSD resides beneath XAMPP `htdocs`. A `psd.test` vhost pointing to `public` does not prove that `localhost/psd` cannot expose repository-root files.
- **Impact:** `.env` or other non-public files could be at risk if served through a parent-root path or alias.
- **Mitigation:** Approve a web-root protection plan before placing sensitive Laravel files in the project; do not create `.env` until protection is verified.
- **Verified observation (2026-12-14):** A stale copy of repository material under `C:\newserver\xampp2\htdocs\psd` is reachable through the default Apache DocumentRoot. HEAD requests to `localhost/psd/AGENTS.md`, `/psd/docs/`, `/psd/psd.zip`, `/psd/CHANGELOG.md` and `/psd/undefined/` returned HTTP 200. The Apache access log for `/psd/` shows only local (127.0.0.1) requests in the retained window, including a 2026-12-06 request to a diagnostic PHP file that is no longer present. The active working project at `C:\newserver\projects\psd` was not found to be served by Apache. No `.env` or key file was found in `psd.zip` entry names. Owner decision pending on removing public access to the stale copy; no file was moved or deleted.
- **Planned resolution stage:** Staged Laravel installation and local web configuration planning.
- **Closure (2026-12-14):** The owner accepted closure. The stale copy was moved to a non-public backup folder with a verified manifest, and `/psd/` paths return 404 on localhost and HTTPS. Remaining items are separate owner decisions: removal of the now-unused deny block in `psd-deny.conf`, access restriction for the backup, and any final deletion of the backup. Evidence: `docs/roadmap/pre-02-p01/PRE_02_OPTION_B_EVIDENCE.md` and `docs/roadmap/pre-02-p01/PRE_02_OPTION_A_EVIDENCE.md`.

## KI-011 — Specific cPanel compatibility unverified

- **Severity:** Medium
- **Status:** Pending target host details
- **Description:** The selected cPanel account's PHP version, extensions, document root, Composer access, and database configuration are unknown.
- **Impact:** Deployment compatibility cannot yet be confirmed.
- **Mitigation:** Verify the actual account before deployment; keep the application on supported runtime/package versions.
- **Planned resolution stage:** Deployment preparation.

## KI-012 — Protected temporary directory blocked ZIP smoke test

- **Severity:** Informational
- **Status:** Resolved for verification
- **Description:** A ZIP smoke test under the host-protected temp path failed when `ZipArchive::close()` could not rename its temporary file. The same functional test passed in a temporary PSD workspace directory, which was removed.
- **Impact:** Host temp storage may restrict archive rename operations.
- **Mitigation:** Use an approved writable scratch path for local verification and clean it afterward; do not infer a missing ZIP extension from the first failure.
- **Planned resolution stage:** Reassess only if the same issue occurs in project workflows.

## KI-013 — Proposed database design awaits review

PSD-004-R2 acceptance and the commercial cardinality condition are resolved. The proposed database design requires review and live compatibility evidence before implementation. PSD-006 requires separate authorization.

## KI-014 — Commercial licensing mechanisms remain open

Trust and lifecycle directions are approved. Delivery, cryptographic choices, issuer deployment, binding, clock and offline replay/revocation, renewal precedence, quota downgrade and allowed recovery details remain open. Verify the selected approach before licensed distribution.

## KI-015 — Dynamic plugin and entitlement registry contracts pending

- **Severity:** Medium
- **Status:** Approved capability direction; contract pending
- **Description:** Dynamic plugin/feature discovery and no hard-coded business catalogs are requirements, but registry metadata, eligibility reconciliation, dependency failure, cache invalidation, entitlement versioning, and historical reconciliation are not architected.
- **Impact:** Plugin and branch restriction choices cannot be safely implemented until eligibility behavior is defined.
- **Mitigation:** Resolve OD-030–031 and define registry contracts in PSD-006; preserve the dynamic frontend PoC separately.
- **Planned resolution stage:** PSD-006.

## KI-016 — Plugin package, registry and lifecycle mechanisms require evidence

PSD-006 proposes verified private intake, registry-driven bootstrap and checkpointed lifecycle. Publisher trust, independent autoloading, worker/cache consistency, operation persistence, and actual provider constraints require future approval and validation. DEC-014 remains unexecuted.

## KI-017 — Pending SPA proof and PSD-006 follow-through

F-01/F-02 were corrected. F-03 requires detailed validation case and historical coverage reconciliation, F-04 requires threat expansion in PSD-008, and F-05 requires detailed implementation contracts. DEC-014 independent frontend feasibility remains unverified. See the [full SPA validation and report](architecture/spa/SPA_VALIDATION_AND_OPEN_DECISIONS.md).

## KI-018 — Historical docs.zip evidence and security follow-through

PSD-007 AC-175/176 remain historical PARTIAL because the archive was absent at final verification. It was also absent at initial PSD-008 inventory. The owner accepted the discrepancy as non-blocking, with no established cause or recovered evidence. [Inventory governance](standards/AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md) applies to future tasks. F-04 and SPA-F03 close at documentation level only; implementation and evidence, SPA-F01/F02/F04/F05, F-03/F-05 and DEC-014 remain tracked in the [security handoff](security/SECURITY_OPEN_DECISIONS.md).

## PSD-009 review findings and prerequisite gates

ENV-F01–04 are resolved and verified in the accepted ENV-01 scope. Owner evidence closed ENV-F04 following original execution. PRE-01 corrected ENV-RF01–03 and verified them in available contexts. The owner later ran the full Desktop 5.1 verifier in standalone PowerShell and VS Code, confirming corrected extension quoting and context-aware default PHP selection. Both runs hit the PRE01-F01 Composer capture defect. Apache and MariaDB processes/listeners and authenticated MariaDB metadata are verified. The owner’s authenticated Home page verified web PHP 8.4.27 and mysqli, curl, mbstring and sodium. Effective diagnostic isolation and remaining web runtime fields still require evidence. The owner established the full global and session SQL mode sets. PRE01-F02 remains open for downstream data-integrity configuration and validation. The Codex-context script launch denial remains historical evidence. See the [PRE-01 report](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md). ENV-RF04 and ENV-RF05 (both Medium) are resolved through ROAD-F01 and ROAD-F04 wording corrections. Their downstream obligations remain. See the [ENV-01-R1 report](roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md). STD-F01–03 are planned under SEC-01; STD-F04 risk sequencing is recorded for SEC-REL without risk downgrades. GOV-F01 is addressed by the limited governance amendment, recorded with PSD-009 owner acceptance. F-03/F-05 and SPA-F01/F02/F04/F05 remain tracked at their scoped stages. DEC-014 remains pending. See [review findings](roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md) and [installation prerequisites](roadmap/PRE_INSTALLATION_READINESS_PLAN.md).


## PRE-01 owner evidence findings

| Finding | Severity | Title | Evidence | Disposition |
|---|---|---|---|---|
| PRE01-F01 | High · readiness blocker (resolved) | Composer verifier false negative | Desktop 5.1 discards the native exit when normal stderr triggers the capture exception. Both owner full runs exited 1; wrappers exited 0. | ACCEPTED AND CLOSED by the Project Owner after correction, independent source review and runtime verification. Original failures, correction and regressions remain preserved. |
| PRE01-F02 | Medium · proposed | SQL Strict Mode Disabled | Neither STRICT_TRANS_TABLES nor STRICT_ALL_TABLES is set globally or in the observed session. InnoDB strict mode is ON separately. | Open downstream. Validate Laravel connection-level strictness and data-integrity behavior during separately authorized database configuration. |
| PRE01-F03 | Low · proposed | Maximum Allowed Packet | 1,048,576 bytes (1 MiB). | Open downstream. Validate bulk import/export and metadata payload sizes before selecting any limit. |
| PRE01-F04 | Medium · proposed | Wildcard Network Bindings | Owner confirms Apache wildcard IPv4/IPv6 listeners; same-LAN smartphone reached the XAMPP dashboard at 192.168.0.134. MariaDB wildcard listeners remain as previously evidenced. | Open downstream security review; local dashboard reachability is established but does not prove public Internet exposure. Preserve PRE-02 and PRE-01 diagnostic isolation gates. |
| PRE01-F05 | Low · proposed | Database Time Zone | System Asia/Dhaka; global and session SYSTEM. | Open downstream. Verify UTC handling for licensing, audits, schedules and persisted timestamps. |
| PRE01-F06 | Low · proposed | Table Name Case Handling | lower_case_table_names=1 in local MariaDB. | Open downstream. Preserve lowercase identifiers and verify Linux/cPanel behavior. |

See the [PRE-01 owner evidence reconciliation](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md#owner-evidence-reconciliation) for the evidence and review gate.


The PRE-01-WEB-01 preflight could not attribute the parsed config to the current Apache process or test a loopback authorization boundary. Historical PHP version and four module observations remain valid. Remaining web metadata is blocked. See the [operation record](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md#pre-01-web-01).


Independent maintenance observations remain non-blocking and subject to owner acceptance. PRE01-IR-F01 tracks possible future Composer output-format drift. PRE01-IR-F02 tracks defensive handling of process-state access in timeout cleanup. No current defect was demonstrated and no technical change is authorized by these observations.

### Current PRE-01-WEB-01 evidence and dispositions — 2026-12-07

PRE01-F01 is ACCEPTED AND CLOSED by the Project Owner after correction, independent source review and runtime verification. PRE01-IR-F01 and PRE01-IR-F02 are accepted non-blocking maintenance observations; no further Composer test or correction is needed. PRE01-F02–06 remain open downstream.

The owner confirmed XAMPP2 Apache process/listener identity and ordinary IPv4/IPv6 loopback root responses. A same-LAN smartphone reached the existing dashboard at 192.168.0.134, establishing IPv4 client readiness but not diagnostic-route isolation or public exposure. The owner reports local relay topology UNKNOWN and smartphone IPv6 capability UNKNOWN. Effective live configuration and denial-log attribution remain unresolved; Gate A is blocked and no temporary files were created. See the current PRE-01 report.


### PRE-01-WEB-01 feasibility blockers — 2026-12-07

Effective live Apache configuration and authorization merging remain partial; relay state is incomplete (VS Code runtime forwarding unknown, AnyDesk owner-described as desktop-only, WsToastNotification identity incomplete); non-loopback IPv6 client capability is unknown. TEST J proves active access-log attribution only for a harmless root GET, not marker denial. Gate A remains blocked. See the PRE-01 report.


### DEV-LOCAL-03 acceptance reconciliation

Historical evidence recovered for DEV-LOCAL-03-R1 leaves these records unresolved: original DEV-SEC-01 approval and controls evidence; complete DEV-LOCAL-01 report; S02/S03/S08 transcripts and original step definitions; authoritative LOCAL-F01–F11 title/disposition mapping; and original 14-file digest manifest. Keep S04 initial failure separate from S04-R1 recovery and S11 at qualified PASS. Recursive filesystem, effective ACL, and reparse-point verification remains a mandatory integration prerequisite. The owner accepts DEV-LOCAL-02 with its recorded residual risks. See the [R1 report](roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md) and [source inventory](roadmap/dev-local-03/EVIDENCE_INVENTORY.md).

[Evidence, limits and integration gates](roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md).

## KI-019 — Busy-confirmation focus continuity during dynamic control disabling

- **Severity:** Medium
- **Status:** Open accessibility follow-up; owner accepted as a residual UI-01 limitation.
- **Source:** UI-01-FIX-01-R3 independent review, R3-IR-F06.
- **Observed evidence:** During a busy-confirmation browser scenario, the recorded active element was outside the dialog (`inDialog: false`).
- **Established behavior:** User dismissal and duplicate confirmation intent were blocked. Consumer-controlled completion and retry behavior passed.
- **Unresolved concern:** Continuous focus containment when the currently focused control becomes dynamically disabled was not exhaustively established. This observation does not establish a general focus-trap failure.
- **Future verification:** Reproduce with trusted keyboard and pointer interactions, inspect focus transitions as controls become disabled, verify logical focus fallback, and test keyboard continuity.
- **Scope:** No functional correction was authorized during UI-01-CLOSE-01. UI-01 remains accepted with this follow-up open. The 2026-12-08T20:23:01Z closure acceptance retained this medium-severity finding. UI-02-P01 leaves it open. The owner accepted the bounded shell on 2026-12-08T20:46:56Z. Its native drawer verification did not close KI-019. The owner's 2026-12-08T20:59:28Z closure acceptance retained KI-019, P01-CLOSE-IR-F01 through F06 and the inherited accepted CSS whitespace observation.

**UI-02-P01 independent implementation review findings**

- **P01-IR-F01** — Group expansion currently covers Foundation. Future navigation integration needs per-group state.
- **P01-IR-F02** — Future complex CRUD and dashboard views need wider or fluid layout options.
- **P01-IR-F03** — Native dialog browser verification covered Chromium.
- **P01-IR-F04** — Source inspection established the unknown-icon fallback.
- **P01-IR-F05** — The implementation did not repeat the complete UI-01 interaction regression suite.
- **P01-IR-F06** — The independent implementation review did not replay generated binary identities from uploaded artifacts.
- **P01-IR-F07** — Dependency comparisons established path and size equality.
- **P01-IR-F08** — The independent review did not replay execution on Windows.
- **P01-IR-F09** — The existing unmet optional npm dependency had no established material task impact.
- **P01-IR-F10** — Implementation corrected the preliminary browser and HTTP harness issues.

## CORE-DES-01-R1 pending review

CD-IR-F01 through F10 remain recorded. The owner accepted delivery and selected configurable dual control. The 5 original independent PARTIAL dispositions remain open. Targeted security applicability inspection is not exhaustive. Existing KI-019 and UI-02-P01 closure qualifications retain their dispositions.

## SEC-01-COMPLETE-01 review boundary

The owner accepted CORE-DES-01-R1 delivery with qualifications on 2026-12-08T21:59:10Z. Existing CD-IR-F01–F10, R1-IR-F01–F12, UI-02-P01 closure evidence and KI-019 retain their dispositions. Documentary SEC-01 corrections are pending independent review. The previously observed ignored Inertia devtools marker remains an evidence qualification; the marker was neither restored nor manipulated.

## DB-01 live evidence and downstream model compatibility

The accepted SEC-01 documentary record retains SC-IR-F01 through F08, both referrals and earlier qualifications. The DB-01 source work introduces the accepted separate identifier and verifier model, while the existing User model, factory, seeder and session/broker configuration still expect the framework skeleton. Do not seed or enable functional application identity against the interim schema. DB-01-PRIVATE-01-R1 completed the live physical verification on 2026-12-09 under the owner-provided administrative option file; both disposable schemas and all six temporary identities were removed, and the existing server catalogs and grants were preserved. Qualification: the framework-created `migrations` ledger table and column use `utf8mb4_general_ci` rather than the contract's `utf8mb4_bin`; the ledger is framework-owned and no semantic effect was demonstrated for ASCII migration names. KI-019 and the ignored Inertia devtools marker qualification retain their prior dispositions.

The owner formally accepted DB-01 within private development scope on 2026-12-09 with documented qualifications. Approved: `utf8mb4_general_ci` for the framework-owned Laravel `migrations` table and `migration` column only; Core domain tables keep binary collation and canonical equality, and migration names must remain unique without case-only distinctions. The plugin-ownership CHECK branch is deferred to a future plugin verification task. DB-IR-F04 is corrected to exact authenticated account binding; wildcard listener exposure remains a separate historical issue. Comparator coverage limits, absent raw metadata snapshots, the unavailable controlled-failure exit code and preservation-evidence limitations remain recorded rather than being converted into unconditional passes. The R1 credential-sanitization failure is preserved historically and was corrected; the original archive is restricted provenance. KI-019 and OD-027 retain their dispositions.
