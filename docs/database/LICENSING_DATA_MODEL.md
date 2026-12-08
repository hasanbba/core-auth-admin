# Commercial Licensing Data Model

**Approved:** One effective commercial license per plugin within one installation, multiple historical licenses. No branch-level license cardinality or stacking. Ordinary plugin eligibility, permission, dependency, and applicability checks remain separate.

| Alternative | Single effective integrity and concurrency | Time, recovery and portability |
|---|---|---|
| A. History with plugin-row current reference | One pointer, with ownership checks and plugin-row locking | Simple query, but license writes contend with registry lifecycle and couple product to optional commercial state. Scheduling still needs controlled transition. |
| B. History with dedicated selection relationship | One selection row per plugin, with composite ownership FK and serialized replacement | Recommended. Keeps registry independent, separates selection from validity and restores history and selection together. Conventional uniqueness works on MariaDB/MySQL subject to verification. |
| C. Temporal history and controlled effective query | Requires serialized prevention or precedence of overlapping candidates | Flexible schedules and historical reads, but more complex queries and restore reconciliation. Static time-dependent uniqueness cannot guarantee effective validity. |

## Proposed relationship and lifecycle

Use license_selections keyed by plugin ID. The composite plugin/activation reference proves the selected activation belongs to that plugin. An activation similarly refers to its own plugin's license record. Several historical or scheduled candidates may coexist. A scheduled activation does not override a current selection before its start or approved replacement transition. At read time a selected item confers commercial access only if trust, product applicability, required binding, active interval and required definitions validate. Treat an expired selected item as expired. Required missing, unavailable, invalid or unverifiable conditions fail safely. A plugin without trusted commercial applicability needs no selection row.

Serialize replacement and renewal on a durable plugin row before accessing the selection row, including when no selection exists. Recheck current revision and applicability, verify immutable terms, record activation and evidence, then atomically replace the pointer. Duplicate submissions may record attempts but cannot change validity or restart the purchased duration without an approved transition. Backup and restore should move records, verification, history, usage and selections together and trigger verification before use.

## Time and trust

Keep authenticated terms and protected artifact reference separate from mutable verification outcomes and selection. Distinguish issuance and application deadline from actual application, inclusive effective start, exclusive expiry, and renewal. Scheduled and activation-relative starts are allowed directions. NULL end is reserved for an explicitly approved unlimited policy, not an automatic default. Do not assume the system clock, backup restoration, or offline replay enforcement is trustworthy. Pending mechanisms must deny when required validation cannot be made.

Issuer stays outside client persistence. Conceptual issuer information includes license identity, product, authority, approved terms, binding evidence, key reference and issuance history. Client persistence includes verified product and terms, artifact references, outcomes, applicable activation, typed values and audit. Preserve history on expiry and renewal. Client stores no private signing material. Asymmetric signatures remain proposed, and no remote licensing server is compulsory.

Registry definitions use stable owner-qualified identifiers and versions. Omitted optional restrictions add no gate. Additional plugin lists distinguish disabled from enabled-empty. Usage is checked under lock alongside commercial validity, owning operation and resource scope. Branch-local capacity remains a separate invariant. Unavailable required definitions are never treated as unrestricted.

