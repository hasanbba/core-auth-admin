# PSD Engineering and Security Standards

Authorized documentation, aligned to the existing modular monolith and protected architecture. Rules do not create application requirement IDs or approve implementation. **MUST** is mandatory; **MUST NOT** prohibits behavior; **SHOULD** is the recommended default requiring justification to depart; **MAY** permits an option; **PROPOSED** awaits approval or technical validation; **PENDING** marks an unresolved policy or dependency. Each rule includes scope/baseline and required evidence in its document. No exception is implied. See [exception governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

Read foundations and language standards first, then domain security and operations, then review/verification and traceability.

- [engineering standards](ENGINEERING_STANDARDS.md)
- [code organization and naming](CODE_ORGANIZATION_AND_NAMING.md)
- [code comments and documentation](CODE_COMMENTS_AND_DOCUMENTATION.md)
- [php coding standards](PHP_CODING_STANDARDS.md)
- [laravel coding standards](LARAVEL_CODING_STANDARDS.md)
- [vue coding standards](VUE_CODING_STANDARDS.md)
- [javascript coding standards](JAVASCRIPT_CODING_STANDARDS.md)
- [html css and bootstrap standards](HTML_CSS_AND_BOOTSTRAP_STANDARDS.md)
- [inertia and frontend standards](INERTIA_AND_FRONTEND_STANDARDS.md)
- [database coding standards](DATABASE_CODING_STANDARDS.md)
- [database transaction and migration standards](DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md)
- [plugin development standards](PLUGIN_DEVELOPMENT_STANDARDS.md)
- [plugin package and lifecycle security](PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md)
- [authentication and session security](AUTHENTICATION_AND_SESSION_SECURITY.md)
- [authorization and scope security](AUTHORIZATION_AND_SCOPE_SECURITY.md)
- [commercial licensing security](COMMERCIAL_LICENSING_SECURITY.md)
- [entitlement and business rule security](ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md)
- [application security standards](APPLICATION_SECURITY_STANDARDS.md)
- [frontend security standards](FRONTEND_SECURITY_STANDARDS.md)
- [file api and integration security](FILE_API_AND_INTEGRATION_SECURITY.md)
- [secrets logging and audit standards](SECRETS_LOGGING_AND_AUDIT_STANDARDS.md)
- [data protection and retention standards](DATA_PROTECTION_AND_RETENTION_STANDARDS.md)
- [deployment and environment security](DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md)
- [dependency and supply chain security](DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md)
- [backup recovery and incident standards](BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md)
- [testing and security verification standards](TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md)
- [code review and quality gates](CODE_REVIEW_AND_QUALITY_GATES.md)
- [ai agent and change management standards](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md)
- [Requirements, module and contract traceability](STANDARDS_TRACEABILITY_MATRIX.md)

## Identifier registry

| Identifier | Rule document | Scope | Baseline |
|---|---|---|---|
| STD-ENG-001 | [engineering standards](ENGINEERING_STANDARDS.md) | Approved modular monolith and proportional technology choices | DEC-004, DEC-005 |
| STD-ENG-002 | [engineering standards](ENGINEERING_STANDARDS.md) | Approved modular monolith and proportional technology choices | DEC-004, DEC-005 |
| STD-ENG-003 | [engineering standards](ENGINEERING_STANDARDS.md) | Approved modular monolith and proportional technology choices | DEC-004, DEC-005 |
| STD-ENG-004 | [code organization and naming](CODE_ORGANIZATION_AND_NAMING.md) | Ownership, naming and filesystem portability | DEC-025, DEC-030 |
| STD-ENG-005 | [code organization and naming](CODE_ORGANIZATION_AND_NAMING.md) | Ownership, naming and filesystem portability | DEC-025, DEC-030 |
| STD-ENG-006 | [code organization and naming](CODE_ORGANIZATION_AND_NAMING.md) | Ownership, naming and filesystem portability | DEC-025, DEC-030 |
| STD-DOC-001 | [code comments and documentation](CODE_COMMENTS_AND_DOCUMENTATION.md) | Comments, PHPDoc, JSDoc and durable docs | NFR-MAINT-001 |
| STD-DOC-002 | [code comments and documentation](CODE_COMMENTS_AND_DOCUMENTATION.md) | Comments, PHPDoc, JSDoc and durable docs | NFR-MAINT-001 |
| STD-DOC-003 | [code comments and documentation](CODE_COMMENTS_AND_DOCUMENTATION.md) | Comments, PHPDoc, JSDoc and durable docs | NFR-MAINT-001 |
| STD-PHP-001 | [php coding standards](PHP_CODING_STANDARDS.md) | PHP readability and boundary design | DEC-001 |
| STD-PHP-002 | [php coding standards](PHP_CODING_STANDARDS.md) | PHP readability and boundary design | DEC-001 |
| STD-PHP-003 | [php coding standards](PHP_CODING_STANDARDS.md) | PHP readability and boundary design | DEC-001 |
| STD-LAR-001 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-LAR-002 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-LAR-003 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-LAR-004 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-LAR-005 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-LAR-006 | [laravel coding standards](LARAVEL_CODING_STANDARDS.md) | HTTP, validation and domain boundaries | DEC-001, FR-API-001 |
| STD-VUE-001 | [vue coding standards](VUE_CODING_STANDARDS.md) | Vue 3 component and shell ownership | DEC-002, DEC-032 |
| STD-VUE-002 | [vue coding standards](VUE_CODING_STANDARDS.md) | Vue 3 component and shell ownership | DEC-002, DEC-032 |
| STD-JS-001 | [javascript coding standards](JAVASCRIPT_CODING_STANDARDS.md) | JavaScript modules and async behavior | DEC-002, FR-SPA-006 |
| STD-JS-002 | [javascript coding standards](JAVASCRIPT_CODING_STANDARDS.md) | JavaScript modules and async behavior | DEC-002, FR-SPA-006 |
| STD-HTML-001 | [html css and bootstrap standards](HTML_CSS_AND_BOOTSTRAP_STANDARDS.md) | Semantic markup, accessible Bootstrap presentation | DEC-003, OD-027 |
| STD-HTML-002 | [html css and bootstrap standards](HTML_CSS_AND_BOOTSTRAP_STANDARDS.md) | Semantic markup, accessible Bootstrap presentation | DEC-003, OD-027 |
| STD-HTML-003 | [html css and bootstrap standards](HTML_CSS_AND_BOOTSTRAP_STANDARDS.md) | Semantic markup, accessible Bootstrap presentation | DEC-003, OD-027 |
| STD-ENG-007 | [inertia and frontend standards](INERTIA_AND_FRONTEND_STANDARDS.md) | SPA orchestration and reusable forms | DEC-014, DEC-032, DEC-033 |
| STD-ENG-008 | [inertia and frontend standards](INERTIA_AND_FRONTEND_STANDARDS.md) | SPA orchestration and reusable forms | DEC-014, DEC-032, DEC-033 |
| STD-ENG-009 | [inertia and frontend standards](INERTIA_AND_FRONTEND_STANDARDS.md) | SPA orchestration and reusable forms | DEC-014, DEC-032, DEC-033 |
| STD-DB-001 | [database coding standards](DATABASE_CODING_STANDARDS.md) | Relational integrity, ownership and query discipline | DEC-025 |
| STD-DB-002 | [database coding standards](DATABASE_CODING_STANDARDS.md) | Relational integrity, ownership and query discipline | DEC-025 |
| STD-DB-003 | [database coding standards](DATABASE_CODING_STANDARDS.md) | Relational integrity, ownership and query discipline | DEC-025 |
| STD-DB-004 | [database transaction and migration standards](DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md) | Concurrency, change safety and recovery | DEC-028, DEC-029 |
| STD-DB-005 | [database transaction and migration standards](DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md) | Concurrency, change safety and recovery | DEC-028, DEC-029 |
| STD-DB-006 | [database transaction and migration standards](DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md) | Concurrency, change safety and recovery | DEC-028, DEC-029 |
| STD-PLG-001 | [plugin development standards](PLUGIN_DEVELOPMENT_STANDARDS.md) | Independent lifecycle and versioned owner contracts | DEC-023, DEC-030, PC-17 |
| STD-PLG-002 | [plugin development standards](PLUGIN_DEVELOPMENT_STANDARDS.md) | Independent lifecycle and versioned owner contracts | DEC-023, DEC-030, PC-17 |
| STD-PLG-003 | [plugin development standards](PLUGIN_DEVELOPMENT_STANDARDS.md) | Independent lifecycle and versioned owner contracts | DEC-023, DEC-030, PC-17 |
| STD-PLG-004 | [plugin package and lifecycle security](PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md) | Artifact trust, private staging and lifecycle controls | DEC-030, DEC-031 |
| STD-PLG-005 | [plugin package and lifecycle security](PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md) | Artifact trust, private staging and lifecycle controls | DEC-030, DEC-031 |
| STD-PLG-006 | [plugin package and lifecycle security](PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md) | Artifact trust, private staging and lifecycle controls | DEC-030, DEC-031 |
| STD-PLG-007 | [plugin package and lifecycle security](PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md) | Artifact trust, private staging and lifecycle controls | DEC-030, DEC-031 |
| STD-AUTH-001 | [authentication and session security](AUTHENTICATION_AND_SESSION_SECURITY.md) | Identity, password and session invariants | FR-AUTH-001, FR-AUTH-003, OD-028 |
| STD-AUTH-002 | [authentication and session security](AUTHENTICATION_AND_SESSION_SECURITY.md) | Identity, password and session invariants | FR-AUTH-001, FR-AUTH-003, OD-028 |
| STD-AUTH-003 | [authentication and session security](AUTHENTICATION_AND_SESSION_SECURITY.md) | Identity, password and session invariants | FR-AUTH-001, FR-AUTH-003, OD-028 |
| STD-AUTHZ-001 | [authorization and scope security](AUTHORIZATION_AND_SCOPE_SECURITY.md) | Current actor, resource and assignment decisions | DEC-022, DEC-029, FR-PERM-005 |
| STD-AUTHZ-002 | [authorization and scope security](AUTHORIZATION_AND_SCOPE_SECURITY.md) | Current actor, resource and assignment decisions | DEC-022, DEC-029, FR-PERM-005 |
| STD-AUTHZ-003 | [authorization and scope security](AUTHORIZATION_AND_SCOPE_SECURITY.md) | Current actor, resource and assignment decisions | DEC-022, DEC-029, FR-PERM-005 |
| STD-LIC-001 | [commercial licensing security](COMMERCIAL_LICENSING_SECURITY.md) | Independent commercial eligibility, trusted issuance and failure | DEC-024, DEC-027, DEC-028 |
| STD-LIC-002 | [commercial licensing security](COMMERCIAL_LICENSING_SECURITY.md) | Independent commercial eligibility, trusted issuance and failure | DEC-024, DEC-027, DEC-028 |
| STD-LIC-003 | [commercial licensing security](COMMERCIAL_LICENSING_SECURITY.md) | Independent commercial eligibility, trusted issuance and failure | DEC-024, DEC-027, DEC-028 |
| STD-LIC-004 | [commercial licensing security](COMMERCIAL_LICENSING_SECURITY.md) | Independent commercial eligibility, trusted issuance and failure | DEC-024, DEC-027, DEC-028 |
| STD-ENT-001 | [entitlement and business rule security](ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md) | Dynamic definitions, concurrent usage and local boundaries | FR-ENT-001, FR-LICENSE-008, DEC-029 |
| STD-ENT-002 | [entitlement and business rule security](ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md) | Dynamic definitions, concurrent usage and local boundaries | FR-ENT-001, FR-LICENSE-008, DEC-029 |
| STD-SEC-001 | [application security standards](APPLICATION_SECURITY_STANDARDS.md) | Defense in depth for authorized web operations | NFR-SEC-001, FR-SEC-001 |
| STD-SEC-002 | [application security standards](APPLICATION_SECURITY_STANDARDS.md) | Defense in depth for authorized web operations | NFR-SEC-001, FR-SEC-001 |
| STD-SEC-003 | [application security standards](APPLICATION_SECURITY_STANDARDS.md) | Defense in depth for authorized web operations | NFR-SEC-001, FR-SEC-001 |
| STD-FSEC-001 | [frontend security standards](FRONTEND_SECURITY_STANDARDS.md) | SPA assets, presentation and browser trust | DEC-014, DEC-032, DEC-033 |
| STD-FSEC-002 | [frontend security standards](FRONTEND_SECURITY_STANDARDS.md) | SPA assets, presentation and browser trust | DEC-014, DEC-032, DEC-033 |
| STD-FSEC-003 | [frontend security standards](FRONTEND_SECURITY_STANDARDS.md) | SPA assets, presentation and browser trust | DEC-014, DEC-032, DEC-033 |
| STD-SEC-004 | [file api and integration security](FILE_API_AND_INTEGRATION_SECURITY.md) | File mediation, API boundaries and explicit egress | FR-MEDIA-001, FR-API-001 |
| STD-SEC-005 | [file api and integration security](FILE_API_AND_INTEGRATION_SECURITY.md) | File mediation, API boundaries and explicit egress | FR-MEDIA-001, FR-API-001 |
| STD-SEC-006 | [file api and integration security](FILE_API_AND_INTEGRATION_SECURITY.md) | File mediation, API boundaries and explicit egress | FR-MEDIA-001, FR-API-001 |
| STD-SEC-007 | [secrets logging and audit standards](SECRETS_LOGGING_AND_AUDIT_STANDARDS.md) | Credential and attributable evidence protection | FR-AUDIT-003, OD-010 |
| STD-SEC-008 | [secrets logging and audit standards](SECRETS_LOGGING_AND_AUDIT_STANDARDS.md) | Credential and attributable evidence protection | FR-AUDIT-003, OD-010 |
| STD-SEC-009 | [secrets logging and audit standards](SECRETS_LOGGING_AND_AUDIT_STANDARDS.md) | Credential and attributable evidence protection | FR-AUDIT-003, OD-010 |
| STD-SEC-010 | [data protection and retention standards](DATA_PROTECTION_AND_RETENTION_STANDARDS.md) | Data classification, history and controlled purge | OD-009, OD-019 |
| STD-SEC-011 | [data protection and retention standards](DATA_PROTECTION_AND_RETENTION_STANDARDS.md) | Data classification, history and controlled purge | OD-009, OD-019 |
| STD-OPS-001 | [deployment and environment security](DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md) | Local target integrity and production exposure gates | DEC-011, DEC-012, NFR-DEPLOY-001 |
| STD-OPS-002 | [deployment and environment security](DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md) | Local target integrity and production exposure gates | DEC-011, DEC-012, NFR-DEPLOY-001 |
| STD-OPS-003 | [deployment and environment security](DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md) | Local target integrity and production exposure gates | DEC-011, DEC-012, NFR-DEPLOY-001 |
| STD-OPS-004 | [dependency and supply chain security](DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md) | Provenance, reproducible dependencies and update controls | OD-008, OD-018 |
| STD-OPS-005 | [dependency and supply chain security](DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md) | Provenance, reproducible dependencies and update controls | OD-008, OD-018 |
| STD-OPS-006 | [backup recovery and incident standards](BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md) | Restoration, evidence and incident coordination | OD-020, OD-025 |
| STD-OPS-007 | [backup recovery and incident standards](BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md) | Restoration, evidence and incident coordination | OD-020, OD-025 |
| STD-TST-001 | [testing and security verification standards](TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md) | Evidence and future verification stages | NFR-TEST-001, DEC-014 |
| STD-TST-002 | [testing and security verification standards](TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md) | Evidence and future verification stages | NFR-TEST-001, DEC-014 |
| STD-TST-003 | [testing and security verification standards](TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md) | Evidence and future verification stages | NFR-TEST-001, DEC-014 |
| STD-QA-001 | [code review and quality gates](CODE_REVIEW_AND_QUALITY_GATES.md) | Ready/done and evidence gates | NFR-MAINT-001, NFR-TEST-001 |
| STD-QA-002 | [code review and quality gates](CODE_REVIEW_AND_QUALITY_GATES.md) | Ready/done and evidence gates | NFR-MAINT-001, NFR-TEST-001 |
| STD-QA-003 | [code review and quality gates](CODE_REVIEW_AND_QUALITY_GATES.md) | Ready/done and evidence gates | NFR-MAINT-001, NFR-TEST-001 |
| STD-QA-004 | [ai agent and change management standards](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md) | Governance, Git and integrity evidence | DEC-013 |
| STD-QA-005 | [ai agent and change management standards](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md) | Governance, Git and integrity evidence | DEC-013 |
| STD-QA-006 | [ai agent and change management standards](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md) | Governance, Git and integrity evidence | DEC-013 |

Counts by category: ENG 9, DOC 3, PHP 3, LAR 6, VUE 2, JS 2, HTML 3, DB 6, PLG 7, AUTH 3, AUTHZ 3, LIC 4, ENT 2, SEC 11, FSEC 3, OPS 7, TST 3, QA 6. Total 83 distinct standards. [Security index](../security/README.md).
