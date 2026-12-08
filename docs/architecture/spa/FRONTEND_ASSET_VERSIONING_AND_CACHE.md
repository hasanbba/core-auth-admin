# Asset Versioning and Cache

Core release version, frontend contract version, plugin package version, immutable asset revision and registry generation are distinct. Publish complete bytes before making an approved generation discoverable. A generation may be represented by validated package metadata and a rebuildable registry projection. Browser caches can retain immutable artifacts, but page bootstrap and latest eligibility are server owned. Use separate policies for immutable static assets and authenticated responses; avoid caching sensitive page props in shared caches.

On install, publish approved revision then expose eligible descriptors. On update, withdraw affected dispatch as needed, stage and compare compatible revision, then publish coherence and verify. On deactivate or uninstall, authoritative registry withdraws contribution first. Existing browser bytes provide no operation authority. Retain previous public revisions for bounded recovery only subject to policy, and prune after dependency and recovery review. Stale tab, missing chunk and incompatibility trigger controlled Core fallback with no retry loop or unsafe replay. Cache generation proof, old tab behavior and recovery remain DEC-014 tests. See [publication](FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md) and [recovery](FRONTEND_ERROR_HANDLING_AND_RECOVERY.md).

### D-11 — Generation and cache coordination

```mermaid
flowchart LR
 Files[Verified full artifact revision] --> Commit[Publish matching registry generation]
 Commit --> Resolve[Current authorized page descriptor]
 Stale[Old tab or cache revision] --> Compare[Compare current generation]
 Compare --> Resolve
 Compare -. unavailable .-> Safe[Bounded Core recovery]
```
