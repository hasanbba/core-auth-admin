# Protected Assets and Trust Boundaries

Scope: Core, optional trusted extensions and independent client installations. Classification is a design direction, not a claim of technical enforcement.

| Asset class | Examples | Required handling |
|---|---|---|
| Identity and authority | Account claims, password verifiers, sessions, role grants and effective scopes | Restrict access; minimize and revoke after authoritative change |
| Client records | Owner resources, quotas, history, and migration evidence | Scoped services and isolation; retention and recovery controls |
| Package integrity | Publisher provenance, manifests, approved bytes and registry generations | Validate in private staging; pin reviewed identity and revalidate before publish |
| Commercial trust | Issuance evidence, verifier configuration, terms, selections, entitlement history | Issuer private material outside client; enforce applicable evidence and provenance |
| Frontend | Approved assets, descriptors, route props, client history | Allowlist, escape, bound, preserve server authority |
| Operational evidence | Audit, deployment credentials, configuration, backups and worksheet inventory | Protected custody, redaction, approved restore, no unsupported provenance claims |

## Boundary register

| ID | Boundary | Protected asset | Required enforcement |
|---|---|---|---|
| 01 | Browser to server | Session, props, mutation intent | Validate input and CSRF before server policy; bound authorized props |
| 02 | Unauthenticated to authenticated | Identity and credentials | Verify identity, rate controls and session regeneration |
| 03 | Authenticated to authorized | Roles, scoped records and operations | Check current assignment, resource and required gates |
| 04 | Core to plugin contribution | Core service authority and registry | Validate owner contract and eligibility; trusted PHP shares runtime |
| 05 | Private staging to publication | Package files and hashes | Validate layout and publisher evidence; recheck digest and approved target |
| 06 | Publisher to client installation | Executable release and dependency identity | Authenticate provenance and block untrusted packages before execution |
| 07 | Developer issuer to client verifier | Authenticated terms and signing material | Separate issuer authority, protected keys and client verification |
| 08 | Installation to its database | Client records, license history and transactions | Use exact scoped target and least privilege; verify locking/constraints |
| 09 | Core to optional scope provider | Scope definitions and resource resolution | Deny required unavailable providers; retain identity and history |
| 10 | Runtime metadata to executable code | Manifest and entry references | Strict schemas, approved inventory, qualified identities and no executable metadata |
| 11 | Public assets to private storage | Configuration, PHP, license and backup artifacts | Validate paths, static types and alternate HTTP route denial |
| 12 | Application to external service | Credentials, sensitive payloads and egress | Review authorized destination, purpose, redirects and timeout |
| 13 | Development to production | Tooling, tests, schema and client data | Explicit environment confirmation and separate test credentials/guards |
| 14 | Client installation to other installations | Client datasets and commercial scope | Separate DB/storage/credentials; verify applicable license binding under approved model |
| 15 | Application to backup or hosting administration | Recovery evidence and elevated host access | Protected backup custody, least privilege, verified coherent restore and scoped diagnostics |

Actor/source inventory: anonymous and authenticated users, clients with insufficient rights, compromised accounts or publishers, trusted but defective PHP/JS, external services, hosting and deployment operators, concurrent legitimate workers, stale browsers, configuration drift, interrupted processes, and unknown external workspace changes. The browser and host are not substitutes for server authorization. Same-process plugins share trust. A host with full control can bypass local enforcement. [Threat register](THREAT_SCENARIO_REGISTER.md).

## Detailed asset register

| Asset | Owner | Sensitivity | TB IDs | Authorized access | Integrity requirement | Availability requirement | Protection direction |
|---|---|---|---|---|---|---|---|
| User identities | User Management | Personal | 02,08,14 | Authorized account owner and scoped admin | Canonical uniqueness and retained identity claims | Login must fail safely on unavailable identity | Reserve deactivated claims and redact identifiers in broad views |
| Password verifiers | Authentication | Secret | 02,08 | Authentication verification only | Approved hash and controlled reset | Unavailable verifier denies login | Never expose verifier in serialization, dumps or logs |
| Session state | Authentication | Restricted | 01,02 | Current authenticated session and server policy | Rotate on security transitions and invalidate on applicable logout/deactivation | Expired or unverifiable state safely reauthenticates | Secure cookies, CSRF and no reusable token in UI storage |
| Protected administrative capabilities | Core Super Admin | Restricted | 03,04 | Explicit protected roles and bounded authorized delegate | Reserved identities and effective administrator continuity | Controlled recovery without hidden access | Guard transactions and audit mutations |
| Role assignments | Permission Management | Restricted | 03,08 | Authorized delegator and policy reader | Same-assignment and next-decision revocation | Unavailable authority denies affected operations | Validate active state at each server decision |
| Permission definitions | Permission Management | Internal | 03,04,10 | Owner-qualified definition registration and authorized policy readers | Reserved namespace cannot be overwritten by plugins | Retired references retained without granting use | Validate contribution and assign separately |
| Scope definitions | Authorization and owner provider | Restricted | 03,09 | Authorized actor with owner service resolution | Current typed target and active assignment | Required missing provider denies and optional absence is scoped | Validate selector independently from frontend |
| Client business data | Owning Core or plugin service | Personal or restricted | 08,14 | Installation and scoped resource policy | Owner writes and constraints; no cross-client joins | Independent client operation and verified recovery | Minimize data, restrict transfer and validate owner access |
| Branch hierarchy | Branch Management | Restricted | 04,08,09 | Authorized scoped role | Acyclic hierarchy, configured depth and move impact check | Core remains usable if Branch is unavailable | Serialize moves under owner locks |
| Plugin registry | Plugin Management | Internal | 04,05,10 | Authorized lifecycle operator; limited projection to clients | Coherent trusted generation and stable identity | Affected plugin stays unavailable during uncertainty | Version and reconcile without losing history |
| Plugin packages | Publisher and private intake owner | Restricted executable | 05,06,11 | Approved review and lifecycle operators | Exact approved bytes and safe inventory | Quarantine unsafe package without taking down Core | Private bounded staging and no untrusted execution |
| Package provenance | Plugin Management | Restricted evidence | 05,06 | Publisher trust and authorized review roles | Authenticated owner, digest and approval binding | Unverifiable evidence blocks installation | Preserve redacted trust/revocation evidence |
| Commercial license records | License Management | Restricted | 07,08,14 | Client renewal/verification and scoped history roles | Effective selection, immutable evidence and retained history | Required ordinary use denies safely; authorized recovery persists | Separate applicability and preserve expire/replace history |
| Issuer signing material | Developer issuer | Secret | 07,15 | Issuer's approved private custody only | Never public or distributed to ordinary clients | Loss follows controlled issuer recovery, not client self-issue | Separately approve algorithm, custody, rotation and revocation |
| Verification trust material | License Management and issuer trust owner | Restricted integrity critical | 07,10 | Verifier and explicitly authorized trust administrators | Authentic key identity, scope and approved rotation | Unverifiable required evidence denies safely | Control metadata, avoid implicit trust expansion |
| Entitlement definitions | Registry and feature owner | Internal integrity critical | 04,07,09,10 | Authorized contribution registration and owner verification | Stable owner-qualified typed versions | Missing required definition denies affected ordinary use | Preserve history and verify compatible reactivation |
| Entitlement usage | Commercial or resource owner | Restricted | 07,08 | Authorized owner operation only | Atomic quantity and idempotent evidence | Quota uncertainty must not enable unrestricted actions | Ordered lock, validate current selection and limits |
| Audit evidence | Audit Logs | Restricted | 03,08,15 | Separate audit access and purge rights | Attribution and redaction with controlled retention | Preserve required evidence through recovery | No immutable claim without verification |
| Configuration | System Settings and deployment owner | Internal or restricted | 08,10,13 | Approved owner and environment administrator | Typed scope, authorized changes and safe cache revision | Missing required configuration fails safely | Keep secrets in separate approved source |
| Application secrets | Runtime and deployment owner | Secret | 11,12,13,15 | Least-privilege consumers explicitly authorized | No exposure in source, props or logs | Controlled access and replacement under approved policy | Store outside public roots and redact diagnostics |
| Frontend assets | Core SPA and package owners | Public declared static | 05,10,11 | Published artifact readers; only approved owner may publish | Validated provenance, exact revision and coherent generation | Core fallback if affected plugin asset unavailable | Exclude private source and reject unknown origins |
| Browser page data | Server owner and SPA presenter | Internal or restricted | 01,03 | Current authorized actor only | Server-controlled descriptor and minimized property shape | Safe fallback on stale or invalid state | Do not persist reusable secrets or privileged history |
| Backups | Recovery and hosting owner | Restricted | 11,15 | Approved backup and restore roles | Verified origin and coherent schema/data/artifact evidence | Verify actual restoration before relying on recovery | Private storage and approved retention |
| Deployment credentials | Deployment owner | Secret | 12,13,15 | Authorized scoped operator/process | Protect against sharing, exposure or arbitrary reuse | Provide approved replacement and access recovery | Audit controlled use without recording credential material |
| Source code | Core and plugin maintainers | Internal, potentially restricted | 04,06,11,13 | Approved development and release actors | Reviewable source, lockfiles and approved artifacts | Maintain authorized recovery and baseline provenance | No private source via static serving |
| Migration history | Core database and plugin owners | Restricted integrity critical | 04,08,13 | Authorized lifecycle/database roles | Version, checksum, attempts and outcome preserved | Uncertain schema blocks affected dispatch | Verify target, checkpoints and coherent restore |
| Recovery evidence | Operations and owner reviewers | Restricted | 05,13,15 | Approved incident/recovery roles | Attributable reviewed state and redacted evidence | Available to authorized recovery after failure | Protect custody; validate before re-enable |

Intentional sources include unauthenticated actors, low-privilege users, overprivileged or malicious administrators, malicious publishers, and self-hosted client operators. Compromise sources include hijacked user or developer accounts, trusted publisher and hosting compromise, vulnerable dependencies and manipulated browser state. Accidental sources include operator error, concurrency, interrupted deployment and infrastructure failure. Authorization alone does not establish publisher or administrator trust.
