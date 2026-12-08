# Dependency and Compatibility Architecture

Compare package version, manifest schema, Core application/API, extension contract versions, database migration revision and frontend asset version separately. Validate PHP version/extensions, database capability and version, host execution/storage constraints and frontend contract requirement where used. Prefer semantic versioning for package and API contracts, with explicit constraints and pre-release handling. No support ranges are approved from architecture alone.

| ID | Validation category | Outcome |
|---|---|---|
| DV-01 | Missing required node | Block affected activation and explain missing target. |
| DV-02 | Incompatible package or Core/API range | Reject target plan, identify the unsatisfied constraint. |
| DV-03 | Required or participating optional cycle | Reject cyclic plan; an omitted optional edge requires documented safe degradation. |
| DV-04 | Declared conflict or process symbol collision | Reject concurrent eligibility pending authorized remediation. |
| DV-05 | Transitive dependencies | Recompute complete prospective graph and topological order. |
| DV-06 | Optional unavailable dependency | Omit only the optional capability; preserve every unrelated check. |
| DV-07 | Update, disable or uninstall impact | Assess reverse dependencies and obtain authorized compatible remediation. |
| DV-08 | Commercial expiry of required capability | Withdraw affected ordinary capability while keeping installation, history and authorized recovery distinct. |

Resolve deterministically from the trusted installed and selected candidate snapshot. Topologically order dependency-first activation/migration, reverse order for authorized withdrawal where required. Revalidate before commit and record identifiers, versions and constraint reasons. Never silently install, enable or buy a dependency. Branch-independent, optionally branch-aware and explicitly branch-dependent are supported integration patterns.

```mermaid
flowchart LR
 Declarations[Trusted declarations] --> Graph[Prospective versioned dependency graph]
 Graph --> Checks[Check cycles conflicts ranges and required targets]
 Checks --> Order[Deterministic dependency-first plan]
 Checks -. blocked .-> Evidence[Redacted administrator explanation]
 Order --> Revalidate[Revalidate at approved transition]
```
