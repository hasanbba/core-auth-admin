# Authorization, Routes and Resource Scopes

Register HTTP handlers via validated owner-prefixed route contributions. Prevent collisions with Core paths and names. Apply session/API authentication as appropriate, CSRF for state-changing browser requests, source eligibility checks, resource policies and request validation through Core middleware. No arbitrary package route scanning. Validate route cache generation and worker visibility before activation or withdrawal. A stale route must fail server-side eligibility rather than reaching a disabled handler.

Register explicit namespaced permissions as definitions only. Reject protected collisions, require authorized grant assignment, never grant from registration, and keep stable historical references after withdrawal. Core uses the same-assignment rule: grant and resource scope must be satisfied by one active assignment. Respect account, role, delegation and protected capability status. After committed relevant revocation, next applicable HTTP, direct URL, API, CRUD, export, scheduled and job decisions use current authority. Stale caches cannot grant access; handling in-flight work remains separate.

Scope definitions are owner-qualified and typed. Resolve target against the authoritatively owned resource, not a client-supplied scope. Missing required provider, unsupported scope type or retired references deny safely. Re-enable only after validation. Branch descendants resolve dynamically only under explicitly granted descendant scope; reparenting checks authorization impact. Branch membership alone is not a permission. Core requires no branch data.

```mermaid
flowchart LR
 Declare[Namespaced permission definition] --> Validate[Validate owner and protected names]
 Validate --> Registry[Eligible definition metadata]
 Registry --> Delegate[Separate authorized scoped grant assignment]
 Delegate --> Check[Same active assignment decides permission and scope]
```
```mermaid
flowchart LR
 Target[Owner resolved resource] --> Scope[Typed registered scope reference]
 Scope --> Resolver[Eligible owning provider]
 Resolver --> Match[Match against same assignment]
 Resolver -. required provider missing .-> Deny[Safe denial with retained reference]
```
