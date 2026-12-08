# Error Handling, Lifecycle and Recovery

Provide a Core-owned accessible unavailable/error surface without the affected plugin bundle. Separate session expiry, CSRF rejection, forbidden/no accessible resource, field validation, write conflict, transient network, stale generation, incompatible descriptor, missing artifact, withdrawn operation and licensed unavailability. Use safe and non-enumerating messages with correlation references, no secrets, and action choices consistent with operator authority. Authorization denial does not trigger endless reload. Use at most a bounded read retry or controlled refresh on detected stale asset metadata; never retry unsafe writes without an explicit idempotent owner contract.

Deactivation and uninstall withdraw ordinary route and registry eligibility before removing artifacts and retain data per approved policy. On an open tab, refresh the shell and show safe Core fallback; subsequent stale requests are denied. For update, keep affected dispatch unavailable until coherent server/metadata/static generations verify. Verified recovery restores coherent technical publication and reruns ordinary gates; it does not restore commercial validity by implication. Missing or incompatible chunk falls back safely, not to unregistered executable assets or mandatory Core rebuild. Authorized operator recovery retains evidence with no normal user exposure. See LT-04/06/09, FR-SPA-006 and [asset versions](FRONTEND_ASSET_VERSIONING_AND_CACHE.md).

### D-18 — Deactivation and open tabs

```mermaid
flowchart LR
 Withdraw[Withdraw authoritative ordinary dispatch] --> Old[Open stale plugin tab]
 Old --> Deny[Reject next obsolete operation]
 Deny --> Shell[Core unavailable surface and updated menu]
```
### D-19 — Plugin update and frontend recovery

```mermaid
flowchart LR
 Stage[Stage verified replacement] --> Pause[Hold affected ordinary use]
 Pause --> Verify{Files metadata and process verify}
 Verify -->|yes| Publish[Publish coherent generation and rerun gates]
 Verify -->|no| Repair[Approved recovery and keep unavailable]
 Repair --> Verify
```
### D-20 — Missing asset fallback

```mermaid
flowchart LR
 Error[Missing chunk or incompatible revision] --> Retry[Bounded authorized read refresh]
 Retry -->|still unavailable| Safe[Core fallback without plugin assets]
 Retry -->|coherent and eligible| Render[Render verified page]
```
