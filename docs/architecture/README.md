# PSD Architecture

PSD-004 was accepted subject to PSD-004-R2 corrections. Approved directions and pending policies are recorded in project status and the decision register.

- [System Architecture](SYSTEM_ARCHITECTURE.md) covers style, layers, CRUD, SPA, data and quality.
- [Module Architecture](MODULE_ARCHITECTURE.md) covers the 24 Core modules, registry and optional Branch Management.
- [Security Architecture](SECURITY_ARCHITECTURE.md) covers identity, scope, administrative authority and plugin trust.
- [Deployment Architecture](DEPLOYMENT_ARCHITECTURE.md) covers hosting, configuration, operations and recovery.
- [Architecture Traceability](ARCHITECTURE_TRACEABILITY.md) maps the 150 normative requirements.
- [Project Status](../PROJECT_STATUS.md) records approvals and downstream readiness.

- [Commercial Plugin Licensing Architecture](LICENSING_ARCHITECTURE.md) covers issuer trust, client verification, optional entitlements and expiry.

The owner accepted PSD-004-R2 and resolved the commercial cardinality condition. See the [PSD-005 database design](../database/README.md). PSD-006 was separately authorized and is documented in the [plugin architecture index](plugins/README.md). PSD-007 requires separate authorization.

See [PSD-007 SPA architecture](spa/README.md). DEC-014 remains mandatory before relying on independent plugin frontend loading.

The owner accepted PSD-007 with downstream conditions. [PSD-008 standards](../standards/README.md) and [security threat model](../security/README.md) govern future engineering review and evidence. DEC-014 remains pending.
