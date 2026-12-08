# Master Development Roadmap

The modular monolith progresses through protected environment readiness, Core security, registry and lifecycle, independent frontend feasibility, reusable CRUD, licensed distribution and optional reference integration. Later public/ecosystem work requires its own verified gates. All tasks require separate authorization and actual evidence. The roadmap awaits owner review.

## Stable IDs and states

Keep established principal and revision IDs, including PSD-010 Laravel Fresh Installation, PSD-011 Git Initialization, PSD-012 Virtual Host and Database Configuration, and PSD-013 Vue, Inertia and Bootstrap Foundation. ENV/PRE are supplementary prerequisites. DES/PL-D/LIC-D cover decisions or design, V/SEC cover verification and correction, REL covers acceptance, GH covers optional external actions. Qualify additional corrective IDs by purpose; never recycle retired identities.

Task statuses: PLANNED, BLOCKED, READY FOR AUTHORIZATION, AUTHORIZED, IN PROGRESS, IMPLEMENTED — VERIFICATION PENDING, VALIDATION FAILED, READY FOR REVIEW, ACCEPTED, DEFERRED, SUPERSEDED, CANCELLED. A product requirement has independent implementation and verification statuses. ENV-01 is the next proposed authorization. No leaf task is currently authorized.

## Sequencing

ENV-01 precedes actual target verification, HTTP protection and staging approval. PSD-010 is blocked. Local Git is separate from optional external work. Schema and identity decisions and migration verification precede Core controls. Package provenance and compatibility precede plugin lifecycle and verified recovery. DEC-014 execution and explicit PASS evidence review precede actual loading integration. Branch Management remains optional. License, scope and technical availability are separate. Security and provider evidence precede release review.

```mermaid
flowchart LR
 Plan[Owner reviews planning] --> Prep[ENV-01 and pre-installation gates]
 Prep --> Base[PSD-010 foundation]
 Base --> Core[Core security and admin]
 Core --> Plugin[Plugin engine and verified recovery]
 Plugin --> Proof[DEC-014 proof and approval]
 Proof --> CRUD[SPA integration and CRUD]
 Plugin --> License[Commercial license boundaries]
 CRUD --> Branch[Optional reference plugin]
 Branch --> Release[Commercial release review]
 License --> Release
 Release --> Public[Later public phase]
```

Overview edges aggregate chains. The [register](TASK_REGISTER.md) and [matrix](TASK_DEPENDENCY_MATRIX.md) specify exact edges. Wait for prerequisites, capacity and owner availability before estimating dates. [Critical blockers](CRITICAL_PATH_AND_BLOCKER_ANALYSIS.md).
