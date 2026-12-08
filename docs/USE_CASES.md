# PSD Representative Use Cases

These use cases illustrate proposed system behavior and do not constitute implementation evidence or blanket owner approval. Explicitly approved directions are identified in the related requirements/decisions; detailed flow and policy remains pending where noted. Actor names are provisional; authorization is server-side. Detailed requirements are in the [SRS](SRS.md) and [Branch Management SRS](plugins/BRANCH_MANAGEMENT_SRS.md).

## UC-001 — User login

- **Primary actor:** User.
- **Preconditions:** Account exists and is eligible; authentication policy is configured.
- **Trigger:** User submits an email address or username and password.
- **Main success:** Credentials are verified; the session identity is regenerated; a scoped session is established; the user reaches an authorized destination; the event is audited without secrets.
- **Alternative flows:** If a second factor or verification step is approved, complete it before issuing the session.
- **Failure flows:** Invalid credentials, inactive account, rate limit, or expired recovery state produces a safe response and no authenticated session.
- **Postconditions:** Success has a valid session; failure leaves no authenticated access.
- **Related requirements:** FR-AUTH-001–006, FR-AUDIT-001, FR-SEC-002, FR-SEC-004.
- **Related decisions:** OD-003, OD-028; identity normalization and detailed session policies remain pending.

## UC-002 — Create a user

- **Primary actor:** Administrator with user-management permission.
- **Preconditions:** Actor is authenticated and authorized for the target scope.
- **Trigger:** Actor submits a valid user form.
- **Main success:** System validates data, creates the account, applies only authorized roles, and records a safe audit event.
- **Alternative flows:** Duplicate or invalid fields are returned as field-level validation errors.
- **Failure flows:** Unauthorized scope, protected-role assignment, an out-of-delegation assignment, or attempt to grant self/elevated privilege is denied without partial creation.
- **Postconditions:** A created account exists with only approved assignments.
- **Related requirements:** FR-USER-001, FR-USER-003–004, FR-ROLE-001, FR-CLIENT-003, FR-PERM-001, FR-AUDIT-002.

## UC-003 — Assign a role

- **Primary actor:** Administrator with role-assignment authority.
- **Preconditions:** Target user and role exist; actor may manage both within scope.
- **Trigger:** Actor assigns or removes a role.
- **Main success:** System validates the scoped assignment against the actor's delegation boundary, applies it, invalidates affected authorization state, and audits the change. Effective grants remain within the assignment's scope.
- **Alternative flows:** A custom role can be selected if its scope is permitted.
- **Failure flows:** Protected role/permission delegation, out-of-scope user, invalid role, cross-scope grant composition, or last-admin safeguard blocks the change.
- **Postconditions:** Effective permissions reflect the approved role policy on subsequent requests.
- **Related requirements:** FR-ROLE-001–002, FR-PERM-001–006, FR-CSA-001–003, FR-CLIENT-003, FR-USER-003, FR-AUDIT-002.

## UC-004 — Enforce a permission

- **Primary actor:** Authenticated user requesting a protected resource.
- **Preconditions:** Resource route exists; policy is configured.
- **Trigger:** User requests an operation directly or through the UI.
- **Main success:** Server policy grants the action and returns only authorized data.
- **Alternative flows:** UI may hide unavailable actions, but server policy still evaluates each request.
- **Failure flows:** Missing, revoked, stale, or out-of-scope permission denies the request safely and records security-relevant events as policy requires.
- **Postconditions:** No denied data or state change is exposed.
- **Related requirements:** FR-PERM-001–006, FR-MENU-002, FR-SEC-001, FR-SEO-002.

## UC-005 — Update a system setting

- **Primary actor:** Administrator authorized for the setting owner.
- **Preconditions:** Setting is editable and actor has its required permission.
- **Trigger:** Actor submits a setting change.
- **Main success:** System validates and stores the change, returns confirmation, and audits a redacted summary.
- **Alternative flows:** Invalid values are rejected with validation feedback.
- **Failure flows:** Protected/secret setting access is denied; failures do not expose the stored secret.
- **Postconditions:** Only the authorized setting changes.
- **Related requirements:** FR-SET-001–002, FR-CLIENT-002, FR-AUDIT-002, FR-SEC-004.

## UC-006 — Validate a plugin package

- **Primary actor:** Deployment administrator.
- **Preconditions:** Actor has plugin package inspection authority; package is available in an approved temporary location.
- **Trigger:** Actor requests package inspection.
- **Main success:** System checks package structure, identifier, integrity, publisher trust policy, compatibility, and dependencies, then reports results without activation.
- **Alternative flows:** Missing metadata is reported as a validation issue.
- **Failure flows:** Unsafe archive path, disallowed link, duplicate identifier, invalid integrity, or untrusted publisher blocks acceptance.
- **Postconditions:** No plugin code is activated or registered during inspection.
- **Related requirements:** FR-PLUGIN-001–003, FR-PLUGIN-011–013, FR-SEC-003, OD-018, OD-031.

## UC-007 — Install a plugin

- **Primary actor:** Deployment administrator.
- **Preconditions:** Package passed validation; dependencies and compatibility are satisfied; recovery preflight is approved.
- **Trigger:** Actor confirms installation.
- **Main success:** System installs within the plugin boundary, executes controlled lifecycle steps, records outcome, and keeps the plugin inactive until activation is separately authorized where policy requires.
- **Alternative flows:** A package requiring approval or migration is paused for authorized review.
- **Failure flows:** Extraction or migration failure leaves a recorded recoverable state; no claim of atomic rollback is made.
- **Postconditions:** Installation state and audit history are accurate; no core files were patched.
- **Related requirements:** FR-PLUGIN-002–003, FR-PLUGIN-006, FR-PLUGIN-009, BR-004.

## UC-008 — Activate a plugin

- **Primary actor:** Deployment administrator with activation permission.
- **Preconditions:** Plugin is installed, validated, compatible, and dependencies are active or activatable.
- **Trigger:** Actor requests activation.
- **Main success:** System validates preconditions, registers authorized routes/permissions/menus/assets, verifies activation, and audits the result.
- **Alternative flows:** Missing dependency is resolved through an approved sequence.
- **Failure flows:** Failed activation leaves the plugin non-operational and reports recovery details without secret data.
- **Postconditions:** Only a validated active plugin contributes active application behavior.
- **Related requirements:** FR-PLUGIN-004–005, FR-PERM-003, FR-MENU-001, FR-SPA-005.

## UC-009 — Deactivate a plugin

- **Primary actor:** Deployment administrator with deactivation permission.
- **Preconditions:** Plugin is active; dependent-plugin impact is known.
- **Trigger:** Actor requests deactivation.
- **Main success:** System removes active routes/actions/menus/jobs as applicable, preserves data by default, and records the outcome.
- **Alternative flows:** System requests resolution of active dependents before continuing.
- **Failure flows:** Incomplete cleanup leaves a failed state and recovery instructions; unauthorized requests are denied.
- **Postconditions:** Plugin no longer operates; retained data remains intact.
- **Related requirements:** FR-PLUGIN-004, FR-PLUGIN-008–010, BR-005–006.

## UC-010 — Recover from a failed plugin update

- **Primary actor:** Deployment administrator.
- **Preconditions:** Update preflight and backup/recovery plan exist; update attempt failed.
- **Trigger:** System or actor initiates recovery.
- **Main success:** System follows the documented recovery plan, verifies plugin/core availability, and audits actions and outcome.
- **Alternative flows:** Recovery may restore compatible files or leave the plugin disabled for manual review.
- **Failure flows:** Further failure is reported without unsafe repeated mutation; client data is preserved where possible.
- **Postconditions:** Actual installed version and recovery state are visible; no false success is reported.
- **Related requirements:** FR-PLUGIN-006–007, FR-UPDATE-002, FR-BACKUP-001–002, FR-AUDIT-002.

## UC-011 — Uninstall a plugin

- **Primary actor:** Deployment administrator.
- **Preconditions:** Plugin is inactive or an approved deactivation step succeeds; dependents and data effects are known.
- **Trigger:** Actor requests ordinary uninstall or separately confirmed purge.
- **Main success:** System checks dependents, removes plugin executable package state, retains data by default, and audits the outcome.
- **Alternative flows:** Explicit purge proceeds only after a distinct authorized confirmation and policy checks.
- **Failure flows:** Dependents or unresolved data policy blocks removal.
- **Postconditions:** Plugin routes and actions are unavailable; retained data is not purged by ordinary uninstall.
- **Related requirements:** FR-PLUGIN-008–009, BR-006.

## UC-012 — Create a CRUD record

- **Primary actor:** User authorized to create the resource.
- **Preconditions:** Resource definition is approved; actor has create permission and valid scope.
- **Trigger:** Actor submits a dynamic form.
- **Main success:** System validates allowed fields, writes the record under policy, reports success, and audits the change.
- **Alternative flows:** Field and relationship validation errors return without committing invalid data.
- **Failure flows:** Invalid schema, unauthorized relation, or out-of-scope branch is rejected.
- **Postconditions:** One valid record exists within authorized scope.
- **Related requirements:** FR-CRUD-001–004, FR-AUDIT-002.

## UC-013 — Update a CRUD record

- **Primary actor:** User authorized to update the record.
- **Preconditions:** Record exists and is in actor's scope.
- **Trigger:** Actor submits changes.
- **Main success:** Server rechecks scope and validation, applies the allowed changes, and records a safe audit summary.
- **Alternative flows:** Stale or invalid values are returned for correction under the approved concurrency policy.
- **Failure flows:** A forged identifier, unauthorized field, or cross-branch target is denied with no partial update.
- **Postconditions:** Only permitted fields on the authorized record change.
- **Related requirements:** FR-CRUD-001–004, FR-AUDIT-002, BR-010.

## UC-014 — Delete a CRUD record

- **Primary actor:** User authorized to delete the record.
- **Preconditions:** Delete policy and retention behavior are defined; record is in actor's scope.
- **Trigger:** Actor confirms deletion.
- **Main success:** System checks authorization and dependencies, applies the approved deletion behavior, and audits the result.
- **Alternative flows:** Protected records may be archived or soft-deleted only if that policy is approved.
- **Failure flows:** Missing permission, dependency conflict, or out-of-scope record blocks deletion.
- **Postconditions:** Record follows the approved retention state; no unauthorized purge occurs.
- **Related requirements:** FR-CRUD-001, FR-AUDIT-002, BR-010.

## UC-015 — Create a branch

- **Primary actor:** Client administrator authorized for Branch Management.
- **Preconditions:** Plugin is active; actor's scope and hierarchy policy are defined.
- **Trigger:** Actor submits branch profile and optional parent.
- **Main success:** System validates the parent and profile, creates the branch, and audits the result.
- **Alternative flows:** Missing optional fields follow the approved branch profile rules.
- **Failure flows:** Unauthorized parent, duplicate/invalid code under approved policy, or cycle attempt is rejected.
- **Postconditions:** Branch exists in the installation and only authorized actors can view it.
- **Related requirements:** FR-BRANCH-001–003, FR-BRANCH-013, BR-011.

## UC-016 — Assign a user to a branch

- **Primary actor:** Client or branch administrator authorized for assignments.
- **Preconditions:** User and branch are active; membership rules are approved; any configured limit counts active direct memberships only.
- **Trigger:** Actor submits assignment.
- **Main success:** System validates membership, scope, user status, and capacity, then applies and audits assignment.
- **Alternative flows:** Existing assignment is reported idempotently or rejected per approved policy.
- **Failure flows:** Out-of-scope actor, inactive branch/user, or capacity limit denies assignment with no partial state; membership alone does not confer permissions.
- **Postconditions:** Assignment reflects approved membership policy.
- **Related requirements:** FR-BRANCH-006–008, FR-BRANCH-013, OD-013, OD-016.

## UC-017 — Apply an authorized commercial plugin license

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** An authorized client operator enters or imports an issuer artifact. Core License Management verifies authenticity, applicability, applicable binding and time policy, records the outcome and applies the effective entitlement atomically. Failed verification preserves the current state.
- **Related requirements:** FR-LICENSE-004, FR-LICENSE-005, FR-LICENSE-009.

## UC-018 — Enforce branch user limit under concurrency

- **Primary actor:** Two or more authorized administrators assigning users concurrently.
- **Preconditions:** A user-limit policy is approved and a branch is at or near its limit.
- **Trigger:** Concurrent assignment requests arrive.
- **Main success:** At most the approved number of assignments succeeds; each accepted assignment is recorded.
- **Alternative flows:** Requests may be serialized or one may be rejected according to the approved policy.
- **Failure flows:** A failed request produces no partial assignment and a safe conflict response.
- **Postconditions:** Count respects active direct membership capacity; limits are not inherited and child memberships are not automatically aggregated.
- **Related requirements:** FR-BRANCH-008, FR-BRANCH-013, OD-016.

## UC-019 — Deny unauthorized cross-branch access

- **Primary actor:** User assigned to one branch requesting another branch's resource.
- **Preconditions:** Branch scope is enabled and no explicit permission covers the target.
- **Trigger:** User requests list/detail/search/report/export/API/background operation for the other branch.
- **Main success:** Not applicable; the request is denied.
- **Alternative flows:** Access may proceed only when a separately approved explicit scope grant exists.
- **Failure flows:** Any response containing out-of-scope data is a security failure and must be recorded for remediation.
- **Postconditions:** No data or side effect crosses the unauthorized branch boundary.
- **Related requirements:** FR-BRANCH-005–007, FR-BRANCH-012–013, BR-010, NFR-DATA-001, OD-014.

## UC-020 — Create and verify a backup

- **Primary actor:** Authorized deployment administrator.
- **Preconditions:** Backup scope, destination, retention, and secret controls are configured.
- **Trigger:** Actor requests a backup.
- **Main success:** System creates a protected backup, verifies integrity, stores metadata, and audits the result.
- **Alternative flows:** Database-only or application-data-only backup follows an explicitly selected scope.
- **Failure flows:** Insufficient storage, integrity failure, or unauthorized access prevents a success claim and reports safe failure.
- **Postconditions:** Backup is outside public access and has a recorded integrity result.
- **Related requirements:** FR-BACKUP-001, FR-AUDIT-002, NFR-RECOV-001.

## UC-021 — Restore a backup

- **Primary actor:** Authorized deployment administrator.
- **Preconditions:** Restore is authorized; backup integrity and target identity are verified; preflight and rollback plan exist.
- **Trigger:** Actor confirms restore.
- **Main success:** System restores selected scope, validates expected health, and records actual outcome.
- **Alternative flows:** Preflight may reject an incompatible backup before mutation.
- **Failure flows:** Failed validation stops or follows the approved recovery plan; no unverified restore is reported as successful.
- **Postconditions:** Target state and recovery result are documented; RPO/RTO claims require approved targets and evidence.
- **Related requirements:** FR-BACKUP-002, FR-HEALTH-001, FR-AUDIT-002, NFR-RECOV-001.

## UC-022 — Navigate the admin SPA

- **Primary actor:** Authenticated administrator.
- **Preconditions:** A route is registered and the user has permission.
- **Trigger:** User follows an internal navigation link or browser history action.
- **Main success:** Content changes without a full document reload; URL and browser history reflect the page; the persistent shell remains available.
- **Alternative flows:** Explicit refresh, external navigation, initial entry, or approved asset-version refresh may perform a full load.
- **Failure flows:** Expired session, disabled plugin, missing resource, or network error produces a safe state and does not bypass authorization.
- **Postconditions:** Direct URL, refresh, back, and forward behavior remains consistent with server policy.
- **Related requirements:** FR-SPA-001–006, FR-MENU-001–002, FR-PERM-001.

## UC-023 — Upload and retrieve media

- **Primary actor:** User authorized to manage media.
- **Preconditions:** Storage policy is configured; actor has access to the target media collection.
- **Trigger:** Actor uploads or requests a file.
- **Main success:** System validates content and size, stores the file under an approved ownership/path, and serves it only according to public/private policy.
- **Alternative flows:** Invalid metadata is rejected before storage; permitted image processing follows the selected policy.
- **Failure flows:** Executable, oversized, traversal, or unauthorized content is rejected without a public artifact.
- **Postconditions:** File metadata and access scope are consistent; private content remains inaccessible to unauthorized users.
- **Related requirements:** FR-MEDIA-001–002, FR-SEC-003, FR-PERM-001.

## UC-024 — Read a notification

- **Primary actor:** Authenticated notification recipient.
- **Preconditions:** Notification exists and is assigned to the recipient or otherwise authorized.
- **Trigger:** Recipient opens notification list or marks an item read.
- **Main success:** System returns only authorized items and updates read state.
- **Alternative flows:** Empty list and already-read item are presented without error.
- **Failure flows:** Cross-user access is denied; unavailable plugin notification is not actionable.
- **Postconditions:** Read/unread state matches the authorized action.
- **Related requirements:** FR-NOTIFY-001–002, FR-PLUGIN-004, FR-PERM-001.

## UC-025 — Resolve localized interface text

- **Primary actor:** User with an approved locale preference.
- **Preconditions:** Product language set and fallback policy are approved.
- **Trigger:** User opens a page with translated labels and locale-sensitive values.
- **Main success:** System renders available translations and formats values using the selected locale.
- **Alternative flows:** Missing translation falls back to the approved fallback language.
- **Failure flows:** Invalid locale is rejected or replaced by the defined fallback without corrupting text encoding.
- **Postconditions:** Page uses consistent locale and UTF-8 content.
- **Related requirements:** FR-I18N-001–002, NFR-I18N-001.

## UC-026 — Import or export scoped data

- **Primary actor:** User authorized for the selected data operation.
- **Preconditions:** Format, mapping, duplicate, and partial-failure policies are approved.
- **Trigger:** Actor uploads an import or requests an export.
- **Main success:** System validates authorization and scope, previews/validates data as applicable, performs the operation, and records a safe audit event.
- **Alternative flows:** Invalid rows are reported according to the approved commit policy.
- **Failure flows:** Unauthorized export, cross-branch record, formula payload, or executable import is blocked.
- **Postconditions:** Only authorized, validated data is exchanged; outcome and errors are auditable.
- **Related requirements:** FR-IO-001–003, FR-AUDIT-002, BR-010.

## UC-027 — Review system health

- **Primary actor:** Administrator authorized to view health status.
- **Preconditions:** Health checks are configured and diagnostic data is classified.
- **Trigger:** Actor requests a health report.
- **Main success:** System reports supported checks with status and safe details.
- **Alternative flows:** An unavailable check is reported as unknown, not a false pass.
- **Failure flows:** Credentials and sensitive configuration are redacted; unauthorized actors cannot view restricted diagnostics.
- **Postconditions:** Health result is safe and accurately reflects check outcomes.
- **Related requirements:** FR-HEALTH-001–002, FR-SEC-004, NFR-OBS-001.

## UC-028 — Apply a core update

- **Primary actor:** Authorized deployment administrator.
- **Preconditions:** Core update source is trusted; compatibility, backup, migration, and recovery preflight are approved.
- **Trigger:** Administrator initiates a core update.
- **Main success:** System validates version/integrity, applies the approved update procedure, verifies health, and audits the result.
- **Alternative flows:** Failed preflight blocks update before mutation.
- **Failure flows:** Migration or health failure follows the documented recovery plan; system does not claim full rollback without evidence.
- **Postconditions:** Actual installed version and recovery state are reported.
- **Related requirements:** FR-UPDATE-001–002, FR-BACKUP-001–002, FR-HEALTH-001, FR-AUDIT-002.

## UC-029 — Review license status

- **Primary actor:** Client administrator or deployment administrator authorized to view licensing state.
- **Preconditions:** Commercial license policy has been approved and configured.
- **Trigger:** Actor requests entitlement/status information.
- **Main success:** System displays only policy-authorized entitlement and expiry information.
- **Alternative flows:** Offline/unknown state is shown according to the approved policy.
- **Failure flows:** System does not invoke hidden remote disable behavior or expose license secrets.
- **Postconditions:** Status display matches the approved license policy; commercial terms are not inferred.
- **Related requirements:** FR-LICENSE-001–002, BR-013.

## UC-030 — Call a versioned API operation

- **Primary actor:** Authorized API client.
- **Preconditions:** API version, authentication, credential, and rate-limit policies are approved.
- **Trigger:** Client sends a versioned request.
- **Main success:** System authenticates, authorizes, validates, applies scope, and returns the defined response with pagination where applicable.
- **Alternative flows:** Valid request with no results returns an authorized empty result.
- **Failure flows:** Invalid credential, rate limit, malformed data, or unauthorized resource returns a safe consistent error.
- **Postconditions:** Only authorized operations occur and audit policy is applied.
- **Related requirements:** FR-API-001–002, FR-PERM-001, FR-SEC-001.

## UC-031 — Render public SEO metadata

- **Primary actor:** Public visitor or search crawler.
- **Preconditions:** Public frontend and metadata policy are approved; the resource is public.
- **Trigger:** Client requests a public page or metadata endpoint.
- **Main success:** System returns approved title, description, canonical, or indexing metadata for that public resource.
- **Alternative flows:** Private/administration resources receive no indexing exposure.
- **Failure flows:** Robots directives never substitute for authorization; private resource requests are denied.
- **Postconditions:** Only public content is discoverable under approved policy.
- **Related requirements:** FR-SEO-001–002, FR-PERM-001, FR-MENU-002, BR-007.

## UC-032 — Change administration theme

- **Primary actor:** Authenticated administrator.
- **Preconditions:** Theme preference is available and user is authorized to change it.
- **Trigger:** User selects light/dark appearance or approved branding option.
- **Main success:** Shared administration components update consistently while preserving readable contrast and responsive layout.
- **Alternative flows:** Unsupported preference falls back to the approved default.
- **Failure flows:** A plugin component without theme support reports a defined safe fallback.
- **Postconditions:** Theme preference is applied only within its approved scope.
- **Related requirements:** FR-THEME-001–002, FR-SPA-003, NFR-ACCESS-001.

## UC-033 — Review the administration dashboard

- **Primary actor:** Authenticated administrator or manager.
- **Preconditions:** Dashboard widgets are registered and actor scope is known.
- **Trigger:** Actor opens the dashboard.
- **Main success:** System returns only authorized summaries and active plugin widgets in the persistent administration shell.
- **Alternative flows:** Empty, loading, or unavailable widgets show their defined state.
- **Failure flows:** Disabled plugin widgets are absent; out-of-scope data is not returned.
- **Postconditions:** Dashboard state reflects current permissions and plugin status.
- **Related requirements:** FR-DASH-001–002, FR-PLUGIN-004, FR-SPA-003–005.

## UC-034 — Assign multiple scoped roles

- **Primary actor:** Administrator with delegated role-assignment authority.
- **Preconditions:** User and roles are active; each role assignment has an explicit applicable scope; protected role and permission boundaries are configured.
- **Trigger:** Administrator adds or removes one or more scoped role assignments.
- **Main success:** System records each authorized assignment; subsequent access calculations include only active valid grants within their own scopes.
- **Alternative flows:** Other valid active role grants continue to apply when one role is disabled.
- **Failure flows:** Protected role assignment, unrelated-scope grant combination, inactive account, or out-of-delegation change is denied and audited.
- **Postconditions:** No implicit role inheritance or scope leakage occurs.
- **Related requirements:** FR-ROLE-001–002, FR-PERM-001–006, FR-CSA-001–003, FR-CLIENT-003.
- **Related decisions:** DEC-016, DEC-020; detailed scope contract remains for PSD-004.

## UC-035 — Reject protected role or permission delegation

- **Primary actor:** Client administrator or delegated administrator.
- **Preconditions:** Actor has a limited capability set and attempts an operation involving protected role/permission capabilities.
- **Trigger:** Actor tries to grant, modify, or revoke a protected role or permission outside the delegation boundary.
- **Main success:** Not applicable; the unauthorized operation is rejected.
- **Alternative flows:** An authorized framework actor may perform the operation under the protected capability and audit policy.
- **Failure flows:** Any out-of-boundary mutation is denied without partial state and produces a safe audit record.
- **Postconditions:** Framework privileges remain protected; last required effective administrative access is not accidentally removed.
- **Related requirements:** FR-ROLE-001, FR-CSA-001–003, FR-CLIENT-003, FR-AUDIT-001–002.
- **Related decisions:** OD-001, OD-002; detailed capability catalog remains for PSD-004.

## UC-036 — Assign multiple branch memberships

- **Primary actor:** Client or branch administrator authorized for membership changes.
- **Preconditions:** User and branches exist; membership policy and any capacity are configured.
- **Trigger:** Administrator assigns a user to an additional branch or sets an optional primary branch.
- **Main success:** System validates status, scope, and capacity; records the active membership without implicitly granting all branch permissions.
- **Alternative flows:** Primary branch may remain unset; an existing assignment is handled according to the approved membership policy.
- **Failure flows:** Unauthorized, inactive, duplicate, or over-capacity assignment is rejected atomically.
- **Postconditions:** Membership state reflects the approved relationship; permission scope remains separately evaluated.
- **Related requirements:** FR-BRANCH-006–008, FR-PERM-005.
- **Related decisions:** OD-013, OD-016; primary-selection details remain pending.

## UC-037 — Grant explicit descendant scope

- **Primary actor:** Administrator authorized to delegate branch scope.
- **Preconditions:** Hierarchy is valid; the target branch and selected descendants are visible to the delegating actor.
- **Trigger:** Actor grants a role explicit access to one branch, selected branches, or one branch and its descendants.
- **Main success:** System records the explicitly selected scope and filters authorized operations to that scope.
- **Alternative flows:** Scope may be limited to the single selected branch.
- **Failure flows:** No automatic downward or upward inheritance occurs; hierarchy changes that would broaden access are held for validation.
- **Postconditions:** Direct URLs, APIs, queries, dashboards, reports, exports, jobs, and plugin actions respect the same scope.
- **Related requirements:** FR-BRANCH-007, FR-PERM-005, BR-010, NFR-DATA-001.
- **Related decisions:** OD-014.

## UC-038 — Configure optional branch plugin restrictions

- **Primary actor:** Branch administrator authorized to configure activation policy.
- **Preconditions:** Branch-local policy exists; administrator may choose whether plugin restriction mode applies.
- **Trigger:** Administrator leaves restrictions disabled or explicitly enables an allowlist.
- **Main success:** With restrictions disabled, no additional branch plugin gate is imposed. With restrictions enabled, choices are loaded dynamically from eligible registered plugins using stable identifiers.
- **Alternative flows:** A restricted allowlist can be empty and remains distinct from disabled restrictions.
- **Failure flows:** The UI does not populate invented plugins; unavailable required enforcement does not silently bypass the restriction.
- **Postconditions:** Existing permission, lifecycle, dependency, compatibility, and security checks continue to apply.
- **Related requirements:** FR-BRANCH-018–020, FR-PLUGIN-011–013, FR-ENT-002, BR-016–017.
- **Related decisions:** OD-030–031; exact empty-allowlist handling remains pending.

## UC-039 — Discover an eligible newly installed plugin

- **Primary actor:** Plugin administrator or branch-policy administrator.
- **Preconditions:** A compatible plugin is installed and successfully registered; actor is authorized to view eligible choices.
- **Trigger:** Actor opens a plugin selection control after registration or lifecycle change.
- **Main success:** Registry metadata supplies the plugin's stable identifier, status, compatibility, dependencies, and declared capabilities; applicable selection controls refresh without Core or Branch source edits.
- **Alternative flows:** With no eligible registered plugins, a safe empty state is shown.
- **Failure flows:** Invalid, inactive, incompatible, or dependency-blocked plugins are not actionable; no placeholder business plugin appears.
- **Postconditions:** Unrestricted branch policies acquire no new restriction; restricted branches continue to apply their explicit policy.
- **Related requirements:** FR-PLUGIN-011–013, FR-BRANCH-019–020, BR-016.
- **Related decisions:** DEC-018, OD-031.

## UC-040 — Discover a plugin feature entitlement definition

- **Primary actor:** Authorized entitlement administrator.
- **Preconditions:** A compatible registered plugin declares a supported entitlement definition through the approved extension boundary.
- **Trigger:** Administrator opens entitlement configuration.
- **Main success:** The system lists eligible definitions dynamically with stable owning-plugin and entitlement identifiers and validated metadata.
- **Alternative flows:** An empty registry displays no fabricated business features.
- **Failure flows:** Invalid, incompatible, or executable configuration is rejected; unavailable definitions are not treated as unrestricted.
- **Postconditions:** The definition is discoverable without a fixed Core or Branch feature catalog.
- **Related requirements:** FR-ENT-001, FR-ENT-003, FR-BRANCH-021, BR-018.
- **Related decisions:** DEC-019, OD-030–031.

## UC-041 — Enforce plugin and feature availability

- **Primary actor:** User requesting a plugin-provided operation.
- **Preconditions:** Actor is authenticated; applicable plugin, dependencies, resource scope, branch membership/status, and restriction policy can be evaluated.
- **Trigger:** User requests a plugin route, action, or feature.
- **Main success:** Server evaluates each applicable gate independently: permission, scope, plugin lifecycle/compatibility/dependencies, optional plugin restriction, activation, and feature entitlement.
- **Alternative flows:** A disabled optional restriction adds no extra denial; branch-independent Core actions do not require branch policy or licensing.
- **Failure flows:** Missing permission, globally disabled/unavailable plugin, excluded plugin, inactive account/branch, expired activation, or missing required entitlement is denied safely.
- **Postconditions:** Entitlement never grants permission or bypasses another security gate.
- **Related requirements:** FR-PERM-001, FR-PERM-005, FR-PLUGIN-004–005, FR-ENT-002, FR-BRANCH-018–024, BR-017.
- **Related decisions:** OD-029–031.

## UC-042 — Issue a commercial plugin license

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** An authorized developer chooses a compatible registered product, validity and optional plugin-defined entitlements. The issuer records issuance and delivers an authentic artifact under the approved delivery policy. Client installations receive verification authority only.
- **Related requirements:** FR-LICENSE-003, FR-LICENSE-005, FR-LICENSE-008, FR-LICENSE-009.

## UC-043 — Reject invalid, wrong-scope or unauthorized commercial license actions

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** The verifier rejects tampered, invalid, wrong-product or wrong-installation artifacts and unsafe duplicate applications. A client operator cannot issue or modify authenticated terms. Evidence is redacted and no partial entitlement results.
- **Related requirements:** FR-LICENSE-003, FR-LICENSE-004, FR-LICENSE-009.

## UC-044 — Handle commercial expiry and authorized renewal

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** An authorized user uses an eligible plugin during validity. At expiry affected ordinary operations stop while business data, status, permitted recovery and unrelated operations remain. An authorized client operator applies an issuer renewal or replacement without reinstalling.
- **Related requirements:** FR-LICENSE-002, FR-LICENSE-006, FR-LICENSE-007, FR-LICENSE-010.

## UC-045 — Operate Core without Branch Management

- **Primary actor:** Administrator using a branch-independent PSD installation.
- **Preconditions:** Branch Management is not installed; core user/role/permission services are available.
- **Trigger:** Actor performs authentication, user/role administration, dashboard, settings, audit, plugin management, security, CRUD, or navigation tasks.
- **Main success:** Core operations function without branch selection, branch membership, branch columns, or Branch Management classes.
- **Alternative flows:** An explicitly branch-dependent plugin remains unavailable until its dependency is installed and eligible.
- **Failure flows:** Core does not attempt to synthesize branch data or convert branch restrictions into global access.
- **Postconditions:** Core remains operational and branch-independent plugins remain usable.
- **Related requirements:** BR-015, FR-BRANCH-024, FR-PLUGIN-005, NFR-DATA-001.
- **Related decisions:** DEC-017.

## UC-046 — Handle unavailable required plugin dependency

- **Primary actor:** Plugin administrator or user requesting a dependent plugin feature.
- **Preconditions:** A plugin declares a required dependency that is uninstalled, disabled, incompatible, or unavailable.
- **Trigger:** Plugin discovery, activation, update, or feature request evaluates the dependency.
- **Main success:** Not applicable until the dependency is eligible; the dependent plugin is marked non-actionable or deactivated according to the approved lifecycle contract.
- **Alternative flows:** A branch-independent plugin continues normally; optional dependencies follow their declared optional behavior.
- **Failure flows:** System never silently treats a required dependency as satisfied or removes an applicable restriction.
- **Postconditions:** State and historical entitlement references are preserved for reconciliation.
- **Related requirements:** FR-PLUGIN-005, FR-PLUGIN-011–013, FR-ENT-002–003, FR-BRANCH-024.
- **Related decisions:** OD-031.

## UC-047 — Preserve historical entitlement references

- **Primary actor:** Authorized auditor or administrator reviewing historical branch access.
- **Preconditions:** Plugin or entitlement definition referenced by prior activation has become unavailable.
- **Trigger:** Actor or a reconciliation process reads historical activation/entitlement records.
- **Main success:** Historical identifiers and audit context remain available subject to retention policy; the unavailable definition is reported as unavailable.
- **Alternative flows:** An owner-approved migration maps historical references without discarding their origin.
- **Failure flows:** Unknown required entitlement is not interpreted as unrestricted access, and missing metadata does not silently delete history.
- **Postconditions:** Current enforcement and historical record retention remain distinct.
- **Related requirements:** FR-ENT-003, FR-BRANCH-023, FR-PLUGIN-013, FR-AUDIT-002.
- **Related decisions:** OD-019, OD-030–031.


## UC-048 — Operate a plugin without a commercial license requirement

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** An eligible plugin with no trusted licensing requirement operates under normal authorization, technical lifecycle and scope checks without entry or commercial expiration.
- **Related requirements:** FR-LICENSE-002, FR-PLUGIN-013.


## UC-049 — Enforce optional licensed features and preserve unavailable references

- **Status:** Planned. NOT IMPLEMENTED.
- **Scenario and outcome:** A valid license supplies a registered optional restriction. Apply it in addition to authorization. An absent optional restriction adds no gate. An unavailable required verifier or definition fails safely and retains history.
- **Related requirements:** FR-LICENSE-008, FR-LICENSE-010, FR-ENT-001, FR-ENT-002.
