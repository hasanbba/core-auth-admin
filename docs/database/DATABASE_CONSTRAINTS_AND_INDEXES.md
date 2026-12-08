# Database Constraints and Indexes

The [dictionary](DATA_DICTIONARY.md) records PKs, candidate keys, proposed FK targets and named access indexes by column. Foreign keys use compatible types, engine, collation where applicable, and leftmost-prefix support. Check ownership and lifecycle before enabling a cross-owner FK. Resolve late-bound registry targets and generic scope subjects through the owning contracts. Prefer RESTRICT/NO ACTION. No destructive cascade is selected, including branch hierarchy, audit, licensing history and account relationships.

## Proposed explicit CHECK candidates

| ID | Candidate | Invariant |
|---|---|---|
| CK-01 | account_identifiers | Non-null reserved value equals canonical value. |
| CK-02 | account_identifiers | Reservation presence matches controlled release timestamp. |
| CK-03 | branch_codes | Current branch claim is NULL or equals owning branch. |
| CK-04 | branch_codes | Current branch claim requires a matching reserved code. |
| CK-05 | branch_codes | Non-null reserved value equals historical canonical code. |
| CK-06 | branches | Parent is NULL or differs from the branch itself. |
| CK-07 | license_activations | End is NULL or strictly later than start. |
| CK-08 | entitlement_usage | Total usage is nonnegative. |

Verify actual CHECK enforcement. Enumerated status validation and Boolean representation are owner rules unless later translated into additional physical constraints. Cycles, depth, protected continuity, post-commit revocation, membership eligibility, time validity, and quota boundaries span records or time and require service/transaction validation.

Unique nullable claims intentionally permit multiple released historical identifiers or branch aliases. Live claims are non-null, including zero-length checks in application validation. Selection uniqueness rests on a non-null PK, not a nullable status or unsupported partial index. The composite FKs enforce same-owner activation and membership. SQL NULL on license selection means no selected license. It never grants access to a licensed plugin.

## Representative access paths

| Access pattern | Proposed access path and verification |
|---|---|
| Canonical login | Namespace and reserved canonical bytes. Verify Unicode collisions, release states and concurrent duplicate requests. |
| Effective authorization | Active assignments by user and state, explicit role/capability joins, provider availability and authoritative database snapshot. Verify no permission/scope mixing. |
| Registry dependency discovery | Version/target composite and reverse target index for impacted dependents. Resolve unavailable stable keys without losing declarations. |
| License effective lookup | Selection PK, activation and record owner references, then time and verification evaluation. Schedule scan narrows by proposed start and outcome. |
| Branch subtree and capacity | Parent/state and branch/member state access paths. Bound traversal and verify active direct count and concurrent changes. |
| Quota and events | Unique entitlement/subject/period and event operation keys. Verify idempotency and reversal behavior. |
| Audit and notifications | Subject/time, correlation, and recipient/read filters. Bound pagination and use stable ties for audit traversal. |
| CRUD filter and export | Owner-operated indexed resource queries under the same policy as interactive reads. Reject unbounded sorts and unsupported filters. |

Check query plans against representative data, writes, long identifier lengths and approved host limits. Count explicit secondary non-unique indexes separately from PKs, unique keys and later automatically supporting FK indexes.

References: [MariaDB foreign keys](https://mariadb.com/docs/server/ha-and-performance/optimization-and-tuning/optimization-and-indexes/foreign-keys), [InnoDB limits](https://mariadb.com/docs/server/server-usage/storage-engines/innodb/innodb-limitations), [MariaDB JSON](https://mariadb.com/docs/server/reference/data-types/string-data-types/json), [MySQL table constraints](https://dev.mysql.com/doc/refman/8.4/en/create-table.html).

