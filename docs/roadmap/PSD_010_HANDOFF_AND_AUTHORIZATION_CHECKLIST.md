# PSD-010 Installation Handoff

**BLOCKED and unauthorized.** Next recommendation is ENV-01 subject to explicit scope approval. Only accepted ENV-01, PRE-01, PRE-02 and PRE-03 evidence plus owner authorization for exact installation scope can admit PSD-010.

- Confirm XAMPP2 PHP and Composer wrappers, verified CLI/web, actual compatibility and missing/failed extension limits. Provisional Laravel/Inertia/Vite versions are not installed facts.
- Choose a unique private staging directory outside all exposed roots. Hash existing files and capture approved backup and rollback path. Compare private skeleton with target and authorize exact nonconflicting merge. Preserve docs, scripts, editor configuration and unrelated files; stop on collision.
- Resolve packages in authorized future stage and review lock provenance and Composer scripts before execution. No unreviewed scripts, credentials or key generation in a public or unverified workspace.
- Plan safe .env creation only after exposure acceptance and separate sensitive configuration authorization; plan application key generation only under approved secret handling and scope. Keep secret material out of output, caches, logs and source control.
- Verify exact framework/runtime, lockfile, approved smoke checks, staging cleanup scope and final file integrity. Protect recovery and document failed or skipped checks.
- Git initialization PSD-011, Apache/hosts/database PSD-012, and frontend PSD-013 retain their own scope. Reverify HTTP exposure after PSD-012. No database creation, migrations, dependency frontend work, Git or remote operations are part of PSD-009.

Acceptance evidence includes owner-reviewed staged tree, exact target, collision-free merge, lock/build compatibility, private-path protection, protected hashes and approved recovery. Stop on unsafe target, unexpected generated content, script behavior or failed required checks.

### D-06 — Application foundation

```mermaid
flowchart LR
 PRE_03[PRE-03] --> PSD_010[PSD-010]
 PSD_010[PSD-010] --> PSD_011[PSD-011]
 PSD_010[PSD-010] --> PSD_012[PSD-012]
 PSD_012[PSD-012] --> PSD_013[PSD-013]
```
