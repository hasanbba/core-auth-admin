# Dynamic Menu and Navigation

PC-02 and PC-09 publish owner-qualified menu entries with stable ID, authorized route reference, label key, optional icon from a controlled set, parent and deterministic order. Core retains primary navigation and shell authority. Validate duplicate keys, missing parent, cycle, depth and invalid route before publishing. A rejected entry or optional subtree is omitted with redacted operator diagnostics; no invalid route receives link authority. Filter eligible plugin contributions against current server-derived presentation flags. Both direct links and actions must still enforce server policy.

On lifecycle, scope or permission changes re-evaluate menu projection using current generation, withdraw affected entries and maintain safe fallback. Support collapsible responsive navigation, active route indication, focus and keyboard access. Store only presentation preferences and eligible projection. Verify menu discovery, fallback with zero plugins, cyclic input, deactivation and rejection of stale direct routes. Ordering and maximum depth remain policy choices. See [Inertia](INERTIA_NAVIGATION_AND_PAGE_RESOLUTION.md) and [authorization](FRONTEND_AUTHORIZATION_SCOPES_AND_LICENSING.md).

### D-12 — Dynamic menu flow

```mermaid
flowchart LR
 Contributions[Declared namespaced menu contributions] --> Validate[Validate tree and route association]
 Validate --> Project[Project eligible permission-aware links]
 Project --> Shell[Core shell menu]
 Shell --> Route[Server-authorized route check]
```
