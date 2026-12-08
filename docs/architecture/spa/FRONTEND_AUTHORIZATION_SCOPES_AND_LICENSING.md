# Authorization, Scopes and Licensing Presentation

Core projects action availability and safe reason categories without exposing authorization graph, protected IDs or license terms. Controls are hints from PC-07/08 and PC-18/19. A server operation must match permission and resource scope within the same current assignment after committed revocation. Recheck target resource and eligibility in lists, detail, export, mutations and async actions. Once fresh server state denies, invalidate stale page affordances and offer an authorized refresh.

Use a generic scope selector with owner-defined labels and opaque permitted choices. The server recomputes available context and checks any submitted scope against the operation and authoritative resource. An optional unavailable provider removes just its optional UI. A missing required provider denies that path safely. Branch selection is only a feature-local presentation where applicable.

Show technical and commercial statuses separately. One effective license per plugin and installation with multiple historical records is the approved model; show effective dates/status and only authorized history. Required missing, expired, invalid or unverifiable licenses block ordinary operations. Unlicensed applicability adds no extra check. Authorized Core-managed renewal and recovery stay available. Optional entitlements are typed bounded presentation based on server results; enabled-empty differs from unrestricted. Never expose issuer signing material, reusable license payload or client-side entitlement authority. Delivery, time trust and renewal policy remain open. Tests include stale grants, unauthorized scope changes, missing definition and licensed/unlicensed recovery.

### D-13 — Presentation and backend enforcement

```mermaid
flowchart LR
 Flags[Server-derived presentation flags] --> UI[Show or disable affordance]
 UI --> Request[Request may still arrive directly]
 Request --> Check[Server same-assignment and resource checks]
```
### D-14 — Generic scope selection

```mermaid
flowchart LR
 Provider[Eligible owner scope provider] --> Choices[Server projects authorized choices]
 Choices --> Select[User requests scope]
 Select --> Validate[Server validates target and current grant]
```
### D-15 — Commercial eligibility presentation

```mermaid
flowchart LR
 State[Technical state] --> Panel[Core safe status summary]
 Terms[Effective commercial status] --> Panel
 Panel --> Manage[Separately authorized renewal or recovery]
```
