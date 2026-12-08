# Plugin System Development (PSD)


## DEV-INT-04 governance handoff

The authoritative private development workspace is C:\newserver\projects\psd. Run workspace-relative commands from this root. Both original trees remain preserved.

## Project overview

PSD is a planned reusable application framework for building administration systems that can be extended through independently managed plugins. The goal is to develop a durable administration core once and adapt it for multiple future business applications.

### Product vision

Develop the administration core once, then extend it for future business applications without unnecessary core modifications. Potential use cases include business management, branch management, publishing, e-commerce, inventory, accounting, pharmacy, school, and customer systems. These are future use cases, not approved implementation tasks.

### Architecture summary

PSD is planned as a core-first modular monolith. The administration interface is intended to use Vue 3 and Inertia with Bootstrap 5.3 and Vite. Plugins will extend documented core contracts without directly modifying core source files. A schema-driven CRUD engine is planned for reusable administration workflows, with complex business logic kept in dedicated modules.

### Planned core capabilities

The eventual core scope includes authentication and account management, dashboard, users, roles and permissions, client administration, audit logs, security, settings, plugin and theme management, CRUD, menus, media, notifications, backup and restore, health monitoring, updates, licensing, localization, import/export, API, and SEO foundations. This is planned scope, not implemented functionality.

### Planned plugin capabilities

Branch Management is the planned optional reference plugin. Core capabilities must remain usable without it; branch-specific data and rules belong to the plugin. PSD-003-R2 records approved directions for optional Branch Management, scoped roles, dynamic plugin discovery, and configurable entitlements. The owner accepted the revised PSD-003-R2 working baseline for PSD-004. The owner accepted PSD-004 subject to validated PSD-004-R2 corrections. Generic commercial licensing uses developer-side issuance and client-side verification. Applicable licenses cover a plugin in a client installation. Detailed licensing mechanisms remain pending. The public frontend follows the administration foundation, plugin architecture, CRUD engine, and reference plugin.

## Current status

The authoritative private workspace contains Laravel 13.45.0, dedicated private development and integration-test databases, an accepted temporary loopback HTTP verification, and the accepted Core Vue/Inertia/Bootstrap SPA foundation (PSD-013). Operational Stage 2 is formally closed at 16/16, and Stage 3 is open. The plugin engine and the remaining administration SPA capabilities remain pending. See [project status](docs/PROJECT_STATUS.md) for the operational milestone and formal gates.

The environment handover records PHP 8.4.27, Composer 2.10.3, Apache 2.4.65, and an active MariaDB 10.11.16 server based on owner-provided phpMyAdmin evidence. The authenticated phpMyAdmin account returned zero rows for both `psd_db` and `psd_test_db`. Some MariaDB settings and process executable paths remain unverified. See [Environment Setup](docs/ENVIRONMENT_SETUP.md) and [Known Issues](docs/KNOWN_ISSUES.md).

## Technology stack

| Area | Direction | Status |
|---|---|---|
| Backend | Laravel, PHP 8.4.27, Composer | Laravel 13.45.0 installed and accepted in the private workspace |
| Data | MariaDB / MySQL | MariaDB 10.11.16; private development and integration-test schemas accepted with isolated DML-only accounts |
| Admin UI | Vue 3, Inertia 3, Bootstrap 5.3, Vite 8 | Accepted Core foundation (PSD-013); plugin frontend loading unproven |
| Architecture | Modular monolith, core-first, plugin-driven | Approved direction; implementation pending |
| Deployment | cPanel shared hosting | Target approved; specific host compatibility unverified |

Commercial licensing terms are pending. No software license is declared by this repository.

## Local environment commands

From the project root in PowerShell:

```powershell
.\scripts\php.ps1 -v
.\scripts\php.ps1 --ini
.\scripts\composer.ps1 --version
.\scripts\verify-environment.ps1
. .\scripts\psd-env.ps1
```

Use the wrappers to select XAMPP2 PHP 8.4.27. Unqualified `php` intentionally resolves to XAMPP1 on this machine. Activation is process-local and does not change permanent Windows PATH. No Laravel install command is provided as a completed setup step.

## Documentation

- [Documentation index](docs/README.md)
- [Project status](docs/PROJECT_STATUS.md)
- [Decision register](docs/DECISION_REGISTER.md)
- [Known issues](docs/KNOWN_ISSUES.md)
- [Environment setup and evidence](docs/ENVIRONMENT_SETUP.md)
- [Agent operating instructions](AGENTS.md)
- [Changelog](CHANGELOG.md)

Future architecture, security, testing, API, deployment, and roadmap documents will be created only in their approved tasks; no empty placeholders are included. The requirements baseline is revised but not blanket-approved; selected product directions are owner-approved and application features remain unimplemented.

## Development workflow

Read `AGENTS.md`, the approved task, and the relevant project documents before changing files. Inspect existing work, respect approval boundaries, implement only the authorized scope, run relevant checks, record actual results, and stop at the task boundary. Do not treat project plans as implemented features.

## Security note

The former PSD governance root was under XAMPP's `htdocs`. The permanent private workspace is outside that document root. Before sensitive Laravel files are introduced, an approved plan must prevent repository-root access through `localhost/psd` and other document-root aliases. Pointing `psd.test` to `public` alone is not sufficient evidence of protection. PHP plugins executing in the Laravel process are not a true security sandbox; only trusted authorized packages may be installed.

The proposed design is available in the [PSD-004 architecture index](docs/architecture/README.md).

The owner accepted PSD-004-R2 and authorized PSD-005 design. The proposed [database architecture](docs/database/README.md) preserves one effective commercial license per plugin and client installation with multiple historical records.

The owner accepted PSD-005 as design documentation and approved DEC-028 and DEC-029 as design directions. [PSD-006 plugin architecture](docs/architecture/plugins/README.md) is available for review. PSD-007 requires separate authorization.

[PSD-007 SPA architecture](docs/architecture/spa/README.md) records targeted corrections to the accepted PSD-006 design. DEC-014 remains mandatory and pending. PSD-008 requires separate authorization.

The owner accepted PSD-007 with downstream conditions. See the [engineering standards](docs/standards/README.md) and [security model](docs/security/README.md). PSD-009 requires separate authorization.

The owner accepted PSD-008 and the Full Workspace Review with downstream conditions. [PSD-009 roadmap](docs/roadmap/README.md) awaits owner review. ENV-01 is the proposed next prerequisite; PSD-010 remains blocked and unauthorized.
