# Database Requirements Traceability

The 150 active rows preserve the [accepted requirement identities and release labels](../REQUIREMENTS_TRACEABILITY_MATRIX.md). Historical retired IDs remain in the [Branch SRS successor mapping](../plugins/BRANCH_MANAGEMENT_SRS.md#psd-004-r2-historical-successor-mapping). Shared boundary entries describe domain applicability, not an obligation to use every listed table in each operation.

A direct persistence. B shared persistence. C integrity constraint. D transactional invariant. E derived query or read model. F external or filesystem. G application-only. H deferred. I not applicable to dedicated persistence with rationale.

| Requirement | Responsibility | Class | Database design mapping and rationale | Baseline release | Status |
|---|---|---|---|---|---|
| FR-AUTH-001 | Authenticate by email or username | C | account_identifiers, users and account_passwords / TX-01 | Foundation | NOT IMPLEMENTED |
| FR-AUTH-002 | Enforce account status | B | Shared owner boundary: account_identifiers, account_passwords. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-AUTH-003 | Secure session lifecycle | B | Shared owner boundary: account_identifiers, account_passwords. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-AUTH-004 | Recover and change credentials | B | Shared owner boundary: account_identifiers, account_passwords. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-AUTH-005 | Rate-limit authentication attempts | B | Shared owner boundary: account_identifiers, account_passwords. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-AUTH-006 | Store passwords using approved secure hashing | B | Shared owner boundary: account_identifiers, account_passwords. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-USER-001 | Manage users | B | Shared owner boundary: users. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-USER-002 | Find users | B | Shared owner boundary: users. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-USER-003 | Protect account administration | B | Shared owner boundary: users. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-USER-004 | Protect user data | B | Shared owner boundary: users. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-ROLE-001 | Manage and protect roles | B | Shared owner boundary: roles. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ROLE-002 | Revoke disabled role grants safely | D | roles, role_assignments, authorization_guard / TX-02–03 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-001 | Authorize server requests | B | Shared owner boundary: permissions, role_permissions, resource_scopes, role_assignments. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-PERM-002 | Apply permission changes | B | Shared owner boundary: permissions, role_permissions, resource_scopes, role_assignments. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-003 | Register plugin permissions | B | Shared owner boundary: permissions, role_permissions, resource_scopes, role_assignments. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-004 | Deny by default | B | Shared owner boundary: permissions, role_permissions, resource_scopes, role_assignments. Use-case-specific storage derives from the owner contract. | Foundation | NOT IMPLEMENTED |
| FR-PERM-005 | Compose multiple scoped role grants safely | D | role_assignments, resource_scopes, authorization_guard / TX-02–03 | Foundation | NOT IMPLEMENTED |
| FR-PERM-006 | Keep direct user grants disabled by default | B | Shared owner boundary: permissions, role_permissions, resource_scopes, role_assignments. Use-case-specific storage derives from the owner contract. | Future Releases | NOT IMPLEMENTED |
| FR-CSA-001 | Separate and protect privilege levels | B | Shared owner boundary: authorization_guard. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CSA-002 | Audit privileged operations | B | Shared owner boundary: authorization_guard. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CSA-003 | Protect administrative access continuity | D | authorization_guard and effective protected access relationships / TX-02 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-001 | Manage client profile | B | Shared owner boundary: admin_delegations. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-002 | Apply client configuration | B | Shared owner boundary: admin_delegations. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-003 | Delegate configurable client capabilities | B | Shared owner boundary: admin_delegations. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-DASH-001 | Render authorized dashboard | E | Derived owner-scoped queries; authorize widgets on request | Foundation | NOT IMPLEMENTED |
| FR-DASH-002 | Manage dashboard widgets | E | Derived owner-scoped queries; authorize widgets on request | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-001 | Record security-relevant events | B | Shared owner boundary: audit_events. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-002 | Audit system changes | B | Shared owner boundary: audit_events. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-003 | Protect audit disclosure | B | Shared owner boundary: audit_events. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEC-001 | Validate untrusted input | G | Application security; use authorization and protected audit context where applicable | Foundation | NOT IMPLEMENTED |
| FR-SEC-002 | Protect browser requests | G | Application security; use authorization and protected audit context where applicable | Foundation | NOT IMPLEMENTED |
| FR-SEC-003 | Protect files and archives | G | Application security; use authorization and protected audit context where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEC-004 | Protect secrets and failures | G | Application security; use authorization and protected audit context where applicable | Foundation | NOT IMPLEMENTED |
| FR-SET-001 | Manage scoped settings | B | Shared owner boundary: setting_definitions, setting_values. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SET-002 | Validate and audit settings | B | Shared owner boundary: setting_definitions, setting_values. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-001 | Discover and inspect packages | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-002 | Validate package trust and compatibility | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-003 | Install safely | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-004 | Activate and deactivate | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-005 | Resolve dependencies | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-006 | Execute controlled migrations | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-007 | Update with verified recovery mechanism | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-008 | Uninstall and retain data | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-009 | Audit lifecycle | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-010 | Contain optional failures | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-001 | Enforce CRUD authorization | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-002 | Render validated schemas | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-003 | Search and paginate records | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-004 | Integrate relationships and files | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-005 | Control generation and execution | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-006 | Integrate audit and data exchange | B | Shared owner boundary: crud_definitions. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-THEME-001 | Manage administration themes | F | Compiled assets, registry metadata and typed preferences | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-THEME-002 | Separate public theme scope | F | Compiled assets, registry metadata and typed preferences | Future Releases | NOT IMPLEMENTED |
| FR-MENU-001 | Register core and plugin menus | E | Eligible registry contributions and scoped settings; no menu visibility authorization | Foundation | NOT IMPLEMENTED |
| FR-MENU-002 | Protect routes independently of menus | E | Eligible registry contributions and scoped settings; no menu visibility authorization | Foundation | NOT IMPLEMENTED |
| FR-MEDIA-001 | Validate and store media | B | Shared owner boundary: media_assets. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-MEDIA-002 | Manage media access | B | Shared owner boundary: media_assets. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-NOTIFY-001 | Deliver in-app notifications | B | Shared owner boundary: notifications. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-NOTIFY-002 | Register plugin notifications | B | Shared owner boundary: notifications. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-I18N-001 | Localize interface content | F | Catalog files plus validated locale preference | Commercial Core | NOT IMPLEMENTED |
| FR-I18N-002 | Format locale-sensitive values | F | Catalog files plus validated locale preference | Commercial Core | NOT IMPLEMENTED |
| FR-IO-001 | Authorize imports and exports | B | Shared owner boundary: transfer_jobs. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-IO-002 | Validate import data | B | Shared owner boundary: transfer_jobs. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-IO-003 | Prevent unsafe exports/imports | B | Shared owner boundary: transfer_jobs. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-BACKUP-001 | Create protected backups | F | Protected off-database copies and conditional maintenance_operations evidence | Commercial Core | NOT IMPLEMENTED |
| FR-BACKUP-002 | Restore with preflight and audit | F | Protected off-database copies and conditional maintenance_operations evidence | Commercial Core | NOT IMPLEMENTED |
| FR-HEALTH-001 | Report operational health safely | E | Derived health indicators and operational evidence; no default metrics ledger | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-HEALTH-002 | Redact diagnostics | E | Derived health indicators and operational evidence; no default metrics ledger | Foundation | NOT IMPLEMENTED |
| FR-UPDATE-001 | Validate updates | B | Shared owner boundary: maintenance_operations. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-UPDATE-002 | Preflight and recover updates | B | Shared owner boundary: maintenance_operations. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-001 | Report commercial license status and applicability | B | Shared owner boundary: license_records, license_verifications, license_activations, license_selections, entitlement_definitions, license_entitlements, entitlement_usage, entitlement_usage_events. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-002 | Enforce trusted commercial licensing applicability | B | Shared owner boundary: license_records, license_verifications, license_activations, license_selections, entitlement_definitions, license_entitlements, entitlement_usage, entitlement_usage_events. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-003 | Issue commercial licenses in the authorized developer environment | H | Developer issuer conceptual ownership only; exact issuer persistence deferred | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-004 | Verify and apply authentic applicable licenses | D | license_records, license_verifications, license_activations, license_selections / TX-05 | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-005 | Support configurable validity and effective starts | C | license_activations, license_selections / TX-06; clock semantics remain open | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-006 | Enforce expiry while preserving recovery and data | E | license_selections with verified activation interval; no deletion | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-007 | Apply authorized renewals and replacements | D | license_records, license_activations, license_selections / TX-05 | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-008 | Apply optional registered commercial entitlements | B | entitlement_definitions, license_entitlements, plugin_restriction_policies, plugin_restriction_entries | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-009 | Protect license issuance and application | B | Shared owner boundary: license_records, license_verifications, license_activations, license_selections, entitlement_definitions, license_entitlements, entitlement_usage, entitlement_usage_events. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-010 | Preserve license history and fail safely | B | Shared owner boundary: license_records, license_verifications, license_activations, license_selections, entitlement_definitions, license_entitlements, entitlement_usage, entitlement_usage_events. Use-case-specific storage derives from the owner contract. | Commercial Core | NOT IMPLEMENTED |
| FR-API-001 | Protect versioned API operations | G | Owner services and authorization; dedicated API credentials deferred | Commercial Core | NOT IMPLEMENTED |
| FR-API-002 | Register plugin API routes safely | G | Owner services and authorization; dedicated API credentials deferred | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEO-001 | Provide public SEO metadata | G | Request authorization and approved public metadata; no SEO access-control table | Future Releases | NOT IMPLEMENTED |
| FR-SEO-002 | Protect private resources independently of indexing | G | Request authorization and approved public metadata; no SEO access-control table | Foundation | NOT IMPLEMENTED |
| FR-SPA-001 | Navigate without normal full reloads | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Foundation | NOT IMPLEMENTED |
| FR-SPA-002 | Maintain route and session behavior | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Foundation | NOT IMPLEMENTED |
| FR-SPA-003 | Provide persistent admin shell | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Foundation | NOT IMPLEMENTED |
| FR-SPA-004 | Handle interaction states | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Foundation | NOT IMPLEMENTED |
| FR-SPA-005 | Respect plugin state and permissions | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SPA-006 | Validate dynamic plugin assets | G | Application or infrastructure behavior evaluated in the named requirement; no dedicated table justified | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-011 | Discover registered plugins and extensions dynamically | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-012 | Use stable plugin identifiers | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-013 | Apply lifecycle-aware plugin eligibility | B | Shared owner boundary: plugins, plugin_versions, plugin_dependencies, plugin_migration_history, plugin_restriction_policies, plugin_restriction_entries. Use-case-specific storage derives from the owner contract. | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ENT-001 | Discover extensible entitlement definitions | B | entitlement_definitions, license_entitlements and entitlement_usage | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ENT-002 | Enforce entitlements separately from authorization | B | entitlement_definitions, license_entitlements and entitlement_usage | Reference Plugin | NOT IMPLEMENTED |
| FR-ENT-003 | Preserve entitlement history | B | entitlement_definitions, license_entitlements and entitlement_usage | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-PERF-001 | Measure performance | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Foundation | NOT IMPLEMENTED |
| NFR-REL-001 | Preserve core operation | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-AVAIL-001 | Define availability policy | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Commercial Core | NOT IMPLEMENTED |
| NFR-SEC-001 | Verify security controls | G | Application security; use authorization and protected audit context where applicable | Foundation | NOT IMPLEMENTED |
| NFR-MAINT-001 | Maintain readable changes | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Foundation | NOT IMPLEMENTED |
| NFR-EXT-001 | Preserve extension compatibility | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-TEST-001 | Verify release requirements | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Foundation | NOT IMPLEMENTED |
| NFR-ACCESS-001 | Target accessible admin UI | I | Quality evidence for Target accessible admin UI; validate behavior and deployment assumptions before adding storage | Foundation | NOT IMPLEMENTED |
| NFR-USAB-001 | Provide actionable feedback | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Foundation | NOT IMPLEMENTED |
| NFR-COMPAT-001 | Publish compatibility matrix | I | Quality evidence for Publish compatibility matrix; validate behavior and deployment assumptions before adding storage | Foundation | NOT IMPLEMENTED |
| NFR-PORT-001 | Avoid unapproved platform dependencies | I | Quality evidence belongs to workload, architecture or UI verification; no dedicated persistence | Foundation | NOT IMPLEMENTED |
| NFR-DEPLOY-001 | Protect production document root | I | Quality evidence for Protect production document root; validate behavior and deployment assumptions before adding storage | Foundation | NOT IMPLEMENTED |
| NFR-RECOV-001 | Test recovery claims | I | Quality evidence for Test recovery claims; validate behavior and deployment assumptions before adding storage | Commercial Core | NOT IMPLEMENTED |
| NFR-OBS-001 | Make health output safe and useful | I | Quality evidence for Make health output safe and useful; validate behavior and deployment assumptions before adding storage | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-DATA-001 | Preserve integrity and isolation | C | Ownership-proven references and transactional invariants across participating domains | Foundation | NOT IMPLEMENTED |
| NFR-SCALE-001 | Establish capacity through evidence | I | Quality evidence for Establish capacity through evidence; validate behavior and deployment assumptions before adding storage | Commercial Core | NOT IMPLEMENTED |
| NFR-I18N-001 | Preserve localization readiness | F | Catalog files plus validated locale preference | Commercial Core | NOT IMPLEMENTED |
| BR-001 | Isolate client installations | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Foundation | NOT IMPLEMENTED |
| BR-002 | Separate test data | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Foundation | NOT IMPLEMENTED |
| BR-003 | Keep core independent | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-004 | No plugin core patches | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-005 | Disable means inactive | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-006 | Retain data on ordinary uninstall | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-007 | Enforce server-side access | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Foundation | NOT IMPLEMENTED |
| BR-008 | Trust executable PHP plugins | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-009 | Audit privileged operations | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-010 | Apply branch scope everywhere | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Reference Plugin | NOT IMPLEMENTED |
| BR-011 | Prevent hierarchy cycles | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Reference Plugin | NOT IMPLEMENTED |
| BR-012 | Protect commercial license artifacts and secrets | G | Issuer/verifier secrecy controls and protected audit; private signing material excluded | Commercial Core | NOT IMPLEMENTED |
| BR-013 | No unapproved external service | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | All releases | NOT IMPLEMENTED |
| BR-014 | Protect application files | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Foundation | NOT IMPLEMENTED |
| BR-015 | Keep Branch Management optional | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-016 | Discover plugin catalogs dynamically | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-017 | Preserve effective access restrictions | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-018 | Keep business feature entitlements extensible | G | Cross-cutting owner and policy invariants; use named domain transaction where applicable | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-BRANCH-001 | Create and inspect branches | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-002 | Maintain configurable hierarchy integrity | C | branches and branch_hierarchy_guard / TX-08 | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-003 | Identify a branch | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-004 | Activate and deactivate branches | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-005 | Search and list within scope | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-006 | Manage multiple scoped memberships | D | branch_memberships, branch_primary_memberships / TX-09 | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-007 | Resolve explicitly granted descendant scope | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-008 | Enforce active direct membership capacity | D | branches, branch_memberships / TX-09 | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-012 | Provide branch reports | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-013 | Audit branch operations | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-014 | Control branch lifecycle and archival | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-016 | Separate branch administrative status from commercial validity | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-018 | Make plugin restrictions optional and disabled by default | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-019 | Select eligible plugins dynamically | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-020 | Enforce enabled plugin restrictions | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-021 | Discover extensible feature entitlements | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-022 | Enforce applicable entitlements as separate gates | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-023 | Preserve historical entitlement references | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-024 | Respect optional Branch Management dependency | A | Optional branch ownership: branches, branch_codes and branch_memberships as applicable | Reference Plugin | NOT IMPLEMENTED |

