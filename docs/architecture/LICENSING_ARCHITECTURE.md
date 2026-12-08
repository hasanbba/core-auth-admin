# Commercial Plugin Licensing Architecture

The owner approved generic commercial licensing under Core License Management. The licensed product is a plugin entitlement within a client installation. Branch Management is optional and may itself be licensed. Its branch lifecycle, capacity and optional local policies remain separate. Core works without the optional plugin or its licensing policy.

## Trust, applicability and flow

The authorized developer issuer selects an eligible plugin from trusted dynamic metadata, identifies applicable client scope, sets authorized validity and optional registered restrictions, and records issuance or renewal. The client operator can enter or import a license and view status, time bounds and applicable limits. Core verifies authenticity, applicability, binding and effective validity, then records the activation outcome. Client operators cannot change authenticated terms or issue their own renewals. Issuer and client have independent ownership and need no shared database or live issuer access to the client database.

A plugin with no trusted licensing requirement needs no license entry or commercial expiry. Missing, invalid, expired and unavailable required checks deny affected operations safely. Package authenticity, installation, technical activation, dependency availability, compatibility, commercial validity, applicable restrictions, resource scope and user authority remain distinct checks. A commercial license cannot install or authorize a plugin or replace compatibility checks.

Optional entitlement definitions use stable owner-qualified identifiers from the registry. Omitted optional dimensions impose no extra restriction. Selecting the product is distinct from an optional additional eligible plugin restriction. Disabled means no allowlist selection or maintenance for new compatible plugins. Enabled-empty is restrictive. Local settings cannot weaken trusted commercial terms. Quota application and authorized remediation must account for both commercial and branch-local limits.

```mermaid
flowchart LR
 subgraph Issuer[Authorized developer environment]
 Catalog[Trusted product and feature catalog] --> Issue[Authorize issuance or renewal]
 end
 Issue --> Delivery[Approved delivery channel pending design]
 subgraph Client[Independent client installation]
 Delivery --> Entry[Authorized client entry or import]
 Entry --> Verify[Verify authenticity applicability and effective validity]
 Verify --> Record[Record outcome and effective entitlement]
 end
```

```mermaid
flowchart TD
 Request[Plugin operation] --> Runtime{Technically eligible and dependencies available}
 Runtime -->|Yes| Required{Trusted license requirement applies}
 Runtime -->|No| Deny[Safe denial]
 Required -->|No| Policy{Applicable scope and user authority pass}
 Required -->|Yes| Valid{Applicable license valid and required restrictions pass}
 Valid -->|Yes| Policy
 Valid -->|No| Deny
 Policy -->|Yes| Use[Perform owner operation]
 Policy -->|No| Deny
```

## Effective lifetime, expiry and renewal

Distinguish issuance, application deadline if applicable, actual activation, effective start, effective expiry and renewal. Support scheduled and successful-activation-relative starts. Issuance alone does not start duration unless a fixed term explicitly provides it. The owner approved one effective commercial license per plugin and client installation with multiple historical records in PSD-005. Initial stacking is excluded. Renewal precedence remains pending.

Expiry blocks affected ordinary operations and safely limits required dependents. Existing data, package installation, unrelated functionality, audit evidence and authorized status, renewal and recovery access are preserved. Authorized renewal, extension or replacement should apply without reinstall and retain validity history. Detailed grace, historical reads and exports, background jobs, privileged recovery, and quota downgrade remain open.

```mermaid
flowchart LR
 Start[Verified activation or scheduled start] --> Effective[Effective licensed operations]
 Effective --> Expiry[Applicable expiry]
 Expiry --> Recover[Preserve data and authorized recovery]
 Recover --> Renewal[Apply authentic authorized renewal]
 Renewal --> Start
```

## Technical alternatives and limits

| Model | Advantages | Trade-offs |
|---|---|---|
| Self-contained signed artifact | Local verification and reduced service dependency, suitable for evaluating shared hosting | Longer import artifact, clock and restoration risk, limited offline revocation and global replay coordination |
| Opaque code with authorized lookup | Shorter entry and potential coordinated redemption and revocation | Service uptime, connectivity, privacy, recovery and operating costs. The code does not independently carry arbitrary authenticated terms |
| Hybrid local verification and optional online provisioning | Local operation with optional reconciliation | Additional workflows, binding and state reconciliation, recovery and operational complexity |

Recommend evaluating asymmetric signatures. Private signing material remains with the issuer and outside ordinary client installations and databases. Verification material cannot issue licenses. Authenticate relevant license identity, issuer, product, validity, start policy, binding, entitlement data, version and key reference as appropriate. Exact algorithms, key sizes, serialization, encoding, length, rotation, distribution and revocation protocol require approval. No mandatory remote service is selected.

Evaluate minimal client or installation identity, domain changes, hosting migration, backup restore, transfer and development/staging. A domain alone is insufficient as an assumed binding. Assess privacy and avoid unnecessary fingerprint data. Distinguish local replay and duplicate handling from cross-installation coordination. Offline verification cannot guarantee global single-use, trusted time, offline revocation or activation-relative time across resets and restores. Full control of PHP, storage and runtime can allow local tampering. Signatures support authenticity and integrity under correctly enforced verification. They do not establish tamper-proof licensing or isolation from trusted code. Hidden access, disabling and unauthorized data collection are excluded.

## Conceptual data design and release gate

Potential **issuer-owned information** includes license and product identity, issuing authority, client or installation reference, authorized terms, validity and optional values, issuance and renewal/replacement history and signing key reference. Potential **client-owned information** includes received reference, verified product metadata, verification outcome, activation history, validity, effective restrictions, usage evidence and audit links. These are ownership categories. Issuer topology, exact binding, signing material custody and license persistence are pending design.

Before licensed distribution, validate issuance authority, authentic and wrong-scope verification, invalid and expired denial, renewal, data and recovery preservation, absent optional restrictions, unavailable dependencies, and time/replay behavior for the approved delivery model. Plugin update recovery, DEC-014, the repository HTTP exposure gate and cPanel evidence remain independent gates. See the [Core SRS](../SRS.md) and [open decisions](../OPEN_REQUIREMENTS_DECISIONS.md).

See the [database licensing model](../database/LICENSING_DATA_MODEL.md) for the proposed selection relationship. Asymmetric signatures remain proposed.
