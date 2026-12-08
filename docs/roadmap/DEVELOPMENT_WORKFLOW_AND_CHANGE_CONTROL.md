# Future Development Workflow and Change Control

For each leaf: obtain explicit scope and target, inspect actual baseline and predecessor evidence, surface conflicts, record before-state, implement only approved changes, test positive and specific negative cases, review diff and evidence independently, update authorized docs, then request owner acceptance. Do not cross a failed gate or move to a future task automatically.

Use local sanitized workspace snapshot review with exact hashes and approved evidence. Optional private GitHub is not required. PSD-011 creates only authorized local Git. GH-01 through GH-06 separate creation, remote binding, local scanning, initial push, optional review integration and access/revocation review. Each external effect needs renewed exact-scope authorization, private visibility verification, approved account and least privilege. No private keys, client databases/data, sensitive backup or generated artifacts enter commits. External connector availability is unverified and local review remains available.

Change control: file a stable change record with source rationale, exact affected FR/DEC/STD/gates/tasks, security/data impact, compatibility, test and rollback changes. Owner authorizes any protected edits, decision or release scope change. Update requirement status only after actual evidence. Maintain authoritative mappings rather than duplicate canonical policies. Independent review compares expected scope, actual diff/archive hash and observed behavior. Record findings as fixed, pending or separately authorized; preserve history. Log debt with owner, prerequisite, failed criterion, impact, resolution task and review trigger; cannot waive a security gate by recording debt.

```mermaid
flowchart LR
 Proposal[Exact scope and accepted prerequisite evidence] --> Owner{Owner authorizes}
 Owner -->|yes| Execution[Run specified future task only]
 Owner -->|no| Hold[Remain blocked]
 Execution --> Review[Independent evidence then owner acceptance]
```

This is D-21 owner authorization, not an executable task chain.

```mermaid
flowchart LR
 Change[Record proposed change] --> Impact[Identify requirements gates risks and rollback]
 Impact --> Review{Separate approval}
 Review -->|yes| Implement[Approved bounded implementation]
 Review -->|no| Hold[Preserve baseline]
 Implement --> Evidence[Review evidence and update authorized references]
```

This is D-22 change control. Neither diagram makes roadmap approval execution authority.
