# DEC-014 Dynamic Frontend Proof-of-Concept Specification

**Status: NOT EXECUTED. 52 scenarios specified, 0 executed.** The mandatory decision is whether independently compiled compatible plugin assets can resolve in eligible Inertia administration pages while Core build artifacts remain unchanged and security, lifecycle, Vue sharing and cPanel constraints hold. Do not infer feasibility from development-server rendering.

Use disposable approved production-like Apache/PHP environments with separate test data, compatible browser tooling and fixed build inputs. Resolve actual package versions under the existing gate. Compile synthetic A and B independently with overlapping local names but stable distinct owners, shared component/runtime probes, private and public artifact inventory, and version A2. Use controlled fixtures for authorized/denied users, scope changes, required license validity, non-required licensing, dependency state, stale caches and asset faults. No real licenses, keys or business data. Any repository exposure probe, database exercise, environment change or execution requires separate authorization.

## Decision evidence

Record dependency versions, build configuration identity and instructions, Core hashes before/after installations and updates, plugin hashes, network/document navigation and console traces, dependency and Vue duplication evidence, registry generations, CSP and authorization outcomes, asset fault and recovery evidence, and production-like serving details.

PASS requires reproducible evidence for all mandatory capabilities and security conditions. PARTIAL identifies unresolved evidence or behavior and does not approve the mechanism. FAIL records unmet mandatory conditions and alternatives; changes to the target need owner approval. NOT EXECUTED establishes no feasibility. A Core rebuild or Node production service is not automatically adopted.

### D-23 — DEC-014 decision gate

```mermaid
flowchart TD
 Candidate[Candidate independent production artifact strategy] --> Future[Separately authorized scenario execution]
 Future --> Evidence{Mandatory evidence complete and passing}
 Evidence -->|yes| Review[PASS subject to owner decision]
 Evidence -->|partial or failed| Open[Keep gate open and compare alternatives]
 Candidate -. current .-> Pending[NOT EXECUTED]
```

### POC-01 — Initial Core administration load.

- **Objective:** Initial Core administration load.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Open authenticated administration from a fresh tab.
- **Expected result:** Core shell and authorized landing page load.
- **Negative or failure interpretation:** Initial bootstrap or session contract unavailable. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Document request and shell mount evidence.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-02 — Core internal navigation without full document reload.

- **Objective:** Core internal navigation without full document reload.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Navigate between two Core pages using internal links.
- **Expected result:** One initial document then Inertia visits.
- **Negative or failure interpretation:** SPA navigation regresses to reload. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Network request types and document event log.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-03 — Persistent layout preservation.

- **Objective:** Persistent layout preservation.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Set shell navigation state then visit another Core page.
- **Expected result:** Same shell identity and state persist.
- **Negative or failure interpretation:** Layout remount loses context. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Shell mount counter and navigation state.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-04 — Direct Core URL entry.

- **Objective:** Direct Core URL entry.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Enter an authorized Core URL in a fresh tab.
- **Expected result:** Server resolves correct route and authorized page.
- **Negative or failure interpretation:** Deep link depends on previous browser state. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Initial HTTP and resolved page identity.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-05 — Browser back and forward.

- **Objective:** Browser back and forward.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Visit two pages then use Back and Forward.
- **Expected result:** Canonical URLs and expected page state recover.
- **Negative or failure interpretation:** History and routing disagree. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** History event and URL timeline.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-06 — Manual refresh of an eligible page.

- **Objective:** Manual refresh of an eligible page.
- **Preconditions:** Separate execution authorization; current authenticated Core baseline.
- **Environment:** E1 production-like Apache/PHP, supported browser, compiled Core, navigation and document instrumentation.
- **Fixture:** Core and authenticated operator with two eligible routes.
- **Procedure:** Refresh an eligible page.
- **Expected result:** Fresh authorized render of same canonical page.
- **Negative or failure interpretation:** Refresh cannot restore eligible state. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Document/status and page descriptor.
- **Related requirements and decisions:** FR-SPA-001–006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-07 — Install a compatible independently compiled synthetic plugin.

- **Objective:** Install a compatible independently compiled synthetic plugin.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Apply trusted synthetic A compiled separately after Core deployment.
- **Expected result:** A is eligible with approved static entry and no Core rebuild.
- **Negative or failure interpretation:** Independent deployment seam unavailable. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Package and registry evidence.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-08 — Confirm Core build artifacts remain unchanged.

- **Objective:** Confirm Core build artifacts remain unchanged.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Compare Core artifact inventory before and after A installation.
- **Expected result:** Paths and SHA-256 hashes match exactly.
- **Negative or failure interpretation:** Installation changes Core build. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Signed-off before/after file and hash lists.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-09 — Resolve the new plugin page dynamically.

- **Objective:** Resolve the new plugin page dynamically.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Open A route after eligible registration.
- **Expected result:** Stable authorized A descriptor resolves to declared module.
- **Negative or failure interpretation:** Candidate cannot find correct page. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Server route descriptor and asset waterfall.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-10 — Navigate between Core and plugin pages.

- **Objective:** Navigate between Core and plugin pages.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Navigate Core to A and back.
- **Expected result:** Persist shell and use Inertia visits.
- **Negative or failure interpretation:** Plugin requires full reload. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Navigation network and mount events.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-11 — Direct entry to an eligible plugin page.

- **Objective:** Direct entry to an eligible plugin page.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Enter A deep link in clean authorized browser.
- **Expected result:** Direct entry loads correct eligible page.
- **Negative or failure interpretation:** Resolver depends on prior module state. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Document status and module identity.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-12 — Install a second independently compiled synthetic plugin.

- **Objective:** Install a second independently compiled synthetic plugin.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Compile and install synthetic B separately while A remains present.
- **Expected result:** B registers without conflicts or Core rebuild.
- **Negative or failure interpretation:** Independent package coexistence fails. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** B build hash and registry evidence.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-13 — Navigate between independently distributed plugin pages.

- **Objective:** Navigate between independently distributed plugin pages.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Navigate A to B and back.
- **Expected result:** Both retain ordinary SPA shell and correct owner page.
- **Negative or failure interpretation:** Cross-plugin navigation breaks. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Inertia, browser history and page namespace log.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-14 — Confirm stable owner-qualified page identities.

- **Objective:** Confirm stable owner-qualified page identities.
- **Preconditions:** Separate execution authorization; unchanged baseline Core inventory and approved publisher build inputs.
- **Environment:** E2 E1 plus independent publisher build and verified artifact/revision evidence.
- **Fixture:** synthetic independently built A and B with stable owner-qualified pages.
- **Procedure:** Compare A/B page descriptors including repeated local page names.
- **Expected result:** Owner-qualified identities are unique and resolve correctly.
- **Negative or failure interpretation:** Collision redirects or loads wrong owner. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Registry key inventory and resolution results.
- **Related requirements and decisions:** FR-PLUGIN-011, FR-SPA-006; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-15 — Verify compatible shared Vue runtime usage.

- **Objective:** Verify compatible shared Vue runtime usage.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Inspect Core plus A and B runtime identities.
- **Expected result:** One compatible shared Vue runtime as intended.
- **Negative or failure interpretation:** Runtime sharing mechanism cannot be demonstrated. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Build dependency and runtime context evidence.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-16 — Detect duplicate Vue runtime instances.

- **Objective:** Detect duplicate Vue runtime instances.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Run an isolated duplicate Vue candidate against shared component/context probe.
- **Expected result:** Probe detects or rejects duplicate runtime.
- **Negative or failure interpretation:** Visual output hides runtime duplication. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Negative control and instance identity logs.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-17 — Verify shared component rendering.

- **Objective:** Verify shared component rendering.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Render a shared table or status element in A.
- **Expected result:** Shared component works under same shell and API.
- **Negative or failure interpretation:** Cross-build component integration fails. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Rendered state and dependency evidence.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-18 — Verify shared application context and reactivity.

- **Objective:** Verify shared application context and reactivity.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Mutate authorized local shared reactive context through plugin UI.
- **Expected result:** Core and plugin react consistently.
- **Negative or failure interpretation:** Broken injection or reactivity. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Context identity and state change evidence.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-19 — Verify shared notification or navigation services.

- **Objective:** Verify shared notification or navigation services.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Emit allowed shared notification or invoke host navigation.
- **Expected result:** Core service handles eligible intent in same shell.
- **Negative or failure interpretation:** Plugin bypasses or duplicates host service. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Event and resulting shell state.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-20 — Verify Bootstrap styling consistency.

- **Objective:** Verify Bootstrap styling consistency.
- **Preconditions:** Separate execution authorization; A and B independently built and eligible.
- **Environment:** E3 E2 plus runtime module and Vue context instrumentation.
- **Fixture:** Core, A and B with shared components/context and duplicate-runtime negative control.
- **Procedure:** Compare Core and plugin controls across themes and widths.
- **Expected result:** Bootstrap token and focus behavior are consistent.
- **Negative or failure interpretation:** Duplicate or overriding CSS causes divergence. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Computed styles and screenshots.
- **Related requirements and decisions:** FR-SPA-003, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-21 — Update one plugin independently.

- **Objective:** Update one plugin independently.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Apply trusted version A2 with independently built assets.
- **Expected result:** A updates through coherent generation and B unaffected.
- **Negative or failure interpretation:** Updates require Core rebuild or unsafe partial publish. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Approve plan, generation and artifact logs.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-22 — Confirm Core build artifact hashes remain unchanged.

- **Objective:** Confirm Core build artifact hashes remain unchanged.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Compare Core hashes before and after A2.
- **Expected result:** Exact Core artifact identity preserved.
- **Negative or failure interpretation:** Update rewrites Core artifacts. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Hash inventory with command and timestamp.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-23 — Confirm the second plugin remains operational.

- **Objective:** Confirm the second plugin remains operational.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Open B after A2.
- **Expected result:** B remains eligible and renders safely.
- **Negative or failure interpretation:** A2 breaks unrelated plugin isolation. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** B route status and asset integrity.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-24 — Handle old browser tabs after plugin update.

- **Objective:** Handle old browser tabs after plugin update.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Leave old A page open, then publish A2 and navigate or submit a stale action.
- **Expected result:** Safe generation refresh or denial without unsafe replay.
- **Negative or failure interpretation:** Stale tab reuses obsolete authority. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Old/new generation and request outcomes.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-25 — Handle stale asset metadata.

- **Objective:** Handle stale asset metadata.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Feed eligible resolver stale descriptor metadata in isolated fixture.
- **Expected result:** Mismatch detected and safe current read or fallback.
- **Negative or failure interpretation:** Mixed revision dispatch. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Metadata trace and diagnostics.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-26 — Handle missing dynamic chunks.

- **Objective:** Handle missing dynamic chunks.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Remove one declared synthetic chunk in isolated publication fixture then visit route.
- **Expected result:** Bounded recovery or Core fallback.
- **Negative or failure interpretation:** Crash, loop or arbitrary alternate asset accepted. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Network errors, console and fallback state.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-27 — Handle incompatible frontend contract versions.

- **Objective:** Handle incompatible frontend contract versions.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Publish incompatible declared frontend range in isolated fixture.
- **Expected result:** Candidate is unavailable and explanation safe.
- **Negative or failure interpretation:** Incompatible module executes. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Compatibility decision and request trace.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-28 — Handle interrupted asset publication.

- **Objective:** Handle interrupted asset publication.
- **Preconditions:** Separate execution authorization; recorded baseline generation and approved recovery.
- **Environment:** E4 E2 plus A1/A2/B and controlled stale or failed publication fixture.
- **Fixture:** A1/A2, unrelated B and instrumented affected generation.
- **Procedure:** Interrupt publication before full A2 artifact set is ready.
- **Expected result:** Old coherent generation or Core unavailable fallback survives.
- **Negative or failure interpretation:** Partial revision becomes eligible. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Checkpoint and registry generation record.
- **Related requirements and decisions:** FR-PLUGIN-006–007, FR-SPA-006; DEC-014.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-29 — Reject unauthorized direct plugin URL access.

- **Objective:** Reject unauthorized direct plugin URL access.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Request A direct URL using denied user.
- **Expected result:** Safe response without protected props.
- **Negative or failure interpretation:** No server denial or data leaks. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** HTTP status and redacted prop capture.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-30 — Reject a revoked action from a stale frontend page.

- **Objective:** Reject a revoked action from a stale frontend page.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Revoke grant while A page remains open and submit action.
- **Expected result:** Next decision denies and mutation is absent.
- **Negative or failure interpretation:** Stale authorization allows write. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Revocation commit and denied action/audit evidence.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-31 — Reject an unauthorized scope change.

- **Objective:** Reject an unauthorized scope change.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Submit unauthorized scope key through browser.
- **Expected result:** Server rejects scope and protected results.
- **Negative or failure interpretation:** Selector trusted as authorization. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Scope decision and filtered evidence.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-32 — Block ordinary licensed operations when a required license is missing.

- **Objective:** Block ordinary licensed operations when a required license is missing.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Use technically active A with missing required commercial license.
- **Expected result:** Ordinary route/action blocked.
- **Negative or failure interpretation:** Technical status bypasses required license. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Technical/commercial state and denial.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-33 — Block ordinary licensed operations after expiry.

- **Objective:** Block ordinary licensed operations after expiry.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Advance controlled test validity to expiry.
- **Expected result:** Ordinary A denied without uninstall or data deletion.
- **Negative or failure interpretation:** Expiry either grants access or removes data. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Validity inputs, attempt and data invariance.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-34 — Preserve authorized renewal or management presentation.

- **Objective:** Preserve authorized renewal or management presentation.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Use separately authorized Core renewal with expired A.
- **Expected result:** Management reachable but ordinary use still denied until effective valid.
- **Negative or failure interpretation:** Recovery blocked or grants ordinary access. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Authorization and UI status evidence.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-35 — Permit otherwise eligible unlicensed plugin operations.

- **Objective:** Permit otherwise eligible unlicensed plugin operations.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Use B with trusted licensing not required.
- **Expected result:** Eligible ordinary operation succeeds with no license.
- **Negative or failure interpretation:** Unlicensed product wrongly blocked. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Server eligibility dimensions and status.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-36 — Handle a required dependency becoming unavailable.

- **Objective:** Handle a required dependency becoming unavailable.
- **Preconditions:** Separate execution authorization; fixture policy state applied through owner controls.
- **Environment:** E5 E2 plus isolated users, scopes, controlled license status and current server policy.
- **Fixture:** eligible plus denied fixture accounts, scopes, A required/B optional licensing and dependency state.
- **Procedure:** Withdraw A required dependency with its page open.
- **Expected result:** A ordinary paths fail safely and unrelated Core works.
- **Negative or failure interpretation:** Missing dependency treated as unrestricted. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Registry reason and unrelated route results.
- **Related requirements and decisions:** FR-PERM-005, FR-LICENSE-002, FR-LICENSE-006, FR-PLUGIN-005; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-37 — Deactivate a plugin while its page is open.

- **Objective:** Deactivate a plugin while its page is open.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Deactivate A from authorized lifecycle while A tab open.
- **Expected result:** Open tab reaches safe fallback on next visit.
- **Negative or failure interpretation:** Stale page keeps business dispatch. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Revision and open-tab trace.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-38 — Withdraw affected navigation contributions.

- **Objective:** Withdraw affected navigation contributions.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Refresh navigation after A deactivation.
- **Expected result:** A menu entry is withdrawn.
- **Negative or failure interpretation:** Stale visible menu persists past reevaluation. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Menu projection snapshots.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-39 — Reject stale requests after deactivation.

- **Objective:** Reject stale requests after deactivation.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Submit stale A mutation after deactivation.
- **Expected result:** Authoritative rejection and no data change.
- **Negative or failure interpretation:** Stale route executes. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** HTTP and owner outcome evidence.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-40 — Uninstall a plugin with retained data.

- **Objective:** Uninstall a plugin with retained data.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Uninstall inactive A through retained workflow.
- **Expected result:** Data/history remains and route unavailable.
- **Negative or failure interpretation:** Destructive uninstall or eligible stale route. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Registry and retained-data evidence.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-41 — Confirm unrelated Core and plugin pages remain usable.

- **Objective:** Confirm unrelated Core and plugin pages remain usable.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Navigate Core/B after A removal.
- **Expected result:** Both stay independently usable.
- **Negative or failure interpretation:** Optional plugin removal affects unrelated pages. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Route and navigation logs.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-42 — Restore or reinstall a compatible verified version.

- **Objective:** Restore or reinstall a compatible verified version.
- **Preconditions:** Separate execution authorization; authorized operator and retained-data snapshot.
- **Environment:** E6 E2 plus authorized lifecycle, retained records and open tabs.
- **Fixture:** A and B with retained owner data and operator capability.
- **Procedure:** Reinstall compatible verified A artifact.
- **Expected result:** Reconcile retained history and require separate activation.
- **Negative or failure interpretation:** Unverified code or implicit activation. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Reinstall registry evidence and history check.
- **Related requirements and decisions:** FR-PLUGIN-008, FR-PLUGIN-013, FR-SPA-006; DEC-014, DEC-031.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-43 — Reject unregistered frontend page identifiers.

- **Objective:** Reject unregistered frontend page identifiers.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Request an undeclared synthetic page identity.
- **Expected result:** Refused without import or protected data.
- **Negative or failure interpretation:** Arbitrary page resolver fallback. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Resolver denial and network trace.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-44 — Reject unsafe asset references.

- **Objective:** Reject unsafe asset references.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Supply unsafe asset reference to validation fixture.
- **Expected result:** Reject before publication or import.
- **Negative or failure interpretation:** Untrusted path or origin accepted. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Validation evidence and network trace.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-45 — Evaluate production CSP compatibility.

- **Objective:** Evaluate production CSP compatibility.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Serve compatible candidate with restrictive production-like CSP.
- **Expected result:** Declared assets work and unauthorized script blocked.
- **Negative or failure interpretation:** Broad CSP relaxation required. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Headers, violation records and network trace.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-46 — Verify declared asset provenance and integrity.

- **Objective:** Verify declared asset provenance and integrity.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Alter a synthetic declared artifact relative to trusted inventory.
- **Expected result:** Integrity/provenance mismatch rejected.
- **Negative or failure interpretation:** Modified artifact reaches publication. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Expected/actual hash and denial.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-47 — Verify production build without a persistent Node.js server.

- **Objective:** Verify production build without a persistent Node.js server.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Serve compiled Core plus plugins with Apache/PHP and no persistent Node process.
- **Expected result:** Pages and assets work from approved static distribution.
- **Negative or failure interpretation:** Development server or persistent Node required. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Process/runtime inventory and request evidence.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-48 — Verify static asset serving with correct MIME types.

- **Objective:** Verify static asset serving with correct MIME types.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Fetch approved static JS/CSS and an invalid entry.
- **Expected result:** Correct MIME for static artifacts, invalid entry denied.
- **Negative or failure interpretation:** Wrong MIME or private route fallback serves bytes. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Response headers and status.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-49 — Verify case-sensitive asset path compatibility.

- **Objective:** Verify case-sensitive asset path compatibility.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Test case-distinct paths against case-sensitive production-like serving.
- **Expected result:** Only declared exact-cased references resolve.
- **Negative or failure interpretation:** Windows-only casing masks failure. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Build inventory and Linux HTTP traces.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-50 — Verify the production-like public/private asset boundary.

- **Objective:** Verify the production-like public/private asset boundary.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Request protected package and source targets through intended and alternate roots in approved production-like test.
- **Expected result:** All private material remains inaccessible.
- **Negative or failure interpretation:** Alternate URL exposes protected files. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Host/root configuration and redacted status for each path.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-51 — Verify safe Core fallback when plugin asset loading fails.

- **Objective:** Verify safe Core fallback when plugin asset loading fails.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Cause A asset failure and navigate Core/B.
- **Expected result:** Core fallback remains usable without failed A bundle.
- **Negative or failure interpretation:** Failure takes down shell or peer plugin. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Shell route and browser error evidence.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

### POC-52 — Verify recovery after a controlled asset generation mismatch.

- **Objective:** Verify recovery after a controlled asset generation mismatch.
- **Preconditions:** Separate execution authorization; approved isolated production-like environment and asset trust plan.
- **Environment:** E7 production-like case-sensitive Apache/PHP target and approved security/HTTP gate scope.
- **Fixture:** synthetic assets and protected non-secret files with negative path/origin/integrity controls.
- **Procedure:** Inject controlled metadata/assets generation mismatch then reconcile verified revision.
- **Expected result:** Safe unavailable state precedes authorized recovery and coherent rendering.
- **Negative or failure interpretation:** Automatic unsafe retries or mixed publication. Preserve failure evidence and keep the candidate unapproved.
- **Required evidence:** Before/after generation, recovery and route evidence.
- **Related requirements and decisions:** FR-SEC-001–004, FR-SPA-006, NFR-DEPLOY-001; DEC-014, DEC-030.
- **Execution stage/status:** Separately authorized DEC-014 evaluation; **NOT EXECUTED**.

## Development-server PoC results (not decision evidence)

This section records what the first slice (POC-01 to POC-14) showed on the local development server. It is not the DEC-014 decision evidence. Section D-23 and the status line above still apply: the gate remains open and **no scenario is PASS** under this specification, because the required production-like Apache/PHP environment, separate execution authorization, and CSP, security and deployment evidence were not used.

**Environment (dev only):** `php artisan serve` on 127.0.0.1:8000, PHP 8.4.27, MariaDB 10.11, Chrome with the Claude in Chrome extension, Vue 3.5.47, Inertia 3.11, Vite 8. Synthetic plugins A and B were built independently under `poc/frontend-plugin-a|b` and installed through `poc/tools/install-synthetic.php`. Evidence files: `poc/evidence/core-inventory-*.txt`.

**Status legend:** *Dev pass* = observed on the dev server; *Partial* = a required part is missing; *Open* = not run.

| Scenario | Status | What was observed | What is missing |
|---|---|---|---|
| POC-01 Initial Core load | Partial | Authenticated Core loads with shell and sidebar. | Console error check on a fresh load; the console tool only records messages after it starts. |
| POC-02 Core navigation without reload | Dev pass | Plugins page, plugin page and Core pages change through Inertia links; a `window` marker survives each visit. | Production-like run. |
| POC-03 Persistent layout | Dev pass | The sidebar DOM node is the same before and after visits (Plugins → plugin page → Plugins). | Production-like run. |
| POC-04 Direct Core URL | Dev pass | `/admin/settings` loads directly; title and fields render. | Production-like run. |
| POC-05 Back and forward | Dev pass | History back and forward restore the correct page, and the marker survives. | Production-like run. |
| POC-06 Refresh | Dev pass | Fresh load of `/admin/plugin-pages/poc-synthetic-a/page-a` renders the page. | Production-like run. |
| POC-07 Install compatible plugin | Partial | Installed with the install script. | Installed through the upload UI; the browser file tool only accepts user-shared files. |
| POC-08 Core build unchanged | Dev pass | Four `public/build` files have identical SHA-256 hashes before and after an uninstall, reinstall and activation of plugin B (`poc/evidence/core-inventory-cycle-b-*.txt`). | Plugin artifact hashes not recorded; production build not checked. |
| POC-09 Dynamic page resolution | Dev pass | Each page resolves from the declared frontend asset, served from `/plugin-assets/<key>/<version>/<name>.js`. | Production-like run. |
| POC-10 Core ↔ plugin navigation | Dev pass | Core → plugin → Core through Inertia links; no reload. | Production-like run. |
| POC-11 Direct plugin entry | Dev pass | Direct load of pages for A and B. | Production-like run. |
| POC-12 Second plugin | Dev pass | A and B are installed and render in the same session. | Overlapping names not tested. |
| POC-13 Plugin ↔ plugin navigation | Dev pass | A → Core Plugins page → B through Inertia links, no reload. | Direct link between plugin pages not used. |
| POC-14 Owner-qualified identity | Partial | Cross-key requests return 404 (`page-b` under A's key, `page-a` under B's key, and A's asset at a wrong version). `data-plugin-page` carries the owner key. | Two plugins with the same page name were not installed, so a true collision check was not run. |

**Not run:** POC-15 to POC-52, including the shared Vue runtime and duplicate-runtime checks (POC-15 to POC-19), update and stale-cache cases (POC-21 to POC-28), security and license cases (POC-29 to POC-35), lifecycle cases (POC-36 to POC-42) and production serving and CSP cases (POC-43 to POC-52).

**Note on the shared Vue runtime:** Plugin pages use `/plugin-runtime/vue.js`, a shim over `window.PsdRuntime`. This is the mechanism used in the dev slice. It has not been checked for duplicate instances (POC-16).

Related: [architecture alternatives](DYNAMIC_PLUGIN_FRONTEND_ARCHITECTURE.md), [security](FRONTEND_SECURITY_ARCHITECTURE.md), [deployment](FRONTEND_DEVELOPMENT_AND_DEPLOYMENT.md).
