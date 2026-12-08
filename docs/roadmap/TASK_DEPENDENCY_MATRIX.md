# Task Dependency Matrix

Hard predecessors must be accepted before an applicable consumer is authorized. Conditional edges activate only under the written trigger. Global owner acceptance of PSD-009 and separate scoped authorization precede execution. Optional remote integration cannot block ordinary local development.

| Task | Hard predecessors | Conditional prerequisites and trigger | Direct hard consumers |
|---|---|---|---|
| ENV-01 | — | — | PRE-01 |
| PRE-01 | ENV-01 | — | PRE-02, PRE-03 |
| PRE-02 | PRE-01 | — | PRE-03, PSD-012, PL-02, POC-RUN |
| PRE-03 | PRE-01, PRE-02 | — | PSD-010, DES-02, DES-03, SEC-01 |
| PSD-010 | PRE-03 | — | PSD-011, PSD-012 |
| PSD-011 | PSD-010 | — | GH-01, GH-03 |
| GH-01 | PSD-011 | — | GH-02 |
| GH-02 | GH-01 | — | GH-04 |
| GH-03 | PSD-011 | — | GH-04 |
| GH-04 | GH-02, GH-03 | — | GH-05, GH-06 |
| GH-05 | GH-04 | — | — |
| GH-06 | GH-04 | — | — |
| PSD-012 | PSD-010, PRE-02 | PSD-011: When owner chooses a version-controlled baseline before local config | PSD-013, DES-01, OPS-01 |
| PSD-013 | PSD-012 | — | UI-01, POC-PREP |
| DES-01 | PSD-012 | — | DB-01, PL-D01, PL-D03, BR-01 |
| DES-02 | PRE-03 | — | DB-01 |
| DES-03 | PRE-03 | — | DB-01, CORE-03, LIC-D |
| SEC-01 | PRE-03 | — | DB-01, PL-D01, PL-D02, LIC-D, OPS-01 |
| DB-01 | DES-01, DES-02, DES-03, SEC-01 | — | CORE-01, LIC-V, OPS-02 |
| CORE-01 | DB-01 | — | CORE-02 |
| CORE-02 | CORE-01 | — | CORE-03 |
| CORE-03 | CORE-02, DES-03 | — | CORE-04 |
| CORE-04 | CORE-03 | — | CORE-05 |
| CORE-05 | CORE-04 | — | V-CORE |
| V-CORE | CORE-05 | — | UI-02, PL-01, SEC-REL, API-01 |
| UI-01 | PSD-013 | — | UI-02, CRUD-D |
| UI-02 | UI-01, V-CORE | — | UI-03, SPA-EXT, CRUD-F |
| UI-03 | UI-02 | — | PL-06, MOD-01, MOD-02 |
| PL-D01 | SEC-01, DES-01 | — | PL-D03, PL-01, PLAN-PV, POC-PREP, CRUD-D |
| PL-D02 | SEC-01 | — | PL-02, PLAN-PV, POC-PREP |
| PL-D03 | DES-01, PL-D01 | — | PL-01 |
| PL-01 | PL-D01, PL-D03, V-CORE | — | PL-02 |
| PL-02 | PL-01, PL-D02, PRE-02 | — | PL-03 |
| PL-03 | PL-02 | — | PL-04, PL-05, PL-06, POC-RUN |
| PL-04 | PL-03, OPS-02 | — | V-PLUGIN |
| PL-05 | PL-03, OPS-02 | — | V-PLUGIN |
| PL-06 | PL-03, UI-03 | — | V-PLUGIN, SPA-EXT, CRUD-B, LIC-V, BR-01, MOD-01 |
| PLAN-PV | PL-D01, PL-D02 | — | V-PLUGIN |
| V-PLUGIN | PL-04, PL-05, PL-06, PLAN-PV | — | V-BR, MOD-03, SEC-REL, API-01 |
| POC-PREP | PSD-013, PL-D01, PL-D02 | — | POC-RUN |
| POC-RUN | POC-PREP, PL-03, PRE-02 | — | POC-DEC |
| POC-DEC | POC-RUN | — | SPA-EXT |
| SPA-EXT | POC-DEC, PL-06, UI-02 | — | CRUD-F, HOST-01 |
| CRUD-D | PL-D01, UI-01 | — | CRUD-B |
| CRUD-B | CRUD-D, PL-06 | — | CRUD-F, ENT-01, MOD-02 |
| CRUD-F | CRUD-B, UI-02, SPA-EXT | — | V-CRUD, BR-02 |
| V-CRUD | CRUD-F | — | BR-01, SEC-REL |
| LIC-D | SEC-01, DES-03 | — | LIC-I, LIC-V |
| LIC-I | LIC-D | — | V-LIC |
| LIC-V | LIC-D, PL-06, DB-01 | — | ENT-01, V-LIC |
| ENT-01 | LIC-V, CRUD-B | — | V-LIC |
| V-LIC | LIC-I, LIC-V, ENT-01, OPS-02 | — | SEC-REL |
| BR-01 | V-CRUD, PL-06, DES-01 | — | BR-02 |
| BR-02 | BR-01, CRUD-F | — | V-BR |
| V-BR | BR-02, V-PLUGIN | V-LIC: Only when the reference distribution requires licensing | SEC-REL |
| OPS-01 | PSD-012, SEC-01 | — | OPS-02 |
| OPS-02 | OPS-01, DB-01 | — | PL-04, PL-05, V-LIC, MOD-03, HOST-01 |
| MOD-01 | UI-03, PL-06 | — | SEC-REL |
| MOD-02 | UI-03, CRUD-B | — | SEC-REL |
| MOD-03 | V-PLUGIN, OPS-02 | — | SEC-REL |
| HOST-01 | SPA-EXT, OPS-02 | — | SEC-REL |
| SEC-REL | V-CORE, V-PLUGIN, V-CRUD, V-LIC, V-BR, MOD-01, MOD-02, MOD-03, HOST-01 | — | REL-01 |
| REL-01 | SEC-REL | GH-06: Only when external private review is elected for this release | PUB-D |
| PUB-D | REL-01 | — | PUB-01 |
| PUB-01 | PUB-D | — | REL-L |
| API-01 | V-PLUGIN, V-CORE | — | REL-L |
| REL-L | PUB-01, API-01 | — | — |

67 unique nodes, 124 hard and 3 conditional edges. No self-edges, dangling references or hard cycles. See [sequence](IMPLEMENTATION_SEQUENCE.md) and [gate evidence](QUALITY_GATES_AND_DEFINITION_OF_DONE.md).
