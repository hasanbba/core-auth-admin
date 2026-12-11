# Uninstall, Reinstall and Retention

Ordinary uninstall requires explicit lifecycle authority, reverse dependency review and technical withdrawal. Remove only authorized runtime files and public artifacts after registry and process dispatch are withdrawn. Retain owner business data, migration history, stable references and applicable license and audit history. Mark retained state explicitly and distinguish unavailable definitions from unconfigured restrictions. Reinstall verifies trust, retained identity, database compatibility, versions, migration evidence and required dependencies, and returns inactive for separate authorized activation.

Permanent purge requires distinct destructive authority, explicit confirmation, retention and legal hold review, dependency and historical reference impact assessment, and recovery evidence as applicable. Scope purge to the owning plugin and installation. Retain mandated historical evidence and reconciliation records. Stop on uncertain ownership, dependency or recovery. A failed cleanup must not cascade to unrelated data.

```mermaid
flowchart LR
 Inactive[Inactive and impact reviewed] --> Withdraw[Withdraw artifacts and retain data]
 Withdraw --> Retained[Uninstalled retained]
 Retained --> Verify[Validate compatible trusted reinstall]
 Verify --> Installed[Installed inactive]
```

```mermaid
flowchart TD
 Retained[Retained uninstalled plugin] --> Approval{Separate purge authority and confirmation}
 Approval -->|Yes| Check{Retention dependency and recovery checks pass}
 Check -->|Yes| Purge[Delete only approved owner objects and audit]
 Approval -->|No| Hold[Preserve retained state]
 Check -->|No| Hold
```

## Implementation status (reinstall)

Implemented and tested on MariaDB:

- A retained plugin is reinstalled from a verified package through the same verify and install steps. It returns to installed inactive with intent disabled. Nothing is activated.
- The same version is accepted only with the same package digest, and reuses its retained version record. A newer version is recorded as a new registration, and older registrations stay retained. An older version than any retained one is refused as a downgrade.
- Packages with migrations are still refused, so migration reconciliation is not implemented.
- Successful and refused reinstalls are audited as `plugin.reinstalled` and `plugin.reinstall_rejected`.
