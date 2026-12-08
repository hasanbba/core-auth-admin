# CRUD and Shared Administration

Plugin owners register validated resource metadata, allowed fields, filters, operators, sorts, relationships and bounded actions with an owner handler. Core provides reusable list, detail, forms, bulk actions, validation, pagination, import/export and audit integration. Each request validates source and target, scopes queries and authorizes every affected record and action. Do not permit direct table selection, arbitrary SQL/PHP/JS, unvalidated metadata or generic write privileges. Keep custom workflows in owner services; any development-time generation requires a separately approved task.

Menus and dashboards are dynamic, owner-prefixed contributions filtered by runtime eligibility and user presentation access. Actual route and widget data policies still run. Settings use typed namespaced definitions, protected management rights and validated scoped values. Plugin settings cannot modify required licensing or security controls.

Use shared responsive administration tables, forms, empty/loading/error/confirmation states, accessible focus, localization and Bootstrap 5.3 presentation. Plugins reuse the persistent shell and shared components for ordinary CRUD while specialized workflows use their own pages. Component implementation belongs to PSD-007.

```mermaid
flowchart LR
 Owner[Plugin resource owner] --> Definition[Validated definition and action registry]
 Definition --> UI[Shared admin list detail and forms]
 UI --> Policy[Server scope and authorization per resource]
 Policy --> Service[Owner service and protected audit]
```
