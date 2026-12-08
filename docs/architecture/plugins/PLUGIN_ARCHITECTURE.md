# Plugin Architecture

PSD remains a modular monolith with independent installations. Core owns authorization, registry, package controls, lifecycle orchestration, licensing verification, audit and reusable administration. Plugins own their bounded business operations, data, migrations and versioned contributions. Integrate via documented Core contracts and declared dependencies. Core works without any optional plugin. Branch Management is an optional reference, independently installable and optionally licensed at plugin/installation scope.

Trusted executable PHP shares process authority. Contracts prevent accidental coupling and ease governance, but are not a sandbox. Plugin PHP may access every resource available to the process. Separate validation, process-safe publication, and execution. Never execute code during discovery or untrusted inspection. Prefer minimal providers, lazy service resolution, compiled static metadata and bounded registry/cache refreshes. No performance target or measurement is implied.

```mermaid
flowchart LR
 Package[Independent trusted distribution] --> Intake[Core private intake and lifecycle]
 Intake --> Registry[Validated registry]
 Registry --> Contracts[Versioned Core extension contracts]
 Plugin[Plugin-owned behavior and data] --> Contracts
 Contracts --> Policy[Server authorization and applicable licensing gates]
 Policy --> Owner[Owning operation]
```

```mermaid
flowchart LR
 subgraph Core
 Registry[Registry and lifecycle]
 Scope[Authorization and scope contracts]
 Admin[Shared administration]
 end
 Business[Optional plugin ownership] --> Registry
 Business --> Scope
 Business --> Admin
 Business --> Data[Plugin-owned data]
 CoreData[Core-owned data] -. published references .-> Business
```

Keep independent compatibility, dependencies, technical activity, commercial applicability, effective entitlement, resource scope and user authority dimensions. Registry discovery and menu visibility never authorize execution. [Extension contracts](PLUGIN_EXTENSION_CONTRACTS.md) · [Lifecycle](PLUGIN_LIFECYCLE.md) · [Threat model](PLUGIN_VALIDATION_AND_OPEN_DECISIONS.md)

## PSD-007 correction note

PSD-007 F-01 clarification: technical registration and activation are authorized package operations. Ordinary dispatch independently checks licensing applicability, validity, entitlements, actor authorization and scope. Administration, inspection, renewal, withdrawal and recovery use their own server policies.
