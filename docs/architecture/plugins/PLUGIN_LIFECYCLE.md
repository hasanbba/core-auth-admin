# Plugin Lifecycle

The following eight named states are proposed lifecycle views: Discovered, Validated, Installed inactive, Active, Update pending, Failed, Uninstalled retained, and Uninstalled with authorized data purged. Installed is durable installation, Active represents technical activation only, Update pending is an operation marker, and Failed is an unavailable operation outcome. Track administrative intent, process generation, compatibility, dependencies, commercial applicability and validity independently. Purged is a retention disposition, not commercial expiry.

Lifecycle authority is an explicit Core capability scoped to the installation and target. Preview does not grant execution authority. Every transition records actor, stable plugin ID, source/target version, approval/digest where applicable, checkpoints and redacted outcome. Business licensing never authorizes technical operations. Evaluate applicable license checks before allowing ordinary dispatch, and keep authorized recovery available after expiry.

| ID | Source | Target | Actor | Authority | Preconditions | Files, data and evidence | Failure and recovery |
|---|---|---|---|---|---|---|---|
| LT-01 | Discovered | Validated | Package reviewer | validate | Safe manifest and trusted evidence; inspect dependencies without execution | No live writes; record validation evidence | Quarantine rejected artifact; resubmit verified bytes |
| LT-02 | Validated | Installed inactive | Installer | install | Digest-bound approved preview, compatible graph, recovery plan and storage checks | Publish private files and register inactive; record migration plan and evidence | Hold unavailable; reconcile operation checkpoint or recover verified prior state |
| LT-03 | Installed inactive | Active | Lifecycle admin | activate | Trusted complete install, migrations verified, compatible runtime, required technical dependencies, registry consistency and authorized registration verified. Commercial checks govern subsequent ordinary dispatch | Publish contributions and new generation; record activation | Withdraw partial contributions; mark unavailable and repair |
| LT-04 | Active | Installed inactive | Lifecycle admin | deactivate | Impact review with authorized handling of dependent plugins; no license requirement for safe withdrawal | Withdraw dispatch, schedules and contributions; preserve files and data; audit | Keep affected operations unavailable if withdrawal incomplete; drain or reconcile |
| LT-05 | Active or installed inactive | Update pending | Updater | update preview | Verify replacement package, compatibility, reverse dependencies and tested recovery | Bind approval to exact version and plan; no schema mutation | Reject stale or unsafe plan; preserve prior working version |
| LT-06 | Update pending | Installed inactive or Active | Updater | apply update | Revalidate approval, artifacts, recovery readiness and affected processes; verified recovery remains mandatory. Restore only the verified technical state, then independently evaluate ordinary eligibility. Update does not renew a license | Coordinate migration, file publication, registry/caches and health; record evidence | Mark failed/unavailable on ambiguity; recover using verified plan |
| LT-07 | Update pending | Prior stable state | Updater | cancel update | Mutation has not begun; verify prior state | Clear pending plan; audit cancellation | If already mutated, route to recovery |
| LT-08 | Install, activation, withdrawal or update in progress | Failed | Lifecycle controller | record failure | Detect failed or uncertain checkpoint; suppress ordinary use | Record redacted artifact, version, checkpoint and outcome | Authorized repair or restore only |
| LT-09 | Failed | Installed inactive or prior verified state | Recovery operator | recover | Approved recovery authority, ownership and verification; assess technical dependencies. Commercial unavailability does not block authorized recovery. Re-evaluate commercial, actor and scope checks before ordinary dispatch | Restore or reconcile files, migrations and generation; audit outcome | Preserve safe unavailable state on incomplete recovery |
| LT-10 | Installed inactive | Uninstalled retained | Lifecycle admin | uninstall retain | Confirm no blocked required dependents and withdrawal complete | Remove authorized published/runtime artifacts; retain data, registry identity, migrations, licenses and audit | Reconcile or recover artifacts while data stays retained |
| LT-11 | Uninstalled retained | Installed inactive | Installer | reinstall | Trusted compatible package and retained history/schema reconciliation | Publish files, verify or apply approved migration plan; no automatic activation | Keep retained state and resolve migration or compatibility mismatch |
| LT-12 | Uninstalled retained | Uninstalled, authorized data purged | Purge operator | permanent purge | Separate explicit confirmation, dependency and retention/hold checks, recovery evidence | Delete only approved owner data/files; preserve required history and audit | Stop on uncertainty; reconcile partial purge and recover where authorized |

```mermaid
stateDiagram-v2
 [*] --> Discovered
 Discovered --> Validated: LT-01
 Validated --> InstalledInactive: LT-02 verified install
 InstalledInactive --> Active: LT-03 technical activation
 Active --> InstalledInactive: LT-04 withdrawal
 Active --> UpdatePending: LT-05 record prior Active
 InstalledInactive --> UpdatePending: LT-05 record prior Inactive
 UpdatePending --> InstalledInactive: LT-06 verified inactive or LT-07 prior inactive
 UpdatePending --> Active: LT-06 verified active or LT-07 prior active
 UpdatePending --> Failed: LT-08 failed operation checkpoint
 Failed --> InstalledInactive: LT-09 verified inactive
 Failed --> Active: LT-09 verified prior active
 InstalledInactive --> UninstalledRetained: LT-10 retained uninstall
 UninstalledRetained --> InstalledInactive: LT-11 verified reinstall
 UninstalledRetained --> UninstalledPurged: LT-12 separately approved purge
```

For concurrency, reserve a durable operation identity on stable plugin owner, lock affected plugin IDs in approved deterministic order, reject concurrent conflicting transitions, and compare registry revision before checkpoint publication. Use duplicate-request identity and guarded recovery rather than automatic destructive cleanup. Class/file, cache and DB transitions cannot all share one atomic transaction. Multi-step operations keep affected business dispatch unavailable until verified convergence. See [database reconciliation](PLUGIN_DATABASE_AND_MIGRATIONS.md).


## Companion operation checkpoint flow

The operation checkpoint boxes are transient markers, not additional durable lifecycle views. Cancellation is available only before mutation and returns to the recorded actual prior stable state. After any mutation, interruption or uncertainty follows failure and recovery handling. Recovery can remain unavailable if verification fails. File changes are not reversed by database rollback.

```mermaid
flowchart LR
 Start[Install activation withdrawal update or retained uninstall] --> Checkpoint[Transient operation checkpoint]
 Checkpoint -->|verified| Stable[Commit target durable view]
 Checkpoint -->|failed or uncertain LT-08| Hold[Failed and unavailable]
 Hold -->|authorized verification LT-09| Recovery{Verified technical recovery}
 Recovery -->|inactive| Inactive[Installed inactive]
 Recovery -->|prior active verified| Active[Restore verified technical Active]
 Recovery -->|unresolved| Hold
 Active --> Dispatch[Recheck ordinary commercial and actor eligibility separately]
```

| Transition | Diagram coverage |
|---|---|
| LT-01 | Discovered to Validated |
| LT-02 | Validated to InstalledInactive; companion on interruption |
| LT-03 | InstalledInactive to Active; companion on failure; commercial dispatch separate |
| LT-04 | Active to InstalledInactive; companion for incomplete withdrawal |
| LT-05 | Both stable origins to UpdatePending with recorded prior state |
| LT-06 | UpdatePending to verified Active or Inactive with verified recovery prerequisite |
| LT-07 | UpdatePending to actual recorded prior stable view, only before mutation |
| LT-08 | UpdatePending failure and companion for install, activation, withdrawal, update and uninstall |
| LT-09 | Failed to verified Inactive or prior Active, or remains Failed; ordinary checks rerun |
| LT-10 | InstalledInactive to retained uninstall; companion for interruption |
| LT-11 | Retained uninstall to InstalledInactive after checks |
| LT-12 | Retained uninstall to separately authorized purged disposition |

PSD-007 review note F-01/F-02: this correction supersedes the LT-03, LT-06 and LT-09 wording and earlier diagram representation. The prior PSD-006 report remains historical evidence.
