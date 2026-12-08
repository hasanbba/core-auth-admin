# Licensing and Entitlements Integration

Core License Management verifies authentic developer-issued terms and owns activation application. Authorized client administrators may apply, renew or replace, never issue or alter commercial terms. Developer issuer controls private material and client verifier has verification authority only. Asymmetric signatures remain proposed, with no mandatory online service. Offline time, revocation and cross-installation replay limitations remain open.

Apply the approved DEC-027 cardinality and DEC-028 dedicated selection direction: one effective license per plugin per installation with multiple historical records. Selection alone is not validity. Retain provenance, verification, expiry, replacement, scheduled and historical information. Use ordered locking under DEC-029 and atomically validate ownership, revision and applicability. Replays are handled according to the approved delivery model; no global acceptance guarantee is assumed. Expiry withdraws only affected ordinary use and preserves installed files, data, history and authorized recovery/renewal. Recheck required dependent capabilities. No per-branch commercial license requirement.

Feature definitions are registered dynamically by compatible owners under stable versioned identifiers. Optional restrictions apply only where configured and justified. Preserve disabled versus enabled-empty for extra plugin lists. A required license with missing evidence or an unavailable required definition fails safely. Apply qualitative and quantitative restrictions independently of permission and scope. For mutation, recheck current selection and atomically enforce applicable usage under ordered owner locks and idempotent evidence. Distinguish branch-local active direct membership capacity from commercial quota. Neither can relax the other.

## Unified eligibility result

Return a decision appropriate to the operation, with internal typed reasons and a redacted operator-facing summary. Check each applicable dimension: installed, trusted, registry consistent, technically enabled, runtime compatible, required dependencies available, migrations complete, required license valid, required definitions available, restrictions satisfied, user/service authorized and resource scope satisfied. Suggested reason categories: PACKAGE, TRUST, REGISTRY, TECHNICAL_STATE, COMPATIBILITY, DEPENDENCY, MIGRATION, LICENSE, DEFINITION, RESTRICTION, AUTHORITY and SCOPE. Management and recovery apply their own explicit requirements rather than requiring ordinary business eligibility. Avoid stale authorization/entitlement results and never expose secrets, license payload or unrelated resource existence.

```mermaid
sequenceDiagram
 participant Client
 participant Verifier
 participant History
 Client->>Verifier: Apply authorized issuer artifact
 Verifier->>Verifier: Check trust scope time and authority
 Verifier->>History: Atomically preserve history and replace selection
 History-->>Client: Redacted outcome and effective status
```
```mermaid
flowchart TD
 Request[Ordinary plugin operation] --> Technical{Package registry runtime dependencies and migration pass}
 Technical -->|Yes| Terms{Applicable license and restrictions pass}
 Terms -->|Yes| Auth{Current actor and scope pass}
 Auth -->|Yes| Execute[Execute owned operation]
 Technical -->|No| Deny[Safe categorized denial]
 Terms -->|No| Deny
 Auth -->|No| Deny
```
```mermaid
flowchart LR
 Definitions[Eligible versioned definitions] --> Values[Validate authenticated or local optional values]
 Values --> Policy[Evaluate applicable gates separately]
 Policy --> Usage[Atomic authorized quota use]
 Policy -. missing required definition .-> Deny[Safe denial and retained history]
```


## F-01 commercial eligibility matrix

Installation, package validity, administrative intent, technical activation, compatibility, required dependencies, migrations, registry consistency, commercial applicability and validity, entitlement eligibility, actor authorization, resource scope and operation policy remain separate. Management, inspection, renewal, withdrawal and recovery use their own server policies. Expiry leaves technical intent, installation, business data, history, unrelated plugins and Core administration intact.

| Technical state | Commercial condition | Ordinary operation |
|---|---|---|
| Inactive | Valid license | Blocked |
| Active | Valid license | Subject to remaining applicable checks |
| Active | Required license missing | Blocked |
| Active | Required license expired | Blocked |
| Active | Required license invalid | Blocked |
| Active | Required license unverifiable | Blocked safely |
| Active | Licensing not required | Subject to remaining applicable checks |
| Uninstalled | Valid license | Blocked |

This matrix illustrates only two dimensions. Authorized registration may load eligible trusted wiring but does not establish ordinary execution authority.
