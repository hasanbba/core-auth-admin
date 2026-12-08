# Open Database Design Decisions and Readiness

PSD-004-R2 is accepted. The owner settled one effective commercial license per plugin per installation with multiple history records. The dedicated selection relationship is proposed pending design review. Asymmetric signatures remain proposed. The [project decision register](../DECISION_REGISTER.md) is authoritative for approvals.

| Topic | Pending choice and affected design | Earliest resolution |
|---|---|---|
| Identity and account security | Exact Unicode, canonicalization, length, case and whitespace validation, collation, identifier release, account recovery and session invalidation. Claims depend on deterministic canonical bytes. | Before identity migration and security implementation; OD-003, OD-009, OD-028 |
| Protected access | Exact capability catalog, recovery authority, in-flight actions and cache revision strategy. Guard and source-of-truth rules are proposed. | PSD-008 or earlier privileged implementation; OD-001, OD-002, OD-006 |
| Registry and namespaces | Owner naming derivation, dependencies, discovery cache, package trust, migration format and recovery. | PSD-006; OD-018, OD-020, OD-031 |
| Licensing trust and provision | Issuer topology, delivery and offline mode, algorithm, trust keys, serialization, rotation, revocation, binding, transfer, staging, replay, redemption and clock trust. Affects evidence and verifier fields. | PSD-006 for extension boundaries, dedicated licensing design for exact mechanisms; OD-017, OD-021, OD-022, OD-029 |
| Licensing operations | Renewal precedence, grace, scheduling and historical/export recovery access, downgrade and quota periods. Stacking remains a future product decision. | Before enabling applicable operations; OD-029, OD-030 |
| Branch and scopes | Supported depth values, code format/reuse workflow, status details and resolver lifecycle. Adjacency is the approved initial direction. | PSD-006 contracts and reference plugin implementation; OD-012–016 |
| Audit and privacy | Retention schedules, anonymization, purge evidence, additional tamper evidence and legal holds. | Before operational release; OD-009, OD-010, OD-019 |
| Framework and host | Laravel package and drivers, storage privileges, SQL modes, hosting limits, supported MySQL versions, workload evidence and backup objectives. | Before physical selection/deployment; OD-008, OD-024–026 |
| Optional core release | Locales, accessibility, public themes, exact business workflows and commercialization. | Respective scope and owner review; OD-011, OD-021, OD-023, OD-027 |

## Readiness

| Task | Status | Condition |
|---|---|---|
| PSD-006 Plugin Architecture | READY WITH CONDITIONS | Review PSD-005 boundaries and explicitly authorize PSD-006. Establish registry, dependency, scope provider, migration, trust, recovery and entitlement contracts. Exact physical choices can remain proposed. |
| PSD-007 SPA Architecture | BLOCKED | Await plugin frontend contracts and preserve DEC-014 before dynamic frontend commitment. |
| PSD-008 Coding and Security Standards | READY WITH CONDITIONS | Separate authorization and scope for identity, protected authorization, privacy and secure operations. |
| PSD-009 Master Development Roadmap | BLOCKED | Resolve downstream sequencing, licensing distribution, hosting, workload and recovery inputs first. |

## Requirements change control

No new requirement IDs are needed. Consider clarifying renewal precedence and in-flight revocation policy only after owner review. The selection relationship does not settle either issue.

