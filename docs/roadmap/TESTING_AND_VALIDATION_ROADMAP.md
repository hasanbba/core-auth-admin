# Testing and Validation Roadmap

Map every existing DBV, PV, SPA-V and POC identity. Runtime cases remain unexecuted. Use separately authorized isolated targets and approved fixtures. Future executions must specify case ID, requirement, policy/build, environment and exact target, precondition, steps, specific positive/negative expected state, evidence, authority, and recovery criterion. Preserve historical PV nature as a planning inventory until PLAN-PV resolves F-03. SPA-F04 requires precise negative evidence before future execution.

Unit and contract coverage precedes owner integration. Migrations and concurrency use isolated DB connections. Authorization tests direct and stale requests, queued work and unfamiliar scope; frontend tests normal navigation, compatibility, missing generations and safe fallback; lifecycle tests withdrawal and failed recovery. For races, use two independent sessions, compare committed state and audit, and never infer success from an HTTP status alone. Regress Core without business plugins and unrelated owner data after changes. Verify actual hosting, private HTTP exposure and recovery in separately authorized production-like fixtures. Regression failure holds affected release.

## Existing evidence inventory

| Existing ID | Scenario | Evidence task | Preparation obligation | Status |
|---|---|---|---|---|
| DBV-01 | Isolation | PSD-012 | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-02 | Identity collision | V-CORE | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-03 | Account lifecycle | V-CORE | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-04 | Scoped authorization | V-CORE | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-05 | Scope unavailability | V-CORE | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-06 | Administrative continuity | V-CORE | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-07 | Plugin registry | V-PLUGIN | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-08 | Migration failure | V-PLUGIN | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-09 | License ownership | V-LIC | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-10 | Concurrent renewal | V-LIC | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-11 | Scheduled and expired state | V-LIC | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-12 | Restore and replay | V-LIC | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-13 | Quota and enabled-empty | V-LIC | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-14 | Hierarchy | V-BR | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-15 | Membership and primary | V-BR | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-16 | Branch codes | V-BR | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-17 | Lifecycle retention | V-PLUGIN | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-18 | CRUD and settings | V-CRUD | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-19 | Audit privacy | SEC-REL | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-20 | Engine compatibility | HOST-01 | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-21 | Workload and query plans | SEC-REL | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| DBV-22 | Hosting and recovery | HOST-01 | Verify exact app/test target and durable state; use two connections for relevant races | NOT EXECUTED |
| PV-01 | Package staging | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-02 | Publisher trust | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-03 | Registry discovery | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-04 | Registry reconciliation | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-05 | Dependency graph | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-06 | Bootstrap and autoload | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-07 | Installation and preview | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-08 | Activation and withdrawal | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-09 | Concurrent transitions | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-10 | Verified update and recovery | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-11 | Uninstall and reinstall | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-12 | Purge | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-13 | Route and authorization | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-14 | Scope availability | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-15 | UI and CRUD | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-16 | Hooks and services | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-17 | Events and jobs | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-18 | License application | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-19 | Expiry and renewal | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-20 | Entitlements | V-LIC | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-21 | Frontend PoC | POC-RUN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-22 | cPanel and exposure | HOST-01 | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-23 | Backup and restore | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| PV-24 | Operational load | V-PLUGIN | PLAN-PV adds specific prerequisites, negatives and evidence; keep original coverage | NOT EXECUTED |
| SPA-V01 | Persistent layout | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V02 | Normal SPA navigation | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V03 | Direct URLs | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V04 | Browser history | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V05 | Authentication expiry | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V06 | CSRF failure | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V07 | Authorization denial | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V08 | Permission revocation | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V09 | Assignment-bound scope enforcement | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V10 | Optional scope provider absence | V-CORE | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V11 | Core without business plugins | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V12 | Dynamic menu discovery | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V13 | Dynamic page registration | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V14 | Plugin dependency failure | V-PLUGIN | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V15 | Plugin deactivation | V-PLUGIN | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V16 | Plugin update | V-PLUGIN | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V17 | Plugin uninstall | V-PLUGIN | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V18 | Commercial license missing | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V19 | Commercial license expiry | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V20 | Authorized renewal | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V21 | Unlicensed plugin | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V22 | Optional entitlement restrictions | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V23 | Enabled-empty restriction behaviour | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V24 | Missing required entitlement definition | V-LIC | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V25 | Generic CRUD list | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V26 | Create | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V27 | View | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V28 | Edit | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V29 | Delete confirmation | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V30 | Bulk operations | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V31 | Server validation | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V32 | Duplicate submission | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V33 | Concurrent record modification | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V34 | Search | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V35 | Filter | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V36 | Sort | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V37 | Pagination | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V38 | File upload | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V39 | Authorized download | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V40 | Empty state | V-CRUD | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V41 | Network failure | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V42 | Missing assets | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V43 | Stale asset generation | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V44 | Incompatible plugin frontend | SPA-EXT | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V45 | Responsive navigation | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V46 | Keyboard navigation | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V47 | Accessible dialogs | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V48 | Localization fallback | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V49 | UTC and local time presentation | UI-02 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V50 | XSS-related presentation controls | SEC-REL | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V51 | Unsafe URL handling | SEC-REL | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V52 | Sensitive state exposure | SEC-REL | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V53 | CSP compatibility | SEC-REL | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V54 | Production asset serving | HOST-01 | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| SPA-V55 | Safe recovery | SEC-REL | Refine case-specific negative expectations in exact future prompt; no historical execution credit | NOT EXECUTED |
| POC-01 | Initial Core administration load. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-02 | Core internal navigation without full document reload. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-03 | Persistent layout preservation. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-04 | Direct Core URL entry. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-05 | Browser back and forward. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-06 | Manual refresh of an eligible page. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-07 | Install a compatible independently compiled synthetic plugin. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-08 | Confirm Core build artifacts remain unchanged. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-09 | Resolve the new plugin page dynamically. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-10 | Navigate between Core and plugin pages. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-11 | Direct entry to an eligible plugin page. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-12 | Install a second independently compiled synthetic plugin. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-13 | Navigate between independently distributed plugin pages. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-14 | Confirm stable owner-qualified page identities. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-15 | Verify compatible shared Vue runtime usage. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-16 | Detect duplicate Vue runtime instances. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-17 | Verify shared component rendering. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-18 | Verify shared application context and reactivity. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-19 | Verify shared notification or navigation services. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-20 | Verify Bootstrap styling consistency. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-21 | Update one plugin independently. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-22 | Confirm Core build artifact hashes remain unchanged. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-23 | Confirm the second plugin remains operational. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-24 | Handle old browser tabs after plugin update. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-25 | Handle stale asset metadata. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-26 | Handle missing dynamic chunks. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-27 | Handle incompatible frontend contract versions. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-28 | Handle interrupted asset publication. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-29 | Reject unauthorized direct plugin URL access. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-30 | Reject a revoked action from a stale frontend page. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-31 | Reject an unauthorized scope change. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-32 | Block ordinary licensed operations when a required license is missing. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-33 | Block ordinary licensed operations after expiry. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-34 | Preserve authorized renewal or management presentation. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-35 | Permit otherwise eligible unlicensed plugin operations. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-36 | Handle a required dependency becoming unavailable. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-37 | Deactivate a plugin while its page is open. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-38 | Withdraw affected navigation contributions. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-39 | Reject stale requests after deactivation. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-40 | Uninstall a plugin with retained data. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-41 | Confirm unrelated Core and plugin pages remain usable. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-42 | Restore or reinstall a compatible verified version. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-43 | Reject unregistered frontend page identifiers. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-44 | Reject unsafe asset references. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-45 | Evaluate production CSP compatibility. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-46 | Verify declared asset provenance and integrity. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-47 | Verify production build without a persistent Node.js server. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-48 | Verify static asset serving with correct MIME types. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-49 | Verify case-sensitive asset path compatibility. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-50 | Verify the production-like public/private asset boundary. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-51 | Verify safe Core fallback when plugin asset loading fails. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |
| POC-52 | Verify recovery after a controlled asset generation mismatch. | POC-RUN | POC-PREP fixes environment, fixtures, evidence and expected negative behavior; POC-DEC reviews outcome | NOT EXECUTED |

Source inventories: [database](../database/DATABASE_VALIDATION_PLAN.md), [plugin](../architecture/plugins/PLUGIN_VALIDATION_AND_OPEN_DECISIONS.md), [SPA](../architecture/spa/SPA_VALIDATION_AND_OPEN_DECISIONS.md), [PoC](../architecture/spa/DYNAMIC_FRONTEND_POC_SPECIFICATION.md). POC-01–52 remain unexecuted; POC-DEC is independent review, not a test run.

### D-02 — Phase dependencies

```mermaid
flowchart LR
 PRE_03[PRE-03] --> PSD_010[PSD-010]
 PSD_012[PSD-012] --> DES_01[DES-01]
 V_CORE[V-CORE] --> PL_01[PL-01]
 V_CRUD[V-CRUD] --> BR_01[BR-01]
 REL_01[REL-01] --> PUB_D[PUB-D]
```
