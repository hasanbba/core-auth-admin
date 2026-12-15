# SEC-01 Correction Layer: Batch 1 (S-001 to S-034)

Status: CORRECTION LAYER, DRAFT FOR INDEPENDENT REVIEW. Not accepted. This file does not edit the protected originals in docs/security/ (SEC-01 scope, default 1).

Written for: the reviewer and the project owner, to check each scenario row before SEC-01 acceptance.

## How to read this table

- Citation (STD-F01): the owner component and trace IDs taken from the threat register entry for the scenario. These are the existing references; a reviewer must confirm each one applies to this scenario.
- Residual and priority (STD-F02): the residual risk and priority copied from the register entry. No priority has been lowered; no risk has been removed.
- Verification (STD-F03): the future verification obligation copied from the register entry, with its control CT. The negative case is the SV text itself. Independent specification review is still pending.

### S-001 Credential guessing

- Threat: TH-AUT-001
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Rate-limit per identity and source, use generic responses.
- Verification (STD-F03): Synthetic repeated wrong passwords are throttled and no session is issued.
- Priority and impact (STD-F02): Password retry volume risks unauthorized session. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Credential guessing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: password retry volume risks unauthorized session.

### S-002 Credential stuffing

- Threat: TH-AUT-002
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Detect distributed failures across identifiers and sources, correlate without raw credentials.
- Verification (STD-F03): Synthetic multi-account failure pattern triggers bounded defenses without account disclosure.
- Priority and impact (STD-F02): Reused credentials across accounts permit takeover at scale. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Credential stuffing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: reused credentials across accounts permit takeover at scale.

### S-003 Account enumeration

- Threat: TH-AUT-003
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Use indistinguishable safe status and equivalent authentication failure work.
- Verification (STD-F03): Compare known and unknown fixture response status, body and timing envelope.
- Priority and impact (STD-F02): Differences expose whether an identifier exists. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Account enumeration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: differences expose whether an identifier exists.

### S-004 Password verifier exposure

- Threat: TH-AUT-004
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Restrict verifier reads, use approved password hashing and omit from serialization.
- Verification (STD-F03): Inspect restricted reads and representative DTO, logs and backup exposure.
- Priority and impact (STD-F02): Exposed password verifier enables offline guessing. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Password verifier exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: exposed password verifier enables offline guessing.

### S-005 Session fixation

- Threat: TH-AUT-005
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- Control: Regenerate identifier at login and security boundary.
- Verification (STD-F03): Verify prior identifier cannot access authenticated state.
- Priority and impact (STD-F02): Pre-authentication session identifier could survive login. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Session fixation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: pre-authentication session identifier could survive login.

### S-006 Session theft

- Threat: TH-AUT-006
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- Control: Use protected cookies, secure transport and revocation.
- Verification (STD-F03): Verify cookie flags and rejection of revoked fixture sessions.
- Priority and impact (STD-F02): Exposed active session permits impersonation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Session theft can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: exposed active session permits impersonation.

### S-007 CSRF

- Threat: TH-AUT-007
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- Control: Require approved session CSRF controls and reject unsafe methods lacking current proof.
- Verification (STD-F03): Cross-origin synthetic write is rejected with no committed mutation.
- Priority and impact (STD-F02): Untrusted origin induces state-changing request in a signed-in session. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): CSRF can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted origin induces state-changing request in a signed-in session.

### S-008 Account disablement bypass

- Threat: TH-AUT-008
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- Control: Re-evaluate active status on applicable protected operations.
- Verification (STD-F03): Commit disablement then submit from pre-existing session; deny.
- Priority and impact (STD-F02): Existing session remains usable after account deactivation. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Account disablement bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: existing session remains usable after account deactivation.

### S-009 Identity normalization collision

- Threat: TH-AUT-009
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- Control: Use deterministic namespace-specific canonical uniqueness.
- Verification (STD-F03): Create concurrent canonical equivalents and verify one reservation.
- Priority and impact (STD-F02): Different spellings claim same canonical login identity. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Identity normalization collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: different spellings claim same canonical login identity.

### S-010 Unauthorized identifier reuse

- Threat: TH-AUT-010
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- Control: Reserve identifiers until controlled release and retain historical ownership.
- Verification (STD-F03): Try reuse after disablement and after authorized release and compare records.
- Priority and impact (STD-F02): A deactivated user's login alias is reassigned without authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized identifier reuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: a deactivated user's login alias is reassigned without authority.

### S-011 Recovery abuse where applicable

- Threat: TH-AUT-011
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Use separate approved recovery controls, single-use bounded proof and generic responses.
- Verification (STD-F03): Future policy test denies reused/wrong-user proof while preserving normal recovery.
- Priority and impact (STD-F02): Unauthorized actor completes recovery or selects another target. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Recovery abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized actor completes recovery or selects another target.

### S-012 Login rate-limit bypass

- Threat: TH-AUT-012
- Owner and trace (STD-F01 citation): Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- Control: Apply consistent shared abuse controls across authorized login routes.
- Verification (STD-F03): Compare configured authorized routes using common synthetic attempt fixtures.
- Priority and impact (STD-F02): One entry point avoids throttles applied elsewhere. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Login rate-limit bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: one entry point avoids throttles applied elsewhere.

### S-013 Horizontal privilege escalation

- Threat: TH-ACZ-001
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Scope both lookup and mutation to current grants.
- Verification (STD-F03): Use two same-role owners and demonstrate denial without disclosure.
- Priority and impact (STD-F02): Peer actor reads or changes another actor's resource. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Horizontal privilege escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: peer actor reads or changes another actor's resource.

### S-014 Vertical privilege escalation

- Threat: TH-ACZ-002
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Require protected capability and deny by default.
- Verification (STD-F03): Attempt privileged fixture action as ordinary actor and verify no write.
- Priority and impact (STD-F02): Ordinary actor reaches privileged Core action. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Vertical privilege escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ordinary actor reaches privileged Core action.

### S-015 Direct object reference abuse

- Threat: TH-ACZ-003
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Resolve owner resource under current scope and authorize each access.
- Verification (STD-F03): Direct URL with inaccessible fixture object returns safe denial.
- Priority and impact (STD-F02): Known resource key is used outside approved scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Direct object reference abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: known resource key is used outside approved scope.

### S-016 Assignment-scope borrowing

- Threat: PT-07
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Match capability and scope within a single active assignment.
- Verification (STD-F03): Split valid permission and target across assignments and verify rejection.
- Priority and impact (STD-F02): Permission from one role is paired with unrelated scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Assignment-scope borrowing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: permission from one role is paired with unrelated scope.

### S-017 Unauthorized delegation

- Threat: TH-ACZ-004
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- Control: Validate grantable capability and scope by current delegation.
- Verification (STD-F03): Attempt out-of-scope delegation and verify unchanged assignments.
- Priority and impact (STD-F02): Delegate extends authority beyond own effective rights. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized delegation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: delegate extends authority beyond own effective rights.

### S-018 Protected capability escalation

- Threat: TH-ACZ-005
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- Control: Reject reserved keys and separate definitions from assignment.
- Verification (STD-F03): Submit colliding fixture capability and inspect registry denial.
- Priority and impact (STD-F02): Plugin or client management registers a protected Core capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Protected capability escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin or client management registers a protected Core capability.

### S-019 Last-administrator lockout

- Threat: TH-ACZ-006
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- Control: Enforce atomic continuity guard across relevant changes.
- Verification (STD-F03): Attempt sole protected administrator removal and verify active access remains.
- Priority and impact (STD-F02): Administrative transition removes the last effective administrator. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Last-administrator lockout can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: administrative transition removes the last effective administrator.

### S-020 Stale permission cache

- Threat: TH-ACZ-007
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- Control: Use authoritative freshness for affected decisions.
- Verification (STD-F03): Commit revocation then submit via old authorized UI and worker.
- Priority and impact (STD-F02): Post-commit cache still grants revoked authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Stale permission cache can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: post-commit cache still grants revoked authority.

### S-021 Disabled role still granting access

- Threat: TH-ACZ-008
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- Control: Filter active assignments and role state at decision.
- Verification (STD-F03): Disable assigned role and confirm next operation rejects.
- Priority and impact (STD-F02): Disabled role is accepted as an active assignment grant. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Disabled role still granting access can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: disabled role is accepted as an active assignment grant.

### S-022 Queued operation using revoked authority

- Threat: TH-ACZ-009
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- Control: Revalidate current actor/service and resource at execution.
- Verification (STD-F03): Enqueue then revoke fixture authority; worker records no unsafe side effect.
- Priority and impact (STD-F02): Delayed job executes with historical privileges. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Queued operation using revoked authority can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: delayed job executes with historical privileges.

### S-023 Unauthorized export

- Threat: TH-ACZ-010
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Authorize export and scope every row and artifact access.
- Verification (STD-F03): Request export with mixed eligible and ineligible records.
- Priority and impact (STD-F02): Export service discloses records beyond read or export grants. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized export can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: export service discloses records beyond read or export grants.

### S-024 Unauthorized file download

- Threat: TH-ACZ-011
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Use protected storage and per-download authorization.
- Verification (STD-F03): Request identical artifact as allowed and denied accounts.
- Priority and impact (STD-F02): Direct file URL bypasses owner decision. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized file download can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: direct file URL bypasses owner decision.

### S-025 Scope selector manipulation

- Threat: TH-ACZ-012
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Treat selector as request input and resolve current authorized resource.
- Verification (STD-F03): Submit unauthorized scope fixture and verify safe denial.
- Priority and impact (STD-F02): Submitted scope input expands authority beyond displayed choices. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Scope selector manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: submitted scope input expands authority beyond displayed choices.

### S-026 Scope provider withdrawal

- Threat: TH-ACZ-013
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Fail affected operation safely and retain reference; unrelated Core continues.
- Verification (STD-F03): Withdraw fixture provider and compare affected and Core access.
- Priority and impact (STD-F02): Required plugin scope provider becomes unavailable. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Scope provider withdrawal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: required plugin scope provider becomes unavailable.

### S-027 Cross-module authorization bypass

- Threat: TH-ACZ-014
- Owner and trace (STD-F01 citation): Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- Control: Require explicit owner contract and authorize at action boundary.
- Verification (STD-F03): Invoke equivalent operation via secondary contract with denied actor.
- Priority and impact (STD-F02): Another module invokes owner mutation without normal checks. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Cross-module authorization bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: another module invokes owner mutation without normal checks.

### S-028 SQL injection

- Threat: TH-DAT-001
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- Control: Parameterize values and validate request semantics.
- Verification (STD-F03): Use inert malformed search fixtures and confirm query shape stays fixed.
- Priority and impact (STD-F02): Untrusted values alter intended query structure. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): SQL injection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted values alter intended query structure.

### S-029 Unsafe dynamic identifiers

- Threat: TH-DAT-002
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- Control: Resolve only owner allowlisted identifiers.
- Verification (STD-F03): Submit unauthorized sort/filter key and verify rejection.
- Priority and impact (STD-F02): Client-supplied sort or field name becomes a query identifier. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unsafe dynamic identifiers can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client-supplied sort or field name becomes a query identifier.

### S-030 Mass assignment

- Threat: TH-DAT-003
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- Control: Explicit allowlisted validated command mapping.
- Verification (STD-F03): Submit protected field names and confirm no protected state change.
- Priority and impact (STD-F02): Unexpected fields mutate protected properties. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Mass assignment can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unexpected fields mutate protected properties.

### S-031 Unauthorized cross-scope query

- Threat: TH-DAT-004
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- Control: Apply authoritative resource scope within query.
- Verification (STD-F03): Compare list aggregates for disjoint fixture grants.
- Priority and impact (STD-F02): Unscoped owner query leaks records across scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Unauthorized cross-scope query can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unscoped owner query leaks records across scope.

### S-032 Sensitive data serialization

- Threat: TH-DAT-005
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- Control: Select explicit response fields and protected operator views.
- Verification (STD-F03): Inspect representative responses for withheld sensitive fields.
- Priority and impact (STD-F02): Record serializer includes private or secret fields. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Sensitive data serialization can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: record serializer includes private or secret fields.

### S-033 Duplicate identity claims

- Threat: TH-DAT-006
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Enforce namespaced unique claim in authorized transaction.
- Verification (STD-F03): Use two independent fixture sessions; exactly one claim commits.
- Priority and impact (STD-F02): Concurrent registration reserves same canonical identifier twice. **High** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Duplicate identity claims can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: concurrent registration reserves same canonical identifier twice.

### S-034 Concurrent administrator removal

- Threat: TH-DAT-007
- Owner and trace (STD-F01 citation): Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- Control: Lock continuity guard and recheck effective administrators.
- Verification (STD-F03): Race two relevant demotions and verify at least one effective administrator remains.
- Priority and impact (STD-F02): Independent admin changes both assume another remains. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- Residual (STD-F02): Concurrent administrator removal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: independent admin changes both assume another remains.

