# Inertia Navigation and Server-Owned Page Resolution

FR-SPA-001–006, PC-06 and PC-17 guide this flow. Initial authenticated document and refresh resolve through Laravel. Validate route membership, current actor, technical/runtime eligibility, applicable license and scope before selecting a page descriptor and bounded props. Resolve Core-owned page keys from Core descriptors, and eligible plugin keys from validated registration. Reject unknown or inactive contributions with a safe Core response; never derive import paths from requests. The Inertia client handles internal eligible visits, history, and page changes inside the persistent shell. Direct URLs and refresh recheck the same server route. Avoid storing sensitive props in persistent history; choose a version-compatible reset strategy before implementation.

### D-04 — Initial document bootstrap

```mermaid
sequenceDiagram
 participant Browser
 participant Laravel
 participant Shell
 Browser->>Laravel: Direct URL or explicit refresh
 Laravel->>Laravel: Check session route policy and resource
 Laravel-->>Browser: Initial document and authorized page descriptor
 Browser->>Shell: Mount compatible Core shell
```
### D-05 — Normal Inertia navigation

```mermaid
sequenceDiagram
 participant Shell
 participant Laravel
 Shell->>Laravel: Eligible internal Inertia visit
 Laravel-->>Shell: Authorized page data or safe response
 Shell->>Shell: Update page and history while preserving shell
```
### D-06 — Server-authorized page resolution

```mermaid
flowchart LR
 Route[Matched server route] --> Policy[Current operation authority and eligibility]
 Policy --> Descriptor[Registered compatible page descriptor]
 Policy -. denied .-> Unavailable[Safe Core response]
 Descriptor -. missing .-> Unavailable
```

Session loss, external destinations and explicit version recovery can legitimately use a document navigation. Validation: POP/back-forward, shallow URL tampering, direct links, manual refresh and denied requests. Unresolved: exact Inertia adapter/version reconciliation behavior and candidate resolver integration. [State and session](FRONTEND_STATE_AND_SESSION_ARCHITECTURE.md) · [Plugin discovery](DYNAMIC_PLUGIN_FRONTEND_ARCHITECTURE.md).
