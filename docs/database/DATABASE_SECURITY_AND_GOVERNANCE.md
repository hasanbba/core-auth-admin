# Database Security and Governance

Use per-installation runtime identities with least privilege. Separate approved migration, backup and operational access where provider permissions allow. Prevent application runtime from arbitrary DDL and enforce ownership in services, resource queries and jobs. Shared-process plugins require trusted code and package policies. Views, UI menus, unguessable IDs and provider scopes do not independently establish authorization.

| Classification | Examples | Controls |
|---|---|---|
| Public by approval | Label, explicit public metadata | Publish only through owner policy. |
| Internal | Registry, keys, operational references | Authorized role and scope checks; minimize operational exposure. |
| Personal or confidential | Account identifiers, user-facing history, commercial terms | Restricted reads and exports; controlled anonymization, backup, retention and repair. |
| Secret or security-sensitive | Password verifiers, credentials, reusable license artifacts | Restrict access; secrets belong in protected runtime or file handling, private issuer material stays outside client. Never log plaintext or reusable secrets. |

Publish redacted audit context, preserve attributable historical references or minimum snapshots where legally permitted, and isolate audit read and purge authority. Audit is append-oriented, not guaranteed immutable. Distinguish disablement, deactivation, anonymization, legal hold, release, and purge. Keep data on ordinary uninstall, technical disablement and commercial expiry. Before permanent purge, verify authority, hold/retention policy, dependency impact, historical references, required backup, and explicit confirmation. Separate database purge from recoverable private file cleanup and document evidence. Exact retention periods and legal policy require separate approval.

