# Plugin Architecture Traceability

All active requirements are assessed against the accepted baseline. No new requirement IDs or release changes. Retired Branch activation requirements remain in the [historical successor map](../../plugins/BRANCH_MANAGEMENT_SRS.md#psd-004-r2-historical-successor-mapping). For complete proposed contribution owners and responsibilities see [contracts](PLUGIN_EXTENSION_CONTRACTS.md); for DB-A01–03 see [database reconciliation](PLUGIN_DATABASE_AND_MIGRATIONS.md).

| Requirement | Source responsibility | Classification | Plugin mapping and rationale | Baseline release | Status |
|---|---|---|---|---|---|
| FR-AUTH-001 | Authenticate by email or username | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-AUTH-002 | Enforce account status | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-AUTH-003 | Secure session lifecycle | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-AUTH-004 | Recover and change credentials | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-AUTH-005 | Rate-limit authentication attempts | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-AUTH-006 | Store passwords using approved secure hashing | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-USER-001 | Manage users | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-USER-002 | Find users | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-USER-003 | Protect account administration | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-USER-004 | Protect user data | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-ROLE-001 | Manage and protect roles | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ROLE-002 | Revoke disabled role grants safely | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-001 | Authorize server requests | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy (PC-07) | Foundation | NOT IMPLEMENTED |
| FR-PERM-002 | Apply permission changes | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-003 | Register plugin permissions | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PERM-004 | Deny by default | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy | Foundation | NOT IMPLEMENTED |
| FR-PERM-005 | Compose multiple scoped role grants safely | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy (PC-06, PC-07, PC-08, PC-15) | Foundation | NOT IMPLEMENTED |
| FR-PERM-006 | Keep direct user grants disabled by default | Shared Core contract responsibility | PC-07–08 and Core assignment-bound policy | Future Releases | NOT IMPLEMENTED |
| FR-CSA-001 | Separate and protect privilege levels | Security or lifecycle invariant | Core protected capability and continuity; plugins cannot bypass it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CSA-002 | Audit privileged operations | Security or lifecycle invariant | Core protected capability and continuity; plugins cannot bypass it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CSA-003 | Protect administrative access continuity | Security or lifecycle invariant | Core protected capability and continuity; plugins cannot bypass it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-001 | Manage client profile | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-002 | Apply client configuration | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CLIENT-003 | Delegate configurable client capabilities | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-DASH-001 | Render authorized dashboard | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-23) | Foundation | NOT IMPLEMENTED |
| FR-DASH-002 | Manage dashboard widgets | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-001 | Record security-relevant events | Security or lifecycle invariant | PC-27; redacted attributable outcomes (PC-12, PC-27) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-002 | Audit system changes | Security or lifecycle invariant | PC-27; redacted attributable outcomes | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-AUDIT-003 | Protect audit disclosure | Security or lifecycle invariant | PC-27; redacted attributable outcomes (PC-27) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEC-001 | Validate untrusted input | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| FR-SEC-002 | Protect browser requests | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| FR-SEC-003 | Protect files and archives | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEC-004 | Protect secrets and failures | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| FR-SET-001 | Manage scoped settings | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-10) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SET-002 | Validate and audit settings | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-001 | Discover and inspect packages | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-002 | Validate package trust and compatibility | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-01) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-003 | Install safely | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-01) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-004 | Activate and deactivate | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-04) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-005 | Resolve dependencies | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-03, PC-14) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-006 | Execute controlled migrations | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-05) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-007 | Update with verified recovery mechanism | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-05, PC-28) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-008 | Uninstall and retain data | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-04) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-009 | Audit lifecycle | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-010 | Contain optional failures | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-001 | Enforce CRUD authorization | Shared Core contract responsibility | PC-11; validated metadata and owner action (PC-11) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-002 | Render validated schemas | Shared Core contract responsibility | PC-11; validated metadata and owner action (PC-11) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-003 | Search and paginate records | Shared Core contract responsibility | PC-11; validated metadata and owner action | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-004 | Integrate relationships and files | Shared Core contract responsibility | PC-11; validated metadata and owner action | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-005 | Control generation and execution | Shared Core contract responsibility | PC-11; validated metadata and owner action | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-CRUD-006 | Integrate audit and data exchange | Shared Core contract responsibility | PC-11; validated metadata and owner action | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-THEME-001 | Manage administration themes | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-24) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-THEME-002 | Separate public theme scope | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Future Releases | NOT IMPLEMENTED |
| FR-MENU-001 | Register core and plugin menus | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-09) | Foundation | NOT IMPLEMENTED |
| FR-MENU-002 | Protect routes independently of menus | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-09) | Foundation | NOT IMPLEMENTED |
| FR-MEDIA-001 | Validate and store media | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-21) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-MEDIA-002 | Manage media access | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-NOTIFY-001 | Deliver in-app notifications | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-22) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-NOTIFY-002 | Register plugin notifications | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-I18N-001 | Localize interface content | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-20) | Commercial Core | NOT IMPLEMENTED |
| FR-I18N-002 | Format locale-sensitive values | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Commercial Core | NOT IMPLEMENTED |
| FR-IO-001 | Authorize imports and exports | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-26) | Commercial Core | NOT IMPLEMENTED |
| FR-IO-002 | Validate import data | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Commercial Core | NOT IMPLEMENTED |
| FR-IO-003 | Prevent unsafe exports/imports | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Commercial Core | NOT IMPLEMENTED |
| FR-BACKUP-001 | Create protected backups | Deployment or operational gate | Verified recovery before mutation; no operation performed | Commercial Core | NOT IMPLEMENTED |
| FR-BACKUP-002 | Restore with preflight and audit | Deployment or operational gate | Verified recovery before mutation; no operation performed | Commercial Core | NOT IMPLEMENTED |
| FR-HEALTH-001 | Report operational health safely | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-28) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-HEALTH-002 | Redact diagnostics | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-UPDATE-001 | Validate updates | Deployment or operational gate | Independent update and approved recovery path | Commercial Core | NOT IMPLEMENTED |
| FR-UPDATE-002 | Preflight and recover updates | Deployment or operational gate | Independent update and approved recovery path | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-001 | Report commercial license status and applicability | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-002 | Enforce trusted commercial licensing applicability | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary (PC-18) | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-003 | Issue commercial licenses in the authorized developer environment | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-004 | Verify and apply authentic applicable licenses | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary (PC-18) | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-005 | Support configurable validity and effective starts | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-006 | Enforce expiry while preserving recovery and data | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-007 | Apply authorized renewals and replacements | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-008 | Apply optional registered commercial entitlements | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-009 | Protect license issuance and application | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-LICENSE-010 | Preserve license history and fail safely | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| FR-API-001 | Protect versioned API operations | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-06, PC-25) | Commercial Core | NOT IMPLEMENTED |
| FR-API-002 | Register plugin API routes safely | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SEO-001 | Provide public SEO metadata | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Future Releases | NOT IMPLEMENTED |
| FR-SEO-002 | Protect private resources independently of indexing | Not applicable to a dedicated plugin extension | The named behavior remains with its Core owner; use published services only if a plugin needs it | Foundation | NOT IMPLEMENTED |
| FR-SPA-001 | Navigate without normal full reloads | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 | Foundation | NOT IMPLEMENTED |
| FR-SPA-002 | Maintain route and session behavior | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 | Foundation | NOT IMPLEMENTED |
| FR-SPA-003 | Provide persistent admin shell | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 | Foundation | NOT IMPLEMENTED |
| FR-SPA-004 | Handle interaction states | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 | Foundation | NOT IMPLEMENTED |
| FR-SPA-005 | Respect plugin state and permissions | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-SPA-006 | Validate dynamic plugin assets | Frontend architecture dependency | PC-17; PSD-007 and DEC-014 (PC-17) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-011 | Discover registered plugins and extensions dynamically | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-02, PC-13) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-012 | Use stable plugin identifiers | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-PLUGIN-013 | Apply lifecycle-aware plugin eligibility | Direct plugin architecture responsibility | Registry, dependency and lifecycle contracts PC-01–05 (PC-02) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ENT-001 | Discover extensible entitlement definitions | Plugin integration responsibility | PC-19; dynamic definitions and safe enforcement (PC-19) | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-ENT-002 | Enforce entitlements separately from authorization | Plugin integration responsibility | PC-19; dynamic definitions and safe enforcement (PC-19) | Reference Plugin | NOT IMPLEMENTED |
| FR-ENT-003 | Preserve entitlement history | Plugin integration responsibility | PC-19; dynamic definitions and safe enforcement | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-PERF-001 | Measure performance | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-REL-001 | Preserve core operation | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-AVAIL-001 | Define availability policy | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Commercial Core | NOT IMPLEMENTED |
| NFR-SEC-001 | Verify security controls | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-MAINT-001 | Maintain readable changes | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-EXT-001 | Preserve extension compatibility | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-TEST-001 | Verify release requirements | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-ACCESS-001 | Target accessible admin UI | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-USAB-001 | Provide actionable feedback | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-COMPAT-001 | Publish compatibility matrix | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-PORT-001 | Avoid unapproved platform dependencies | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Foundation | NOT IMPLEMENTED |
| NFR-DEPLOY-001 | Protect production document root | Shared Core contract responsibility | Owning Core service publishes only applicable plugin integration (PC-16) | Foundation | NOT IMPLEMENTED |
| NFR-RECOV-001 | Test recovery claims | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Commercial Core | NOT IMPLEMENTED |
| NFR-OBS-001 | Make health output safe and useful | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Core and Plugin MVP | NOT IMPLEMENTED |
| NFR-DATA-001 | Preserve integrity and isolation | Database design dependency | Preserve accepted ownership, referential integrity and transaction boundaries | Foundation | NOT IMPLEMENTED |
| NFR-SCALE-001 | Establish capacity through evidence | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Commercial Core | NOT IMPLEMENTED |
| NFR-I18N-001 | Preserve localization readiness | Deployment or operational gate | Verify the named quality attribute in the relevant runtime and hosting task | Commercial Core | NOT IMPLEMENTED |
| BR-001 | Isolate client installations | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| BR-002 | Separate test data | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| BR-003 | Keep core independent | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-004 | No plugin core patches | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-005 | Disable means inactive | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-006 | Retain data on ordinary uninstall | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-007 | Enforce server-side access | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| BR-008 | Trust executable PHP plugins | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-009 | Audit privileged operations | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-010 | Apply branch scope everywhere | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Reference Plugin | NOT IMPLEMENTED |
| BR-011 | Prevent hierarchy cycles | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Reference Plugin | NOT IMPLEMENTED |
| BR-012 | Protect commercial license artifacts and secrets | Plugin integration responsibility | PC-18 and PC-19; independent lifecycle and issuer boundary | Commercial Core | NOT IMPLEMENTED |
| BR-013 | No unapproved external service | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | All releases | NOT IMPLEMENTED |
| BR-014 | Protect application files | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Foundation | NOT IMPLEMENTED |
| BR-015 | Keep Branch Management optional | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-016 | Discover plugin catalogs dynamically | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-017 | Preserve effective access restrictions | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| BR-018 | Keep business feature entitlements extensible | Security or lifecycle invariant | Preserve applicable Core policy independently of plugin metadata | Core and Plugin MVP | NOT IMPLEMENTED |
| FR-BRANCH-001 | Create and inspect branches | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-002 | Maintain configurable hierarchy integrity | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-003 | Identify a branch | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-004 | Activate and deactivate branches | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-005 | Search and list within scope | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-006 | Manage multiple scoped memberships | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-007 | Resolve explicitly granted descendant scope | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency (PC-08) | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-008 | Enforce active direct membership capacity | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-012 | Provide branch reports | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-013 | Audit branch operations | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-014 | Control branch lifecycle and archival | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-016 | Separate branch administrative status from commercial validity | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-018 | Make plugin restrictions optional and disabled by default | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-019 | Select eligible plugins dynamically | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-020 | Enforce enabled plugin restrictions | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-021 | Discover extensible feature entitlements | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-022 | Enforce applicable entitlements as separate gates | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-023 | Preserve historical entitlement references | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
| FR-BRANCH-024 | Respect optional Branch Management dependency | Plugin integration responsibility | Optional reference owner, PC-08 and PC-11; Core has no branch dependency | Reference Plugin | NOT IMPLEMENTED |
