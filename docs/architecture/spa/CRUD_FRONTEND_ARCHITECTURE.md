# Reusable CRUD Presentation

FR-CRUD and PC-11 define owner-managed data. Core proposes reusable resource list, detail, create/edit and contextual actions using typed declarations from eligible owners. A field/action registry accepts owner keys, type, render mode, safe bounds, labels, required state and authorized action identity. Unknown required types fail safely; optional projections can be omitted with operator diagnosis. Never run executable HTML, PHP, JS or SQL metadata. Owner services keep data, queries, resource policy, validation and auditing; custom pages can use PC-17 without reimplementing common shells.

Lists use server-scoped pagination, search, filter and sort; details and actions each perform current resource checks. Select explicit bulk targets with bounded count, and revalidate each item; show partial outcomes if the approved contract permits partial application. A new plugin contribution needs no Core source change when it satisfies an eligible frontend contract and DEC-014 conditions. Upload/download use owner inputs and authorized server relationships; UI checks improve feedback but do not establish safety. Field schema, bulk atomicity and component API remain proposed. Verify list/create/view/edit/delete, duplicates, server errors, concurrent writes, selected scopes and custom page absence. See [forms and tables](FORMS_TABLES_AND_USER_INTERACTIONS.md).

### D-16 — List and form flow

```mermaid
flowchart LR
 Owner[Owner resource metadata and handler] --> Registry[Validated field and action registry]
 Registry --> List[Shared list and scoped query]
 List --> Form[View or edit relevant resource]
 Form --> Server[Server validation authorization and owner mutation]
```
