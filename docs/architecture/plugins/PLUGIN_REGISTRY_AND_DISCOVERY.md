# Registry, Discovery and Bootstrap

Use explicit registry-driven discovery under DEC-023. Inventory private files as data only, compare expected artifacts against validated registry records and publish versioned contribution snapshots. Authoritative identity, registered version, technical administrative intent, provenance and dependencies remain distinct from derived and cached eligibility. Retain history. Core uses approved provider entry points from validated mappings; discovery cannot execute arbitrary PHP. Bootstrap separates Core recovery/administration from ordinary plugin execution. Load lightweight validated registration only, resolve business providers lazily under eligibility, and withdraw them from ordinary dispatch when ineligible.

| ID | Scenario | Safe behavior and authorized recovery |
|---|---|---|
| RC-01 | Record without files | Quarantine ordinary eligibility, retain reference, verify restore. |
| RC-02 | Files without record | Do not bootstrap; isolate and require full validation and authorization. |
| RC-03 | Version mismatch | Mark unavailable, audit expected/observed version, reconcile known artifact. |
| RC-04 | Manifest or digest mismatch | Quarantine, validate provenance and exact content before republish. |
| RC-05 | Definition disappears | Preserve references, deny affected required checks and revalidate restored definitions. |
| RC-06 | Required dependency disappears | Withdraw dependent ordinary eligibility, recover dependency or choose authorized remediation. |
| RC-07 | Disabled package | Suppress ordinary contributions; permit only authorized recovery. |
| RC-08 | Retained uninstall | Preserve history and data; revalidate a compatible reinstall. |
| RC-09 | Interrupted install | Hold unavailable, compare operation evidence and filesystem/database positions. |
| RC-10 | Interrupted update | Hold unavailable and apply approved recovery with health verification. |
| RC-11 | Interrupted uninstall | Reconcile withdrawn contributions and file state; preserve retained records. |
| RC-12 | Older database restore | Compare expected registry, files, migrations and licenses, then rebuild derived metadata after authorization. |
| RC-13 | Stale cache or worker | Block stale dispatch at generation check and refresh or drain/restart through authorized operational controls. |

All mismatches record redacted identity, expected and observed generation, timing and outcome. Authorized lifecycle operators may reconcile. Uncertain required state denies safely. Refresh caches after stable commit, and fail closed on authoritative dependency, revocation or license uncertainty. Laravel route/config caches, OPcache and long-lived workers can outlive a registry change. Preflight rebuild and worker generation strategy, withdraw affected dispatch during transition, and validate fresh HTTP and job processes before resuming.

```mermaid
flowchart LR
 Inventory[Private artifact inventory] --> Check[Reconcile trusted metadata and registry]
 Check --> Snapshot[Versioned validated snapshot]
 Snapshot --> Choice[Eligible registry choices]
 Snapshot --> Dispatch[Generation and runtime checks before dispatch]
```
```mermaid
sequenceDiagram
 participant Core
 participant Registry
 participant Provider
 Core->>Registry: Read verified current generation
 Registry-->>Core: Eligible declarative contributions
 Core->>Core: Validate process generation
 Core->>Provider: Resolve trusted entry only when required
 Provider-->>Core: Owned contract contribution
```

Prefer Composer-compatible build-time packaging with approved prebuilt mapping and shared supported dependencies. Evaluate validated runtime autoload mapping for independent distribution versus predeclared providers at Core build. Predeclared providers simplify cache generation but couple each addition to Core rollout. Runtime mapping reduces coupling but requires verified bootstrap, collision checks and process refresh. Bundled dependencies require compatible namespaces or reviewed isolation of symbols; incompatible classes cannot safely coexist merely because packages use separate directories. No client-side composer update or scripts are required by this proposal. Exact autoload and process integration remain technical gates.
