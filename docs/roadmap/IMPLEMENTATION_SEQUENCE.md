# Dependency-Ordered Waves

Waves indicate precedence only, never authorization, duration or permission for parallel work.

| Wave | Tasks |
|---|---|
| 1 | ENV-01 |
| 2 | PRE-01 |
| 3 | PRE-02 |
| 4 | PRE-03 |
| 5 | PSD-010, DES-02, DES-03, SEC-01 |
| 6 | PSD-011, PSD-012, PL-D02, LIC-D |
| 7 | GH-01, GH-03, PSD-013, DES-01, LIC-I, OPS-01 |
| 8 | GH-02, DB-01, UI-01, PL-D01 |
| 9 | GH-04, CORE-01, PL-D03, PLAN-PV, POC-PREP, CRUD-D, OPS-02 |
| 10 | GH-05, GH-06, CORE-02 |
| 11 | CORE-03 |
| 12 | CORE-04 |
| 13 | CORE-05 |
| 14 | V-CORE |
| 15 | UI-02, PL-01 |
| 16 | UI-03, PL-02 |
| 17 | PL-03 |
| 18 | PL-04, PL-05, PL-06, POC-RUN |
| 19 | V-PLUGIN, POC-DEC, CRUD-B, LIC-V, MOD-01 |
| 20 | SPA-EXT, ENT-01, MOD-02, MOD-03, API-01 |
| 21 | CRUD-F, V-LIC, HOST-01 |
| 22 | V-CRUD |
| 23 | BR-01 |
| 24 | BR-02 |
| 25 | V-BR |
| 26 | SEC-REL |
| 27 | REL-01 |
| 28 | PUB-D |
| 29 | PUB-01 |
| 30 | REL-L |

Recompute dependencies when optional conditions become applicable or scope changes. Unsafe or missing evidence holds downstream tasks. Read [dependencies](TASK_DEPENDENCY_MATRIX.md) and [quality gates](QUALITY_GATES_AND_DEFINITION_OF_DONE.md).
