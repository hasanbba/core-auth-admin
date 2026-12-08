# Review Findings Resolution Plan

Owner accepted PSD-008 and the Full Workspace Review with downstream conditions. Record accepted review findings without modifying the existing security, standards or environment baselines. Historical PSD-007 AC-175/176 remain PARTIAL; no assumed cause and no privately reconstructed archive.

| Finding | Disposition and scope | Task |
|---|---|---|
| F-01 | Corrected technical/commercial eligibility; retained | PL-03 |
| F-02 | Corrected lifecycle diagram semantics; retained | PL-03 |
| F-03 | Detailed plugin validation coverage and negatives unresolved | PLAN-PV |
| F-04 | Threat expansion documentation resolved; technical evidence remains | SEC-REL |
| F-05 | Detailed extension contracts and manifest pending | PL-D01 |
| SPA-F01 | Detailed shared component catalogue pending | UI-01 |
| SPA-F02 | Dynamic loading comparison depth pending before proof | POC-PREP |
| SPA-F03 | Frontend threat expansion documented only | SEC-REL |
| SPA-F04 | Case-specific negative validation evidence pending | SEC-REL |
| SPA-F05 | Historical archive discrepancy accepted non-blocking; no recovered evidence | PSD-011 |
| STD-F01 | Threat-specific architecture/standard references | SEC-01 |
| STD-F02 | Threat-specific likelihood and residual risk rationale | SEC-01 |
| STD-F03 | Requirement-specific independent security mappings | SEC-01 |
| STD-F04 | Risk dependency, gates and release impact planning | SEC-REL |
| ENV-F01 | Resolved and verified against PATH precedence, idempotence and failure cases | ENV-01 |
| ENV-F02 | Resolved and verified using the loaded PHP configuration API and negative checks | ENV-01 |
| ENV-F03 | Resolved and verified against actual target and failure cases | ENV-01 |
| ENV-F04 | Resolved and verified by accepted owner integrated-terminal evidence | ENV-01 |
| GOV-F01 | Limited AGENTS.md synchronization handled in PSD-009 | PSD-009 |

SEC-01 must distinguish independent identity, hashing, session, recovery, authorization and package trust controls rather than citing DEC-022 universally. Refine distributed guessing/stuffing, compromised publishers, trusted PHP and same-origin JS, self-hosted license tampering, offline clocks and interrupted updates with specific residuals, prerequisites, evidence and owners. SEC-REL tracks risk-blocking order; risk priorities remain the approved source values until evidence and owner decision. The Project Owner accepted PSD-009 with downstream conditions and separately authorized ENV-01. See the [ENV-01 report](ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md).

| Finding | Disposition and scope | Follow-up |
|---|---|---|
| ROAD-F01 | During POC-PREP, evaluate whether PL-03 is a necessary hard predecessor of POC-RUN. Assess whether isolated, representative fixtures can establish frontend feasibility earlier within security, compatibility and architecture constraints. Retain the current dependency or propose an evidence-based change through change control and explicit authorization. | POC-PREP |
| ROAD-F02 | Add measurable positive, negative and regression acceptance to each future task execution brief. | Future task prompts |
| ROAD-F03 | Corrected ENV-01 scope, exclusions and ownership in the task register. The two wrappers are read-only. | ENV-01 |
| ROAD-F04 | In DES-01 and PL-D03, determine exact migration ownership for the existing proposed persistence model, including Core identity, authorization, plugin registry, licensing and entitlements. Determine additional migration ownership for DB-A01–03 only after separate approval. Preserve data ownership boundaries and require applicable authorization for physical schema changes. | DES-01 and PL-D03 |
| ROAD-F05 | Evaluate applicable licensing prerequisites before affected Branch Management implementation. Preserve optional Branch Management, generic licensing and the current conditional BR-01, BR-02 and V-BR relationships pending review. | Branch Management planning |


## ENV-01-R1 independent review

ENV-RF01–03 affect `scripts/verify-environment.ps1`. ENV-RF04–05 affect this plan. The independent review drew on the verifier source, original execution report and owner transcript.

| Finding | Severity | Title | Observation and potential impact | Resolution and closure evidence | Status |
|---|---|---|---|---|---|
| ENV-RF01 | Medium | PowerShell native argument quoting | Owner direct extension queries in ENV-T41 and ENV-T42 failed before corrected commands succeeded. The full verifier, owner PowerShell edition and native argument mode remain unverified in that terminal. | PRE-01 to identify the edition/version and argument mode, run the approved verifier and collect positive and negative evidence. Consider inner single quotes if needed. Any correction requires explicit authorization. | OPEN |
| ENV-RF02 | Medium | Loaded-extension command failure handling | Source review found membership checks consume captured output without an explicit launch, exit or error guard. Partial output could yield misleading extension PASS results. Runtime behavior remains unverified. | PRE-01 to inspect helper behavior and evaluate launch failure, nonzero exit, partial, error and empty output. Any correction requires explicit authorization and validation. | OPEN |
| ENV-RF03 | Low | Default PHP warning | The original verifier warned even with approved XAMPP2 selected. The warning reduces precision. Candidate semantics remain for review. | PRE-01 to evaluate PASS for activated XAMPP2, INFO or documented WARNING for unactivated XAMPP1, context-dependent WARNING or FAIL for unexpected executables, and FAIL for activated command shadowing. Any change requires explicit authorization and validation. | OPEN |
| ENV-RF04 | Medium | ROAD-F01 dependency review wording | Independent review found the roadmap wording presumed retention of PL-03. | ENV-01-R1 verified the wording change. POC-PREP still needs evidence on necessity and isolated fixtures. The graph remains unchanged. | RESOLVED — DOCUMENTATION CORRECTION |
| ENV-RF05 | Medium | ROAD-F04 migration ownership condition | Independent review found wording tied existing-model ownership to additional DB-A approval. | ENV-01-R1 verified the wording change. DES-01 and PL-D03 still need to determine existing-model ownership and review additional ownership if DB-A01–03 are separately approved. | RESOLVED — DOCUMENTATION CORRECTION |

See the [ENV-01-R1 synchronization report](ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md).


## PRE-01 dispositions

The independent review entries above preserve pre-execution findings.

| Finding | Disposition | Evidence |
|---|---|---|
| ENV-RF01 | RESOLVED — CORRECTED AND VERIFIED | Original helper failed in Desktop 5.1. Corrected query succeeds in Desktop 5.1 and Core 7.7.0. The actual integrated-terminal verifier remains pending. |
| ENV-RF02 | RESOLVED — CORRECTED AND VERIFIED | Native valid-looking output with exit 7 could satisfy original membership checks. Guard now rejects unsuccessful or invalid evidence. |
| ENV-RF03 | RESOLVED — CORRECTED AND VERIFIED | Verified activated XAMPP2 PASS, unactivated XAMPP1 INFO and isolated negative states. |

See the [PRE-01 report](PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md) for the remaining owner-assisted evidence and PRE-02 gate.


## PRE-01 owner evidence findings

The actual owner Desktop 5.1 runs corroborate ENV-RF01 and ENV-RF03. ENV-RF02 remains verified by original negative-path controls and the additional positive owner evidence.

| Finding | Severity | Title | Evidence | Disposition |
|---|---|---|---|---|
| PRE01-F01 | High · readiness blocker (resolved) | Composer verifier false negative | Desktop 5.1 discards the native exit when normal stderr triggers the capture exception. Both owner full runs exited 1; wrappers exited 0. | ACCEPTED AND CLOSED by the Project Owner after correction, independent source review and runtime verification. Original failures, correction and regressions remain preserved. |
| PRE01-F02 | Medium · proposed | SQL Strict Mode Disabled | Complete owner-verified global and session sets match and contain only NO_ENGINE_SUBSTITUTION, NO_ZERO_DATE and NO_ZERO_IN_DATE. Neither SQL strict-mode flag is enabled. InnoDB strict mode is ON separately. | Open downstream. Validate Laravel connection-level strictness and data-integrity behavior during separately authorized database configuration. |
| PRE01-F03 | Low · proposed | Maximum Allowed Packet | 1,048,576 bytes (1 MiB). | Open downstream. Validate bulk import/export and metadata payload sizes before selecting any limit. |
| PRE01-F04 | Medium · proposed | Wildcard Network Bindings | Owner confirms Apache wildcard IPv4/IPv6 listeners; same-LAN smartphone reached the XAMPP dashboard at 192.168.0.134. MariaDB wildcard listeners remain as previously evidenced. | Open downstream security review; local dashboard reachability is established but does not prove public Internet exposure. Preserve PRE-02 and PRE-01 diagnostic isolation gates. |
| PRE01-F05 | Low · proposed | Database Time Zone | System Asia/Dhaka; global and session SYSTEM. | Open downstream. Verify UTC handling for licensing, audits, schedules and persisted timestamps. |
| PRE01-F06 | Low · proposed | Table Name Case Handling | lower_case_table_names=1 in local MariaDB. | Open downstream. Preserve lowercase identifiers and verify Linux/cPanel behavior. |

See the [PRE-01 report](PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md) for evidence and authorization boundaries.


PRE-01-WEB-01 preflight did not establish current Apache identity or serving-boundary isolation. No change was activated. PRE01-F02–06 and PRE01-F01 independent source review retain their prior dispositions. See the [operation record](PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md#pre-01-web-01).


- PRE01-IR-F01 (non-blocking): Composer validation follows the observed output format. Revisit if a future Composer version changes legitimate output. No current failure demonstrated.
- PRE01-IR-F02 (non-blocking): the timeout cleanup exception path could defensively guard process-state property access. No current failure demonstrated.

Both observations are accepted non-blocking by the owner. Preserve separate OPcache availability and effective enablement checks. No verifier changes were made in this review.


### PRE-01-WEB-01 review finding reconciliation — 2026-12-07

- WEB-IR-F01 remains OPEN/BLOCKING: installed configuration and launch context support attribution but do not prove exact live bytes or effective request-level merging.
- WEB-IR-F02 remains OPEN/BLOCKING: owner reports local relay/tunnel topology UNKNOWN; installed Apache ProxyRequests is Off and /examples AJP is unrelated, but local processes were not excluded.
- WEB-IR-F03 remains OPEN for Gate B: PHP-specific authorization equivalence has not been exercised.
- WEB-IR-F04 remains OPEN/BLOCKING: same-LAN IPv4 client readiness improved, but marker denial was not tested; smartphone IPv6 capability is UNKNOWN and active denial-log attribution is unconfirmed.
- WEB-IR-F05 remains OPEN: exact manual cleanup instructions are prepared, but owner-accessible recovery readiness has not been confirmed.

PRE01-F01 is ACCEPTED AND CLOSED. PRE01-IR-F01/02 are accepted non-blocking maintenance observations. PRE01-F02–06 remain open downstream. See the current PRE-01 report.


### PRE-01-WEB-01 final finding dispositions — 2026-12-07

- WEB-IR-F01: partially resolved; exact live config/effective merge remains open and blocks Gate A.
- WEB-IR-F02: partially resolved; listener evidence narrowed, but VS Code runtime forwarding is unknown and WsToastNotification identity incomplete; no relay is demonstrated and exclusion remains open.
- WEB-IR-F03: unresolved for Gate B; PHP-specific equivalence was not exercised.
- WEB-IR-F04: partially resolved; IPv4 client readiness and root access-log attribution established, but marker denial and non-loopback IPv6 remain open.
- WEB-IR-F05: recovery procedure checked for safe ordering; independent operational readiness remains partial and no artifacts exist.

No WEB criterion status changed through H–J. Outcome D is recommended; see the PRE-01 report.


### PRE-02-P01 design and formal WEB-01 deferral

The Project Owner accepted WEB-01 Outcome D and formally deferred unresolved verification with its existing criterion statuses. PRE-01 acceptance remains pending. PRE-02-P01 is a documentation-only proposal for owner review. Full PRE-02, PRE-03 and PSD-010 remain gated. See the [design and decision package](pre-02-p01/README.md).


### PRE-GATE-01 governance review

The owner accepted Outcome P01-D and PRE-02-P01-DESIGN with P01-IR-F01–F05, including the current register navigation qualification. Historical Codex 14/14 remains a reported result. EX-PRE02-P01-01 is dormant and unapproved. WEB-01 stays formally deferred. The documentation-only [PRE-GATE-01 review](pre-gate-01/README.md) proposes scoped activity gating for separate decisions. PRE-01 acceptance remains pending, and PRE-02, PRE-03 and PSD-010 remain gated.


### DEV-BOOT-01 preparation

The owner accepted PRE-GATE-01 Outcome GATE-B with limitations and GATE-IR-F01–F05. Historical coverage was 60 PASS and 12 PARTIAL. The split-readiness architectural direction is approved. GATE-OP-01 remains unauthorized. The [DEV-BOOT-01 preparation package](dev-boot-01/README.md) proposes EX-DEV-BOOT-01 for a separately approved private bootstrap. Execution and dependency modification are pending. WEB-01 remains deferred. PRE-01 acceptance is pending, PRE-02, PRE-03 and PSD-010 remain gated. EX-PRE02-P01-01 stays dormant and unapproved.

### DEV-LOCAL-03-R1 evidence reconciliation

The Project Owner accepts DEV-LOCAL-03 as partially complete and accepts LOCAL03-IR-F01 through LOCAL03-IR-F12. R1 verified the 24-source handoff and reconciled available historical operation evidence. The original DEV-SEC-01 authorization, complete DEV-LOCAL-01 execution record, S02/S03/S08 transcripts, authoritative LOCAL-F01–F11 register, and original 14-file evidence digest manifest were not recovered. Preserve the initial S04 failure separately from S04-R1 recovery; preserve S11 as owner-accepted qualified PASS. No technical re-execution or integration occurred. Review individual findings, acceptances, and limitations in the [R1 report](dev-local-03/DEV_LOCAL_03_REPORT.md).
