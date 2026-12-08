# Database Implementation Plan

Preserve 38 proposed tables and 188 proposed columns and DEC-028/029 directions. DES-01 is the exact schema gate before DB-01. Verify owner namespaces, canonical collation, numeric/time precision, FK targets, constraints, conditional release scope and actual MariaDB/MySQL engine behavior. The proposal is not deployable approval.

PL-D03 evaluates existing proposed persistence before DB-A01 lifecycle checkpoint, DB-A02 provenance/snapshots and DB-A03 reconciliation changes. All remain proposed. A separately authorized amendment is required before changes to the accepted design. Use isolated app/test connections with exact target guards and verified backup and recovery plans. Order Core foundations before independent plugin migrations. Reproduce migration ledger and forward/recovery paths and preserve ordinary uninstall data; no universal multi-system transaction assumed.

| PSD-005 protocol | Planning owner and verification |
|---|---|
| TX-01 | CORE-01 and V-CORE canonical claim/release race |
| TX-02–03 | CORE-03, CORE-04 and V-CORE protected authority and committed revocation |
| TX-04 | PL-01, V-PLUGIN registry/dependency transitions |
| TX-05–06 | LIC-V, V-LIC replacement, expiry and scheduled validity |
| TX-07 | ENT-01, V-LIC exact quota, reversal and duplicate operation |
| TX-08–10 | BR-01, BR-02 and V-BR moves, capacity and code changes |
| TX-11 | PL-05, V-PLUGIN guarded purge and retention |
| TX-12 | PL-04, V-PLUGIN failure, restore and independent migration evidence |
| TX-13 | PL-06, V-CRUD published metadata and version integrity |

Verify two independent isolated connections and actual committed/rolled-back state, ownership, lifecycle/availability, redacted audit and failed checks. No migration or database action executed.

### D-09 — Physical approval and migration

```mermaid
flowchart LR
 PSD_012[PSD-012] --> DES_01[DES-01]
 DES_01[DES-01] --> DB_01[DB-01]
 DES_01[DES-01] --> PL_D03[PL-D03]
 DB_01[DB-01] --> CORE_01[CORE-01]
```

### D-07 — Authentication and authorization dependencies

```mermaid
flowchart LR
 DES_02[DES-02] --> DB_01[DB-01]
 DB_01[DB-01] --> CORE_01[CORE-01]
 CORE_01[CORE-01] --> CORE_02[CORE-02]
 CORE_02[CORE-02] --> CORE_03[CORE-03]
 CORE_03[CORE-03] --> CORE_04[CORE-04]
```
