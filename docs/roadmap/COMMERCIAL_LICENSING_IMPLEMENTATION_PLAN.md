# Commercial Licensing and Entitlements Plan

LIC-D is a distinct owner policy decision for issuer trust, key custody, artifact serialization, exact verification, license binding and transfer, clocks, offline replay, renewals/replacement/expiry, revocation, allowed grace and authorized recovery. Asymmetric signatures remain proposed, with no mandatory remote service or hidden developer access. Self-hosted tampering and offline rollback cannot be universally prevented.

LIC-I is an authorized developer-side issuance boundary. Protect issuer private material outside ordinary clients. LIC-V verifies issued client evidence and enforces one effective selection per plugin/installation and multiple historical records. Dedicated selection does not imply current valid grant. Evaluate applicability, trust, time, scope and actor. Neither the client nor local policies can self-issue, extend or waive commercial terms. Expired required license denies affected ordinary use, preserving data, technical intent and separately authorized renewal/recovery.

ENT-01 uses owner-qualified dynamic definitions, distinguishes optional absent, enabled-empty and required unavailable, and applies each gate independently of authorization and Branch-local limits. Transactionally verify current eligible selection and usage, lock consistently, record idempotency and deny unknown required providers. V-LIC requires synthetic negative clock and replay evidence, concurrency, recovery and policy-specific evidence before any licensed distribution. Branch is optional and conditionally licensed, never per-branch by default.

### D-15 — Developer and client licensing

```mermaid
flowchart LR
 LIC_D[LIC-D] --> LIC_I[LIC-I]
 LIC_D[LIC-D] --> LIC_V[LIC-V]
 LIC_I[LIC-I] --> V_LIC[V-LIC]
 LIC_V[LIC-V] --> V_LIC[V-LIC]
```

### D-16 — Dynamic entitlements

```mermaid
flowchart LR
 LIC_V[LIC-V] --> ENT_01[ENT-01]
 CRUD_B[CRUD-B] --> ENT_01[ENT-01]
 ENT_01[ENT-01] --> V_LIC[V-LIC]
```

### D-17 — Branch Management integration

```mermaid
flowchart LR
 V_CRUD[V-CRUD] --> BR_01[BR-01]
 BR_01[BR-01] --> BR_02[BR-02]
 BR_02[BR-02] --> V_BR[V-BR]
 V_PLUGIN[V-PLUGIN] --> V_BR[V-BR]
```
