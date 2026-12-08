# Conceptual Data Model

A client installation owns one database, many users and many plugin identities. Each account has login identifiers and explicit role assignments. Each assignment binds one user, role and scope. A role carries explicit permissions. Registered scope types resolve resource ownership under Core or optional plugin authority.

A registered plugin has versioned dependency declarations, commercial history where applicable and optional published definitions. A commercial history can contain scheduled, replaced and expired items. A plugin has zero or one effective entitlement at any evaluation time. Selection and runtime validity remain separate. Authorized developer issuance is a separate trust and conceptual data boundary with stable references rather than a cross-database FK.

An optional branch plugin owns trees with multiple roots, stable branches, capacity and memberships. A user can have multiple eligible memberships and at most one optional primary membership. Core operations need no branch records. CRUD definitions, settings, and audit evidence retain explicit owner boundaries.

```mermaid
erDiagram
    INSTALLATION ||--o{ ACCOUNT : owns
    INSTALLATION ||--o{ PLUGIN : registers
    ACCOUNT ||--o{ ASSIGNMENT : holds
    ROLE ||--o{ ASSIGNMENT : grants
    SCOPE ||--o{ ASSIGNMENT : bounds
    PLUGIN ||--o{ LICENSE_HISTORY : retains
    PLUGIN ||--o| LICENSE_SELECTION : selects
    PLUGIN ||--o{ FEATURE_DEFINITION : declares
    ACCOUNT ||--o{ BRANCH_MEMBERSHIP : may_hold
    BRANCH ||--o{ BRANCH_MEMBERSHIP : contains
    ACCOUNT ||--o| PRIMARY_MEMBERSHIP : may_select
```
 
Conceptual edges describe domain relationships, including conditional Branch Management edges. See [physical proposals](DATA_DICTIONARY.md) for actual FK candidates.

