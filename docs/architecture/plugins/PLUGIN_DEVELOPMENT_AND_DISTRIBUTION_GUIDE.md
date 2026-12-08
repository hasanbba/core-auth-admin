# Future Plugin Development and Distribution Guide

A future SDK should provide versioned contract documentation, manifest validation guidance, isolated fixture conventions, publisher packaging guidance, migration/restore expectations, and compatibility checklists. No SDK, generators or sample source are implemented. Start with an owner use case and minimum contributions, assign stable IDs, select supported API/version ranges, declare only required dependencies and define safe optional degradation. Build and validate in a controlled publisher environment, package precompiled frontend assets where applicable, and record provenance and compatibility evidence.

## Optional Branch Management reference

Use independently installable Branch Management to exercise owner routes, policy and scope providers, dynamic menus, settings, reusable CRUD, migrations, audit and optional frontend and licensing integration. Preserve multiple roots, configurable depth, multiple memberships, optional eligible primary membership, explicit dynamic descendant scope, safe reparenting and atomic active direct capacity. Commercial quota is separate. Another plugin may omit integration, select optional branch enhancements, or declare a required branch capability. Core remains independent.

```mermaid
flowchart LR
 Core[Core authentication and admin works independently] --> Contracts[Published scope CRUD and registry contracts]
 Branch[Optional Branch Management] --> Contracts
 Peer[Declared optional or required integration] --> Branch
 Branch --> Local[Branch owned membership and capacity]
 Branch --> License[Applicable plugin installation licensing only]
```

## Distribution and operational checklist

Verify provider document-root controls including alternate HTTP paths, private staging, extraction limits, safe file permissions, scheduler and worker capabilities, actual PHP extensions and DB privilege limits before deployment. Publish prebuilt compatible artifacts and approved asset manifests. Do not assume Composer updates, Node or a persistent queue worker on client hosting. Coordinate backup/restore for registry, private and public assets, owner data, migration history and license selection. Recovery verifies compatibility before enabling. Use redacted health summaries and scoped diagnostics; plugin failure can be contained in eligibility but trusted PHP can still affect the process.


## Shared Core contribution boundaries

| Capability | Contribution and enforcement |
|---|---|
| Localization | Register namespaced catalogs and compatible locale fallback. Escape untrusted output and keep launch locales open. |
| Media | Use scoped Core-managed private media references, validate uploads and authorize retrieval. Never expose package or backup files as media. |
| Notifications | Register bounded message types and recipient policy. Redact payload, verify eligibility and avoid implicit remote delivery dependencies. |
| Dashboard | Register compatible widgets with independent scoped queries, protected cache keys and fallback when absent. |
| Themes/public frontend | Use published presentation surfaces only. Future public frontend stays after administration, plugin, CRUD and reference foundations. Preserve private authorization regardless of indexing. |
| API | Expose optional versioned Core HTTP integration with server policy, scope, validation, throttling and redacted errors. No unapproved external identity requirement. |
| Import/export | Declare validated profiles, authorize each row and owner mutation, protect file access and audit outcome. Jobs re-evaluate current scope. |
| Audit and health | Attribute actor, owner, target, version, decision and outcome without credentials or reusable licenses. Restrict diagnostic details and preserve operator recovery evidence. |
