# Update and Recovery

Independently update one plugin or an explicitly approved dependency group. Compare prospective Core/API and runtime support, reverse dependencies, package trust, database migration history, contribution changes, asset compatibility and applicable licensing contract. Stage privately. Require tested recovery of affected data and files before update enablement. Define coordinated maintenance, immutable checkpoints, verified recovery evidence and an explicit decision for incompatible or irreversible changes.

Preserve prior artifacts privately as allowed. Record preparation, withdrawal, migration, publication, cache/process reset and health outcomes. Durable transitions use the ordered locking direction in DEC-029. Pause ordinary dispatch while registry, files, schema and workers may disagree. No universal rollback across DDL, files, jobs and process caches is assumed. An approved tested manual route may satisfy MVP. On failure or interruption, retain scope-safe diagnostics, verify the last durable checkpoint, choose authorized restore, repair or withdrawal, then reverify migration, license and registry state before any resume.

Core updates preflight installed plugins and declared constraints. Block incompatible changes or agree a supported disable/update plan with the owner. Never silently remove registrations or claim compatibility from version strings alone.

```mermaid
flowchart TD
 Plan[Trusted update and prospective graph] --> Gate{Tested recovery approved}
 Gate -->|No| Hold[Hold without mutation]
 Gate -->|Yes| Stage[Stage and withdraw affected dispatch]
 Stage --> Checkpoint[Coordinated migration and publication checkpoints]
 Checkpoint --> Health{Schema files process and health agree}
 Health -->|Yes| Resume[Resume eligible dispatch]
 Health -->|No| Recover[Remain unavailable and recover or repair]
 Recover --> Health
```

## PSD-007 correction note

F-01: Verified recovery is mandatory before update. Restoring a verified technical Active state does not restore ordinary business availability automatically or renew a license. Recovery remains available under separate authority when commercial eligibility is absent. Recheck current commercial, entitlement, actor and scope gates prior to ordinary dispatch.
