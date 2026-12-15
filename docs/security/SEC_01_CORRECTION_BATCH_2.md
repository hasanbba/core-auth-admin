# SEC-01 Correction Layer: Batch 2 (S-035 to S-142)

Status: CORRECTION LAYER, DRAFT FOR INDEPENDENT REVIEW. Not accepted. This file does not edit the protected originals in docs/security/ (SEC-01 scope, default 1).

Written for: the reviewer and the project owner, to check each scenario row before SEC-01 acceptance.

## How to read this table

- Citation (STD-F01): the owner component and trace IDs taken from the threat register entry for the scenario. A reviewer must confirm each one applies to this scenario.
- Residual and priority (STD-F02): copied from the register entry. No priority has been lowered; no risk has been removed.
- Verification (STD-F03): the future verification obligation copied from the register entry, with its control CT. Independent specification review is still pending.

### S-035 Concurrent branch capacity violation

- Threat: TH-DAT-008
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Serialize on capacity owner and count applicable active direct rows.
- Verification (STD-F03): Race two assignments at last available capacity.
- Priority and impact (STD-F02): Parallel active memberships exceed declared direct capacity. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Concurrent branch capacity violation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: parallel active memberships exceed declared direct capacity.

### S-036 Branch hierarchy cycle

- Threat: TH-DAT-009
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Check target and ancestor invariant under ordered topology coordination.
- Verification (STD-F03): Attempt safe synthetic cyclic reparent fixture; state stays acyclic.
- Priority and impact (STD-F02): Concurrent or invalid parent change creates cyclic ancestry. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Branch hierarchy cycle can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: concurrent or invalid parent change creates cyclic ancestry.

### S-037 Unsafe branch move

- Threat: TH-DAT-010
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Evaluate authorization impact and enforce target depth, policy and audit.
- Verification (STD-F03): Move fixture branch toward inaccessible parent and verify denial or reviewed grant behavior.
- Priority and impact (STD-F02): Reparent expands descendant scope without approval. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe branch move can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: reparent expands descendant scope without approval.

### S-038 Concurrent license replacement

- Threat: TH-DAT-011
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Serialize by stable plugin scope and recheck current evidence.
- Verification (STD-F03): Apply independent valid replacements concurrently and inspect history and effective selection.
- Priority and impact (STD-F02): Two commercial replacement decisions race. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Concurrent license replacement can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: two commercial replacement decisions race.

### S-039 Duplicate quota consumption

- Threat: TH-DAT-012
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Use idempotent operation identity and atomic quota/mutation.
- Verification (STD-F03): Submit repeat fixture action and verify one usage event.
- Priority and impact (STD-F02): Repeated action commits multiple usage changes. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Duplicate quota consumption can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: repeated action commits multiple usage changes.

### S-040 Destructive cascade

- Threat: TH-DAT-013
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Default to restricted ownership-aware lifecycle and controlled purge.
- Verification (STD-F03): Exercise uninstall with dependent records and confirm retention.
- Priority and impact (STD-F02): Owner removal destroys unrelated or retained records. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Destructive cascade can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: owner removal destroys unrelated or retained records.

### S-041 Unauthorized purge

- Threat: TH-DAT-014
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Separate purge authority, approval, holds and evidence.
- Verification (STD-F03): Attempt purge through ordinary delete/uninstall and inspect retained data.
- Priority and impact (STD-F02): Actor deletes retained data without explicit permission. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized purge can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor deletes retained data without explicit permission.

### S-042 Migration failure

- Threat: TH-DAT-015
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Use checkpoint evidence and verified recovery before business use.
- Verification (STD-F03): Simulate failed authorized fixture migration and verify held availability.
- Priority and impact (STD-F02): Partial schema mutation leaves uncertain compatibility. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Migration failure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: partial schema mutation leaves uncertain compatibility.

### S-043 Database and filesystem inconsistency

- Threat: TH-DAT-016
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Coordinate independently verified phases; hold unsafe dispatch.
- Verification (STD-F03): Interrupt fixture publication and compare schema/file/registry evidence.
- Priority and impact (STD-F02): Registry schema and artifacts disagree following interruption. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Database and filesystem inconsistency can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: registry schema and artifacts disagree following interruption.

### S-044 Backup exposure

- Threat: TH-DAT-017
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Protect backup path, access and scoped restore rights.
- Verification (STD-F03): Verify denied access through intended and alternate HTTP paths in approved target.
- Priority and impact (STD-F02): Backup files reveal sensitive data outside protected storage. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Backup exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: backup files reveal sensitive data outside protected storage.

### S-045 Test execution against production data

- Threat: TH-DAT-018
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Require exact approved isolated target and fail-closed guard.
- Verification (STD-F03): Use non-destructive mismatched-target negative fixture to verify abort.
- Priority and impact (STD-F02): Destructive test targets wrong database. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Test execution against production data can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: destructive test targets wrong database.

### S-046 Untrusted package upload

- Threat: PT-01
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Validate publisher identity, inventory and private staging before approval.
- Verification (STD-F03): Upload synthetic untrusted package and verify no publication or execution.
- Priority and impact (STD-F02): Untrusted package reaches installed runtime. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Untrusted package upload can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted package reaches installed runtime.

### S-047 Package substitution after approval

- Threat: TH-PLU-001
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Bind approved digest and target, reverify identical bytes before publication.
- Verification (STD-F03): Replace only a synthetic staging artifact and verify denied approval reuse.
- Priority and impact (STD-F02): Staged package changes after operator preview. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Package substitution after approval can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: staged package changes after operator preview.

### S-048 Invalid signature or integrity evidence

- Threat: TH-PLU-002
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Verify approved integrity and publisher evidence independently of claimed metadata.
- Verification (STD-F03): Corrupt synthetic inventory evidence and confirm trusted status cannot be granted.
- Priority and impact (STD-F02): Invalid trust evidence is accepted as authentic. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Invalid signature or integrity evidence can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: invalid trust evidence is accepted as authentic.

### S-049 Compromised trusted publisher

- Threat: TH-PLU-003
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Review provenance, enforce revocation policy and verify availability withdrawal.
- Verification (STD-F03): Use isolated revoked-publisher fixture and verify safe deny; signed code is not inherently safe.
- Priority and impact (STD-F02): Previously trusted publisher distributes harmful artifact. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Compromised trusted publisher can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: previously trusted publisher distributes harmful artifact.

### S-050 Malicious trusted PHP

- Threat: PT-05
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Restrict intake to reviewed publishers and packages; minimize runtime privileges.
- Verification (STD-F03): Review capability access and demonstrate same-process trust limits with harmless fixture.
- Priority and impact (STD-F02): Trusted code abuses shared process authority. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Malicious trusted PHP can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: trusted code abuses shared process authority.

### S-051 Archive path traversal

- Threat: PT-02
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- Control: Canonicalize and reject absolute, escaping or conflicting paths.
- Verification (STD-F03): Use safe inert path-class fixtures and verify no external writes.
- Priority and impact (STD-F02): Archive entries target files outside staging. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Archive path traversal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: archive entries target files outside staging.

### S-052 Archive bomb

- Threat: TH-PLU-004
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- Control: Enforce bounded expansion, depth, item count and bytes.
- Verification (STD-F03): Test synthetic configured resource thresholds without exhaustion.
- Priority and impact (STD-F02): Small artifact expands beyond approved resources. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Archive bomb can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: small artifact expands beyond approved resources.

### S-053 Symlink extraction

- Threat: TH-PLU-005
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- Control: Reject link entries and validate destination boundary before write.
- Verification (STD-F03): Use inert disallowed link metadata fixture and confirm no extraction.
- Priority and impact (STD-F02): Link entry references destination outside ownership. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Symlink extraction can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: link entry references destination outside ownership.

### S-054 Duplicate or case-colliding files

- Threat: TH-PLU-006
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Detect duplicates and case collisions before writes.
- Verification (STD-F03): Validate synthetic case variants across Windows/Linux fixture rules.
- Priority and impact (STD-F02): Different names resolve to same destination. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Duplicate or case-colliding files can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: different names resolve to same destination.

### S-055 Unsafe installation script

- Threat: TH-PLU-007
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Keep discovery data-only and disallow untrusted installation scripts.
- Verification (STD-F03): Instrument harmless script fixture and verify no execution.
- Priority and impact (STD-F02): Package runs an unapproved script during intake. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe installation script can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: package runs an unapproved script during intake.

### S-056 Manifest manipulation

- Threat: PT-08
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Require strict bounded schema, integrity and declared owner identifiers.
- Verification (STD-F03): Mutate synthetic manifest field and verify rejection before dispatch.
- Priority and impact (STD-F02): Declarative metadata changes policy or references unsafe executable path. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Manifest manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: declarative metadata changes policy or references unsafe executable path.

### S-057 Plugin identity collision

- Threat: TH-PLU-008
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- Control: Validate canonical owner namespace and stable registry uniqueness.
- Verification (STD-F03): Submit two fixture owners with same key and preserve approved owner.
- Priority and impact (STD-F02): Unrelated publisher claims occupied/reserved plugin key. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Plugin identity collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unrelated publisher claims occupied/reserved plugin key.

### S-058 Permission identity collision

- Threat: TH-PLU-009
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- Control: Reject reserved capability names before contribution publication.
- Verification (STD-F03): Register synthetic colliding permission and verify no grant.
- Priority and impact (STD-F02): Plugin registers capability matching protected Core ID. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Permission identity collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin registers capability matching protected Core ID.

### S-059 Dependency cycle

- Threat: TH-PLU-010
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Validate prospective graph and reject unsafe cycle.
- Verification (STD-F03): Test circular synthetic package declarations and record denial.
- Priority and impact (STD-F02): Required plugin dependency graph becomes cyclic. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Dependency cycle can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: required plugin dependency graph becomes cyclic.

### S-060 Required dependency withdrawal

- Threat: TH-PLU-011
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Recheck required dependency at dispatch and withdraw affected paths.
- Verification (STD-F03): Withdraw required fixture and verify dependent denial and unrelated Core available.
- Priority and impact (STD-F02): Dependent plugin continues ordinary use despite missing capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Required dependency withdrawal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: dependent plugin continues ordinary use despite missing capability.

### S-061 Unauthorized plugin activation

- Threat: TH-PLU-012
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Require separate approved activation grant and trusted registration.
- Verification (STD-F03): Attempt technical activation as ordinary user; no registry transition.
- Priority and impact (STD-F02): Actor technical-activates without scoped lifecycle authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized plugin activation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor technical-activates without scoped lifecycle authority.

### S-062 Stale plugin registry

- Threat: PT-06
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Bind authoritative registry generation and fail closed on required drift.
- Verification (STD-F03): Open stale handler while deactivating fixture; next dispatch rejects.
- Priority and impact (STD-F02): Old process dispatches withdrawn or incompatible plugin. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stale plugin registry can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: old process dispatches withdrawn or incompatible plugin.

### S-063 Interrupted installation

- Threat: PT-12
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Keep inactive/unavailable until authorized verification completes.
- Verification (STD-F03): Interrupt isolated install and verify public, service and registry states.
- Priority and impact (STD-F02): Partial publication leaves staged files executable. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Interrupted installation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: partial publication leaves staged files executable.

### S-064 Interrupted update

- Threat: TH-PLU-013
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Require tested recovery, durable checkpoints and safe unavailable state.
- Verification (STD-F03): Interrupt synthetic approved update then verify blocked use and recovery evidence.
- Priority and impact (STD-F02): Mixed versions become eligible after failed update. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Interrupted update can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: mixed versions become eligible after failed update.

### S-065 Failed migration

- Threat: TH-PLU-014
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Verify migrations separately and stop eligible business dispatch.
- Verification (STD-F03): Use disposable failed migration fixture and compare ledger/schema/eligibility.
- Priority and impact (STD-F02): Plugin schema mismatch persists after migration error. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Failed migration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin schema mismatch persists after migration error.

### S-066 Unsafe rollback

- Threat: TH-PLU-015
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Require coherent recovery evidence across files, migrations and registry.
- Verification (STD-F03): Restore fixture mismatched generations and verify hold until verified.
- Priority and impact (STD-F02): Operator assumes DB rollback restores files and metadata. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe rollback can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: operator assumes DB rollback restores files and metadata.

### S-067 Unauthorized uninstall

- Threat: TH-PLU-016
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- Control: Authorize uninstall, validate dependencies and preserve data by default.
- Verification (STD-F03): Attempt uninstall with insufficient capability and verify unchanged artifacts.
- Priority and impact (STD-F02): Actor removes plugin artifacts without approved lifecycle capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized uninstall can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor removes plugin artifacts without approved lifecycle capability.

### S-068 Unauthorized purge

- Threat: PT-13
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Require separate owner permission, confirmation, hold and recovery review.
- Verification (STD-F03): Exercise separate purge denial after retained uninstall.
- Priority and impact (STD-F02): Ordinary uninstall escalates to destructive business data removal. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized purge can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ordinary uninstall escalates to destructive business data removal.

### S-069 Retained data misuse

- Threat: TH-PLU-017
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Preserve owner scope and block ordinary dispatch; verify retained compatibility.
- Verification (STD-F03): Attempt access using an unrelated fixture plugin and verify safe denial.
- Priority and impact (STD-F02): Inactive or different plugin accesses retained owner records. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Retained data misuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: inactive or different plugin accesses retained owner records.

### S-070 Incompatible plugin version

- Threat: TH-PLU-018
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Preflight compatibility and withdraw on drift.
- Verification (STD-F03): Validate unsupported synthetic range and verify no provider execution.
- Priority and impact (STD-F02): Ineligible version bootstraps against unsupported API/runtime. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Incompatible plugin version can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ineligible version bootstraps against unsupported API/runtime.

### S-071 Forged commercial license

- Threat: PT-10
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Require trusted issuer verification and applicable product, client and validity checks.
- Verification (STD-F03): Reject synthetic unsigned or unverifiable fixture with no selected change.
- Priority and impact (STD-F02): Unauthenticated commercial terms grant ordinary licensed use. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Forged commercial license can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthenticated commercial terms grant ordinary licensed use.

### S-072 Unauthorized license modification

- Threat: TH-LIC-001
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Verify authenticated terms against authorized immutable evidence.
- Verification (STD-F03): Change synthetic declared terms and verify prior effective record remains.
- Priority and impact (STD-F02): Modified licensed limits or validity are accepted as authentic. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized license modification can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: modified licensed limits or validity are accepted as authentic.

### S-073 Client self-issuance

- Threat: TH-LIC-002
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Separate ordinary client apply authority from developer issuance.
- Verification (STD-F03): Attempt synthetic issuance through client operator workflow; no issued license.
- Priority and impact (STD-F02): Client treats its own record as issued terms. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Client self-issuance can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client treats its own record as issued terms.

### S-074 Client self-extension

- Threat: TH-LIC-003
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Accept renewal only with authentic independently issued evidence.
- Verification (STD-F03): Submit altered future expiry under ordinary client authority and verify denial.
- Priority and impact (STD-F02): Client edits local expiry or uses renewal UI to extend unauthorized terms. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Client self-extension can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client edits local expiry or uses renewal UI to extend unauthorized terms.

### S-075 Issuer private key exposure

- Threat: TH-LIC-004
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Keep private material outside client packages and protect issuer-only access.
- Verification (STD-F03): Review approved fixture build inventory and trust-role separation without real keys.
- Priority and impact (STD-F02): Client or public artifacts disclose issuance authority. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Issuer private key exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client or public artifacts disclose issuance authority.

### S-076 Wrong-plugin license

- Threat: TH-LIC-005
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Compare stable licensed plugin identity against authoritative target.
- Verification (STD-F03): Apply A fixture to B; no applicable selection created.
- Priority and impact (STD-F02): License for one product authorizes another. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Wrong-plugin license can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: license for one product authorizes another.

### S-077 Wrong-installation license where binding applies

- Threat: TH-LIC-006
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Verify approved binding when applicable; retain migration policy separately.
- Verification (STD-F03): Use two synthetic installation identities and confirm mismatch rejection.
- Priority and impact (STD-F02): Bound license evidence is accepted in another client installation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Wrong-installation license where binding applies can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: bound license evidence is accepted in another client installation.

### S-078 Replay

- Threat: TH-LIC-007
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Use stable operation identity, bound state and approved replay policy.
- Verification (STD-F03): Repeat fixture application; no unauthorized extension or duplicate usage.
- Priority and impact (STD-F02): Repeated application restarts validity or duplicates selection and history. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Replay can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: repeated application restarts validity or duplicates selection and history.

### S-079 Clock manipulation

- Threat: TH-LIC-008
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Use approved time authority and defer unsupported offline guarantees.
- Verification (STD-F03): Exercise controlled clock transitions and verify unsafe outcomes are denied or flagged per policy.
- Priority and impact (STD-F02): Clock change makes expired terms appear currently effective. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Clock manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: clock change makes expired terms appear currently effective.

### S-080 Restore to an earlier license state

- Threat: PT-15
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Reconcile restore provenance, prior evidence and current applicable policy.
- Verification (STD-F03): Restore old synthetic selection and require verified eligibility before ordinary use.
- Priority and impact (STD-F02): Restored snapshot resurrects retired or expired entitlement. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Restore to an earlier license state can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: restored snapshot resurrects retired or expired entitlement.

### S-081 Concurrent license replacement

- Threat: TH-LIC-009
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-003.
- Control: Lock plugin scope in deterministic order and preserve verified history.
- Verification (STD-F03): Race independent replacement attempts and examine one effective decision.
- Priority and impact (STD-F02): Replacement races choose inconsistent history or active state. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Concurrent license replacement can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: replacement races choose inconsistent history or active state.

### S-082 Multiple effective license selections

- Threat: TH-LIC-010
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-003.
- Control: Use dedicated single selection direction with applicability and validity checks.
- Verification (STD-F03): Submit conflicting valid fixture candidates and verify one effective result with retained history.
- Priority and impact (STD-F02): Distinct records simultaneously authorize one plugin at one installation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Multiple effective license selections can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: distinct records simultaneously authorize one plugin at one installation.

### S-083 Entitlement definition manipulation

- Threat: TH-LIC-011
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- Control: Validate owner-qualified stable definitions and authorized version compatibility.
- Verification (STD-F03): Substitute wrong-owner fixture definition and verify affected denial.
- Priority and impact (STD-F02): Local metadata changes meaning or range of authenticated restriction. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Entitlement definition manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: local metadata changes meaning or range of authenticated restriction.

### S-084 Optional restriction bypass

- Threat: TH-LIC-012
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- Control: Distinguish unset from explicit configured policy and evaluate effective constraint.
- Verification (STD-F03): Compare same operation with absent and active restrictive fixture.
- Priority and impact (STD-F02): Configured optional policy is ignored as if absent. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Optional restriction bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: configured optional policy is ignored as if absent.

### S-085 Enabled-empty allowlist misinterpretation

- Threat: TH-LIC-013
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- Control: Use explicit enabled state and treat empty enabled as restrictive.
- Verification (STD-F03): Check enabled-empty versus disabled fixture decisions.
- Priority and impact (STD-F02): Empty enabled list becomes unrestricted. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Enabled-empty allowlist misinterpretation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: empty enabled list becomes unrestricted.

### S-086 Missing required entitlement provider

- Threat: TH-LIC-014
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- Control: Deny affected capability, retain reference and require verified provider recovery.
- Verification (STD-F03): Withdraw required fixture definition and compare ordinary and recovery outcomes.
- Priority and impact (STD-F02): Provider loss turns required constraint into permissive state. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Missing required entitlement provider can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: provider loss turns required constraint into permissive state.

### S-087 Quota race condition

- Threat: PT-11
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-002.
- Control: Lock usage and stable owner; recheck effective selection and evidence.
- Verification (STD-F03): Run independent clients at final quota unit and verify bounded commits.
- Priority and impact (STD-F02): Parallel usage exceeds authenticated commercial limit. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Quota race condition can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: parallel usage exceeds authenticated commercial limit.

### S-088 Local policy weakening commercial restriction

- Threat: TH-LIC-015
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-002.
- Control: Evaluate commercial and local checks independently; enforce applicable strict gate.
- Verification (STD-F03): Set permissive local policy and verify commercial quota still denies.
- Priority and impact (STD-F02): Client setting overrides an authenticated licensed limit. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Local policy weakening commercial restriction can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client setting overrides an authenticated licensed limit.

### S-089 Commercial expiry incorrectly deleting data

- Threat: TH-LIC-016
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-002.
- Control: Keep expiry, technical state and controlled purge distinct.
- Verification (STD-F03): Expire fixture term and verify data, history and separately authorized management.
- Priority and impact (STD-F02): Lifecycle handler treats expiration as purge. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Commercial expiry incorrectly deleting data can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: lifecycle handler treats expiration as purge.

### S-090 Unauthorized access to reusable license artifacts

- Threat: TH-LIC-017
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Minimize client metadata and separately authorize protected artifact reads.
- Verification (STD-F03): Compare normal props, exports and logs and request denied artifact access.
- Priority and impact (STD-F02): Operator/browser/logs expose artifact usable elsewhere. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized access to reusable license artifacts can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: operator/browser/logs expose artifact usable elsewhere.

### S-091 Self-hosted code tampering

- Threat: TH-LIC-018
- Owner and trace (STD-F01 citation): License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- Control: Document shared host authority and scope any future integrity controls to approved evidence.
- Verification (STD-F03): Review trust assumptions against owner-controlled fixture architecture; no tamper-proof claim.
- Priority and impact (STD-F02): Host operator can modify enforcement or verifier directly. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Self-hosted code tampering can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: host operator can modify enforcement or verifier directly.

### S-092 Reflected XSS

- Threat: TH-FRO-001
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Encode output by context, use typed safe props and reject unsafe reflected behavior.
- Verification (STD-F03): Use inert reflection test marker and verify rendering as text.
- Priority and impact (STD-F02): Untrusted request text is reflected in an executable context. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Reflected XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted request text is reflected in an executable context.

### S-093 Stored XSS

- Threat: TH-FRO-002
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Treat stored values as untrusted; encode and restrict rich text.
- Verification (STD-F03): Load a stored inert marker and inspect rendered DOM context.
- Priority and impact (STD-F02): Persisted plugin or user text later executes in admin UI. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stored XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: persisted plugin or user text later executes in admin UI.

### S-094 DOM-based XSS

- Threat: TH-FRO-003
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Use safe Vue bindings and avoid executable sinks.
- Verification (STD-F03): Exercise hostile inert route or state input and verify no unsafe HTML sink.
- Priority and impact (STD-F02): Client state is copied into unsafe DOM APIs. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): DOM-based XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client state is copied into unsafe DOM APIs.

### S-095 Unsafe raw HTML

- Threat: TH-FRO-004
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Forbid raw rendering by default and require approved content policy.
- Verification (STD-F03): Review raw binding inventory and verify default rendering as text.
- Priority and impact (STD-F02): Unreviewed rich content bypasses escaping. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe raw HTML can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unreviewed rich content bypasses escaping.

### S-096 Unsafe SVG

- Threat: TH-FRO-005
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Validate asset types and restrict active content to approved mediation.
- Verification (STD-F03): Upload synthetic disallowed SVG class and verify it is refused or safely served.
- Priority and impact (STD-F02): Active SVG reaches an executable presentation context. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe SVG can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: active SVG reaches an executable presentation context.

### S-097 Unsafe URL handling

- Threat: TH-FRO-006
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Resolve allowlisted schemes and authoritative route references.
- Verification (STD-F03): Submit forbidden synthetic URL scheme and confirm no navigation.
- Priority and impact (STD-F02): Untrusted schemes or origins become clickable or executable. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe URL handling can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted schemes or origins become clickable or executable.

### S-098 Open redirect

- Threat: TH-FRO-007
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Resolve known internal targets or explicit approved origins.
- Verification (STD-F03): Supply untrusted destination fixture and verify safe local fallback.
- Priority and impact (STD-F02): Auth or recovery redirect sends user to unapproved destination. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Open redirect can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: auth or recovery redirect sends user to unapproved destination.

### S-099 Arbitrary script injection

- Threat: TH-FRO-008
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Keep metadata declarative and enforce trusted static inventory and CSP.
- Verification (STD-F03): Submit script-like inert metadata and verify no execution path.
- Priority and impact (STD-F02): Metadata is used as executable script or inline configuration. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Arbitrary script injection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: metadata is used as executable script or inline configuration.

### S-100 Unsafe dynamic import

- Threat: TH-FRO-009
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Resolve only validated owner-qualified registered entries.
- Verification (STD-F03): Request unknown module key and check no fetch occurs.
- Priority and impact (STD-F02): Client-controlled module specifier triggers execution. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe dynamic import can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client-controlled module specifier triggers execution.

### S-101 Manipulated asset metadata

- Threat: TH-FRO-010
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Bind validated asset manifest, package and registry generation.
- Verification (STD-F03): Alter synthetic revision and verify rejection before publication.
- Priority and impact (STD-F02): Descriptor points to wrong version, owner or content. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Manipulated asset metadata can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: descriptor points to wrong version, owner or content.

### S-102 Malicious trusted plugin JavaScript

- Threat: TH-FRO-011
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- Control: Authenticate packages, minimize shared props and acknowledge no sandbox.
- Verification (STD-F03): Review approved fixture context and document privilege exposure limits.
- Priority and impact (STD-F02): Same-origin installed JS abuses shared context. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Malicious trusted plugin JavaScript can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: same-origin installed JS abuses shared context.

### S-103 Duplicate or incompatible shared runtime

- Threat: TH-FRO-012
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Require compatible SDK and verify runtime identity through DEC-014.
- Verification (STD-F03): Compare runtime instances and render safe unavailable on incompatibility.
- Priority and impact (STD-F02): Plugin from different build breaks reactivity or contexts. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Duplicate or incompatible shared runtime can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin from different build breaks reactivity or contexts.

### S-104 Plugin CSS interference

- Threat: TH-FRO-013
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Scope styles, reserve tokens and verify shared component consistency.
- Verification (STD-F03): Load synthetic plugin styles and compare Core visual/focus behaviors.
- Priority and impact (STD-F02): Plugin style overrides unrelated Core controls. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Plugin CSS interference can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin style overrides unrelated Core controls.

### S-105 CSP weakening

- Threat: TH-FRO-014
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- Control: Approve restrictive candidate policy using production evidence.
- Verification (STD-F03): Test unauthorized script and record effective CSP violations without broadening policy.
- Priority and impact (STD-F02): Unapproved exception permits unsafe inline or foreign execution. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): CSP weakening can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unapproved exception permits unsafe inline or foreign execution.

### S-106 Cross-origin request abuse

- Threat: TH-FRO-015
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- Control: Use approved origin policy and CSRF where applicable.
- Verification (STD-F03): Submit synthetic cross-origin fixture operation and verify no mutation.
- Priority and impact (STD-F02): Foreign origin reaches session-backed protected operations. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Cross-origin request abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: foreign origin reaches session-backed protected operations.

### S-107 Sensitive browser storage

- Threat: TH-FRO-016
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Keep only approved safe presentation preferences and clear protected state.
- Verification (STD-F03): Inspect storage under login/navigation/logout fixture with no reusable secrets.
- Priority and impact (STD-F02): Tokens or privileged data persist in accessible browser stores. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Sensitive browser storage can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: tokens or privileged data persist in accessible browser stores.

### S-108 Sensitive Inertia page properties

- Threat: TH-FRO-017
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Use explicit allowlisted minimized server props.
- Verification (STD-F03): Compare props for eligible and denied actors and inspect no sensitive fields.
- Priority and impact (STD-F02): Authorized page response serializes private fields beyond need. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Sensitive Inertia page properties can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: authorized page response serializes private fields beyond need.

### S-109 Browser history exposure

- Threat: TH-FRO-018
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Clear sensitive state and revalidate protected navigation.
- Verification (STD-F03): Logout then use Back; no usable protected props or data.
- Priority and impact (STD-F02): Back navigation reveals prior protected content after logout. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Browser history exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: back navigation reveals prior protected content after logout.

### S-110 Stale browser authorization

- Threat: TH-FRO-019
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Apply authoritative next-decision server eligibility.
- Verification (STD-F03): Revoke, then submit from retained tab; no committed write.
- Priority and impact (STD-F02): Outdated UI enables revoked operation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stale browser authorization can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: outdated UI enables revoked operation.

### S-111 Stale commercial eligibility

- Threat: TH-FRO-020
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Recheck effectiveness and refresh presentation.
- Verification (STD-F03): Expire synthetic required license then submit from stale page.
- Priority and impact (STD-F02): Browser still shows operation after license expiry. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stale commercial eligibility can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: browser still shows operation after license expiry.

### S-112 Stale resource scope

- Threat: TH-FRO-021
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Validate requested scope and active assignment on current server action.
- Verification (STD-F03): Revoke fixture scope then use stale selector and verify rejection.
- Priority and impact (STD-F02): Cached selector shows a now-ineligible branch or owner. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stale resource scope can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: cached selector shows a now-ineligible branch or owner.

### S-113 Missing asset chunk

- Threat: TH-FRO-022
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Use bounded refresh and Core fallback independent of plugin bundle.
- Verification (STD-F03): Remove declared synthetic chunk and show Core remains usable.
- Priority and impact (STD-F02): Unpublished or removed JS chunk breaks plugin navigation. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Missing asset chunk can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unpublished or removed JS chunk breaks plugin navigation.

### S-114 Registry generation mismatch

- Threat: TH-FRO-023
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Bind descriptor to verified coherent generation and fail safely on drift.
- Verification (STD-F03): Request old tab against changed metadata and record safe behavior.
- Priority and impact (STD-F02): Browser descriptor refers to outdated or mixed asset generation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Registry generation mismatch can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: browser descriptor refers to outdated or mixed asset generation.

### S-115 Interrupted asset publication

- Threat: TH-FRO-024
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Publish complete verified bytes before committing registry generation.
- Verification (STD-F03): Interrupt synthetic publish and verify prior coherent or safe unavailable state.
- Priority and impact (STD-F02): Incomplete asset generation becomes eligible. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Interrupted asset publication can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: incomplete asset generation becomes eligible.

### S-116 Unsafe automatic mutation retry

- Threat: TH-FRO-025
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- Control: Use bounded safe reads and owner idempotency for writes.
- Verification (STD-F03): Inject fixture timeout after commit and confirm no duplicate effect.
- Priority and impact (STD-F02): Recovery after timeout replays consequential write. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe automatic mutation retry can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: recovery after timeout replays consequential write.

### S-117 Clickjacking

- Threat: TH-FRO-026
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- Control: Constrain framing with approved headers validated on real deployment.
- Verification (STD-F03): Attempt authorized fixture framing from isolated unapproved origin.
- Priority and impact (STD-F02): Authorized operator is induced to interact in unauthorized frame. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Clickjacking can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: authorized operator is induced to interact in unauthorized frame.

### S-118 Sensitive frontend error disclosure

- Threat: TH-FRO-027
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Use redacted Core-owned fallback and correlation reference.
- Verification (STD-F03): Force fixture failure and inspect browser vs protected diagnostics.
- Priority and impact (STD-F02): Failure page exposes stack or private owner data. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Sensitive frontend error disclosure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: failure page exposes stack or private owner data.

### S-119 Source map exposure

- Threat: TH-FRO-028
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Publish only reviewed required files and exclude sensitive maps.
- Verification (STD-F03): Compare approved static inventory and request disallowed synthetic map.
- Priority and impact (STD-F02): Static artifacts reveal private source or sensitive literals. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Source map exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: static artifacts reveal private source or sensitive literals.

### S-120 Frontend dependency compromise

- Threat: PT-09
- Owner and trace (STD-F01 citation): SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- Control: Review lock/provenance, build inventory and actual deployment identity.
- Verification (STD-F03): Compare trusted production-like build hashes and approved dependencies.
- Priority and impact (STD-F02): Changed transitive dependency alters deployed JS trust. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Frontend dependency compromise can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: changed transitive dependency alters deployed JS trust.

### S-121 Project root exposure through localhost

- Threat: TH-OPE-001
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- Control: Verify both intended host and localhost alternative paths before sensitive files.
- Verification (STD-F03): Separately authorized harmless fixture probe across both routes must deny.
- Priority and impact (STD-F02): Alternate parent document root serves private PSD files. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Project root exposure through localhost can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: alternate parent document root serves private PSD files.

### S-122 Public .env exposure

- Threat: TH-OPE-002
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- Control: Keep environment configuration outside reachable paths and deny access.
- Verification (STD-F03): Use harmless synthetic protected config file in approved test and verify status.
- Priority and impact (STD-F02): Public server read exposes runtime configuration or secrets. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Public .env exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: public server read exposes runtime configuration or secrets.

### S-123 Public private-plugin storage exposure

- Threat: TH-OPE-003
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- Control: Separate private storage and allow only declared public static inventory.
- Verification (STD-F03): Probe approved synthetic private artifact via intended and alternate paths.
- Priority and impact (STD-F02): Private staging or plugin files are exposed as public artifacts. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Public private-plugin storage exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: private staging or plugin files are exposed as public artifacts.

### S-124 Public backup exposure

- Threat: TH-OPE-004
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- Control: Store backups outside exposed roots with restricted access.
- Verification (STD-F03): Confirm test artifact never serves over any declared host.
- Priority and impact (STD-F02): Backup copies download through web server. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Public backup exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: backup copies download through web server.

### S-125 Production debug exposure

- Threat: TH-OPE-005
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- Control: Disable production debug and redact user-facing error responses.
- Verification (STD-F03): Trigger safe failure in production-like test and inspect response.
- Priority and impact (STD-F02): Server errors show internals and credentials. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Production debug exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: server errors show internals and credentials.

### S-126 Incorrect file permissions

- Threat: TH-OPE-006
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- Control: Apply least privilege and verify operator/runtime access separation.
- Verification (STD-F03): Audit permissions and synthetic denied read/write across roles.
- Priority and impact (STD-F02): Overbroad owner access enables artifact alteration or reading. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Incorrect file permissions can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: overbroad owner access enables artifact alteration or reading.

### S-127 Incorrect document root

- Threat: TH-OPE-007
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- Control: Verify actual intended public root and private denial before release.
- Verification (STD-F03): Check authorized known safe public/hidden fixture routes in actual hosting profile.
- Priority and impact (STD-F02): Host serves project root instead of public output. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Incorrect document root can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: host serves project root instead of public output.

### S-128 Insecure production transport

- Threat: TH-OPE-008
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- Control: Require approved secure transport and protected cookie behavior.
- Verification (STD-F03): Verify actual production-like transport headers and cookie protections.
- Priority and impact (STD-F02): Session or protected traffic is exposed in transit. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Insecure production transport can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: session or protected traffic is exposed in transit.

### S-129 Compromised deployment credentials

- Threat: TH-OPE-009
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- Control: Separate deployment authority and protect credentials outside code/logs.
- Verification (STD-F03): Review credential scope, rotation authority and approved deploy evidence.
- Priority and impact (STD-F02): Unauthorized operator modifies published content. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Compromised deployment credentials can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized operator modifies published content.

### S-130 Vulnerable dependencies

- Threat: TH-OPE-010
- Owner-fit note: Owner-fit review (2026-12-15): reviewer suggested a dependency or supply-chain owner. No such owner group exists in the threat register. Citation kept as copied; owner change needs an owner decision.
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- Control: Review lock changes and current security evidence in approved task.
- Verification (STD-F03): Compare allowed versions and security scan evidence before release.
- Priority and impact (STD-F02): Known vulnerable component enters approved release. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Vulnerable dependencies can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: known vulnerable component enters approved release.

### S-131 Incorrect environment selection

- Threat: TH-OPE-011
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- Control: Verify explicit wrapper, installation and authorized target identity.
- Verification (STD-F03): Check read-only synthetic target mismatch results in abort.
- Priority and impact (STD-F02): Work command runs under wrong shared runtime or target. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Incorrect environment selection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: work command runs under wrong shared runtime or target.

### S-132 XAMPP1 accidental modification

- Threat: TH-OPE-012
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- Control: Use project-local wrappers and no changes to protected installation.
- Verification (STD-F03): Compare protected-path evidence and tool target in approved task.
- Priority and impact (STD-F02): Unscoped local changes affect protected server. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): XAMPP1 accidental modification can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unscoped local changes affect protected server.

### S-133 Incomplete deployment

- Threat: TH-OPE-013
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- Control: Coordinate verified checkpoints and keep unavailable until coherent.
- Verification (STD-F03): Interrupt fixture delivery and verify safe unavailable plus verified recovery.
- Priority and impact (STD-F02): Files, metadata and migrations publish inconsistent versions. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Incomplete deployment can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: files, metadata and migrations publish inconsistent versions.

### S-134 Missing recovery evidence

- Threat: TH-OPE-014
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- Control: Block enablement without verified scoped recovery.
- Verification (STD-F03): Attempt fixture approval with missing evidence and verify earlier stable state.
- Priority and impact (STD-F02): Risky update enabled without tested restoration. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Missing recovery evidence can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: risky update enabled without tested restoration.

### S-135 Failed backup restoration

- Threat: TH-OPE-015
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- Control: Verify coherent isolated restore and re-evaluate license/registry eligibility.
- Verification (STD-F03): Simulate failed restoration and record unavailable state and controlled next action.
- Priority and impact (STD-F02): Recovered database or artifacts are incomplete. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Failed backup restoration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: recovered database or artifacts are incomplete.

### S-136 Sensitive logs

- Threat: PT-14
- Owner-fit note: Owner-fit review (2026-12-15): reviewer flagged this row. The secret or data disclosure scenario may belong to a Core security or data-protection owner rather than Deployment. No better existing owner group was confirmed. Citation kept as copied; owner decision pending.
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- Control: Redact payloads and restrict access/retention.
- Verification (STD-F03): Inspect representative failures and operator privileges for no secret values.
- Priority and impact (STD-F02): Diagnostics expose credentials, license or private content. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Sensitive logs can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: diagnostics expose credentials, license or private content.

### S-137 Audit evidence manipulation

- Threat: TH-OPE-016
- Owner-fit note: Owner-fit review (2026-12-15): reviewer judged the Deployment owner plausible for audit evidence. Citation kept as copied.
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- Control: Protect audit under separate permissions and approved retention; verify changes.
- Verification (STD-F03): Attempt unauthorized audit write/delete and preserve evidence.
- Priority and impact (STD-F02): Unauthorized actor changes or purges security evidence. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Audit evidence manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized actor changes or purges security evidence.

### S-138 Untracked workspace file disappearance

- Threat: TH-OPE-017
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-QA-004.
- Control: Hash protected inventory, record absence neutrally and do not recreate without authority.
- Verification (STD-F03): Compare read-only snapshots and demonstrate discrepancy reporting.
- Priority and impact (STD-F02): Unexpected missing evidence prevents final integrity comparison. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Untracked workspace file disappearance can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unexpected missing evidence prevents final integrity comparison.

### S-139 Unauthorized external integration

- Threat: TH-OPE-018
- Owner-fit note: Owner-fit review (2026-12-15): reviewer flagged this row. No better existing owner group was identified for unauthorized external integration. Citation kept as copied; owner decision pending.
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- Control: Require explicit approval and scoped destinations, inputs and credentials.
- Verification (STD-F03): Deny fixture endpoint outside approved integration list.
- Priority and impact (STD-F02): Unapproved egress leaks data or enables remote control. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized external integration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unapproved egress leaks data or enables remote control.

### S-140 Hosting capability mismatch

- Threat: TH-OPE-019
- Owner and trace (STD-F01 citation): Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- Control: Verify actual hosting before introducing sensitive files or release.
- Verification (STD-F03): Review provider evidence and block unsupported deployment.
- Priority and impact (STD-F02): Provider lacks safe runtime, private storage or recovery controls. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Hosting capability mismatch can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: provider lacks safe runtime, private storage or recovery controls.

### S-141 Publisher impersonation

- Threat: PT-03
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Verify publisher identity through approved trust anchors and reject unverifiable identity.
- Verification (STD-F03): Compare fixture owner identity mismatch against trusted package registration.
- Priority and impact (STD-F02): A different publisher claims a trusted publisher identity. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Publisher impersonation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: a different publisher claims a trusted publisher identity.

### S-142 Dependency confusion

- Threat: PT-04
- Owner and trace (STD-F01 citation): Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- Control: Resolve approved owner-qualified references and verified versions only.
- Verification (STD-F03): Offer competing fixture dependency identities and confirm approved resolution only.
- Priority and impact (STD-F02): Package resolves a misleading dependency from an unapproved source. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Dependency confusion can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: package resolves a misleading dependency from an unapproved source.

