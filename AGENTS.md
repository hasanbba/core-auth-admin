# PSD Agent Instructions


## DEV-INT-04 governance handoff

The authoritative private development workspace is C:\newserver\projects\psd. Run workspace-relative commands from this root. Both original trees remain preserved. The htdocs location is the historical governance source. Active Apache isolation of the permanent root remains unverified.

Operational Stage 2 is formally closed at 16/16. Stage 3 is open. PSD-013 is formally accepted within private development scope, and PSD-013-CLOSE-01 is the authorized governance reconciliation and local checkpoint task. Production deployment is not authorized.

## Project identity

Plugin System Development (PSD) is a reusable, commercial-grade application framework. Its purpose is to build an administration core that can be extended through independently managed plugins. The private Laravel foundation has been installed, initialized and verified on temporary loopback. The Core Vue/Inertia/Bootstrap SPA foundation is accepted within private development scope (PSD-013). The plugin engine and remaining administration SPA capabilities remain pending. Follow the formal installation and exposure gates in the authoritative task register.

## Approved direction

- Backend: Laravel, PHP 8.4.27, Composer, MariaDB/MySQL.
- Administration UI: Vue 3, Inertia, Bootstrap 5.3, Vite, JavaScript.
- Architecture: modular monolith, core-first, plugin-driven, API-ready.
- Production target: cPanel shared hosting; the specific host is unverified.
- Accepted private frontend baseline: Inertia Laravel 3.8.0, Inertia Vue 3.11.0, Vue 3.5.47, Bootstrap 5.3.9, Vite 8.4.1, Vue Vite plugin 6.1.1 and Laravel Vite plugin 3.2.1 on Laravel 13.45.0 (PSD-013). Dynamic plugin frontend loading remains unproven.
- Do not add Tailwind, TypeScript, Docker, Redis, Kubernetes, a persistent production Node process, or other infrastructure without an approved task.

## Environment commands

Run commands from the project root in PowerShell. Use the project-local wrappers so the intentional machine default of XAMPP1 PHP does not select the wrong runtime:

```powershell
.\scripts\php.ps1 -v
.\scripts\composer.ps1 --version
.\scripts\verify-environment.ps1
. .\scripts\psd-env.ps1
```

PSD PHP is `C:\newserver\xampp2\php\php.exe` (8.4.27). XAMPP1 at `C:\newserver\xampp1` is protected. Environment activation changes only the current process and its children. Do not change permanent PATH, registry, profiles, or execution policy.

## Architecture and product boundaries

- Keep core functionality independent of optional plugins. Plugins may use documented core contracts and declared dependencies; they must not patch core files.
- Route, menu, permission, asset, migration, and service integration must use approved extension mechanisms. Lifecycle state names and interfaces remain provisional until the plugin architecture is approved.
- Plugin lifecycle operations need manifest and version validation, dependency checks, package integrity checks, safe extraction, controlled migrations, audit records, failure recovery, and rollback planning.
- Retain plugin data on disable and ordinary uninstall by default. Permanent purging requires explicit confirmation.
- Same-process PHP plugins are not a security sandbox. Install executable packages only from trusted, authorized sources.
- Admin navigation must use Vue and Inertia SPA behavior with stable URLs, browser history, direct access, refresh recovery, validation feedback, and server-side authorization. Frontend permissions are presentation only.
- Dynamic plugin frontend loading without rebuilding the core is unproven. Do not claim it works until the dedicated proof of concept passes.
- Public frontend work follows the administration core, plugin architecture, CRUD engine, and reference plugin. Keep public rendering strategy open for SEO needs.
- The CRUD engine may support runtime schema rendering and controlled source generation. Do not force complex business logic into generic CRUD configuration.
- Branch Management is the planned optional reference plugin. Its SRS and database design documentation exist. Physical schema and application implementation remain pending.

## Security and data safeguards

- Enforce authentication and authorization on the server, deny by default, and apply least privilege.
- Preserve CSRF, XSS, SQL injection, input validation, secure sessions, password hashing, rate limits, upload validation, and path traversal protections.
- Never log or commit passwords, private keys, tokens, or secrets. Redact sensitive data from logs and reports.
- Use Laravel migrations and reproducible schema changes. Keep application and test databases separate. Before destructive tests, verify the live connection and approved test database name; never use client or production data.
- Do not create or alter databases, run migrations, change shared PHP/Apache/MariaDB configuration, restart services, modify hosts, or expose a diagnostic endpoint unless the task explicitly authorizes it and required approval is obtained.
- The former governance source sits below XAMPP's `htdocs` document root. Before introducing sensitive Laravel files, require an approved plan preventing access through `localhost/psd`; a `psd.test` vhost pointing to `public` alone does not establish parent-root protection.

## Coding and commenting standards

- Use professional English for source, identifiers, comments, documentation, and commit messages.
- Follow PSR-12 and Laravel conventions; use typed, focused code, dependency injection where appropriate, Form Requests, and policies.
- Use Vue 3 Composition API for new components, semantic accessible HTML, Bootstrap 5.3 conventions, responsive design, and reusable components.
- Comments and PHPDoc/JSDoc should explain contracts, architecture, non-obvious rules, security, permissions, plugin extension points, complex data operations, compatibility, and recovery. Do not narrate obvious code or leave stale comments.
- Preserve light and dark theme support. Do not introduce TypeScript automatically.

## Testing and documentation

- Define acceptance criteria, run relevant tests, report actual results and skipped checks, and never claim unrun checks passed.
- Preserve legitimate tests. Do not weaken security or assertions to force a pass.
- Keep approved decisions, provisional choices, pending decisions, implemented functionality, planned functionality, verified facts, and unverified assumptions distinct.
- Update relevant documentation when behavior or decisions change. Do not create placeholder documents unless an approved task requests them.

## Authoritative planning and implementation references

- Requirements and authority: [SRS](docs/SRS.md), [decision register](docs/DECISION_REGISTER.md), and [open requirements decisions](docs/OPEN_REQUIREMENTS_DECISIONS.md).
- Design: [system architecture](docs/architecture/README.md), [database architecture](docs/database/README.md), [plugin architecture](docs/architecture/plugins/README.md), and [SPA architecture](docs/architecture/spa/README.md).
- Engineering and security: [standards](docs/standards/README.md) and [threat controls and security evidence](docs/security/README.md).
- Sequencing and gate authority: [roadmap index](docs/roadmap/README.md) and [assigned task](docs/roadmap/TASK_REGISTER.md).

Before implementation, read the applicable approved requirements, decisions, architecture and database specifications, standards, threat controls, assigned roadmap task and task-specific owner authorization. If authoritative project documents conflict, report the conflict and obtain resolution rather than choosing silently. Documentation acceptance establishes neither runtime implementation nor security verification. A roadmap entry does not authorize its execution.

## Task workflow and approvals

1. Read this file and any applicable nested instructions.
2. Read approved project documents and the task scope.
3. Inspect existing files and identify conflicts, dependencies, and risks.
4. Obtain required approval before work outside the task's scope.
5. Make the smallest coherent authorized change; preserve existing work.
6. Validate the actual changes and review the resulting diff.
7. Update relevant documentation and provide a structured report.
8. Stop at the task boundary; do not start the next task automatically.

Explicit owner approval is required for destructive changes, shared/system configuration, permanent PATH, Windows hosts, service restarts, database creation/deletion or out-of-scope migrations, production dependencies, major architecture changes, untrusted plugin execution, credential handling changes, external data transmission, deployment, history rewriting, force pushes, and permanent data purging. Never bypass OS, sandbox, or permission restrictions. These project instructions do not override system, tool, or permission rules.

## Deployment and version control

- Target cPanel shared hosting. Verify the host's PHP version/extensions, document root, Composer workflow, and database support before deployment.
- Deploy compiled assets; do not require a permanent Node.js process without approval.
- Keep `.env`, source internals, vendor internals, private storage, backups, plugin archives, diagnostics, and development documentation out of public access.
- Git initialization and remote publishing are separately approved tasks. Exclude secrets and sensitive artifacts, retain lock files, use reviewable commits, and avoid destructive history operations.

## Completion reports

Report scope, files changed, validation commands and actual outcomes, failures or unverified items, security/data impact, remaining risks, approvals, and the recommended next task. Do not present planned features as implemented or proceed automatically to the next task.
