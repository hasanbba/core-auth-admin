# PRE-GATE-01 owner decision and architecture review

**ACTIVITY-SPECIFIC DEVELOPMENT GATING — CONDITIONALLY FEASIBLE (GATE-B).**

Adopt G2 for separate owner review. A bounded activity authorization could enable offline CLI compatibility work before PRE-01 acceptance. Its exact input, isolation and authorization must be approved first. No change is needed to the full milestone gates. A future exception allowing work currently assigned to PRE-03 or PSD-010 requires an explicit owner decision defining its relationship to those gates.

## Authorization and baseline

The owner accepted Outcome P01-D and the design with P01-IR-F01–F05 and independent review limits. The reported historical 14/14 remains a Codex result. Future P01 tests remain unexecuted. The owner accepted the 635-entry view subject to its navigation issue. EX-PRE02-P01-01 stays dormant and unapproved. WEB-01 remains formally deferred, PRE-01 acceptance pending and PRE-02, PRE-03 and PSD-010 gated. The owner authorized this documentation review only. PSD-000–009 and ENV-01/ENV-01-R1 retain acceptance. PRE01-F01 is closed, PRE01-IR-F01/02 accepted nonblocking, and PRE01-F02–06 open. DEC-014 remains mandatory and pending, and DB-A01–03 proposed.

The [PRE-01 report](../PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md) preserves time-bound evidence for PHP CLI 8.4.27, Composer 2.10.3, required and feature CLI extensions, PowerShell Desktop/Core, Node 24.15.0, npm 11.12.1, Git 2.52.0, Apache 2.4.65, MariaDB 10.11.16, XAMPP2 executable identity, TEST A–J, LAN IPv4/dashboard reachability, active root-request logging, and bounded phpMyAdmin observations. Preserve historical assistant restrictions, full SQL-mode evidence and verified Composer correction.

## Requirements and current sequencing

A requirement specifies a property. The security objective explains what harm it prevents. A criterion defines acceptable proof. A method obtains that proof and its evidence collection steps generate observations. An operational prerequisite enables the method. Technical dependencies follow from how an activity runs. Governance dependencies follow from approved sequencing and authority. Deployment gates protect specific state transitions. Milestone acceptance confirms reviewed completion of the full scope. The inability to run a method establishes an evidence gap.

The [dependency matrix](../TASK_DEPENDENCY_MATRIX.md), [task register](../TASK_REGISTER.md), [readiness plan](../PRE_INSTALLATION_READINESS_PLAN.md) and [installation handoff](../PSD_010_HANDOFF_AND_AUTHORIZATION_CHECKLIST.md) control current execution.

| Approved dependency | Rationale and activity protected | Narrowing assessment |
|---|---|---|
| ENV-01 → PRE-01 | Deterministic tool paths and evidence before readiness claims. Technical and governance basis. | Retain. Wrong PHP or XAMPP selection contaminates evidence and can affect shared environments. |
| PRE-01 → PRE-02 | Accepted runtime baseline precedes protection work under current governance. Effective mappings are technically relevant to server changes. | A separate reviewed operation could use bounded mapping evidence. Existing EX-PRE02-P01-01 remains dormant. |
| PRE-01 and PRE-02 → PRE-03 | Compatibility and private staging acceptance relies on accepted environment and exposure boundaries. | Documentation research and offline CLI analysis can produce inputs under separate authority. Full PRE-03 acceptance still needs both predecessors. |
| PRE-03 → PSD-010 | Accepted compatibility, staging, collision and recovery plan before installation. PRE-01 and PRE-02 are transitive. | Keep for staging installation and repository merge. Splitting PSD-010 into separately accepted execution milestones would need additional normative review. |
| Separate PSD-010 approval | Owner controls exact installation and merge scope. | Retain. |

## Model comparison

| Model | Useful progress | Security and operational effect | Decision |
|---|---|---|---|
| G1 strict sequence | Documentation only while PRE-01 pending | Simple authority, full delay persists | Keep approved baseline as fallback |
| G2 activity-specific authority | Offline analysis and bounded evidence preparation | Requires scoped approvals, tracked outputs and hard stop before installation | Preferred |
| G3 parallel readiness milestones | Could enable more private development | Requires normative acceptance redesign and care at convergence | Defer |
| G4 production-oriented protected verification later | Could use future relevant live evidence | Needs a separately approved method and assurance of fidelity, timing and isolation | Keep as design option only |

## Proposed change and interpretation register

**GATE-DC-01.** Existing hard edges PRE-01/PRE-02 → PRE-03 remain. Propose a separate provisional analysis operation after verified ENV and relevant CLI evidence, with a later evidence handoff into PRE-03. This removes no predecessor for full acceptance. It needs written owner approval of any early activity exception and separate exact execution scope. Residual risks are sandbox misattribution and later reuse of stale evidence. Require a dated executable/platform and input provenance record.

**GATE-RI-01.** Existing PRE-03 scope says “Confirm candidate PHP/Composer/package matrix, unique non-web staging, backup and collision plan with script policy.” Proposed interpretation for approval: “Read-only compatibility inputs may be gathered under a separately approved operation before PRE-03 acceptance. The outputs confer no installation or server authority and do not satisfy PRE-03 by themselves.” No change to BR-014 or STD-OPS-002 is proposed. Retain repository denial before sensitive placement, accepted compatibility before installation, and live evidence before live availability.

**GATE-RI-02.** WEB-T34 requires non-loopback IPv6 access denied or conclusively excluded. WEB-AC032 requires non-loopback IPv6 exposure excluded. Preserve both. Require a controlled IPv6 client or separately reviewed evidence of conclusive exclusion, with owner approval before any change to the approved method. An on-host request, timeout or lack of global address is insufficient. The local relay assessment covers relevant application forwarding, Apache rewrite/proxy and effective peer trust, based on the observed topology. Owner TEST H demonstrates no direct relay and does not settle unknown runtime forwarding. Avoid speculative system-wide proof demands.

WEB-01 is an approved collection method for live observations. Authenticated observations can support exact fields and recorded times. CLI data supports compatibility only. A separate Apache instance supplies comparative data. A future protected application-integrated method could establish current web fields if it targets the intended serving instance, satisfies privacy and negative-test objectives and receives separate approval. Keep current diagnostic controls, cleanup and evidence gaps until separately reconciled.

## Security and readiness gates

| Risk and source | Exposure and consequence | Required control and evidence | Residual risk |
|---|---|---|---|
| TH-OPE-001/007 path exposure | Default roots, aliases and vhosts can expose private files | Verify physical and effective routing and harmless IPv4/IPv6 denial before sensitive placement | Config drift triggers recheck |
| TH-OPE-002/003/004/005 | Secrets, plugin sources, backups or debug output disclosed | Private paths, scoped metadata and denial/absence evidence | Existing accidental disclosure requires owner containment |
| TH-OPE-006 permission mismatch | Shared host process writes private content | Review ownership, ACLs and reparse points before writing | Local privileged processes remain trusted boundary |
| Package trust | Solver extensions, plugins, scripts and later package code can run with caller authority | Trusted metadata, pinned inputs, disabled scripts/plugins, bounded permissions and independent review per execution stage | Later bootstrap still runs application and vendor code |
| DB target or schema error | Shared service or tenant data altered | Exact target, separately provisioned least-privilege account, backup/restore and schema approval | PRE01-F02/03/05/06 carry forward as relevant; F04 applies to network boundary |
| Relay or wrong instance | Sensitive metadata reaches untrusted requester or proves wrong runtime | Effective route ownership, scoped relay review, attributable denial and intended SAPI/INI/modules evidence | IPv6 and VS Code state remain open |
| Shared environment drift | Existing services or XAMPP1 affected by configuration, PATH or code | Scoped hashes, separate activation authority, no shared configuration writes during private work | Impact inventory required before server change |

Required inputs converge at live readiness: verified target PHP and web settings, protected repository, independently approved DB if applicable, accepted artifacts, and authorized activation/rollback. OPcache, loaded INI and parsed INIs, SAPI, extension directory and remaining extensions are later live gates. The production boundary retains per-client installation/database, public-only entry, private source and plugin intake, dynamic registry and all current DEC-014 obligations. cPanel must supply equivalent controls without assuming privileged Apache configuration, production Node, Docker, Redis or remote licensing requirements.

## Deferred lifecycle and owner decisions

The [individual applicability register](UNRESOLVED.md) binds the 88 current statuses to their activity boundary. The project owner owns deferral and formal acceptance. The future execution owner supplies attributable evidence at the earliest activity that needs it. Escalate missing evidence, scope drift or any proposed evidence substitution before crossing that boundary. Record evidence, criterion-level re-evaluation, cleanup and independent review before closure. No proposed early output constitutes milestone acceptance.

Separate owner decisions:

1. “I accept the PRE-GATE-01 documentation review subject to its recorded limitations.”
2. “I approve G2 as a governance model for separately reviewed activities.”
3. “I approve only GATE-DC-01 as the named early evidence operation. Full PRE-03 and PSD-010 gates remain applicable.”
4. “I approve GATE-RI-01 on evidence timing. GATE-RI-02 preserves both IPv6 requirements and does not approve a substitute method.”
5. “I authorize GATE-OP-01 only under the reviewed exact inputs, paths, output and stop conditions in its later execution package.”

For this task, return control at owner review. The operation and all proposed decisions remain pending.

## Deliverables

- [Activity catalogue](ACTIVITIES.md)
- [Individual criterion applicability](UNRESOLVED.md)
- [Dependency and boundary diagrams](DIAGRAMS.md)
- [First operation and proposed validation](OPERATION.md)
- [Coverage and documentation review](REVIEW.md)
