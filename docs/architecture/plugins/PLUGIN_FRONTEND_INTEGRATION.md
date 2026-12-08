# Frontend Extension Boundary and PSD-007 Handoff

Target Laravel, Inertia, Vue 3, Bootstrap 5.3 and Vite. Propose a contribution describing plugin owner, stable page and component identity, compatible frontend contract, declared route/menu association, asset entry and revision, and safe error behavior. Core resolves the authenticated route and eligible server-side contribution before returning page data. The shared persistent administration layout provides navigation, deep links, browser history, async CRUD and consistent components. Ordinary internal navigation should avoid full reloads. No detailed SPA implementation is authorized here.

| Candidate | Trade-off and evidence needed |
|---|---|
| Precompiled plugin modules and validated asset metadata | Independent delivery and cPanel portability. Verify Vue runtime sharing, cross-build imports, chunk integrity, CSP and Inertia adaptation. |
| Runtime registration via controlled module loader | Dynamic contribution activation. Verify registration ordering, dependency duplication, invalidation and recovery. |
| Core-build-time registration | Simpler resolution and dependency coordination. It couples each change to a Core rebuild and is not the approved independent delivery target or a silently adopted fallback. |

Publish only declared precompiled public assets, namespaced and versioned. Keep private package files outside web roots. Validate allowed asset types, provenance, manifest references, cache keys and content restrictions; avoid arbitrary script/config injection. Release metadata and generation together; retained obsolete cache must not allow protected data access or stale plugin actions. Missing chunks, incompatible runtime, inactive pages and disabled dependencies show safe error states. Direct URLs and all requests still enforce server authorization.

**DEC-014 remains mandatory and unexecuted.** PSD-007 must evaluate dynamic Inertia page resolution, stable routes/history/deep links, persistent administration layout, shared accessible Vue and Bootstrap components, cache and asset versioning, Vue runtime sharing without duplicates, CSP, failure/refresh behavior, deactivation and cPanel deployment. Validate adding or updating a compatible frontend plugin without Core rebuild before committing to that mechanism. PSD-007 needs separate owner authorization.

```mermaid
flowchart LR
 Route[Authorized Laravel route] --> Registry[Eligible named page contribution]
 Registry --> Resolver[Proposed Inertia page resolver]
 Resolver --> Assets[Validated compiled asset revision]
 Assets --> Shell[Persistent shared Vue administration shell]
 Resolver -. unavailable .-> Error[Safe unavailable state]
 Assets -. gate .-> Proof[DEC-014 proof of concept]
```

## PSD-007 correction note

F-01: The server can report technically active yet commercially unavailable. Suppress ordinary pages/actions in that case. Separately authorized management and renewal remain reachable through Core. See the [SPA handoff](../spa/README.md) for candidate resolution, stale browser recovery and DEC-014 specification.
