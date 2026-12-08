# Future Database Validation Plan

All cases are proposed; none executed in PSD-005. Before future execution record engine/version, exact approved isolated target and account, expected initial state, representative fixtures, and evidence capture. Use two independent connections for concurrency and capture the committed state, rejection, rollback and audit evidence. Verify teardown only within approved test scope. No real credentials or commercial license artifacts in fixtures or results.

| Test | Scenario | Expected acceptance |
|---|---|---|
| DBV-01 | Isolation | Mismatched target and production-like name are rejected before any destructive test. Client A cannot read or mutate client B. |
| DBV-02 | Identity collision | Concurrent same canonical identifier, case variants, and invalid @ usernames enforce the approved namespace. Released history stays queryable. |
| DBV-03 | Account lifecycle | Deactivation reserves both identifiers and prevents access. Authorized release is isolated from deletion. |
| DBV-04 | Scoped authorization | Two unrelated assignments cannot combine scope and permission. Disable and revoke on one connection, then verify every surface on a fresh decision. |
| DBV-05 | Scope unavailability | Unavailable required resolver denies and retains history. Re-enable only after revalidation. |
| DBV-06 | Administrative continuity | Concurrent removals or status changes cannot remove the last effective administrator. Audit rejected and successful actions. |
| DBV-07 | Plugin registry | New compatible plugin appears dynamically. Missing required dependency fails safely and an optional omission remains explicit. |
| DBV-08 | Migration failure | Preserve attempt evidence and disable affected capability after a partial failure. Reinstall validates retained data and migration history. |
| DBV-09 | License ownership | Reject foreign-plugin activation FK, wrong scope, expired, invalid and missing required licenses. Unlicensed plugin continues normal authorization. |
| DBV-10 | Concurrent renewal | Two competing replacement operations yield one selected activation and recoverable history. |
| DBV-11 | Scheduled and expired state | Future selection cannot confer early access. Expired selected record cannot confer current eligibility. |
| DBV-12 | Restore and replay | Verify restore reconciles selection, history and payment-independent usability, with permitted recovery and no validity reset. Exercise duplicate application. |
| DBV-13 | Quota and enabled-empty | Confirm disabled vs enabled-empty, invalid definitions, concurrent limit enforcement, rollback and idempotent usage events. |
| DBV-14 | Hierarchy | Reject self-parent, cycles and excessive depth, including concurrent moves and access impact checks. |
| DBV-15 | Membership and primary | Reject wrong-user primary and clear ineligible primary atomically; concurrent assignment and limit reductions obey active direct count. |
| DBV-16 | Branch codes | Test edit, reuse only after controlled release, concurrent duplicates and preserved historical references. |
| DBV-17 | Lifecycle retention | Expiry, disablement and ordinary uninstall retain data. Purge is blocked by holds or unauthorized dependent impact. |
| DBV-18 | CRUD and settings | Reject invalid definitions, prohibited settings changes, arbitrary executable metadata and out-of-scope writes. |
| DBV-19 | Audit privacy | Verify actors and outcomes survive allowed retention transitions and credentials, reusable artifacts and private storage are not disclosed. |
| DBV-20 | Engine compatibility | Test constraints, NULL uniqueness, JSON, collation, case, index support, migration and deadlock behavior on real MariaDB and every claimed MySQL target. |
| DBV-21 | Workload and query plans | Observe query plans and contention on representative datasets for lookup, audit, hierarchy, quota, and export. |
| DBV-22 | Hosting and recovery | Verify actual cPanel DB privileges, quotas, connection settings and restore capability. Verify consistent data/file restore using an authorized disposable environment. |

Preserve DEC-014 dynamic frontend PoC, repository HTTP exposure verification including alternate paths, actual cPanel compatibility, plugin update recovery and licensing verification before licensed distribution. Do not infer runtime compatibility from design validation.

