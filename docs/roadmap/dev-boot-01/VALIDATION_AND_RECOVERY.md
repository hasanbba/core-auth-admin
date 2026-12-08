# Validation, acceptance and owner recovery

All tests are **NOT EXECUTED**. Every failure stops progression. Preserve redacted evidence and use the recovery procedure below. References include STD-OPS-001/002, BR-014, TH-OPE-001/002/006/007, the [supply chain standard](../../standards/DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md) and [backup and recovery standard](../../standards/BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md).

| Test | Prerequisite and procedure | Expected evidence | Failure and recovery |
|---|---|---|---|
| DEV-BOOT-T01 | B0 compare signed exception, window and runbook digest | Exact approved scope | Stop without creation, return mismatches |
| DEV-BOOT-T02 | B1 inspect canonical path, all ancestors, mapping context and ACL | No relevant served mapping, redirect or unexpected access | Stop and preserve path evidence, contain if discovered late |
| DEV-BOOT-T03 | B2 verify explicit PHP/PHAR paths, hashes, versions, INI, help and module output | Expected 8.4.27 and 2.10.3, applicable CLI platform | Stop on drift, request corrected target |
| DEV-BOOT-T04 | B3 compare release metadata, tag, upstream commit and actual dist destinations | Official skeleton, approved egress, no source fallback | Quarantine partial acquisition, preserve metadata |
| DEV-BOOT-T05 | B3 inspect exact manifest scripts/plugins/config, confirm scoped cache/home | Hooks suppressed, no unsafe overrides or shared config writes | Halt and isolate output, check shared hashes |
| DEV-BOOT-T06 | B3 inspect resolved lock, framework major, provenance and audit | 13.x, approved packages and exit 0, hashed reviewed lock | Stop before installation, preserve lock/conflict |
| DEV-BOOT-T07 | B4 install locked dist and compare hash, installed set and platform evidence | Lock unchanged, correct vendor, actual platform passes | Stop, isolate partial vendor, never rerun in dirty tree |
| DEV-BOOT-T08 | B5 inspect inventory and containment before and after version check | Exact Laravel version, no secrets, DB, listener or unauthorized execution | Terminate operation-owned process, contain exposure and escalate |
| DEV-BOOT-T09 | B6 compare protected manifests and verify owner recovery metadata | Independent exact path, inventory, stable protected hashes | Freeze output and escalate any protected drift |
| DEV-BOOT-T10 | B7 preserve verified project and close operation | Private staging only, evidence and explicit owner handoff | Retain safely, record partial or failed result |

## Acceptance and outcomes

| Criterion | Required evidence |
|---|---|
| DEV-BOOT-AC01 | Signed exception, scope and reviewed digest |
| DEV-BOOT-AC02 | Verified private location and effective mapping exclusion |
| DEV-BOOT-AC03 | Correct runtime and Composer identities |
| DEV-BOOT-AC04 | Official pinned skeleton, framework 13.x and trusted distributions |
| DEV-BOOT-AC05 | Validated, reviewed, hashed and preserved lock, controlled successful install |
| DEV-BOOT-AC06 | Clean advisory outcome under policy and actual platform checks |
| DEV-BOOT-AC07 | Approved CLI verification and inventory with no DB, credentials or HTTP activation |
| DEV-BOOT-AC08 | Protected repository, configuration and XAMPP1 unchanged in verified scope and independent recovery record present |

All eight criteria are proposed. DEV-BOOT-A requires all applicable evidence and preserves the private project. DEV-BOOT-B records permitted progress and outstanding checks. DEV-BOOT-C stops at failed preflight before affected acquisition or install. DEV-BOOT-D records technical, security or integrity failure and applies containment. No outcome grants later milestone acceptance.

## Risks and recovery

| Asset / failure | Existing and proposed control with proof | Stop, recovery and residual risk |
|---|---|---|
| Private tree exposed, physical path wrong or junction redirects writes | BR-014, exact canonical path, ACL, effective mapping evidence and no reparse points | Stop before creation on uncertainty. If exposure is found later, isolate using separately authorized containment. Runtime drift remains possible. |
| Dependency source tampered, scripts or plugins run | Trusted distribution metadata, lock review, no scripts/plugins, egress controls and audit logs | Halt and quarantine partial output. A clean audit cannot prove benign package code. |
| Credentials leaked or global Composer files changed | Clean subprocess, scoped homes, no auth, redacted logs, before/after hashes | Stop, isolate evidence, owner assesses rotation and restoration. Child processes remain a concern unless scoped. |
| Database created or web server started | Disabled DB connection name, no secrets, blocked DB/network/listener access and narrowly reviewed CLI | Stop owned process, preserve attributable evidence and escalate. Do not automatically delete possibly unrelated DB files. |
| XAMPP1, shared config or PSD changes | Deterministic explicit binary and protected scope hashes | Stop, report exact drift and preserve originals, require separate recovery for shared files. |
| Interrupted install or false deployment readiness | Gate checkpoints, lock and inventory, expiry and mandatory handoff | Preserve private partial artifacts and decision trail. No automatic resume or deployment credit. |

Before creation, provide the owner with recorded canonical path, ACL, expected contents and exact recovery inventory outside served roots. On interruption before install, stop acquisition and retain reviewed metadata and identified scratch. During install, stop only the tracked operation process, retain logs and inventory, and quarantine the known partial project. After install, retain the project privately if verified. Before removing any artifact, revalidate parent identity, ownership, ACL and expected inventory without following reparse points, symlinks or junctions. Remove only exact verified operation-owned files and then empty operation-owned directories. Stop on any unexpected entry or path condition, preserve evidence and escalate for separately authorized containment. Preserve the parent directory and shared installations. Successful completion retains the staging project, reviewed lock and redacted evidence.
