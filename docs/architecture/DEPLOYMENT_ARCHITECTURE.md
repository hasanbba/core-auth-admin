# PSD Deployment Architecture

Proposed deployment design. The existing [environment record](../ENVIRONMENT_SETUP.md) is the source for historical local observations.

## Technology and environments

Backend direction is Laravel on PHP and MariaDB/MySQL compatible persistence. Administration uses Vue 3, Inertia, Bootstrap 5.3, JavaScript and Vite. Laravel 13.x, Inertia 3.x and Vite 8.x remain provisional pending dependency resolution and end-to-end verification. Use Windows, VS Code, PowerShell and existing XAMPP2 wrappers locally. Production targets Linux cPanel, Apache-compatible hosting, PHP and precompiled assets. No mandatory Tailwind, Docker, Redis, production Node process, external authentication or cloud service. Optional cache, queue or external integration adapters require justified use and separate approval.

```mermaid
flowchart LR
 Dev[Windows VS Code and PowerShell] --> Wrapper[Project local wrappers]
 Wrapper --> PHP[XAMPP2 PHP CLI]
 Browser[Local browser] --> Apache[Planned psd.test on XAMPP2 Apache]
 Apache --> Public[Planned public entry point]
 Public --> App[Proposed PSD application]
 App --> DB[(Planned local application database)]
 Tests[Future isolated test process] --> TestDB[(Separate planned test database)]
```

The workspace is under C:/newserver/xampp2/htdocs/psd. Before introducing sensitive application files, require an approved plan and verification that alternate Apache hosts, aliases and the parent document root cannot serve private project content. A psd.test vhost pointing to public/ alone leaves the localhost/psd path to be checked separately. Verify denied access to environment files, source, vendor, private storage, backups, package archives, diagnostics and docs through each reachable mapping. Resolve failures before introducing sensitive files. PSD-004 records the gate only. Use separate planned psd_db and psd_test_db targets, with exact connection verification before any destructive test in a separately authorized task.

```mermaid
flowchart LR
 Build[Approved build environment] --> Release[Reviewed release and compiled assets]
 Browser[Client browser] --> Public[Apache public document root]
 Release --> Public
 Release --> Private[Protected application files]
 Public --> Runtime[PHP runtime]
 Runtime --> Private
 Runtime --> DB[(Client database)]
 Runtime --> Storage[Protected files and backups]
 Cron[Optional verified cPanel scheduler] --> Runtime
```

Validate actual cPanel account permissions, PHP versions/extensions and configuration, Composer or supported release transfer, document-root control, MariaDB/MySQL behavior, cron limits and storage permissions. Review Linux casing and ownership. Keep private files and backups out of the public root. Verify representative smoke, workload, restore and negative access checks in an authorized deployment task. Provider compatibility remains unverified.

## Configuration and operations

| Configuration | Ownership and handling |
|---|---|
| Environment and protected deployment configuration | Deployment operator validates required values. Secrets remain private and excluded from setting outputs, logs and diagnostics. |
| Application defaults and protected security settings | Core owns safe defaults and explicit privileged changes with audit. Invalid security settings fail safely. |
| Core runtime settings | Settings validates supported keys, defaults and types, authorizes writes, invalidates affected cached values and audits relevant changes. |
| Plugin settings and optional restrictions | Plugin owns typed definitions and policy. Core validates registration. Restrictions default disabled and never relax mandatory controls. |
| User, localization and theme preferences | Users manage permitted personal settings. Use validated locale and theme values, scoped caches and controlled fallback. |

Use structured redacted logs with correlation, separate protected audit events, safe error responses and restricted health checks. Store public assets separately from authorized media and private backups. Prefer local or database-backed cache where supported. Short jobs may run synchronously when safe. Deferred work can use a database-backed queue with bounded scheduled draining if the provider supports it. Assess cron, timeout, locking and recovery behavior before relying on schedules or persistent workers. Track job failures and authorize work at execution. No mandatory external queue service. Coordinate application maintenance, backups, restoration and updates under controlled operator authority with audit and health evidence.

## Update and recovery gate

Require preflight trust, compatibility and dependency checks, maintenance coordination, verified recovery covering affected files and data, and authorization before enabling plugin updates. Coordinate migration and ownership checks with the release. Verify service health and plugin state before reopening. If failure occurs, hold affected operations, recover via the approved procedure and reverify. Record actors, versions, outcome and evidence. Universal atomic rollback across files and database is unavailable as an assumption. An approved tested manual path may satisfy MVP without a full backup-management UI. OD-020 retains operation-specific decisions and OD-025 retains recovery targets.

```mermaid
flowchart TD
 Preflight[Preflight and approval] --> Gate{Verified recovery available}
 Gate -->|No| Hold[Hold update]
 Gate -->|Yes| Apply[Maintenance update and coordinated migration]
 Apply --> Health{Health checks pass}
 Health -->|Yes| Resume[Resume and audit]
 Health -->|No| Recover[Hold affected operations and recover]
 Recover --> Verify[Reverify and audit recovery]
```


## Licensing deployment boundary

The authorized issuer may operate separately. Self-contained, opaque and hybrid delivery remain alternatives. Client verification must support the approved delivery model on the actual host. Client releases and databases exclude private issuer material. Verify expiry and recovery before licensed distribution. Existing cPanel, HTTP exposure and verified update recovery gates remain mandatory. See [Licensing Architecture](LICENSING_ARCHITECTURE.md).


### DEV-LOCAL-03 acceptance reconciliation

The owner-accepted Laravel skeleton v13.11.0 and Laravel Framework v13.45.0 with 77 runtime and 33 development packages remain in private staging. This evidence does not establish PSD workspace integration, HTTP isolation, or deployment readiness. PRE-01 remains pending, WEB-01 deferred, PRE-02/PRE-03/PSD-010 retain their gates, and DEC-014 remains mandatory and pending. Recursive filesystem, effective ACL, and reparse verification is required before any integration review. DEV-SEC-01 is scoped only to the recorded local bootstrap operation. See the [R1 report](../roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md).

[Evidence, limits and integration gates](../roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md).
