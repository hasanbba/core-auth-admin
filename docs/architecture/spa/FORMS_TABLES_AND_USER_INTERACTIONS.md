# Forms, Tables and User Interactions

Purpose: consistent interaction responsibilities for Core and optional PC-11 contributions. Forms hold draft input locally, track pristine/dirty, submitting, validation, conflict and success states, and submit explicit allowed fields via server routes. Client hints supplement server validation. Preserve safe input on field errors, associate labels and errors, and focus an accessible error summary. Protect secrets from repopulation. Disable duplicate buttons while pending, use owner idempotency for consequential commands, and never rely on browser disabling for correctness. On optimistic concurrency mismatch show the conflict and an authorized reload/reapply choice instead of silently overwriting changes.

Tables use canonical URL controls for server search, filter, sort and page selection. Distinguish loading, empty, no results, unavailable and network failure. Make sort annunciation, paging and row selection keyboard usable. Bulk confirmation describes count and scope; backend checks every target. File controls show size/type hints, server results and safe previews; verify upload validation and authorized downloads.

Dialogs handle focus trap/return, labelled description, Escape/cancel and explicit confirmation. For destructive operations show actor-visible scope and consequences, use separate confirmation for purge, and treat server denial or failure as a final outcome only once received. Notifications distinguish pending, succeeded, failed and partial outcomes, retain accessible persistent feedback for important errors, and never show optimistic success as committed. Pending choice: exact widget APIs, concurrency protocol and bulk action result shape. [Validation cases](SPA_VALIDATION_AND_OPEN_DECISIONS.md) cover controls, accessibility, duplicate submission and conflict.

### D-17 — Server validation and form errors

```mermaid
sequenceDiagram
 participant Form
 participant Server
 Form->>Server: Submit bounded fields and request identity
 Server->>Server: Authorize validate and check revision
 alt Invalid or conflicting
 Server-->>Form: Safe field or conflict feedback
 else Committed
 Server-->>Form: Confirmed result
 end
```
