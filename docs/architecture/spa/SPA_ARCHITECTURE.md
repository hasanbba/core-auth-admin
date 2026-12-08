# SPA Architecture

Purpose: define a persistent, permission-aware administration experience for Core and compatible optional contributions. Approved stack: Laravel, Inertia, Vue 3, Bootstrap 5.3, Vite and JavaScript. Exact package versions are provisional. Core is independently useful with an empty plugin registry. Branch Management remains optional; no fixed module catalog or branch login requirement. Public frontend and SEO rendering follow their separate roadmap. See FR-SPA-001–006 and DEC-014.

Normal eligible internal navigation uses Inertia visits, preserves the shell, supports browser history and deep links and updates UI asynchronously. Direct entry and manual refresh start a fresh document. Other legitimate reload cases include explicit external navigation, authentication redirects where needed and controlled asset-version recovery. A recovery reload is bounded and visible; never replay an unsafe write simply because revisions disagree.

Laravel owns routing, session, policy, resource and operation eligibility, data and mutation. Core frontend owns shell, route presentation, shared UI, navigation and safe unavailable pages. Registries project eligible contributed descriptors; plugin pages provide owned features without starting a second admin application. Presentation reflects current server results and cannot confer security authority. Candidate module behaviors are gated by DEC-014 before commitment.

### D-01 — System context

```mermaid
flowchart LR
 Operator[Authorized operator] --> Admin[Core administration shell]
 Admin <--> Laravel[Laravel route session policy and owner services]
 Registry[Validated plugin contributions] --> Laravel
 Assets[Approved static artifact publication] -. DEC-014 candidate .-> Admin
 Laravel --> Data[Independent client data]
```
### D-02 — Frontend architecture layers

```mermaid
flowchart TD
 Policy[Server route and policy]
 Policy --> Props[Authorized Inertia page and bounded props]
 Props --> Shell[Persistent Core shell and page resolver]
 Shell --> UI[Shared Bootstrap Vue components]
 Shell --> Extension[Eligible plugin page contribution]
```

Validation: SPA navigation, session expiry, Core without plugins, stale access and safe error coverage in [validation](SPA_VALIDATION_AND_OPEN_DECISIONS.md). Dynamic transport, shared runtime packaging and provider compatibility remain unresolved. [Structure](FRONTEND_STRUCTURE_AND_CONTRACTS.md) · [PoC](DYNAMIC_FRONTEND_POC_SPECIFICATION.md)
