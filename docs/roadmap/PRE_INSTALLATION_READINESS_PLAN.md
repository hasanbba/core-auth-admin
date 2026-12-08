# Pre-Installation Readiness Plan

ENV-01 requires separate authorization for ENV-F01/F02/F03/F04. Inspect only existing approved scripts and VS Code profile; future changes limited to the specific defect scope. Take before/after hashes, record static and runtime evidence, justify any necessary changes, preserve XAMPP1, no permanent PATH change, and require independent review.

| Finding | Future change scope | Evidence required before acceptance |
|---|---|---|
| ENV-F01 | scripts/psd-env.ps1 | Target XAMPP2 is first applicable PHP even if already later in PATH; equivalent duplicates handled; repeated activation stable; other entries preserved; unactivated behavior unchanged |
| ENV-F02 | scripts/verify-environment.ps1 | Check command exit and PHP actual loaded path, normalize and compare exact target INI; missing, failure or unexpected path cannot pass on an incidental output string |
| ENV-F03 | scripts/verify-environment.ps1 | Require successful exit, valid existing extension directory consistent with target and negative false-PASS checks; classify PASS, FAIL or BLOCKED accurately |
| ENV-F04 | .vscode/settings.json | Deterministic workspace-relative startup; test root, other working dir, spaces, repetition and missing script with fail-safe handling |

PRE-01 verifies target wrapper/CLI execution, actual PHP version and configuration, extensions, Composer, Node/npm, Git, Apache, web PHP and MariaDB environment via separately scoped evidence. Record distinct prior CLI/web observations, owner-provided evidence and current unverified settings; no assumed SQL login. Resolve exact supported runtime/package combinations later.

PRE-02 must precede sensitive installation. Inventory intended and alternate Apache roots, aliases, vhosts and directory rules. A public-only vhost alone cannot protect localhost/psd. Under separate approval use harmless fixtures to check project roots, listings, dotfiles, config, logs, private storage, source, staging and backups across intended and alternate paths. Repeat after PSD-012 and relevant deploy/root changes. If harmless exposure evidence is absent or fails, stop before introducing sensitive files.

### D-04 — Pre-installation readiness

```mermaid
flowchart LR
 ENV_01[ENV-01] --> PRE_01[PRE-01]
 PRE_01[PRE-01] --> PRE_02[PRE-02]
 PRE_02[PRE-02] --> PRE_03[PRE-03]
 PRE_03[PRE-03] --> PSD_010[PSD-010]
```

### D-05 — HTTP exposure gate

```mermaid
flowchart LR
 PRE_01[PRE-01] --> PRE_02[PRE-02]
 PRE_02[PRE-02] --> PRE_03[PRE-03]
 PRE_02[PRE-02] --> PSD_012[PSD-012]
 PRE_02[PRE-02] --> PL_02[PL-02]
```
