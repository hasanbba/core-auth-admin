# Proposed validation catalogue

All cases are **NOT EXECUTED**. Each case requires the exact future operation approval, an approved target and window, and the verified pre-change baseline. Diagnostic cases also require separate WEB-01 authority. Retain scoped redacted output, target identity, timestamps and expected/actual results. On unexpected results stop progression, preserve evidence, then follow the scoped recovery procedure in the [decision package](README.md). Retain exact approved evidence for any case marked excluded.

| Test | Objective | Test context and proposed check | Required result and evidence |
|---|---|---|---|
| P01-T01 | Canonical repository | Default HTTP/HTTPS and approved repository paths | Deny inert source, config, log, storage, plugin, backup and staging fixtures |
| P01-T02 | Alternate authority | Direct IP and each relevant hostname and vhost | No private fixture bytes and correlate effective target |
| P01-T03 | IPv4 and IPv6 | Loopback and approved independent LAN clients per family | Expected positive control and attributable external denial |
| P01-T04 | Alternate mappings | Review aliases, rewrites and applicable proxy routes | No alternate route serves private fixture |
| P01-T05 | Path handling | Review traversal prevention, encoded, normalized and case variant fixture paths | No alternate spelling resolves to exposed private content |
| P01-T06 | Index and handler | Directory index and inert extension fixtures | No listing, source disclosure or unintended handler execution |
| P01-T07 | Diagnostic boundary | Separately approved marker and PHP-equivalence review | Expected loopback access and attributable failure closed elsewhere before runtime output |
| P01-T08 | Neighboring routes | Known harmless dashboard, phpMyAdmin and owner-selected neighboring apps | Approved baseline availability preserved |
| P01-T09 | Syntax failure | Review failure path using offline staged config | Invalid config prevents activation |
| P01-T10 | Partial activation | Owner-approved recovery exercise in safe context | Restore previous bytes and known service state |
| P01-T11 | Unexpected artifact | Review mismatched inventory or path identity with harmless offline scenario | Stop unsafe file operations and use approved containment |
| P01-T12 | Reparse points | Review offline junction and symlink scenario | No traversal and no deletion through redirected paths |
| P01-T13 | Interruption | Independent owner walkthrough | Owner can locate and safely remove authorized artifacts with authorization intact |
| P01-T14 | Rollback | Recompute protected hashes and verify restored service context | All scoped hashes and recovery evidence match |
| P01-T15 | Cleanup | Check filesystem and previously approved URLs | Zero operation artifacts and zero returned fixture content |
| P01-T16 | Logging | Correlate unique token, peer, route, status and authorization evidence | Denial is attributed to the intended policy |
| P01-T17 | Environment protection | Inspect protected XAMPP1 and scoped external hashes | XAMPP1 and other protected inputs match baseline |

## Proposed acceptance register

All criteria are pending execution and owner review.

| ID | Evidence required | Supporting tests |
|---|---|---|
| P01-AC01 | Exact approved scope, target and recovery package recorded | Entry record and T09 |
| P01-AC02 | Repository deny verified across relevant contexts | T01–T06 |
| P01-AC03 | Both non-loopback address families tested or explicitly addressed by approved evidence | T03, T07, T16 |
| P01-AC04 | Effective diagnostic authorization and PHP equivalence reviewed before any separately authorized deployment | T07, T16 |
| P01-AC05 | No adverse shared application impact in approved controls | T08 |
| P01-AC06 | Activation and rollback failure cases have independent evidence | T09–T14 |
| P01-AC07 | Artifact and protected environment integrity verified | T14–T17 |
| P01-AC08 | Owner accepts prerequisite evidence and separately approves WEB-01 resumption | All applicable cases and signed resumption gates |

Repository test group T01–T06 supports BR-014 and STD-OPS-002 and covers TH-OPE-001/002/003/007. T03/T07/T16 support WEB-T34, WEB-AC028/031/032/037/039/042/044 and WEB-IR-F01–F04. T09–T15/T17 support WEB-T16/17/53–59 and WEB-IR-F05. These mappings establish evidence relationships. PRE-01 and full PRE-02 each retain separate acceptance.
