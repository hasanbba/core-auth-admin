# Plugin, SPA and CRUD Implementation Plan

Set detailed manifest fields, version compatibility, namespace, schema validation and 28 PC contracts under PL-D01. Resolve publisher trust before PL-02. Stage privately, bind operator approval to immutable bytes and target, reject unsafe archive paths/links/collisions/resource limits and never execute untrusted inspection input. Registry is dynamic, trusted bootstrap deliberately scoped; trusted PHP and JS share runtime authority. Diagnose conflicts and required dependency loss safely; temporarily hold unsafe operations. Preserve all 12 transitions and eight views. Installation is inactive first; technical activation does not imply commercial eligibility. Deactivation withdraws next dispatch, routes and jobs; historical data remains. Recovery is tested before update; retained uninstall/reinstall and separately authorized purge are distinct.

POC-PREP evaluates precompiled entry plus validated manifest, controlled runtime registration, governed import mapping and Core-build fallback tradeoffs. Evaluate Vue sharing, duplicate runtime, Inertia, CSP, CSS, case-sensitive static serving, browser/worker state and recovery. **DEC-014 pending; all 52 scenarios NOT EXECUTED.** POC-RUN is separately authorized with independently compiled synthetic A/B/A2, production-like serving, exact before/after Core hashes and recorded failures. Partial/fail blocks POC-DEC and dependent production use. No mechanism, arbitrary import or required Core rebuild selected. After approval SPA-EXT publishes coherent public-only artifacts under Core authority and safe fallback. Ordinary navigation must remain Inertia.

CRUD-D defines validated owner resources, fields/actions and negative cases. CRUD-B owns authorization, scope, constraints, audit and safe query/mutation. CRUD-F presents accessible shared tables, forms and confirmed state. No PHP/JS/SQL executable metadata. V-CRUD verifies extensibility with Branch absent, direct denies and compatibility. Core foundation shell, dashboard/settings and the shared catalogue have independent tasks; dynamic loading is gated separately.

### D-10 — Plugin engine

```mermaid
flowchart LR
 PL_D01[PL-D01] --> PL_01[PL-01]
 PL_D02[PL-D02] --> PL_02[PL-02]
 PL_01[PL-01] --> PL_02[PL-02]
 PL_02[PL-02] --> PL_03[PL-03]
```

### D-11 — Plugin lifecycle

```mermaid
flowchart LR
 PL_03[PL-03] --> PL_04[PL-04]
 PL_03[PL-03] --> PL_05[PL-05]
 PL_03[PL-03] --> PL_06[PL-06]
 PL_04[PL-04] --> V_PLUGIN[V-PLUGIN]
 PL_05[PL-05] --> V_PLUGIN[V-PLUGIN]
 PL_06[PL-06] --> V_PLUGIN[V-PLUGIN]
```

### D-12 — DEC-014 preparation and decision

```mermaid
flowchart LR
 POC_PREP[POC-PREP] --> POC_RUN[POC-RUN]
 PL_03[PL-03] --> POC_RUN[POC-RUN]
 POC_RUN[POC-RUN] --> POC_DEC[POC-DEC]
```

### D-13 — Dynamic frontend integration

```mermaid
flowchart LR
 POC_DEC[POC-DEC] --> SPA_EXT[SPA-EXT]
 PL_06[PL-06] --> SPA_EXT[SPA-EXT]
 UI_02[UI-02] --> SPA_EXT[SPA-EXT]
```

### D-14 — Reusable CRUD

```mermaid
flowchart LR
 CRUD_D[CRUD-D] --> CRUD_B[CRUD-B]
 CRUD_B[CRUD-B] --> CRUD_F[CRUD-F]
 SPA_EXT[SPA-EXT] --> CRUD_F[CRUD-F]
 CRUD_F[CRUD-F] --> V_CRUD[V-CRUD]
```

### D-08 — Administration foundation

```mermaid
flowchart LR
 PSD_013[PSD-013] --> UI_01[UI-01]
 UI_01[UI-01] --> UI_02[UI-02]
 V_CORE[V-CORE] --> UI_02[UI-02]
 UI_02[UI-02] --> UI_03[UI-03]
```
