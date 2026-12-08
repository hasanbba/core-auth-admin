# PRE-02-P01 design and owner decision package

**PRE-02-P01 DESIGN — CURRENTLY INFEASIBLE; CONTINUED FORMAL DEFERRAL RECOMMENDED**

A narrowly scoped Apache repository deny policy could materially improve protection of PSD files and clarify route ownership. It would leave WEB-01 blocked on a verified non-loopback IPv6 path or approved equivalent, relevant relay assessment, and diagnostic-specific authorization. Keep the proposed exception dormant. Repository protection can be reviewed separately on its security merits.

## D01 — Owner authorization and deferral

> I accept the PRE-01-WEB-01 final feasibility assessment and Outcome D. I approve formal deferral without waiving any unresolved requirements. I authorize the documentation-only PRE-02-P01 prerequisite exception preparation and review under the complete proposed authorization statement above, including DEF-IR-F01–F05. No dependency change or technical execution is authorized. Prepare the complete Codex prompt.

The accepted ENV-01 and ENV-01-R1 evidence, PRE01-F01 closure, accepted nonblocking PRE01-IR-F01/02 observations and open PRE01-F02–06 findings carry forward. Preserve historical Codex limitations and the owner A–J evidence in the [PRE-01 report](../PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md). PHP CLI 8.4.27, Composer 2.10.3, both PowerShell environments, Apache 2.4.65 process/listener attribution, authenticated MariaDB 10.11.16 evidence and complete SQL mode observations retain their recorded provenance. The phpMyAdmin Home evidence establishes PHP 8.4.27 and four modules at observation time. The live SAPI, loaded INI, effective extension directory, INI search and parsed files, 11 remaining required and seven remaining feature module observations, and OPcache availability and enablement remain outstanding. Deferral is scheduling metadata. PRE-01 acceptance remains pending and security risk acceptance and criterion waivers require separate decisions.

## D02 — Dependency and proposed exception

The [dependency matrix](../TASK_DEPENDENCY_MATRIX.md) records ENV-01 → PRE-01 → PRE-02, PRE-01 plus PRE-02 → PRE-03, and PRE-03 → PSD-010. The [task register](../TASK_REGISTER.md) adds separate owner authorization for execution and acceptance. The [readiness plan](../PRE_INSTALLATION_READINESS_PLAN.md) requires harmless exposure checks before sensitive materials enter the served tree.

**Proposed EX-PRE02-P01-01.** Permit only a separately scoped, time limited XAMPP2 exposure prerequisite to enter before PRE-01 acceptance. The existing predecessor protects full PRE-02 from proceeding on an unaccepted runtime baseline. Retain that rationale and dependency. Substitute an accepted ENV baseline, the verified portion of PRE-01, accepted WEB-01 deferral and an independent configuration and recovery review as entry evidence for the limited operation. Require an approved design, an explicit exception decision, a separately approved technical package, and a fixed maintenance window. The prerequisite must never depend on successful WEB-01 measurements. Stop on ambiguity, unexpected exposure, impact or failed recovery. Expire at the approved window end, completion, rollback or material scope drift, whichever occurs first.

~~~mermaid
flowchart LR
    E[Accepted ENV-01 and ENV-01-R1] --> V[Verified PRE-01 baseline and accepted deferral]
    V --> D[Design review]
    D --> X[Separate exception approval]
    X --> A[Separate technical approval]
    A --> P[Limited PRE-02-P01 execution and evidence acceptance]
    P --> W[Separately authorized WEB-01 resumption]
    W --> R[PRE-01 formal acceptance]
    R --> F[Full PRE-02]
    R --> S[PRE-03]
    F --> S
    S --> L[Separately authorized PSD-010]
~~~

The proposed edges run forward from verified baseline to exception and back to the pending PRE-01 acceptance milestone through WEB-01. Full PRE-02 retains its current predecessor. PRE-03 retains both hard predecessors. Accepted evidence may be reused during full PRE-02 if mappings, policies, listeners and fixture assumptions still match. Repeat affected checks after drift, installation or root changes. Full PRE-02 still requires its wider private resource coverage and independent owner acceptance.

## D03–D05 — Mechanism, security and feasibility

| Candidate | Protection and verification fidelity | Decision |
|---|---|---|
| Repository-specific deny across effective XAMPP2 mappings | Protects the PSD repository against direct and alternate paths. Leaves independent diagnostic boundary and IPv6 test readiness open. | Preferred concept for future repository protection. |
| Public-only virtual host | Preserves the production architecture. Default htdocs and aliases may still map private paths. | Pair with independent repository denial. Laravel is absent today. |
| Original WEB-01 A | Directory override avoids service interruption. Effective merges, relay state and external IPv6 remain open. | Prior authorization stays closed. |
| Original WEB-01 B | Private physical directory with exact mapping narrows path exposure. Requires reviewed config change and two Stop/Start pairs. Shared blockers remain. | Defer. |
| Separate loopback listener or Apache instance | Binding can narrow ingress. A separate Apache/PHP runtime provides comparative evidence only. | No substitution for current live instance without separate approval. |
| Continue formal deferral | Preserves existing evidence and keeps sensitive resources out of served roots. | Recommended now. |

**Repository boundary.** Future design must deny the canonical PSD filesystem tree on default HTTP and SSL contexts and reconcile every Host, direct IP, alias, internal redirect, handler and equivalent filesystem mapping. Explicitly cover source, dotfiles, environment/config files, dependencies, logs, private storage, plugins and package archives, backups, staging, and directory indexes with inert fixtures. The parsed installed htdocs grant and override settings explain why a single URL or virtual host is insufficient. Future review must inventory effective includes, virtual hosts, aliases, overrides, filesystem identity and ACLs. Select the narrowest explicit filesystem deny that covers active mappings without affecting neighboring projects. Exact live include bytes and applicable authorization merges remain unproven, so an exact config diff is premature. A future package must supply the byte baseline, exact diff, preserved ACLs, parsed include and syntax evidence, and explicit activation and restoration scopes.

**Diagnostic boundary.** A separately authorized operation would use a dedicated private physical directory, a single explicitly scoped mapping, server authorization that fails closed, verified peer handling, narrow methods and host/transport policy, and a harmless marker first. Require equivalent effective PHP authorization, traceable denial without marker content and metadata minimization before PHP deployment. Assess both direct ingress and applicable aliases, proxy and rewrite routes, forwarding headers, SSL context and relevant local relays. Never send a negative probe to the PHP diagnostic itself. Request-specific root logging establishes only a capture method for an existing route. Future denial evidence must correlate peer, route and status, plus attributable authorization evidence distinct from a generic network failure.

**IPv6 decision.** Owner observations establish wildcard listener ownership and loopback connectivity. The queried Ethernet address was link-local and the phone's IPv6 capability is unknown. Prefer an existing controlled second client on the segment that can address scoped IPv6 with its own interface zone. Require meaningful server-side correlation. An on-host request or timeout cannot satisfy external authorization denial. An independent architectural exclusion would need a rationale against the actual criterion and explicit owner approval before substitution. Keep WEB-T34 and WEB-AC032 blocked until evidence or an approved governance decision exists.

**Relay decision.** Assess actual relevant Apache proxy, rewrite and peer handling, scoped Windows forwarding and current IDE forwarding state. TEST H demonstrated listeners and no specific relay into Apache. Owner-declared desktop-only AnyDesk usage, unknown VS Code state and incomplete WsToastNotification identity have limited evidentiary scope. Ask only for bounded forwarding disposition and relevant process identity if a later operation becomes viable. Avoid a machine-wide inventory or proof against hypothetical compromised local code.

**Impact and portability.** XAMPP dashboard, phpMyAdmin, existing vhosts and neighboring htdocs apps may share HTTP and HTTPS and existing PHP handlers. Exact consumers require future owner inventory limited to routes and service impact. Apache downtime affects in-flight users and development workflows. MariaDB remains separately scoped. Protect XAMPP1. For cPanel, carry forward public-only entry, private source, per-client installation/database and private plugin intake. Verify hosting capabilities without assuming Apache root access or mandatory Node.js, Docker or Redis.

## D06 — Proposed gates and recovery

| Gate | Evidence required |
|---|---|
| Entry | Separate exception and technical approvals, exact XAMPP2 target and effective mapping context, reachable approved clients or approved exclusion, scoped relay decision, hashed backups, artifact inventory, operator and independent recovery window. |
| Before activation | Review exact diff, validate syntax and scoped target, check shared-app baseline and executable identity. Approve activation and restoration separately. Emergency authority must be explicit, with target, action, trigger and verification. |
| Protection acceptance | Correlated positive controls and denials over approved contexts, no fixture disclosure, expected PHP behavior and unchanged neighboring service availability. |
| Closure | Verify artifact absence, exact configuration restoration where temporary, current process/load context, shared-service recovery and protected-file hashes. Any retained repository policy requires explicit acceptance. |
| WEB-01 return | Owner accepts prerequisite evidence, verifies protection relevant to diagnostic paths, resolves relay and IPv6 requirements, reviews PHP equivalence and cleanup, refreshes identity/log attribution/integrity, and separately approves diagnostic execution. |
| Downstream | WEB-01 evidence, cleanup and individual reconciliation precede separate PRE-01 acceptance. Full PRE-02 followed by PRE-03 and separately authorized PSD-010 stays gated. |

**Independent owner recovery.** Keep an offline copy of the literal paths, expected bytes, hashes, ACLs, pre-change config, instructions and contact. Verify each path component under the exact operation directory, physical identity, owner, permissions and expected inventory. Inspect without following junctions, symlinks or other reparse points. Keep authorization active and remove the verified diagnostic first. Verify absence before removing marker and temporary authorization. Delete only an empty verified operation directory. If identity, access control or inventory differs, stop filesystem mutation and contain exposure through the preauthorized emergency procedure. Escalate to the owner, preserve evidence, and use the independently reviewed recovery route. Restore exact approved config bytes and syntax-check before authorized restoration of the running Apache. Confirm intended service identity, benign shared routes, prior artifact URL absence and scoped hashes. The owner can run these steps after Codex interruption. No new-path requests, fixtures, service control, technical edits, database changes or installation are in this design scope.

## D07 — Current validation

[Current 635-entry validation register](PRE_01_CURRENT_VALIDATION_REGISTER.md). No aggregate discrepancy was found and official statuses were preserved. Original tests 125 (114 pass, 7 blocked, 1 unverified, 3 N/A), original criteria 206 (193 pass, 6 blocked, 3 partial, 4 N/A), corrective tests 64 (57 pass, 5 blocked, 2 N/A), corrective criteria 100 (93 pass, 2 blocked, 1 partial, 4 N/A), WEB tests 60 (27 pass, 24 blocked, 3 partial, 6 N/A), WEB criteria 80 (37 pass, 26 blocked, 10 partial, 7 N/A). Aggregate 521 pass, 70 blocked, 17 partial, 1 unverified, 26 N/A and zero failures.

## D08 — Findings, traceability and decision

| Finding | Proposed disposition and future proof |
|---|---|
| DEF-IR-F01 | Design addressed. Independent repository and diagnostic boundaries support BR-014, STD-OPS-002 and WEB-IR-F01/F03. Require separate effective route and handler evidence. |
| DEF-IR-F02 | Design addressed, owner decision pending. EX-PRE02-P01-01 gives the only proposed early entry. Retain the approved roadmap graph. |
| DEF-IR-F03 | Design partially addressed. WEB-IR-F04 and WEB-T34/AC032 need a controlled IPv6 client or approved equivalent. |
| DEF-IR-F04 | Current-status replay matches all six registers. Owner review pending. No changed official status. |
| DEF-IR-F05 | Recovery design addressed. WEB-IR-F05 requires independently usable, reviewed recovery instructions and eventual cleanup evidence. |
| WEB-IR-F02 | Scope relay assessment to relevant observed capabilities. A repository deny does not close WEB-AC037. |

Threat coverage includes TH-OPE-001/002/003/007 and PRE01-F04 under PRE-02, least privilege and nonpublic paths under STD-OPS-002, live validation under STD-TST-001 and portability under STD-OPS-003. See [threat register](../../security/THREAT_SCENARIO_REGISTER.md), [deployment standard](../../standards/DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md), [deployment architecture](../../architecture/DEPLOYMENT_ARCHITECTURE.md) and [future validation catalogue](PROPOSED_VALIDATION.md).

**Requested owner decision.** Accept the design review for its documentation scope and continue the existing formal deferral. Keep EX-PRE02-P01-01 proposed until a controlled IPv6 path or specifically approved equivalent and a scoped relay/configuration plan are available.

> Design decision. I accept the PRE-02-P01 documentation review and continued WEB-01 deferral with unresolved criteria intact.
>
> Dependency decision reserved. Any future approval of EX-PRE02-P01-01 applies solely to the named limited prerequisite and preserves full PRE-02 dependencies.
>
> Technical decision reserved. A separate authorization must name exact files, fixtures, routes, clients, service operations for activation and restoration, recovery operator and expiry. WEB-01 requires its own execution approval.

DEC-014 remains mandatory and pending. DB-A01–03 remain proposed. PRE-01 acceptance remains pending. PRE-02, PRE-03 and PSD-010 remain gated. Stop at owner review.

[Documentation acceptance and integrity record](PRE_02_P01_DESIGN_AND_REVIEW_REPORT.md)
