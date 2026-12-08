# Private Integration Prerequisite Decision — Proposal

**Decision ID:** INT-P01 (task-local operational decision; not a product architecture DEC entry)  
**Status:** Proposed for explicit owner acceptance. No dependency or formal gate is changed by this document.

## Owner-approved directions recorded

The owner approved `C:\newserver\projects\psd` as the permanent future workspace, approved separating private development from live-runtime readiness in principle, approved the corrected file-classification direction subject to content/hash review, and accepted DEV-INT-01 with its limitations. These approvals authorize this preparation only; the owner explicitly withheld destination creation and population authorization.

## Question for owner decision

May DEV-INT-02 Track A perform one bounded, offline, manifest-bound copy from the accepted private Laravel source and current PSD governance workspace into a newly created `C:\newserver\projects\psd`, before PRE-01/PRE-02/PRE-03/PSD-010 are complete, subject to the controls below?

## Proposed decision text

> I authorize a narrowly scoped Track A private workspace consolidation only after I separately approve the final DEV-INT-02 runbook, exact source/destination identities, the final manifest and dispositions, backup location, restricted ACL, execution window, and stop contact. This authorization is limited to creating the absent `C:\newserver\projects\psd`, establishing and verifying its restricted ACL, copying only the approved manifest files, and performing static hash/path/preservation validation. Keep Source A and Source B intact and unchanged. Preserve Source B versions of `AGENTS.md` and `README.md`. Exclude `vendor`, `bootstrap/cache/packages.php`, `bootstrap/cache/services.php`, and `CLAUDE.md`; include only the reviewed 11 storage scaffold files, `.env.example`, and `.npmrc` as listed. No `.env`, key generation, dependency install or execution, Artisan, Git, database, frontend, server configuration, HTTP, deployment, or cleanup of either source is authorized. Stop on any identity, ACL, hash, collision, capacity, backup, or manifest mismatch. This narrow authorization does not satisfy or waive PRE-01, PRE-02, PRE-03, PSD-010, DEC-014, or any live-runtime/implementation gate. It expires at the specifically approved end time and does not automatically extend.

## Dependency and gate interpretation

The current normative matrix has PRE-01 → PRE-02 → PRE-03 → PSD-010. It does not currently list DEV-INT-02 as an implementation consumer. The existing DEV-INT-01 conceptual runbook nevertheless required all these gates before any write. Therefore, this proposal requests a task-specific exception to that runbook condition for **offline file-tree preparation only**, not an amendment to the dependency matrix. If the owner or project authority determines that the current matrix formally blocks even offline consolidation, an explicit future matrix amendment must be reviewed and approved before execution; Codex must not edit the matrix unilaterally.

PRE-02 HTTP denial testing is not an automatic prerequisite for a strictly offline copy into C because C is outside the known XAMPP2 `htdocs` root, the reviewed static XAMPP2 configs contain no mapping to C, no HTTP diagnostic or runtime activation is included, and the proposed destination receives a restricted ACL. Static configuration and process state are not fully verified, so this is a bounded owner-accepted gap, not a proof of non-exposure. Do not configure a vhost or access C through HTTP. PRE-02 remains blocked and mandatory before any web/runtime activation or deployment; if any later evidence shows an active mapping, stop and re-evaluate before the copy.

## Track boundaries

### Track A — private development workspace

The separately authorized operation may create C, set a protected ACL limited to the approved owner/SYSTEM/Administrators, copy the exact reviewed manifest, and verify hashes and that A/B remain unchanged. Before the first write it must verify identity and reparse state, owner-approved manifest and this decision, source/destination capacity, and an external verified backup/rollback plan. It must not execute or initialize the application.

### Track B — live-runtime readiness

PRE-01 remains PARTIAL; PRE-02 and PRE-03 remain BLOCKED; PSD-010 remains BLOCKED and unauthorized; DEC-014 remains mandatory and pending; DB-A01–03 remain proposed. HTTP activation, PHP runtime use, application initialization, Composer work, database work, migration and deployment require their own existing authorizations and accepted gates. Track A creates no exception for Track B.

## Approval state

This proposed decision is not yet accepted. The owner should explicitly accept or reject the exact decision text and the separately prepared execution package. INT-IR-F01–F15 remain unreconciled until their full review text/dispositions are available or the owner explicitly elects to preserve them as open findings. No execution is authorized by acceptance of this preparation report alone.
