# DEV-LOCAL-03-R1 evidence inventory

This index references raw transcripts and operational evidence kept outside the PSD governance export. Historical transcript text was supplied by the Project Owner and is not independently authenticated host output. Filenames identify uploads; they are not asserted execution timestamps. The source ZIP remains unchanged.

## Historical evidence package verification

Package: `C:\Users\mhamu\Downloads\DEV-LOCAL-03-R1-HISTORICAL-EVIDENCE.zip`  
Size: 157,083 bytes  
SHA-256: `330550687d734642e9236f789b964001a9f00f774b9f8d6fdb63140562c46f74`  
Result: owner-verified digest independently matched; 24 manifest source entries matched exact bytes and SHA-256; all ZIP entries readable. Extracted review copy was kept under the PSD workspace in `r1-evidence-review` for this task and excluded from the final export. The package README and manifest were read.

## Recovered transcripts and authorization summaries

Package manifest SHA-256 values below identify each source file. Line references refer to extracted exact package content. They are historical user-supplied evidence.

| Source file | SHA-256 | Contents and references | Limits |
|---|---|---|---|
| `Pasted text(20261207-001705).txt` | `3ffc7ac201eacaff639b00a20c67358a1b192cc682109d6fa9c3883f3a3d68ce` | DEV-LOCAL-01 Apache configuration mapping review, lines 1–160. | Partial transcript; does not establish full DEV-LOCAL-01 authority, report, or disposition. |
| `Pasted text(20261207-002644).txt` | `990da277d5c12f2c34fb3528da50ebfea135d476f96f917b99434d21a694f548` | S01 related `.htaccess` mapping review, lines 1–330. | Bounded mapping output only; not effective runtime configuration evidence. |
| `Pasted text(20261207-003417).txt` | `ecdac1850dbc2ae33292ce1710bfbcc9644fa1e93bfbd82173993a26bde99553` | S04 initial ownership failure and later misleading PASS markers, lines 71–123; S04-B/C output follows. | No captured native exit code for the failed ownership assertion. PASS echo statements do not override the failure. |
| `Pasted text(20261207-003813).txt` | `e53a6f67b66bcc179b1815de44cde1a4e9ad22c1a3ccf227e42dcfe1be24e90b` | S04-R1 recovery, protected directories, staging parent ACL unchanged, lines 14–208; temp/Composer checks, lines 209–336. | Separate corrective operation; owner-supplied transcript, not authenticated host log. |
| `Pasted text(20261207-004612).txt` | `531d6d5ad28d1b798e1b0afcc35a716fbd322eea0db433965097927e0cf7df88` | S05 Composer command capability and Laravel release discovery, lines 1–410. | No original approval; transcript's output is historical. |
| `Pasted text(20261207-005145).txt` | `ebf1cfbb2dfa69c48a838f6448e550cfea22f13a4184b672c0f22b56ca269b47` | S06 skeleton acquisition exit code 0 and post-acquisition review, lines 1–419. | User-supplied transcript, not authenticated host log. |
| `Pasted text(20261207-010129).txt` | `ba1846842e8b206b9794ab75a2ae2ea2bbc1ff8b88fa37811ce9fff8d99ad13b` | S07 resolution exit 0, no advisories reported at that time, package split 77/33, lines 1–556. | Audit timestamp and separately executed audit command/scope are not established by the JSON. |
| `Pasted text(20261207-012538).txt` | `b51d9764d3ee5523068e774787b589aae67a2d1fd3fd5f0c643547b91de0b7d5` | S09 install exit 0 and 110/110 package reconciliation, lines 1–651. | Provenance review reports missing distribution checksums. |
| `Pasted text(20261207-013421).txt` | `79b1e18eb150f792ee267920e9a6b901bff9c97b848f9f2b477878366087d373` | S10 development/production platform checks exit 0 and bootstrap source review, lines 1–1700. | Historical runtime observation only; no task re-execution in R1. |
| `Pasted text(20261207-014206).txt` | `bf7782b64b05276c8941a6c712207552af9bded41db080420d72db0f59690d4f` | S11-A integrity, S11-B environment restoration, S11-C runtime observations, lines 1–456. | S11-C is marked collected for review. No recursive tree or complete external environment verification. Final directory list does not include `final-integrity-manifest.json`. |
| `Pasted text(20261207-015615).txt` | `047adf6abb52fcbb6cece178eda6f6f20684be66928c2b40009fdc3a7f0fd648` | DEV-LOCAL-03 owner authorization and requirements, lines 1–135. | Does not contain original DEV-SEC-01 approval. |
| `Pasted text(20261207-202325).txt` | `15f5788b5308b6e17965957fc990d94de0c9811ec16005bef718e78b88016101` | DEV-LOCAL-03-R1 authorization, lines 1–150. | Later task authority; not original execution evidence. |

## Operation evidence in the package

All 11 operation evidence files below matched their package-manifest size and digest and remain readable. Transcript-excluded package records are identified here by exact name.

| File | Bytes | SHA-256 | Purpose and limitation |
|---|---:|---|---|
| `artisan-cli-verification.json` | 516 | `6217a0b7c931ae2cfbd1217300d6b4c5844525f3592a145a090e7223b51582d0` | S10-C; framework 13.45.0; exit code 0. Exact command text not present. |
| `dependency-inventory.csv` | 31,582 | `2abac1043a85bf92a2001fecabf6958444df4e26218201aee8de01939067ca84` | 110 dependency inventory rows. |
| `environment-restoration.json` | 412 | `4974de2f786547f86440cd26b8f103d5b1851191b71be40aa13747df431b3dd1` | S11-B; process environment restored, persistent PATH unchanged, staging preserved; recorded PASS. |
| `final-integrity-verification.json` | 640 | `4b665128d8f4ead6e580c536f065fd0128d745c91bcc01bbf437d387d21f604a` | S11-A; manifest and lock hashes, required/forbidden files, bounded private-directory and project ACL checks; recorded PASS. |
| `final-runtime-observation.json` | 11,326 | `d7d54a809c30bef344ba1204fdeb61a639e69d6f67257379d6971b278cc59aca` | S11-C process/listener snapshot, status `COLLECTED_FOR_REVIEW`; point-in-time only. |
| `installed-framework-verification.json` | 11,786 | `9f03cb23148b00ef4b20123a396a7182d087cf5d18175032071446bdc15aa6c0` | Framework/runtime requirements evidence; does not authenticate transcript. |
| `installed-package-reconciliation(1).csv` | 6,874 | `d8d70cdbcc6c66df28db0f3cfb2a09ca1bb07beae47f2b276ac427cb3c0fe797` | Installed/locked package reconciliation. |
| `installed-packages(1).json` | 331,510 | `20235ad193ddfab3becd79eb750bc6f2729137e774b611efc0bb8de9c67a21e7` | Installed package inventory. |
| `locked-security-audit.json` | 72 | `f5f048df3580ff598652572508adb46c25237029862691f44ee549284ebd9a8d` | Zero advisory/abandoned/filter arrays; no timestamp, exact command, or scope in file. |
| `package-provenance-review(1).csv` | 18,460 | `afe170589900dee770ecb17425e3fc2bc9d8bfba12acc37725de3d38c4885aae` | 110 provenance rows; distribution checksum absence is owner-accepted for this operation. |
| `resolved-composer.lock` | 315,360 | `ecc225767cbfe97c035a618e68ea94a3e86afa7bca27fe278f206b4fef0e20c4` | Resolved lock identity. |

## Three additional files in the Windows evidence directory

The owner-directed Windows directory was inspected with read-only listing, content reads, and SHA-256 calculation. All three files were present. These hashes identify current bytes; they were not present in the handoff package manifest.

| File | Bytes | Current SHA-256 | Contents and relation |
|---|---:|---|---|
| `acquired-composer.json` | 2,678 | `dc30862e917de4ddf6866056c83eeabcac72c078e5ed604ddcecc73147a1ceaa` | Laravel project composer manifest; matches S11-A recorded manifest hash. |
| `laravel-package-discovery.json` | 7,451 | `0c57bd5cbb86c5d96294cb1ae0fd307881cfabaafcb1128d52fb46a6fa23a509` | Composer metadata for Laravel skeleton package and available tags. |
| `laravel-selected-release.json` | 1,617 | `a366dfa5c734c1913c1607e0aed5fc1aba5034f436173ba28681afb0468b3ff1` | Selected v13.11.0 tag/source/dist reference and declared PHP/framework constraints. |

Windows evidence root: `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\evidence`. Current listing contains 14 files, all individually hashed. The originally reported `final-integrity-manifest.json` is not present; it is also absent from S11 transcript lines 434–453. The original authoritative fourteen-file digest manifest remains unavailable. Current evidence files were not copied into PSD.

## Records not recovered

- Original DEV-SEC-01 approval text and its complete controls record. This prevents primary-source verification of its exact policy language and enforcement attribution.
- Complete DEV-LOCAL-01 authorization, plan, execution report, outcome, and owner disposition. The recovered mapping transcript alone cannot establish them.
- Complete S02, S03, and S08 transcripts and the original S01–S11 step definition list. These prevent a complete primary execution chronology.
- Original authoritative LOCAL-F01–LOCAL-F11 register with titles, observations, individual dispositions, and follow-up. Owner's aggregate acceptance is preserved but cannot be mapped to guessed identities.
- Original authoritative fourteen-file evidence integrity manifest. Current identities and package manifest matches are reported separately.
- Audit timestamp and exact command/scope record for `locked-security-audit.json`.
- Exact Artisan invocation in the JSON evidence record; exit code 0 and framework result are recorded.

No missing item was reconstructed from summaries as though it were primary evidence. No technical operation was repeated.
