# PSD Security Architecture

Proposed design based on the accepted working baseline and approved security directions.

## Authentication and administrative boundaries

Laravel session authentication accepts email or username with a password. Use case-insensitive unique email and username with disjoint namespaces. Usernames exclude @. Reserve identities after deactivation until controlled release. Canonicalization and collation details remain pending. Check active status, hash passwords using the approved Laravel-supported mechanism, limit attempts and return generic credential errors. Regenerate the session at login. Protect state-changing browser requests with CSRF controls and secure cookie configuration. Invalidate session and relevant CSRF state on logout and reject deactivated accounts at protected entry points. Audit security events with redaction. Recovery remains an authorized boundary with expiry and abuse controls. Uniqueness, verification, MFA, recovery, session lifetime, concurrent sessions and remember-me remain open under OD-003/028. Future providers may integrate through explicit adapters. The administration SPA uses session authentication.

```mermaid
flowchart LR
 Login[Login submission] --> Validation[CSRF validation and rate limit]
 Validation --> Identity[Resolve identity and verify password]
 Identity --> Status{Account eligible}
 Status -->|Yes| Session[Regenerate authenticated session]
 Status -->|No| Reject[Generic rejection]
 Session --> Audit[Redacted security audit]
 Reject --> Audit
```

Core Super Admin uses explicit protected capabilities with protected role assignment and modification, audited privileged operations and continuity of the last effective administrator. Concurrent administrative changes must preserve continuity. Client Super Admin has delegable capabilities within the current installation, including separately controllable plugin lifecycle actions. The actor must hold authority to delegate that capability and scope. Other roles receive explicit permissions. Titles confer no implicit rights. Break-glass, hidden accounts, master passwords, remote access and unconditional bypass are excluded. Protect the last effective administrator atomically across user and role disablement or removal, permission removal, assignment revocation, protected scope changes and delegation changes. Exact catalog and recovery authority remain pending under OD-001/002.

## Scope-aware authorization

The operation owner supplies resource context from trusted records. Check authentication and active account, then plugin and dependency availability where applicable. After committed role disablement or relevant grant revocation, the revoked grant contributes nothing to the next applicable authorization decision, including ordinary HTTP, direct URLs, CRUD, APIs, exports, jobs, schedules and plugin operations. Stale authorization cache cannot grant access. Treatment of already-running operations remains pending and cancellation is not implied. Evaluate flat roles against current authority. For each active assignment, require that the **same assignment** grants the requested permission and covers the target scope. Combine only fully applicable grants. Enforce protected capabilities, delegation and applicable entitlements independently. A future direct grant uses equivalent restrictions and stays disabled by default. On missing or stale required context, deny safely. Apply to HTTP, API, bulk operations and jobs. Jobs use explicit actor or service authority and recheck on execution.

The generic scope contract validates assignments and resolves installation-wide, resource-specific and plugin-defined scopes. It is independent of branch data. A branch resolver can explicitly cover selected branches or descendants while rejecting unsupported contexts. Scope taxonomy, identifiers, persistence and invalidation strategy remain open. Record decision categories and safe diagnostics without exposing target existence or grant details unnecessarily.

```mermaid
flowchart TD
 Start[Operation and server resolved resource] --> Eligible{Active identity and available capability}
 Eligible -->|Yes| Match{Same active assignment grants action and covers scope}
 Match -->|Yes| Gates{Protected delegation and applicable entitlement checks pass}
 Gates -->|Yes| Allow[Authorize and audit as applicable]
 Eligible -->|No| Deny[Safe denial]
 Match -->|No| Deny
 Gates -->|No| Deny
```

## Commercial licensing and local entitlement enforcement

Core License Management verifies issued licenses where required and applies trusted terms separately from user authority or technical lifecycle. Required unavailable inputs deny affected operations safely. Optional unconfigured restrictions add no gate. Branch Management owns local status and policies independently. No commercial license attaches to each branch by default. See [licensing trust and enforcement](LICENSING_ARCHITECTURE.md) for the detailed flows.

## Boundary controls

- Presentation encodes untrusted content, avoids executable configuration and displays server-derived affordances. UI visibility and SEO directives confer no authorization.
- HTTP validates uploads, input and CSRF. Apply size and content validation, private storage and authorized downloads. Restrict package operations and reject unsafe archive paths, links and extraction destinations.
- Application services defend against direct-object access using resource-level checks, allowlist writable attributes and audit sensitive transactions. Return sanitized errors with correlated diagnostic references.
- Domain and persistence enforce scope at query and mutation time, use parameterized queries, and protect concurrent updates. Separate installation storage and databases. Retain audit history under approved access and retention policies.
- Infrastructure restricts filesystem and service access. Protect secrets, redact logs and expose only safe health data. Jobs must recheck actor authority, resource scope and plugin availability.

## Executable plugin trust

PHP plugins in the Laravel process share application privileges and have significant access to resources. Contract boundaries organize trusted code. They provide no security sandbox. Installation requires an authorized administrator, trusted publisher policy, integrity and dependency/compatibility validation, safe extraction, review and test evidence, audit and documented lifecycle contracts. A signature can support authenticity and integrity. It cannot prove code safety. PSD-006 owns the signing, rotation and revocation design.
