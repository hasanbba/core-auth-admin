# Installation, Activation and Withdrawal

Use manifest and package checks before any package execution. Show an administrator a digest-bound preview with package/publisher/version, trust result, compatibility, dependency additions and blockers, permissions, extension contributions, migration/data impact, frontend assets, licensing applicability, storage effects and recovery prerequisites. Reject stale previews. Authorization, target, graph, trust, artifact digest and operation revision are checked again before execution. The operator must approve the exact plan. No silent dependency enablement or purchase.

Installation stages privately, publishes controlled files, registers the package inactive and records evidence. Proposed migration execution follows the verified authorized plan and retains separate evidence. Technical activation validates schema, compatibility, trusted artifacts, availability of required dependencies and registration results before publishing a coherent process/registry generation. Only the eligible runtime business path may execute. A technically active licensed plugin may remain commercially unavailable.

```mermaid
sequenceDiagram
 participant Admin
 participant Core
 participant Store
 Admin->>Core: Request preview of verified artifact
 Core-->>Admin: Digest bound impact and dependency plan
 Admin->>Core: Approve exact plan
 Core->>Store: Recheck then publish private version and inactive record
 Store-->>Core: Checkpoint and migration evidence
 Core-->>Admin: Installed inactive or safe unavailable outcome
```

```mermaid
flowchart LR
 Inactive[Installed inactive] --> Preflight[Validate graph schema and process readiness]
 Preflight --> Publish[Publish technical generation and contributions]
 Publish --> Gates[Evaluate ordinary request gates separately]
 Preflight -. failure .-> Hold[Unavailable with redacted diagnostics]
```

Deactivation validates dependent impact and authorized remediation. Withdraw ordinary routes, scopes, menu entries, job dispatch, schedules and hooks at the authoritative gate before stale processes can handle further decisions. Preserve data and history. Recheck permissions and eligibility in queued delivery. In-flight operations follow explicit owner policy; withdrawal is not a promise of universal cancellation. Refresh caches and drain or restart workers under approved operations.

```mermaid
flowchart LR
 Request[Authorized withdrawal] --> Impact[Review dependent capability impact]
 Impact --> Block[Withdraw ordinary eligibility]
 Block --> Refresh[Refresh caches and drain stale processes]
 Refresh --> Retain[Retain files data and recovery authority]
```


## Authorized license-driven availability

Applying an authentic license can restore commercial eligibility only after registry, migration, compatibility, dependency, technical activation, actor authority and resource gates pass. An administrator may approve a combined installation or activation and license application plan only with the independently required capabilities and explicit intent for each stage. Verification failure produces a redacted outcome and leaves any independently committed technical installation intact and ordinary licensed use unavailable. Neither successful application nor renewal silently installs or technically activates a plugin. Expiry preserves authorized recovery.

## PSD-007 correction note

F-01: Package trust, installation, compatibility, dependencies, migration readiness, authorized technical registration and registry consistency determine technical activation. A missing or expired required license blocks ordinary business dispatch, not otherwise eligible technical activation. Controlled technical bootstrap cannot initialize arbitrary business operations. Valid license alone cannot activate inactive or uninstalled code.

## Implementation status (proof of concept)

Implemented and tested on MariaDB (not yet on cPanel):

- Install stores the signed inventory in the reserved `.psd` folder of the plugin. Activation re-checks the signature, the exact file set and every file hash.
- Technical activation requires an installed plugin, intent `enabled`, a recorded installed version that matches the files, and an optional `backend_entry` class in the plugin's own namespace that implements `App\Plugins\PluginEntry`.
- Deactivation, and disabling intent of an active plugin, return it to installed inactive. Ordinary requests to the runtime entry then get 404.
- Not implemented: process generations, contribution snapshots, dependency checks, route or menu contributions, frontend loading (DEC-014 remains unexecuted), and separate PHP process isolation. Plugin code runs in the same process as Core and is not a sandbox; only trusted, signed packages may be activated.
- Packages installed before the `.psd` inventory was stored cannot be activated until they are reinstalled.
