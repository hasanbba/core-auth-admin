# Dynamic Plugin Frontend Architecture

Target under DEC-014: install independent compatible precompiled plugin frontend artifacts without rebuilding Core for every plugin. PC-02 validated registry discovery, PC-06 owner routes and PC-17 page and asset contribution combine behind server authority. A stable owner-qualified page descriptor and registered asset revision are projected only when eligible. Disabled, incompatible, uninstalled or dependency-unavailable pages get a safe Core response. Technically active but commercially unavailable pages allow only separately authorized management. No candidate is proven or selected.

| Candidate | Benefit | Trade-off and evidence needed |
|---|---|---|
| Precompiled ESM entries with validated asset manifest | Portable independent distributions | Verify common Vue/SDK identity, chunk graph, CSP and Inertia resolution |
| Controlled runtime module registration | Late registration and registry coordination | Verify artifact authentication, initialization order, memory cleanup and stale generations |
| Governed import-map or shared dependency resolution | Host can supply a single compatible runtime | Verify browser/build support, CSP, in-flight version changes and deterministic shared resolution |
| Core build-time registration | Single bundle resolution and dependency control | Requires Core rebuild per contribution; violates independent target when used as default; owner review required for revised target |

Compare compiled production artifacts rather than dev-server behavior. Verify compatible plugins A and B and isolated updates. Registry publication is separate from business execution. Resolve only opaque allowlisted asset references; reject undeclared modules, unsafe origins, collisions and unknown entry types. See [PoC](DYNAMIC_FRONTEND_POC_SPECIFICATION.md) and [asset manifest](FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md).

### D-07 — Dynamic page discovery

```mermaid
flowchart LR
 Registry[Validated registry generation] --> Eligible[Filter eligible PC-17 contribution]
 Eligible --> Policy[Server rechecks route and resource]
 Policy --> Descriptor[Owner-qualified descriptor]
```
### D-08 — Independent frontend distribution candidate

```mermaid
flowchart LR
 Core[Existing Core build identity] --> Browser[Persistent administration shell]
 Build[Independent plugin production build] --> Publish[Verified plugin artifacts]
 Publish -. unproven resolver seam .-> Browser
```
