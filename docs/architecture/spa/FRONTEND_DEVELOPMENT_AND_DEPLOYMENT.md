# Development, Compatibility and Deployment

Use the existing approved Windows/XAMPP2 environment and project-local tooling directions. A future authorized workflow resolves package versions, develops Core and synthetic plugins separately, builds independently in a build environment, records build/dependency identity and hashes, then deploys approved static artifacts to production-like Apache/PHP serving. Development Vite serving is not production evidence. No Node.js production process or client-side rebuild is mandated. Exact PHP, storage, MIME, CSP, static serving, cache, scheduler and cPanel capacity remain provider-specific and unverified.

Compatibility separates Core application build, Laravel/Inertia adapter, Vue runtime, Bootstrap tokens, SDK and contribution contract, plugin package, asset manifest and asset generation. Resolve exact versions through the existing package gates. Verify Windows/Linux case-sensitive paths and client deployment without exposing source. Private artifacts, staging and backups must be inaccessible through both intended public host and alternate parent document roots, including localhost/psd. Require separately verified HTTP exposure protection and actual cPanel evidence before introducing sensitive files or deployment. Core admin SPA is distinct from future public frontend/theme rendering; preserve private scope and defer public SEO decisions.

### D-22 — cPanel production asset distribution

```mermaid
flowchart LR
 CI[Controlled independent production builds] --> Verify[Approved packaged inventory]
 Verify --> Host[Apache or cPanel static serving]
 Host --> Browser[Eligible published revision]
 Verify --> Private[Private package storage outside exposed routes]
```
### D-24 — Core and plugin compatibility boundaries

```mermaid
flowchart LR
 Core[Core build and Inertia adapter] --> SDK[Versioned Vue SDK and Bootstrap contract]
 Plugin[Plugin package and compiled entry] --> Match[Validate declared ranges and artifact revision]
 SDK --> Match
 Match --> Decision[Eligible or safe incompatible result]
```

Baseline: [deployment architecture](../DEPLOYMENT_ARCHITECTURE.md), DEC-014 and PC-17. Tests remain unexecuted; see [PoC](DYNAMIC_FRONTEND_POC_SPECIFICATION.md).
