# PSD Integrated Threat Model

Purpose: documentation-level F-04 and SPA-F03 expansion across owner boundaries. Use qualitative STRIDE categories plus business abuse, concurrency, supply chain, operational error and recoverability. Identify assets, actor, preconditions, boundary, effect, current design, additional controls, residuals, owner and future evidence. Prioritize Critical for plausible loss of a privileged boundary or severe irreversible impact, High for meaningful scoped compromise or unavailability, and Medium for bounded degradation or evidence risk. Likelihood is conditional on prerequisite and control failure; no measured probability, numerical score or security certification is claimed.

140 mandatory scenarios map to individual records. Two historical plugin-specific scenarios, publisher impersonation and dependency confusion, supplement coverage. Preserve PT-01–15 exactly; other scenarios use distinct identifiers. The grouped SPA categories map to detailed records for browser injection and URLs, stale authority and CSRF, asset integrity/import and CSP, and sensitive history/storage; additional mandatory frontend cases have separate records. Control documented is independent of implemented, technically verified and owner-accepted risk.

## Design diagrams and coverage map

Each SD identifier directly covers the corresponding required numbered subject. These are intended control boundaries. They neither depict an implemented runtime nor settle unapproved trust, provider or cryptographic mechanisms.

### SD-01 — Overall application trust

```mermaid
flowchart LR
 A[Browser and trusted contributions] --> B[Laravel enforces authority]
 B --> C[Owner services and private data]
```

### SD-02 — Secure request processing

```mermaid
flowchart LR
 A[Untrusted request] --> B[Validate session input and current policy]
 B --> C[Authorized owner operation or safe denial]
```

### SD-03 — Authentication and session lifecycle

```mermaid
flowchart LR
 A[Submitted disjoint identifier] --> B[Verify active account and regenerate session]
 B --> C[Current session or generic rejection]
```

### SD-04 — Assignment-bound authorization

```mermaid
flowchart LR
 A[Actor and resource request] --> B[Match capability and scope on same active assignment]
 B --> C[Allow only if all applicable gates pass]
```

### SD-05 — Protected administrator continuity

```mermaid
flowchart LR
 A[Proposed privileged change] --> B[Lock authoritative guard and reevaluate]
 B --> C[Commit or preserve last effective administrator]
```

### SD-06 — Resource scope enforcement

```mermaid
flowchart LR
 A[Owned resource reference] --> B[Resolve approved current provider and policy]
 B --> C[Scope match or deny required unavailable provider]
```

### SD-07 — Secure CRUD operation

```mermaid
flowchart LR
 A[Validated input and eligible action] --> B[Current resource authority and owner invariant]
 B --> C[Commit authorized data and redacted audit]
```

### SD-08 — Database transaction and locking

```mermaid
flowchart LR
 A[Owner operation plan] --> B[Ordered stable locks and authoritative recheck]
 B --> C[Atomic outcomes or safe failure]
```

### SD-09 — Plugin package trust

```mermaid
flowchart LR
 A[Independent publisher artifact] --> B[Validate approved provenance and inventory]
 B --> C[Private eligible candidate or quarantine]
```

### SD-10 — Archive validation and staging

```mermaid
flowchart LR
 A[Untrusted transport] --> B[Bound size paths and entries in private staging]
 B --> C[Verified content only reaches preview]
```

### SD-11 — Lifecycle security checkpoints

```mermaid
flowchart LR
 A[Digest-bound authorized plan] --> B[Checkpoint files registry and migration state]
 B --> C[Verified eligibility or unavailable state]
```

### SD-12 — Plugin update and recovery

```mermaid
flowchart LR
 A[Approved affected plugin update] --> B[Verify tested recovery then stage and check]
 B --> C[Resume only after coherent verification]
```

### SD-13 — Developer issuer and client verifier

```mermaid
flowchart LR
 A[Authorized developer issuer private trust] --> B[Protected delivery with mechanism pending]
 B --> C[Client verifies and cannot issue]
```

### SD-14 — Commercial eligibility

```mermaid
flowchart LR
 A[Current technical state and license applicability] --> B[Verify effective trusted terms where required]
 B --> C[Ordinary availability or separate authorized recovery]
```

### SD-15 — Dynamic entitlements

```mermaid
flowchart LR
 A[Versioned owner definition and selected terms] --> B[Check optional mode and atomic usage]
 B --> C[Allow within scope or safe denial]
```

### SD-16 — Frontend asset trust

```mermaid
flowchart LR
 A[Trusted private package inventory] --> B[Validate declared compiled immutable revision]
 B --> C[Public allowed assets only]
```

### SD-17 — Stale browser revalidation

```mermaid
flowchart LR
 A[Old browser view or process generation] --> B[Server reevaluates current authority]
 B --> C[Reject obsolete decision or authorized dispatch]
```

### SD-18 — Sensitive data and secrets

```mermaid
flowchart LR
 A[Restricted owner data and secrets] --> B[Protected config and redacted projections]
 B --> C[Browser and logs receive minimal approved data]
```

### SD-19 — Audit and operational logging

```mermaid
flowchart LR
 A[Privileged or operational event] --> B[Attribute and redact through separate writers]
 B --> C[Protected audit and limited diagnostics]
```

### SD-20 — Public and private deployment

```mermaid
flowchart LR
 A[Approved static output] --> B[Verify intended and alternate HTTP exposure gates]
 B --> C[Private source and backups denied]
```

### SD-21 — Backup and recovery boundary

```mermaid
flowchart LR
 A[Approved scoped backup evidence] --> B[Restore in isolated authorized target]
 B --> C[Validate coherent state before enablement]
```

### SD-22 — Threat modelling and risk treatment

```mermaid
flowchart LR
 A[Identify asset actor and boundary] --> B[Document scenario control residual and evidence]
 B --> C[Owner review and separately authorized verification]
```

### SD-23 — Quality gates

```mermaid
flowchart LR
 A[Proposed change and source evidence] --> B[Review negative paths scope and technical gates]
 B --> C[Release only with required approvals and evidence]
```

### SD-24 — Ready and Done criteria

```mermaid
flowchart LR
 A[Authorized scoped task and readiness checks] --> B[Implement only within approved boundary]
 B --> C[Review evidence limitations and downstream handoff]
```

Related: [assets and boundaries](PROTECTED_ASSETS_AND_TRUST_BOUNDARIES.md), [scenario register](THREAT_SCENARIO_REGISTER.md), [control and evidence matrix](SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md), [risks](SECURITY_RISK_REGISTER.md). Mermaid source blocks are documentation; no parser or renderer result is claimed.
