# PL-D01 Scope Proposal: specify manifest and plugin extension contracts

Status: ACCEPTED BY OWNER (2026-12-15). Previously approved on the same date. Approved with: owner version policy "Semantic versioning + compatibility range"; first step PC-01 and the manifest. Working draft: docs/architecture/plugins/PLUGIN_MANIFEST_AND_CONTRACT_SPEC.md (deliverable 1 manifest; PC-01 in detail; PC-02 to PC-28 as a working draft under deliverable 2, pending independent review and owner acceptance; STD-PLG trace mapping under deliverable 3 done in the draft section 6 (Source B governs, owner decision 2026-12-15)). This approval does not change any code, migration, schema, plugin, configuration or database, and does not accept PL-D01 itself; the owner accepted PL-D01 on 2026-12-15 in the owner's words, recorded in DEC-064.

Written for: the project owner, to approve, change or reject this scope before PL-D01 work starts. Independent review will use a read-only AI reviewer agent, per the owner's standing preference.

## 1. Task identity and current position

- Task: PL-D01, "Specify manifest and plugin extension contracts" (docs/roadmap/TASK_REGISTER.md, PL-D01 section).
- Classification: Design; Phase F plugin and extension infrastructure; extension contracts.
- Hard dependencies: SEC-01 (ACCEPTED WITH CONDITIONS, 2026-12-15) and DES-01 (ACCEPTED WITH CONDITIONS, 2026-12-15). Both accepted, so the hard dependency is satisfied.
- Review finding: F-05 (docs/KNOWN_ISSUES.md, SPA validation): "F-05 requires detailed implementation contracts."
- Decisions: DEC-005. Standards: STD-QA-001, STD-TST-001, STD-DOC-001, STD-DOC-002, STD-DOC-003, STD-PLG-002.
- Current state of the sources: PC-01 to PC-28 in docs/architecture/plugins/PLUGIN_EXTENSION_CONTRACTS.md are all "Proposed". Manifest structure is described in docs/architecture/plugins/PLUGIN_STRUCTURE_AND_MANIFEST.md.

## 2. Scope (what this task specifies)

1. Manifest schema and version: refine the manifest structure, required and optional fields, the version field semantics, and validation rules, starting from PLUGIN_STRUCTURE_AND_MANIFEST.md.
2. Ownership of each PC-01 to PC-28 contract: confirm which component owns each contract and which lifecycle stage it applies to.
3. For each PC contract: the error model, idempotency rule, transaction boundary, compatibility rule, and the test that proves it. This is the detailed contract the review finding F-05 asks for.
4. Traceability: each PC contract is linked to its FR-PLUGIN, STD-PLG, and threat or gate references, with no link left unresolved.

## 3. Exclusions

- No executable contract or mechanism approval. The roadmap does not approve dynamic loading or any mechanism (DEC-014 stays open; POC-RUN, POC-DEC and SPA-EXT stay blocked).
- No plugin code, plugin migration, registry table, or lifecycle implementation (PL-01 to PL-06 stay out).
- No change to protected security documents, and no change to the accepted DES-01 schema record.
- No acceptance of PL-01 or of any plugin table.
- No acceptance by the assistant. Acceptance is recorded only from the owner's words.

## 4. Proposed deliverables

1. A manifest and version specification document in docs/architecture/plugins/ or docs/roadmap/, with an explicit status for each field.
2. A detailed contract specification for PC-01 to PC-28: owner, lifecycle stage, error model, idempotency, transaction boundary, compatibility, and test reference. A PC with no applicable rule is marked "not applicable" with a reason.
3. A traceability table from each PC to FR-PLUGIN and STD-PLG references.
4. A review package listing evidence, open decisions, and what is not verified.

## 5. Acceptance criteria (proposed)

1. Every PC-01 to PC-28 has a stated owner, error model, idempotency rule, transaction boundary, compatibility rule, and validation or test reference. No row is left blank.
2. Version behaviour is stated for every contract that depends on a manifest or package version.
3. Identities are preserved: no PC number, FR, or STD identifier is renamed or dropped.
4. No contract approves an executable mechanism.
5. An independent read-only review (AI reviewer agent) records a verdict. Owner accepts the record explicitly. Until then PL-D01 stays BLOCKED in the register.

## 6. Verification plan

- Documentation checks: every PC row has all required fields; every link resolves to an existing file or section; identifier counts are checked (PC-01 to PC-28 = 28 rows).
- Cross-check against the existing STD-PLG and FR-PLUGIN references, with the command and result recorded.
- Independent read-only review by an AI reviewer agent.
- No runtime test is expected, because no code changes.

## 7. Open questions for the owner

1. MVP scope: which PC contracts are needed for the first plugin release (PL-01 to PL-03), and which can wait? Recommendation: specify all 28 now but mark later-phase contracts as "later" rather than leaving them out.
   Owner answer (chat, 2026-12-15): specify all 28 now; later-phase contracts are marked 'later' in the draft section 7. First release: PC-01, PC-03, PC-04.
2. Manifest version policy: semantic versioning, or a plugin-specific compatibility range? The sources do not yet decide this.
   Owner answer (recorded in the status line, 2026-12-15): Semantic versioning + compatibility range.
3. Reviewer: AI reviewer agent (standing preference). Confirm.

## 8. Recommended first step after approval

Start with PC-01 (package validation) and the manifest schema. PC-01 has the most dependent contracts: PC-02, PC-03, PC-04 and PC-05 all rely on the manifest and version rules.

Note (owner decision, 2026-12-15): PC-02 and PC-05 are kept as Later in the draft. Although they depend on the manifest rules, they are specified now and released later (PL-06 and PL-04).
