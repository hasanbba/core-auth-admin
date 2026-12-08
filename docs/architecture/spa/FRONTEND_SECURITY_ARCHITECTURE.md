# Frontend Security and CSP

Core server routes, policies and trusted owner services are authority. Browser context receives bounded, redacted props only. Same-context Vue and JS contribute to one origin and can access shared application context; installed plugins require trusted code and provenance. Component isolation is not a browser sandbox. Validate and encode plain text; disallow arbitrary executable metadata, unsafe HTML or URL schemes, arbitrary imports, untrusted asset origins and business-handler names from user inputs. Explicit safe rich-text policy, if needed, requires approved sanitization and security review. Prefer URL allowlists and owned route keys. Requests revalidate session, CSRF, actor, scope, package and entitlement eligibility.

Evaluate production CSP with precompiled module graphs, approved resource origins, chunk requests, reusable styles and available integrity evidence. Propose restrictive same-origin baseline subject to real compatibility; no blanket unsafe-inline or unsafe-eval allowances. Validate suitable nonce/hash or integrity mechanisms only where supported by candidate architecture. No algorithm or CSP syntax is finalized. Prevent history, logs, telemetry and browser storage from leaking sensitive payloads. Fail safely on unknown assets or stale eligibility and keep safeguards across direct URLs and restored history.

| Threat | Proposed control and evidence |
|---|---|
| Stored/reflected markup and unsafe URLs | Escaping and validated route/link references; verify encoded output and blocked unsafe destinations |
| Stale actor or forged state-changing request | Server current policy and session CSRF; verify denied stale and forged operations |
| Asset substitution or unsafe import | Trusted declared inventory and constrained resolver; verify provenance and production CSP |
| Browser history and shared context exposure | Minimal props, logout cleanup and trusted package gate; verify protected values absent |

PSD-008 owns comprehensive risk expansion F-04, residual risks and implementation security evidence. Sources: PC-06/07/17 and [Core security](../SECURITY_ARCHITECTURE.md). Related: [publication](FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md), [PoC](DYNAMIC_FRONTEND_POC_SPECIFICATION.md).

### D-21 — Frontend trust boundaries

```mermaid
flowchart LR
 Browser[Browser and trusted same-context plugin code] --> HTTP[Laravel request boundary]
 HTTP --> Checks[Session CSRF actor scope and eligibility]
 Checks --> Owner[Owning service and protected data]
 Inventory[Verified asset inventory] --> Browser
```
