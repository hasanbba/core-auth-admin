# Detailed Threat Scenario Register

Fields distinguish planned controls from implementation, verification and acceptance. No technical checks executed. PT-01–15 preserve their historical identities with explicit scenario mapping; related scenarios have separate evidence where their failure differs. Each record links one targeted control and evidence obligation in the [control matrix](SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md). See [boundaries](PROTECTED_ASSETS_AND_TRUST_BOUNDARIES.md).

## TH-AUT-001 — Credential guessing

- **Scenario identity and title:** Mandatory S-001, Credential guessing.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Password retry volume risks unauthorized session.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-001:** Rate-limit per identity and source, use generic responses.
- **Residual risk:** Credential guessing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: password retry volume risks unauthorized session.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Password retry volume risks unauthorized session. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-001:** Synthetic repeated wrong passwords are throttled and no session is issued.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for credential guessing.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-002 — Credential stuffing

- **Scenario identity and title:** Mandatory S-002, Credential stuffing.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Reused credentials across accounts permit takeover at scale.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-002:** Detect distributed failures across identifiers and sources, correlate without raw credentials.
- **Residual risk:** Credential stuffing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: reused credentials across accounts permit takeover at scale.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Reused credentials across accounts permit takeover at scale. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-002:** Synthetic multi-account failure pattern triggers bounded defenses without account disclosure.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for credential stuffing.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-003 — Account enumeration

- **Scenario identity and title:** Mandatory S-003, Account enumeration.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Differences expose whether an identifier exists.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-003:** Use indistinguishable safe status and equivalent authentication failure work.
- **Residual risk:** Account enumeration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: differences expose whether an identifier exists.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Differences expose whether an identifier exists. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-003:** Compare known and unknown fixture response status, body and timing envelope.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for account enumeration.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-004 — Password verifier exposure

- **Scenario identity and title:** Mandatory S-004, Password verifier exposure.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Exposed password verifier enables offline guessing.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-004:** Restrict verifier reads, use approved password hashing and omit from serialization.
- **Residual risk:** Password verifier exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: exposed password verifier enables offline guessing.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Exposed password verifier enables offline guessing. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-004:** Inspect restricted reads and representative DTO, logs and backup exposure.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for password verifier exposure.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-005 — Session fixation

- **Scenario identity and title:** Mandatory S-005, Session fixation.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Pre-authentication session identifier could survive login.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-005:** Regenerate identifier at login and security boundary.
- **Residual risk:** Session fixation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: pre-authentication session identifier could survive login.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Pre-authentication session identifier could survive login. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- **Future verification obligation SV-005:** Verify prior identifier cannot access authenticated state.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for session fixation.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-006 — Session theft

- **Scenario identity and title:** Mandatory S-006, Session theft.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Exposed active session permits impersonation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-006:** Use protected cookies, secure transport and revocation.
- **Residual risk:** Session theft can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: exposed active session permits impersonation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Exposed active session permits impersonation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- **Future verification obligation SV-006:** Verify cookie flags and rejection of revoked fixture sessions.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for session theft.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-007 — CSRF

- **Scenario identity and title:** Mandatory S-007, CSRF.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Untrusted origin induces state-changing request in a signed-in session.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-007:** Require approved session CSRF controls and reject unsafe methods lacking current proof.
- **Residual risk:** CSRF can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted origin induces state-changing request in a signed-in session.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Untrusted origin induces state-changing request in a signed-in session. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-003.
- **Future verification obligation SV-007:** Cross-origin synthetic write is rejected with no committed mutation.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for csrf.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-008 — Account disablement bypass

- **Scenario identity and title:** Mandatory S-008, Account disablement bypass.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Existing session remains usable after account deactivation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-008:** Re-evaluate active status on applicable protected operations.
- **Residual risk:** Account disablement bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: existing session remains usable after account deactivation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Existing session remains usable after account deactivation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- **Future verification obligation SV-008:** Commit disablement then submit from pre-existing session; deny.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for account disablement bypass.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-009 — Identity normalization collision

- **Scenario identity and title:** Mandatory S-009, Identity normalization collision.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Different spellings claim same canonical login identity.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-009:** Use deterministic namespace-specific canonical uniqueness.
- **Residual risk:** Identity normalization collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: different spellings claim same canonical login identity.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Different spellings claim same canonical login identity. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- **Future verification obligation SV-009:** Create concurrent canonical equivalents and verify one reservation.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for identity normalization collision.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-010 — Unauthorized identifier reuse

- **Scenario identity and title:** Mandatory S-010, Unauthorized identifier reuse.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** A deactivated user's login alias is reassigned without authority.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-010:** Reserve identifiers until controlled release and retain historical ownership.
- **Residual risk:** Unauthorized identifier reuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: a deactivated user's login alias is reassigned without authority.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** A deactivated user's login alias is reassigned without authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-001.
- **Future verification obligation SV-010:** Try reuse after disablement and after authorized release and compare records.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized identifier reuse.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-011 — Recovery abuse where applicable

- **Scenario identity and title:** Mandatory S-011, Recovery abuse where applicable.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** Unauthorized actor completes recovery or selects another target.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-011:** Use separate approved recovery controls, single-use bounded proof and generic responses.
- **Residual risk:** Recovery abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized actor completes recovery or selects another target.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unauthorized actor completes recovery or selects another target. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-011:** Future policy test denies reused/wrong-user proof while preserving normal recovery.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for recovery abuse.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-AUT-012 — Login rate-limit bypass

- **Scenario identity and title:** Mandatory S-012, Login rate-limit bypass.
- **Source/actor and prerequisites:** Untrusted requester or holder of stale session. Reachable login/session flow and an isolated identity fixture
- **Protected asset, component and boundary:** Identity and session assets; Authentication and Account Management; TB-01; TB-02.
- **Classification:** Spoofing.
- **Scenario and impact:** One entry point avoids throttles applied elsewhere.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022.
- **Required additional control CT-012:** Apply consistent shared abuse controls across authorized login routes.
- **Residual risk:** Login rate-limit bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: one entry point avoids throttles applied elsewhere.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** One entry point avoids throttles applied elsewhere. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Authentication and Account Management. FR-AUTH-001, FR-AUTH-003, FR-AUTH-005; DEC-022; STD-AUTH-002.
- **Future verification obligation SV-012:** Compare configured authorized routes using common synthetic attempt fixtures.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for login rate-limit bypass.
- **Resolution stage:** Before authentication enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-001 — Horizontal privilege escalation

- **Scenario identity and title:** Mandatory S-013, Horizontal privilege escalation.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Peer actor reads or changes another actor's resource.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-013:** Scope both lookup and mutation to current grants.
- **Residual risk:** Horizontal privilege escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: peer actor reads or changes another actor's resource.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Peer actor reads or changes another actor's resource. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-013:** Use two same-role owners and demonstrate denial without disclosure.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for horizontal privilege escalation.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-002 — Vertical privilege escalation

- **Scenario identity and title:** Mandatory S-014, Vertical privilege escalation.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Ordinary actor reaches privileged Core action.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-014:** Require protected capability and deny by default.
- **Residual risk:** Vertical privilege escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ordinary actor reaches privileged Core action.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Ordinary actor reaches privileged Core action. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-014:** Attempt privileged fixture action as ordinary actor and verify no write.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for vertical privilege escalation.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-003 — Direct object reference abuse

- **Scenario identity and title:** Mandatory S-015, Direct object reference abuse.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Known resource key is used outside approved scope.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-015:** Resolve owner resource under current scope and authorize each access.
- **Residual risk:** Direct object reference abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: known resource key is used outside approved scope.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Known resource key is used outside approved scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-015:** Direct URL with inaccessible fixture object returns safe denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for direct object reference abuse.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-07 — Privilege escalation or scope leakage

- **Scenario identity and title:** Mandatory S-016, Assignment-scope borrowing.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Permission from one role is paired with unrelated scope.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-016:** Match capability and scope within a single active assignment.
- **Residual risk:** Assignment-scope borrowing can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: permission from one role is paired with unrelated scope.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Permission from one role is paired with unrelated scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-016:** Split valid permission and target across assignments and verify rejection.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for assignment-scope borrowing.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-004 — Unauthorized delegation

- **Scenario identity and title:** Mandatory S-017, Unauthorized delegation.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Delegate extends authority beyond own effective rights.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-017:** Validate grantable capability and scope by current delegation.
- **Residual risk:** Unauthorized delegation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: delegate extends authority beyond own effective rights.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Delegate extends authority beyond own effective rights. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- **Future verification obligation SV-017:** Attempt out-of-scope delegation and verify unchanged assignments.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized delegation.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-005 — Protected capability escalation

- **Scenario identity and title:** Mandatory S-018, Protected capability escalation.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Plugin or client management registers a protected Core capability.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-018:** Reject reserved keys and separate definitions from assignment.
- **Residual risk:** Protected capability escalation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin or client management registers a protected Core capability.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Plugin or client management registers a protected Core capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- **Future verification obligation SV-018:** Submit colliding fixture capability and inspect registry denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for protected capability escalation.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-006 — Last-administrator lockout

- **Scenario identity and title:** Mandatory S-019, Last-administrator lockout.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Administrative transition removes the last effective administrator.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-019:** Enforce atomic continuity guard across relevant changes.
- **Residual risk:** Last-administrator lockout can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: administrative transition removes the last effective administrator.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Administrative transition removes the last effective administrator. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-002.
- **Future verification obligation SV-019:** Attempt sole protected administrator removal and verify active access remains.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for last-administrator lockout.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-007 — Stale permission cache

- **Scenario identity and title:** Mandatory S-020, Stale permission cache.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Post-commit cache still grants revoked authority.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-020:** Use authoritative freshness for affected decisions.
- **Residual risk:** Stale permission cache can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: post-commit cache still grants revoked authority.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Post-commit cache still grants revoked authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- **Future verification obligation SV-020:** Commit revocation then submit via old authorized UI and worker.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stale permission cache.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-008 — Disabled role still granting access

- **Scenario identity and title:** Mandatory S-021, Disabled role still granting access.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Disabled role is accepted as an active assignment grant.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-021:** Filter active assignments and role state at decision.
- **Residual risk:** Disabled role still granting access can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: disabled role is accepted as an active assignment grant.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Disabled role is accepted as an active assignment grant. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- **Future verification obligation SV-021:** Disable assigned role and confirm next operation rejects.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for disabled role still granting access.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-009 — Queued operation using revoked authority

- **Scenario identity and title:** Mandatory S-022, Queued operation using revoked authority.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Delayed job executes with historical privileges.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-022:** Revalidate current actor/service and resource at execution.
- **Residual risk:** Queued operation using revoked authority can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: delayed job executes with historical privileges.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Delayed job executes with historical privileges. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-003.
- **Future verification obligation SV-022:** Enqueue then revoke fixture authority; worker records no unsafe side effect.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for queued operation using revoked authority.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-010 — Unauthorized export

- **Scenario identity and title:** Mandatory S-023, Unauthorized export.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Export service discloses records beyond read or export grants.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-023:** Authorize export and scope every row and artifact access.
- **Residual risk:** Unauthorized export can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: export service discloses records beyond read or export grants.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Export service discloses records beyond read or export grants. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-023:** Request export with mixed eligible and ineligible records.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized export.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-011 — Unauthorized file download

- **Scenario identity and title:** Mandatory S-024, Unauthorized file download.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Direct file URL bypasses owner decision.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-024:** Use protected storage and per-download authorization.
- **Residual risk:** Unauthorized file download can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: direct file URL bypasses owner decision.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Direct file URL bypasses owner decision. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-024:** Request identical artifact as allowed and denied accounts.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized file download.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-012 — Scope selector manipulation

- **Scenario identity and title:** Mandatory S-025, Scope selector manipulation.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Submitted scope input expands authority beyond displayed choices.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-025:** Treat selector as request input and resolve current authorized resource.
- **Residual risk:** Scope selector manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: submitted scope input expands authority beyond displayed choices.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Submitted scope input expands authority beyond displayed choices. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-025:** Submit unauthorized scope fixture and verify safe denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for scope selector manipulation.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-013 — Scope provider withdrawal

- **Scenario identity and title:** Mandatory S-026, Scope provider withdrawal.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Required plugin scope provider becomes unavailable.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-026:** Fail affected operation safely and retain reference; unrelated Core continues.
- **Residual risk:** Scope provider withdrawal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: required plugin scope provider becomes unavailable.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Required plugin scope provider becomes unavailable. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-026:** Withdraw fixture provider and compare affected and Core access.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for scope provider withdrawal.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-ACZ-014 — Cross-module authorization bypass

- **Scenario identity and title:** Mandatory S-027, Cross-module authorization bypass.
- **Source/actor and prerequisites:** Authenticated actor without target authority or stale job. Current and obsolete scopes/roles can be represented
- **Protected asset, component and boundary:** Protected authority and owner records; Permission Management; TB-03; TB-09.
- **Classification:** Elevation of privilege.
- **Scenario and impact:** Another module invokes owner mutation without normal checks.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-022, DEC-029.
- **Required additional control CT-027:** Require explicit owner contract and authorize at action boundary.
- **Residual risk:** Cross-module authorization bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: another module invokes owner mutation without normal checks.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Another module invokes owner mutation without normal checks. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Permission Management. FR-PERM-005, FR-CSA-003; DEC-022, DEC-029; STD-AUTHZ-001.
- **Future verification obligation SV-027:** Invoke equivalent operation via secondary contract with denied actor.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for cross-module authorization bypass.
- **Resolution stage:** Before scoped operation enablement.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-001 — SQL injection

- **Scenario identity and title:** Mandatory S-028, SQL injection.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Untrusted values alter intended query structure.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-028:** Parameterize values and validate request semantics.
- **Residual risk:** SQL injection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted values alter intended query structure.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Untrusted values alter intended query structure. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- **Future verification obligation SV-028:** Use inert malformed search fixtures and confirm query shape stays fixed.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sql injection.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-002 — Unsafe dynamic identifiers

- **Scenario identity and title:** Mandatory S-029, Unsafe dynamic identifiers.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Client-supplied sort or field name becomes a query identifier.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-029:** Resolve only owner allowlisted identifiers.
- **Residual risk:** Unsafe dynamic identifiers can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client-supplied sort or field name becomes a query identifier.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client-supplied sort or field name becomes a query identifier. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- **Future verification obligation SV-029:** Submit unauthorized sort/filter key and verify rejection.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe dynamic identifiers.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-003 — Mass assignment

- **Scenario identity and title:** Mandatory S-030, Mass assignment.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Unexpected fields mutate protected properties.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-030:** Explicit allowlisted validated command mapping.
- **Residual risk:** Mass assignment can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unexpected fields mutate protected properties.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unexpected fields mutate protected properties. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- **Future verification obligation SV-030:** Submit protected field names and confirm no protected state change.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for mass assignment.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-004 — Unauthorized cross-scope query

- **Scenario identity and title:** Mandatory S-031, Unauthorized cross-scope query.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Unscoped owner query leaks records across scope.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-031:** Apply authoritative resource scope within query.
- **Residual risk:** Unauthorized cross-scope query can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unscoped owner query leaks records across scope.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unscoped owner query leaks records across scope. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- **Future verification obligation SV-031:** Compare list aggregates for disjoint fixture grants.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized cross-scope query.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-005 — Sensitive data serialization

- **Scenario identity and title:** Mandatory S-032, Sensitive data serialization.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Record serializer includes private or secret fields.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-032:** Select explicit response fields and protected operator views.
- **Residual risk:** Sensitive data serialization can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: record serializer includes private or secret fields.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Record serializer includes private or secret fields. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-002.
- **Future verification obligation SV-032:** Inspect representative responses for withheld sensitive fields.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sensitive data serialization.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-006 — Duplicate identity claims

- **Scenario identity and title:** Mandatory S-033, Duplicate identity claims.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Concurrent registration reserves same canonical identifier twice.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-033:** Enforce namespaced unique claim in authorized transaction.
- **Residual risk:** Duplicate identity claims can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: concurrent registration reserves same canonical identifier twice.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Concurrent registration reserves same canonical identifier twice. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-033:** Use two independent fixture sessions; exactly one claim commits.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for duplicate identity claims.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-007 — Concurrent administrator removal

- **Scenario identity and title:** Mandatory S-034, Concurrent administrator removal.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Independent admin changes both assume another remains.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-034:** Lock continuity guard and recheck effective administrators.
- **Residual risk:** Concurrent administrator removal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: independent admin changes both assume another remains.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Independent admin changes both assume another remains. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-034:** Race two relevant demotions and verify at least one effective administrator remains.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for concurrent administrator removal.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-008 — Concurrent branch capacity violation

- **Scenario identity and title:** Mandatory S-035, Concurrent branch capacity violation.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Parallel active memberships exceed declared direct capacity.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-035:** Serialize on capacity owner and count applicable active direct rows.
- **Residual risk:** Concurrent branch capacity violation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: parallel active memberships exceed declared direct capacity.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Parallel active memberships exceed declared direct capacity. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-035:** Race two assignments at last available capacity.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for concurrent branch capacity violation.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-009 — Branch hierarchy cycle

- **Scenario identity and title:** Mandatory S-036, Branch hierarchy cycle.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Concurrent or invalid parent change creates cyclic ancestry.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-036:** Check target and ancestor invariant under ordered topology coordination.
- **Residual risk:** Branch hierarchy cycle can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: concurrent or invalid parent change creates cyclic ancestry.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Concurrent or invalid parent change creates cyclic ancestry. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-036:** Attempt safe synthetic cyclic reparent fixture; state stays acyclic.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for branch hierarchy cycle.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-010 — Unsafe branch move

- **Scenario identity and title:** Mandatory S-037, Unsafe branch move.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Reparent expands descendant scope without approval.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-037:** Evaluate authorization impact and enforce target depth, policy and audit.
- **Residual risk:** Unsafe branch move can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: reparent expands descendant scope without approval.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Reparent expands descendant scope without approval. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-037:** Move fixture branch toward inaccessible parent and verify denial or reviewed grant behavior.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe branch move.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-011 — Concurrent license replacement

- **Scenario identity and title:** Mandatory S-038, Concurrent license replacement.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Two commercial replacement decisions race.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-038:** Serialize by stable plugin scope and recheck current evidence.
- **Residual risk:** Concurrent license replacement can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: two commercial replacement decisions race.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Two commercial replacement decisions race. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-038:** Apply independent valid replacements concurrently and inspect history and effective selection.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for concurrent license replacement.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-012 — Duplicate quota consumption

- **Scenario identity and title:** Mandatory S-039, Duplicate quota consumption.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Repeated action commits multiple usage changes.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-039:** Use idempotent operation identity and atomic quota/mutation.
- **Residual risk:** Duplicate quota consumption can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: repeated action commits multiple usage changes.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Repeated action commits multiple usage changes. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-039:** Submit repeat fixture action and verify one usage event.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for duplicate quota consumption.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-013 — Destructive cascade

- **Scenario identity and title:** Mandatory S-040, Destructive cascade.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Owner removal destroys unrelated or retained records.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-040:** Default to restricted ownership-aware lifecycle and controlled purge.
- **Residual risk:** Destructive cascade can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: owner removal destroys unrelated or retained records.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Owner removal destroys unrelated or retained records. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-040:** Exercise uninstall with dependent records and confirm retention.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for destructive cascade.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-014 — Unauthorized purge

- **Scenario identity and title:** Mandatory S-041, Unauthorized purge.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Actor deletes retained data without explicit permission.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-041:** Separate purge authority, approval, holds and evidence.
- **Residual risk:** Unauthorized purge can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor deletes retained data without explicit permission.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Actor deletes retained data without explicit permission. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-041:** Attempt purge through ordinary delete/uninstall and inspect retained data.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized purge.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-015 — Migration failure

- **Scenario identity and title:** Mandatory S-042, Migration failure.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Partial schema mutation leaves uncertain compatibility.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-042:** Use checkpoint evidence and verified recovery before business use.
- **Residual risk:** Migration failure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: partial schema mutation leaves uncertain compatibility.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Partial schema mutation leaves uncertain compatibility. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-042:** Simulate failed authorized fixture migration and verify held availability.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for migration failure.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-016 — Database and filesystem inconsistency

- **Scenario identity and title:** Mandatory S-043, Database and filesystem inconsistency.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Registry schema and artifacts disagree following interruption.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-043:** Coordinate independently verified phases; hold unsafe dispatch.
- **Residual risk:** Database and filesystem inconsistency can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: registry schema and artifacts disagree following interruption.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Registry schema and artifacts disagree following interruption. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-043:** Interrupt fixture publication and compare schema/file/registry evidence.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for database and filesystem inconsistency.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-017 — Backup exposure

- **Scenario identity and title:** Mandatory S-044, Backup exposure.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Backup files reveal sensitive data outside protected storage.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-044:** Protect backup path, access and scoped restore rights.
- **Residual risk:** Backup exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: backup files reveal sensitive data outside protected storage.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Backup files reveal sensitive data outside protected storage. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-044:** Verify denied access through intended and alternate HTTP paths in approved target.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for backup exposure.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-DAT-018 — Test execution against production data

- **Scenario identity and title:** Mandatory S-045, Test execution against production data.
- **Source/actor and prerequisites:** Untrusted caller, competing transaction or operator error. Owner query, transition or deployment path has fixture data
- **Protected asset, component and boundary:** Owner data and transactional invariants; Owning service and Database Architecture reviewer; TB-08; TB-13.
- **Classification:** Tampering.
- **Scenario and impact:** Destructive test targets wrong database.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-025, DEC-029.
- **Required additional control CT-045:** Require exact approved isolated target and fail-closed guard.
- **Residual risk:** Test execution against production data can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: destructive test targets wrong database.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Destructive test targets wrong database. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Owning service and Database Architecture reviewer. NFR-DATA-001, FR-SEC-001; DEC-025, DEC-029; STD-DB-004.
- **Future verification obligation SV-045:** Use non-destructive mismatched-target negative fixture to verify abort.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for test execution against production data.
- **Resolution stage:** Before corresponding data path or migration.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-01 — Untrusted artifact

- **Scenario identity and title:** Mandatory S-046, Untrusted package upload.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Untrusted package reaches installed runtime.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-046:** Validate publisher identity, inventory and private staging before approval.
- **Residual risk:** Untrusted package upload can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted package reaches installed runtime.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Untrusted package reaches installed runtime. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-046:** Upload synthetic untrusted package and verify no publication or execution.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for untrusted package upload.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-001 — Package substitution after approval

- **Scenario identity and title:** Mandatory S-047, Package substitution after approval.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Staged package changes after operator preview.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-047:** Bind approved digest and target, reverify identical bytes before publication.
- **Residual risk:** Package substitution after approval can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: staged package changes after operator preview.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Staged package changes after operator preview. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-047:** Replace only a synthetic staging artifact and verify denied approval reuse.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for package substitution after approval.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-002 — Invalid signature or integrity evidence

- **Scenario identity and title:** Mandatory S-048, Invalid signature or integrity evidence.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Invalid trust evidence is accepted as authentic.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-048:** Verify approved integrity and publisher evidence independently of claimed metadata.
- **Residual risk:** Invalid signature or integrity evidence can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: invalid trust evidence is accepted as authentic.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Invalid trust evidence is accepted as authentic. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-048:** Corrupt synthetic inventory evidence and confirm trusted status cannot be granted.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for invalid signature or integrity evidence.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-003 — Compromised trusted publisher

- **Scenario identity and title:** Mandatory S-049, Compromised trusted publisher.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Previously trusted publisher distributes harmful artifact.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-049:** Review provenance, enforce revocation policy and verify availability withdrawal.
- **Residual risk:** Compromised trusted publisher can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: previously trusted publisher distributes harmful artifact.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Previously trusted publisher distributes harmful artifact. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-049:** Use isolated revoked-publisher fixture and verify safe deny; signed code is not inherently safe.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for compromised trusted publisher.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-05 — Shared PHP privilege

- **Scenario identity and title:** Mandatory S-050, Malicious trusted PHP.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Trusted code abuses shared process authority.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-050:** Restrict intake to reviewed publishers and packages; minimize runtime privileges.
- **Residual risk:** Malicious trusted PHP can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: trusted code abuses shared process authority.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Trusted code abuses shared process authority. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-050:** Review capability access and demonstrate same-process trust limits with harmless fixture.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for malicious trusted php.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-02 — Unsafe archive layout

- **Scenario identity and title:** Mandatory S-051, Archive path traversal.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Archive entries target files outside staging.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-051:** Canonicalize and reject absolute, escaping or conflicting paths.
- **Residual risk:** Archive path traversal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: archive entries target files outside staging.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Archive entries target files outside staging. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- **Future verification obligation SV-051:** Use safe inert path-class fixtures and verify no external writes.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for archive path traversal.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-004 — Archive bomb

- **Scenario identity and title:** Mandatory S-052, Archive bomb.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Small artifact expands beyond approved resources.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-052:** Enforce bounded expansion, depth, item count and bytes.
- **Residual risk:** Archive bomb can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: small artifact expands beyond approved resources.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Small artifact expands beyond approved resources. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- **Future verification obligation SV-052:** Test synthetic configured resource thresholds without exhaustion.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for archive bomb.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-005 — Symlink extraction

- **Scenario identity and title:** Mandatory S-053, Symlink extraction.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Link entry references destination outside ownership.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-053:** Reject link entries and validate destination boundary before write.
- **Residual risk:** Symlink extraction can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: link entry references destination outside ownership.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Link entry references destination outside ownership. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- **Future verification obligation SV-053:** Use inert disallowed link metadata fixture and confirm no extraction.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for symlink extraction.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-006 — Duplicate or case-colliding files

- **Scenario identity and title:** Mandatory S-054, Duplicate or case-colliding files.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Different names resolve to same destination.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-054:** Detect duplicates and case collisions before writes.
- **Residual risk:** Duplicate or case-colliding files can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: different names resolve to same destination.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Different names resolve to same destination. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-054:** Validate synthetic case variants across Windows/Linux fixture rules.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for duplicate or case-colliding files.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-007 — Unsafe installation script

- **Scenario identity and title:** Mandatory S-055, Unsafe installation script.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Package runs an unapproved script during intake.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-055:** Keep discovery data-only and disallow untrusted installation scripts.
- **Residual risk:** Unsafe installation script can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: package runs an unapproved script during intake.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Package runs an unapproved script during intake. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-055:** Instrument harmless script fixture and verify no execution.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe installation script.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-08 — Metadata injection

- **Scenario identity and title:** Mandatory S-056, Manifest manipulation.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Declarative metadata changes policy or references unsafe executable path.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-056:** Require strict bounded schema, integrity and declared owner identifiers.
- **Residual risk:** Manifest manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: declarative metadata changes policy or references unsafe executable path.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Declarative metadata changes policy or references unsafe executable path. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-056:** Mutate synthetic manifest field and verify rejection before dispatch.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for manifest manipulation.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-008 — Plugin identity collision

- **Scenario identity and title:** Mandatory S-057, Plugin identity collision.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Unrelated publisher claims occupied/reserved plugin key.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-057:** Validate canonical owner namespace and stable registry uniqueness.
- **Residual risk:** Plugin identity collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unrelated publisher claims occupied/reserved plugin key.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unrelated publisher claims occupied/reserved plugin key. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- **Future verification obligation SV-057:** Submit two fixture owners with same key and preserve approved owner.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for plugin identity collision.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-009 — Permission identity collision

- **Scenario identity and title:** Mandatory S-058, Permission identity collision.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Plugin registers capability matching protected Core ID.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-058:** Reject reserved capability names before contribution publication.
- **Residual risk:** Permission identity collision can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin registers capability matching protected Core ID.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Plugin registers capability matching protected Core ID. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-005.
- **Future verification obligation SV-058:** Register synthetic colliding permission and verify no grant.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for permission identity collision.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-010 — Dependency cycle

- **Scenario identity and title:** Mandatory S-059, Dependency cycle.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Required plugin dependency graph becomes cyclic.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-059:** Validate prospective graph and reject unsafe cycle.
- **Residual risk:** Dependency cycle can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: required plugin dependency graph becomes cyclic.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Required plugin dependency graph becomes cyclic. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-059:** Test circular synthetic package declarations and record denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for dependency cycle.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-011 — Required dependency withdrawal

- **Scenario identity and title:** Mandatory S-060, Required dependency withdrawal.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Dependent plugin continues ordinary use despite missing capability.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-060:** Recheck required dependency at dispatch and withdraw affected paths.
- **Residual risk:** Required dependency withdrawal can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: dependent plugin continues ordinary use despite missing capability.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Dependent plugin continues ordinary use despite missing capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-060:** Withdraw required fixture and verify dependent denial and unrelated Core available.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for required dependency withdrawal.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-012 — Unauthorized plugin activation

- **Scenario identity and title:** Mandatory S-061, Unauthorized plugin activation.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Actor technical-activates without scoped lifecycle authority.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-061:** Require separate approved activation grant and trusted registration.
- **Residual risk:** Unauthorized plugin activation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor technical-activates without scoped lifecycle authority.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Actor technical-activates without scoped lifecycle authority. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-061:** Attempt technical activation as ordinary user; no registry transition.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized plugin activation.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-06 — Stale provider or worker

- **Scenario identity and title:** Mandatory S-062, Stale plugin registry.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Old process dispatches withdrawn or incompatible plugin.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-062:** Bind authoritative registry generation and fail closed on required drift.
- **Residual risk:** Stale plugin registry can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: old process dispatches withdrawn or incompatible plugin.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Old process dispatches withdrawn or incompatible plugin. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-062:** Open stale handler while deactivating fixture; next dispatch rejects.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stale plugin registry.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-12 — Interrupted mutation

- **Scenario identity and title:** Mandatory S-063, Interrupted installation.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Partial publication leaves staged files executable.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-063:** Keep inactive/unavailable until authorized verification completes.
- **Residual risk:** Interrupted installation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: partial publication leaves staged files executable.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Partial publication leaves staged files executable. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-063:** Interrupt isolated install and verify public, service and registry states.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for interrupted installation.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-013 — Interrupted update

- **Scenario identity and title:** Mandatory S-064, Interrupted update.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Mixed versions become eligible after failed update.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-064:** Require tested recovery, durable checkpoints and safe unavailable state.
- **Residual risk:** Interrupted update can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: mixed versions become eligible after failed update.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Mixed versions become eligible after failed update. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-064:** Interrupt synthetic approved update then verify blocked use and recovery evidence.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for interrupted update.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-014 — Failed migration

- **Scenario identity and title:** Mandatory S-065, Failed migration.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Plugin schema mismatch persists after migration error.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-065:** Verify migrations separately and stop eligible business dispatch.
- **Residual risk:** Failed migration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin schema mismatch persists after migration error.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Plugin schema mismatch persists after migration error. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-065:** Use disposable failed migration fixture and compare ledger/schema/eligibility.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for failed migration.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-015 — Unsafe rollback

- **Scenario identity and title:** Mandatory S-066, Unsafe rollback.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Operator assumes DB rollback restores files and metadata.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-066:** Require coherent recovery evidence across files, migrations and registry.
- **Residual risk:** Unsafe rollback can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: operator assumes DB rollback restores files and metadata.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Operator assumes DB rollback restores files and metadata. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-066:** Restore fixture mismatched generations and verify hold until verified.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe rollback.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-016 — Unauthorized uninstall

- **Scenario identity and title:** Mandatory S-067, Unauthorized uninstall.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Actor removes plugin artifacts without approved lifecycle capability.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-067:** Authorize uninstall, validate dependencies and preserve data by default.
- **Residual risk:** Unauthorized uninstall can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: actor removes plugin artifacts without approved lifecycle capability.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Actor removes plugin artifacts without approved lifecycle capability. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-006.
- **Future verification obligation SV-067:** Attempt uninstall with insufficient capability and verify unchanged artifacts.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized uninstall.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-13 — Destructive purge

- **Scenario identity and title:** Mandatory S-068, Unauthorized purge.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Ordinary uninstall escalates to destructive business data removal.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-068:** Require separate owner permission, confirmation, hold and recovery review.
- **Residual risk:** Unauthorized purge can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ordinary uninstall escalates to destructive business data removal.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Ordinary uninstall escalates to destructive business data removal. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-068:** Exercise separate purge denial after retained uninstall.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized purge.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-017 — Retained data misuse

- **Scenario identity and title:** Mandatory S-069, Retained data misuse.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Inactive or different plugin accesses retained owner records.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-069:** Preserve owner scope and block ordinary dispatch; verify retained compatibility.
- **Residual risk:** Retained data misuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: inactive or different plugin accesses retained owner records.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Inactive or different plugin accesses retained owner records. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-069:** Attempt access using an unrelated fixture plugin and verify safe denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for retained data misuse.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-PLU-018 — Incompatible plugin version

- **Scenario identity and title:** Mandatory S-070, Incompatible plugin version.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Ineligible version bootstraps against unsupported API/runtime.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-070:** Preflight compatibility and withdraw on drift.
- **Residual risk:** Incompatible plugin version can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: ineligible version bootstraps against unsupported API/runtime.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Ineligible version bootstraps against unsupported API/runtime. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-070:** Validate unsupported synthetic range and verify no provider execution.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for incompatible plugin version.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-10 — License tampering or replay

- **Scenario identity and title:** Mandatory S-071, Forged commercial license.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Unauthenticated commercial terms grant ordinary licensed use.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-071:** Require trusted issuer verification and applicable product, client and validity checks.
- **Residual risk:** Forged commercial license can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthenticated commercial terms grant ordinary licensed use.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unauthenticated commercial terms grant ordinary licensed use. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-071:** Reject synthetic unsigned or unverifiable fixture with no selected change.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for forged commercial license.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-001 — Unauthorized license modification

- **Scenario identity and title:** Mandatory S-072, Unauthorized license modification.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Modified licensed limits or validity are accepted as authentic.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-072:** Verify authenticated terms against authorized immutable evidence.
- **Residual risk:** Unauthorized license modification can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: modified licensed limits or validity are accepted as authentic.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Modified licensed limits or validity are accepted as authentic. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-072:** Change synthetic declared terms and verify prior effective record remains.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized license modification.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-002 — Client self-issuance

- **Scenario identity and title:** Mandatory S-073, Client self-issuance.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Client treats its own record as issued terms.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-073:** Separate ordinary client apply authority from developer issuance.
- **Residual risk:** Client self-issuance can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client treats its own record as issued terms.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client treats its own record as issued terms. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-073:** Attempt synthetic issuance through client operator workflow; no issued license.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for client self-issuance.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-003 — Client self-extension

- **Scenario identity and title:** Mandatory S-074, Client self-extension.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Client edits local expiry or uses renewal UI to extend unauthorized terms.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-074:** Accept renewal only with authentic independently issued evidence.
- **Residual risk:** Client self-extension can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client edits local expiry or uses renewal UI to extend unauthorized terms.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client edits local expiry or uses renewal UI to extend unauthorized terms. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-074:** Submit altered future expiry under ordinary client authority and verify denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for client self-extension.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-004 — Issuer private key exposure

- **Scenario identity and title:** Mandatory S-075, Issuer private key exposure.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Client or public artifacts disclose issuance authority.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-075:** Keep private material outside client packages and protect issuer-only access.
- **Residual risk:** Issuer private key exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client or public artifacts disclose issuance authority.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client or public artifacts disclose issuance authority. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-075:** Review approved fixture build inventory and trust-role separation without real keys.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for issuer private key exposure.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-005 — Wrong-plugin license

- **Scenario identity and title:** Mandatory S-076, Wrong-plugin license.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** License for one product authorizes another.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-076:** Compare stable licensed plugin identity against authoritative target.
- **Residual risk:** Wrong-plugin license can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: license for one product authorizes another.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** License for one product authorizes another. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-076:** Apply A fixture to B; no applicable selection created.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for wrong-plugin license.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-006 — Wrong-installation license where binding applies

- **Scenario identity and title:** Mandatory S-077, Wrong-installation license where binding applies.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Bound license evidence is accepted in another client installation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-077:** Verify approved binding when applicable; retain migration policy separately.
- **Residual risk:** Wrong-installation license where binding applies can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: bound license evidence is accepted in another client installation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Bound license evidence is accepted in another client installation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-077:** Use two synthetic installation identities and confirm mismatch rejection.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for wrong-installation license where binding applies.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-007 — Replay

- **Scenario identity and title:** Mandatory S-078, Replay.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Repeated application restarts validity or duplicates selection and history.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-078:** Use stable operation identity, bound state and approved replay policy.
- **Residual risk:** Replay can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: repeated application restarts validity or duplicates selection and history.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Repeated application restarts validity or duplicates selection and history. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-078:** Repeat fixture application; no unauthorized extension or duplicate usage.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for replay.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-008 — Clock manipulation

- **Scenario identity and title:** Mandatory S-079, Clock manipulation.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Clock change makes expired terms appear currently effective.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-079:** Use approved time authority and defer unsupported offline guarantees.
- **Residual risk:** Clock manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: clock change makes expired terms appear currently effective.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Clock change makes expired terms appear currently effective. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-079:** Exercise controlled clock transitions and verify unsafe outcomes are denied or flagged per policy.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for clock manipulation.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-15 — Restore drift

- **Scenario identity and title:** Mandatory S-080, Restore to an earlier license state.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Restored snapshot resurrects retired or expired entitlement.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-080:** Reconcile restore provenance, prior evidence and current applicable policy.
- **Residual risk:** Restore to an earlier license state can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: restored snapshot resurrects retired or expired entitlement.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Restored snapshot resurrects retired or expired entitlement. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-080:** Restore old synthetic selection and require verified eligibility before ordinary use.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for restore to an earlier license state.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-009 — Concurrent license replacement

- **Scenario identity and title:** Mandatory S-081, Concurrent license replacement.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Replacement races choose inconsistent history or active state.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-081:** Lock plugin scope in deterministic order and preserve verified history.
- **Residual risk:** Concurrent license replacement can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: replacement races choose inconsistent history or active state.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Replacement races choose inconsistent history or active state. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-003.
- **Future verification obligation SV-081:** Race independent replacement attempts and examine one effective decision.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for concurrent license replacement.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-010 — Multiple effective license selections

- **Scenario identity and title:** Mandatory S-082, Multiple effective license selections.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Distinct records simultaneously authorize one plugin at one installation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-082:** Use dedicated single selection direction with applicability and validity checks.
- **Residual risk:** Multiple effective license selections can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: distinct records simultaneously authorize one plugin at one installation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Distinct records simultaneously authorize one plugin at one installation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-003.
- **Future verification obligation SV-082:** Submit conflicting valid fixture candidates and verify one effective result with retained history.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for multiple effective license selections.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-011 — Entitlement definition manipulation

- **Scenario identity and title:** Mandatory S-083, Entitlement definition manipulation.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Local metadata changes meaning or range of authenticated restriction.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-083:** Validate owner-qualified stable definitions and authorized version compatibility.
- **Residual risk:** Entitlement definition manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: local metadata changes meaning or range of authenticated restriction.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Local metadata changes meaning or range of authenticated restriction. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- **Future verification obligation SV-083:** Substitute wrong-owner fixture definition and verify affected denial.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for entitlement definition manipulation.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-012 — Optional restriction bypass

- **Scenario identity and title:** Mandatory S-084, Optional restriction bypass.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Configured optional policy is ignored as if absent.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-084:** Distinguish unset from explicit configured policy and evaluate effective constraint.
- **Residual risk:** Optional restriction bypass can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: configured optional policy is ignored as if absent.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Configured optional policy is ignored as if absent. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- **Future verification obligation SV-084:** Compare same operation with absent and active restrictive fixture.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for optional restriction bypass.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-013 — Enabled-empty allowlist misinterpretation

- **Scenario identity and title:** Mandatory S-085, Enabled-empty allowlist misinterpretation.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Empty enabled list becomes unrestricted.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-085:** Use explicit enabled state and treat empty enabled as restrictive.
- **Residual risk:** Enabled-empty allowlist misinterpretation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: empty enabled list becomes unrestricted.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Empty enabled list becomes unrestricted. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- **Future verification obligation SV-085:** Check enabled-empty versus disabled fixture decisions.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for enabled-empty allowlist misinterpretation.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-014 — Missing required entitlement provider

- **Scenario identity and title:** Mandatory S-086, Missing required entitlement provider.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Provider loss turns required constraint into permissive state.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-086:** Deny affected capability, retain reference and require verified provider recovery.
- **Residual risk:** Missing required entitlement provider can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: provider loss turns required constraint into permissive state.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Provider loss turns required constraint into permissive state. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-001.
- **Future verification obligation SV-086:** Withdraw required fixture definition and compare ordinary and recovery outcomes.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for missing required entitlement provider.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-11 — Quota race

- **Scenario identity and title:** Mandatory S-087, Quota race condition.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Parallel usage exceeds authenticated commercial limit.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-087:** Lock usage and stable owner; recheck effective selection and evidence.
- **Residual risk:** Quota race condition can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: parallel usage exceeds authenticated commercial limit.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Parallel usage exceeds authenticated commercial limit. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-002.
- **Future verification obligation SV-087:** Run independent clients at final quota unit and verify bounded commits.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for quota race condition.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-015 — Local policy weakening commercial restriction

- **Scenario identity and title:** Mandatory S-088, Local policy weakening commercial restriction.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Client setting overrides an authenticated licensed limit.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-088:** Evaluate commercial and local checks independently; enforce applicable strict gate.
- **Residual risk:** Local policy weakening commercial restriction can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client setting overrides an authenticated licensed limit.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client setting overrides an authenticated licensed limit. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-ENT-002.
- **Future verification obligation SV-088:** Set permissive local policy and verify commercial quota still denies.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for local policy weakening commercial restriction.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-016 — Commercial expiry incorrectly deleting data

- **Scenario identity and title:** Mandatory S-089, Commercial expiry incorrectly deleting data.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Lifecycle handler treats expiration as purge.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-089:** Keep expiry, technical state and controlled purge distinct.
- **Residual risk:** Commercial expiry incorrectly deleting data can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: lifecycle handler treats expiration as purge.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Lifecycle handler treats expiration as purge. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-002.
- **Future verification obligation SV-089:** Expire fixture term and verify data, history and separately authorized management.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for commercial expiry incorrectly deleting data.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-017 — Unauthorized access to reusable license artifacts

- **Scenario identity and title:** Mandatory S-090, Unauthorized access to reusable license artifacts.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Operator/browser/logs expose artifact usable elsewhere.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-090:** Minimize client metadata and separately authorize protected artifact reads.
- **Residual risk:** Unauthorized access to reusable license artifacts can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: operator/browser/logs expose artifact usable elsewhere.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Operator/browser/logs expose artifact usable elsewhere. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-090:** Compare normal props, exports and logs and request denied artifact access.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized access to reusable license artifacts.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-LIC-018 — Self-hosted code tampering

- **Scenario identity and title:** Mandatory S-091, Self-hosted code tampering.
- **Source/actor and prerequisites:** Ordinary client operator, hostile artifact or concurrent caller. Synthetic applicable commercial product or definition is available
- **Protected asset, component and boundary:** License trust, selection, entitlement and history; License Management and authorized issuer; TB-07; TB-08.
- **Classification:** Spoofing / business logic.
- **Scenario and impact:** Host operator can modify enforcement or verifier directly.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-024, DEC-027, DEC-028, DEC-029.
- **Required additional control CT-091:** Document shared host authority and scope any future integrity controls to approved evidence.
- **Residual risk:** Self-hosted code tampering can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: host operator can modify enforcement or verifier directly.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Host operator can modify enforcement or verifier directly. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** License Management and authorized issuer. FR-LICENSE-002, FR-LICENSE-007, FR-LICENSE-009, FR-ENT-002; DEC-024, DEC-027, DEC-028, DEC-029; STD-LIC-001.
- **Future verification obligation SV-091:** Review trust assumptions against owner-controlled fixture architecture; no tamper-proof claim.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for self-hosted code tampering.
- **Resolution stage:** Before commercial issuance or licensed distribution.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-001 — Reflected XSS

- **Scenario identity and title:** Mandatory S-092, Reflected XSS.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Untrusted request text is reflected in an executable context.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-092:** Encode output by context, use typed safe props and reject unsafe reflected behavior.
- **Residual risk:** Reflected XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted request text is reflected in an executable context.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Untrusted request text is reflected in an executable context. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-092:** Use inert reflection test marker and verify rendering as text.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for reflected xss.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-002 — Stored XSS

- **Scenario identity and title:** Mandatory S-093, Stored XSS.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Persisted plugin or user text later executes in admin UI.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-093:** Treat stored values as untrusted; encode and restrict rich text.
- **Residual risk:** Stored XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: persisted plugin or user text later executes in admin UI.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Persisted plugin or user text later executes in admin UI. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-093:** Load a stored inert marker and inspect rendered DOM context.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stored xss.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-003 — DOM-based XSS

- **Scenario identity and title:** Mandatory S-094, DOM-based XSS.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Client state is copied into unsafe DOM APIs.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-094:** Use safe Vue bindings and avoid executable sinks.
- **Residual risk:** DOM-based XSS can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client state is copied into unsafe DOM APIs.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client state is copied into unsafe DOM APIs. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-094:** Exercise hostile inert route or state input and verify no unsafe HTML sink.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for dom-based xss.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-004 — Unsafe raw HTML

- **Scenario identity and title:** Mandatory S-095, Unsafe raw HTML.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Unreviewed rich content bypasses escaping.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-095:** Forbid raw rendering by default and require approved content policy.
- **Residual risk:** Unsafe raw HTML can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unreviewed rich content bypasses escaping.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unreviewed rich content bypasses escaping. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-095:** Review raw binding inventory and verify default rendering as text.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe raw html.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-005 — Unsafe SVG

- **Scenario identity and title:** Mandatory S-096, Unsafe SVG.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Active SVG reaches an executable presentation context.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-096:** Validate asset types and restrict active content to approved mediation.
- **Residual risk:** Unsafe SVG can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: active SVG reaches an executable presentation context.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Active SVG reaches an executable presentation context. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-096:** Upload synthetic disallowed SVG class and verify it is refused or safely served.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe svg.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-006 — Unsafe URL handling

- **Scenario identity and title:** Mandatory S-097, Unsafe URL handling.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Untrusted schemes or origins become clickable or executable.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-097:** Resolve allowlisted schemes and authoritative route references.
- **Residual risk:** Unsafe URL handling can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: untrusted schemes or origins become clickable or executable.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Untrusted schemes or origins become clickable or executable. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-097:** Submit forbidden synthetic URL scheme and confirm no navigation.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe url handling.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-007 — Open redirect

- **Scenario identity and title:** Mandatory S-098, Open redirect.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Auth or recovery redirect sends user to unapproved destination.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-098:** Resolve known internal targets or explicit approved origins.
- **Residual risk:** Open redirect can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: auth or recovery redirect sends user to unapproved destination.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Auth or recovery redirect sends user to unapproved destination. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-098:** Supply untrusted destination fixture and verify safe local fallback.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for open redirect.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-008 — Arbitrary script injection

- **Scenario identity and title:** Mandatory S-099, Arbitrary script injection.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Metadata is used as executable script or inline configuration.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-099:** Keep metadata declarative and enforce trusted static inventory and CSP.
- **Residual risk:** Arbitrary script injection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: metadata is used as executable script or inline configuration.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Metadata is used as executable script or inline configuration. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-099:** Submit script-like inert metadata and verify no execution path.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for arbitrary script injection.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-009 — Unsafe dynamic import

- **Scenario identity and title:** Mandatory S-100, Unsafe dynamic import.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Client-controlled module specifier triggers execution.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-100:** Resolve only validated owner-qualified registered entries.
- **Residual risk:** Unsafe dynamic import can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: client-controlled module specifier triggers execution.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Client-controlled module specifier triggers execution. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-100:** Request unknown module key and check no fetch occurs.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe dynamic import.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-010 — Manipulated asset metadata

- **Scenario identity and title:** Mandatory S-101, Manipulated asset metadata.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Descriptor points to wrong version, owner or content.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-101:** Bind validated asset manifest, package and registry generation.
- **Residual risk:** Manipulated asset metadata can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: descriptor points to wrong version, owner or content.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Descriptor points to wrong version, owner or content. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-101:** Alter synthetic revision and verify rejection before publication.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for manipulated asset metadata.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-011 — Malicious trusted plugin JavaScript

- **Scenario identity and title:** Mandatory S-102, Malicious trusted plugin JavaScript.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Same-origin installed JS abuses shared context.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-102:** Authenticate packages, minimize shared props and acknowledge no sandbox.
- **Residual risk:** Malicious trusted plugin JavaScript can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: same-origin installed JS abuses shared context.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Same-origin installed JS abuses shared context. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- **Future verification obligation SV-102:** Review approved fixture context and document privilege exposure limits.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for malicious trusted plugin javascript.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-012 — Duplicate or incompatible shared runtime

- **Scenario identity and title:** Mandatory S-103, Duplicate or incompatible shared runtime.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Plugin from different build breaks reactivity or contexts.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-103:** Require compatible SDK and verify runtime identity through DEC-014.
- **Residual risk:** Duplicate or incompatible shared runtime can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin from different build breaks reactivity or contexts.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Plugin from different build breaks reactivity or contexts. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-103:** Compare runtime instances and render safe unavailable on incompatibility.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for duplicate or incompatible shared runtime.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-013 — Plugin CSS interference

- **Scenario identity and title:** Mandatory S-104, Plugin CSS interference.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Plugin style overrides unrelated Core controls.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-104:** Scope styles, reserve tokens and verify shared component consistency.
- **Residual risk:** Plugin CSS interference can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: plugin style overrides unrelated Core controls.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Plugin style overrides unrelated Core controls. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-104:** Load synthetic plugin styles and compare Core visual/focus behaviors.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for plugin css interference.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-014 — CSP weakening

- **Scenario identity and title:** Mandatory S-105, CSP weakening.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Unapproved exception permits unsafe inline or foreign execution.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-105:** Approve restrictive candidate policy using production evidence.
- **Residual risk:** CSP weakening can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unapproved exception permits unsafe inline or foreign execution.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unapproved exception permits unsafe inline or foreign execution. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- **Future verification obligation SV-105:** Test unauthorized script and record effective CSP violations without broadening policy.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for csp weakening.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-015 — Cross-origin request abuse

- **Scenario identity and title:** Mandatory S-106, Cross-origin request abuse.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Foreign origin reaches session-backed protected operations.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-106:** Use approved origin policy and CSRF where applicable.
- **Residual risk:** Cross-origin request abuse can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: foreign origin reaches session-backed protected operations.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Foreign origin reaches session-backed protected operations. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- **Future verification obligation SV-106:** Submit synthetic cross-origin fixture operation and verify no mutation.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for cross-origin request abuse.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-016 — Sensitive browser storage

- **Scenario identity and title:** Mandatory S-107, Sensitive browser storage.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Tokens or privileged data persist in accessible browser stores.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-107:** Keep only approved safe presentation preferences and clear protected state.
- **Residual risk:** Sensitive browser storage can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: tokens or privileged data persist in accessible browser stores.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Tokens or privileged data persist in accessible browser stores. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-107:** Inspect storage under login/navigation/logout fixture with no reusable secrets.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sensitive browser storage.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-017 — Sensitive Inertia page properties

- **Scenario identity and title:** Mandatory S-108, Sensitive Inertia page properties.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Authorized page response serializes private fields beyond need.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-108:** Use explicit allowlisted minimized server props.
- **Residual risk:** Sensitive Inertia page properties can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: authorized page response serializes private fields beyond need.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Authorized page response serializes private fields beyond need. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-108:** Compare props for eligible and denied actors and inspect no sensitive fields.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sensitive inertia page properties.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-018 — Browser history exposure

- **Scenario identity and title:** Mandatory S-109, Browser history exposure.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Back navigation reveals prior protected content after logout.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-109:** Clear sensitive state and revalidate protected navigation.
- **Residual risk:** Browser history exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: back navigation reveals prior protected content after logout.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Back navigation reveals prior protected content after logout. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-109:** Logout then use Back; no usable protected props or data.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for browser history exposure.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-019 — Stale browser authorization

- **Scenario identity and title:** Mandatory S-110, Stale browser authorization.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Outdated UI enables revoked operation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-110:** Apply authoritative next-decision server eligibility.
- **Residual risk:** Stale browser authorization can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: outdated UI enables revoked operation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Outdated UI enables revoked operation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-110:** Revoke, then submit from retained tab; no committed write.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stale browser authorization.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-020 — Stale commercial eligibility

- **Scenario identity and title:** Mandatory S-111, Stale commercial eligibility.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Browser still shows operation after license expiry.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-111:** Recheck effectiveness and refresh presentation.
- **Residual risk:** Stale commercial eligibility can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: browser still shows operation after license expiry.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Browser still shows operation after license expiry. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-111:** Expire synthetic required license then submit from stale page.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stale commercial eligibility.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-021 — Stale resource scope

- **Scenario identity and title:** Mandatory S-112, Stale resource scope.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Cached selector shows a now-ineligible branch or owner.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-112:** Validate requested scope and active assignment on current server action.
- **Residual risk:** Stale resource scope can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: cached selector shows a now-ineligible branch or owner.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Cached selector shows a now-ineligible branch or owner. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-112:** Revoke fixture scope then use stale selector and verify rejection.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for stale resource scope.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-022 — Missing asset chunk

- **Scenario identity and title:** Mandatory S-113, Missing asset chunk.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Unpublished or removed JS chunk breaks plugin navigation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-113:** Use bounded refresh and Core fallback independent of plugin bundle.
- **Residual risk:** Missing asset chunk can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unpublished or removed JS chunk breaks plugin navigation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unpublished or removed JS chunk breaks plugin navigation. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-113:** Remove declared synthetic chunk and show Core remains usable.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for missing asset chunk.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-023 — Registry generation mismatch

- **Scenario identity and title:** Mandatory S-114, Registry generation mismatch.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Browser descriptor refers to outdated or mixed asset generation.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-114:** Bind descriptor to verified coherent generation and fail safely on drift.
- **Residual risk:** Registry generation mismatch can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: browser descriptor refers to outdated or mixed asset generation.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Browser descriptor refers to outdated or mixed asset generation. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-114:** Request old tab against changed metadata and record safe behavior.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for registry generation mismatch.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-024 — Interrupted asset publication

- **Scenario identity and title:** Mandatory S-115, Interrupted asset publication.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Incomplete asset generation becomes eligible.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-115:** Publish complete verified bytes before committing registry generation.
- **Residual risk:** Interrupted asset publication can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: incomplete asset generation becomes eligible.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Incomplete asset generation becomes eligible. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-115:** Interrupt synthetic publish and verify prior coherent or safe unavailable state.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for interrupted asset publication.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-025 — Unsafe automatic mutation retry

- **Scenario identity and title:** Mandatory S-116, Unsafe automatic mutation retry.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Recovery after timeout replays consequential write.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-116:** Use bounded safe reads and owner idempotency for writes.
- **Residual risk:** Unsafe automatic mutation retry can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: recovery after timeout replays consequential write.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Recovery after timeout replays consequential write. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-002.
- **Future verification obligation SV-116:** Inject fixture timeout after commit and confirm no duplicate effect.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unsafe automatic mutation retry.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-026 — Clickjacking

- **Scenario identity and title:** Mandatory S-117, Clickjacking.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Authorized operator is induced to interact in unauthorized frame.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-117:** Constrain framing with approved headers validated on real deployment.
- **Residual risk:** Clickjacking can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: authorized operator is induced to interact in unauthorized frame.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Authorized operator is induced to interact in unauthorized frame. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-003.
- **Future verification obligation SV-117:** Attempt authorized fixture framing from isolated unapproved origin.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for clickjacking.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-027 — Sensitive frontend error disclosure

- **Scenario identity and title:** Mandatory S-118, Sensitive frontend error disclosure.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Failure page exposes stack or private owner data.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-118:** Use redacted Core-owned fallback and correlation reference.
- **Residual risk:** Sensitive frontend error disclosure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: failure page exposes stack or private owner data.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Failure page exposes stack or private owner data. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-118:** Force fixture failure and inspect browser vs protected diagnostics.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sensitive frontend error disclosure.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-FRO-028 — Source map exposure

- **Scenario identity and title:** Mandatory S-119, Source map exposure.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Static artifacts reveal private source or sensitive literals.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-119:** Publish only reviewed required files and exclude sensitive maps.
- **Residual risk:** Source map exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: static artifacts reveal private source or sensitive literals.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Static artifacts reveal private source or sensitive literals. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-119:** Compare approved static inventory and request disallowed synthetic map.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for source map exposure.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-09 — Frontend dependency or script compromise

- **Scenario identity and title:** Mandatory S-120, Frontend dependency compromise.
- **Source/actor and prerequisites:** Untrusted browser input, plugin JS or stale generation. Authorized isolated browser and synthetic page or asset state exist
- **Protected asset, component and boundary:** Browser state, trusted assets and protected props; SPA and owning route service; TB-01; TB-03; TB-10; TB-11.
- **Classification:** Tampering / information disclosure.
- **Scenario and impact:** Changed transitive dependency alters deployed JS trust.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-014, DEC-032, DEC-033.
- **Required additional control CT-120:** Review lock/provenance, build inventory and actual deployment identity.
- **Residual risk:** Frontend dependency compromise can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: changed transitive dependency alters deployed JS trust.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Changed transitive dependency alters deployed JS trust. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** SPA and owning route service. FR-SPA-006, FR-SEC-002; DEC-014, DEC-032, DEC-033; STD-FSEC-001.
- **Future verification obligation SV-120:** Compare trusted production-like build hashes and approved dependencies.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for frontend dependency compromise.
- **Resolution stage:** Before relevant frontend feature; DEC-014 where dynamic.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-001 — Project root exposure through localhost

- **Scenario identity and title:** Mandatory S-121, Project root exposure through localhost.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Alternate parent document root serves private PSD files.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-121:** Verify both intended host and localhost alternative paths before sensitive files.
- **Residual risk:** Project root exposure through localhost can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: alternate parent document root serves private PSD files.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Alternate parent document root serves private PSD files. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- **Future verification obligation SV-121:** Separately authorized harmless fixture probe across both routes must deny.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for project root exposure through localhost.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-002 — Public .env exposure

- **Scenario identity and title:** Mandatory S-122, Public .env exposure.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Public server read exposes runtime configuration or secrets.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-122:** Keep environment configuration outside reachable paths and deny access.
- **Residual risk:** Public .env exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: public server read exposes runtime configuration or secrets.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Public server read exposes runtime configuration or secrets. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- **Future verification obligation SV-122:** Use harmless synthetic protected config file in approved test and verify status.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for public .env exposure.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-003 — Public private-plugin storage exposure

- **Scenario identity and title:** Mandatory S-123, Public private-plugin storage exposure.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Private staging or plugin files are exposed as public artifacts.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-123:** Separate private storage and allow only declared public static inventory.
- **Residual risk:** Public private-plugin storage exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: private staging or plugin files are exposed as public artifacts.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Private staging or plugin files are exposed as public artifacts. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- **Future verification obligation SV-123:** Probe approved synthetic private artifact via intended and alternate paths.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for public private-plugin storage exposure.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-004 — Public backup exposure

- **Scenario identity and title:** Mandatory S-124, Public backup exposure.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Backup copies download through web server.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-124:** Store backups outside exposed roots with restricted access.
- **Residual risk:** Public backup exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: backup copies download through web server.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Backup copies download through web server. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- **Future verification obligation SV-124:** Confirm test artifact never serves over any declared host.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for public backup exposure.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-005 — Production debug exposure

- **Scenario identity and title:** Mandatory S-125, Production debug exposure.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Server errors show internals and credentials.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-125:** Disable production debug and redact user-facing error responses.
- **Residual risk:** Production debug exposure can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: server errors show internals and credentials.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Server errors show internals and credentials. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- **Future verification obligation SV-125:** Trigger safe failure in production-like test and inspect response.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for production debug exposure.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-006 — Incorrect file permissions

- **Scenario identity and title:** Mandatory S-126, Incorrect file permissions.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Overbroad owner access enables artifact alteration or reading.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-126:** Apply least privilege and verify operator/runtime access separation.
- **Residual risk:** Incorrect file permissions can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: overbroad owner access enables artifact alteration or reading.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Overbroad owner access enables artifact alteration or reading. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- **Future verification obligation SV-126:** Audit permissions and synthetic denied read/write across roles.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for incorrect file permissions.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-007 — Incorrect document root

- **Scenario identity and title:** Mandatory S-127, Incorrect document root.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Host serves project root instead of public output.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-127:** Verify actual intended public root and private denial before release.
- **Residual risk:** Incorrect document root can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: host serves project root instead of public output.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Host serves project root instead of public output. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-002.
- **Future verification obligation SV-127:** Check authorized known safe public/hidden fixture routes in actual hosting profile.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for incorrect document root.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-008 — Insecure production transport

- **Scenario identity and title:** Mandatory S-128, Insecure production transport.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Session or protected traffic is exposed in transit.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-128:** Require approved secure transport and protected cookie behavior.
- **Residual risk:** Insecure production transport can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: session or protected traffic is exposed in transit.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Session or protected traffic is exposed in transit. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- **Future verification obligation SV-128:** Verify actual production-like transport headers and cookie protections.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for insecure production transport.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-009 — Compromised deployment credentials

- **Scenario identity and title:** Mandatory S-129, Compromised deployment credentials.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Unauthorized operator modifies published content.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-129:** Separate deployment authority and protect credentials outside code/logs.
- **Residual risk:** Compromised deployment credentials can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized operator modifies published content.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unauthorized operator modifies published content. **Critical** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- **Future verification obligation SV-129:** Review credential scope, rotation authority and approved deploy evidence.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for compromised deployment credentials.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-010 — Vulnerable dependencies

- **Scenario identity and title:** Mandatory S-130, Vulnerable dependencies.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Known vulnerable component enters approved release.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-130:** Review lock changes and current security evidence in approved task.
- **Residual risk:** Vulnerable dependencies can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: known vulnerable component enters approved release.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Known vulnerable component enters approved release. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- **Future verification obligation SV-130:** Compare allowed versions and security scan evidence before release.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for vulnerable dependencies.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-011 — Incorrect environment selection

- **Scenario identity and title:** Mandatory S-131, Incorrect environment selection.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Work command runs under wrong shared runtime or target.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-131:** Verify explicit wrapper, installation and authorized target identity.
- **Residual risk:** Incorrect environment selection can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: work command runs under wrong shared runtime or target.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Work command runs under wrong shared runtime or target. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- **Future verification obligation SV-131:** Check read-only synthetic target mismatch results in abort.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for incorrect environment selection.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-012 — XAMPP1 accidental modification

- **Scenario identity and title:** Mandatory S-132, XAMPP1 accidental modification.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Unscoped local changes affect protected server.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-132:** Use project-local wrappers and no changes to protected installation.
- **Residual risk:** XAMPP1 accidental modification can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unscoped local changes affect protected server.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unscoped local changes affect protected server. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- **Future verification obligation SV-132:** Compare protected-path evidence and tool target in approved task.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for xampp1 accidental modification.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-013 — Incomplete deployment

- **Scenario identity and title:** Mandatory S-133, Incomplete deployment.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Files, metadata and migrations publish inconsistent versions.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-133:** Coordinate verified checkpoints and keep unavailable until coherent.
- **Residual risk:** Incomplete deployment can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: files, metadata and migrations publish inconsistent versions.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Files, metadata and migrations publish inconsistent versions. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- **Future verification obligation SV-133:** Interrupt fixture delivery and verify safe unavailable plus verified recovery.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for incomplete deployment.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-014 — Missing recovery evidence

- **Scenario identity and title:** Mandatory S-134, Missing recovery evidence.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Risky update enabled without tested restoration.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-134:** Block enablement without verified scoped recovery.
- **Residual risk:** Missing recovery evidence can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: risky update enabled without tested restoration.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Risky update enabled without tested restoration. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- **Future verification obligation SV-134:** Attempt fixture approval with missing evidence and verify earlier stable state.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for missing recovery evidence.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-015 — Failed backup restoration

- **Scenario identity and title:** Mandatory S-135, Failed backup restoration.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Recovered database or artifacts are incomplete.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-135:** Verify coherent isolated restore and re-evaluate license/registry eligibility.
- **Residual risk:** Failed backup restoration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: recovered database or artifacts are incomplete.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Recovered database or artifacts are incomplete. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-006.
- **Future verification obligation SV-135:** Simulate failed restoration and record unavailable state and controlled next action.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for failed backup restoration.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-14 — Secret or data disclosure

- **Scenario identity and title:** Mandatory S-136, Sensitive logs.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Diagnostics expose credentials, license or private content.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-136:** Redact payloads and restrict access/retention.
- **Residual risk:** Sensitive logs can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: diagnostics expose credentials, license or private content.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Diagnostics expose credentials, license or private content. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- **Future verification obligation SV-136:** Inspect representative failures and operator privileges for no secret values.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for sensitive logs.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-016 — Audit evidence manipulation

- **Scenario identity and title:** Mandatory S-137, Audit evidence manipulation.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Unauthorized actor changes or purges security evidence.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-137:** Protect audit under separate permissions and approved retention; verify changes.
- **Residual risk:** Audit evidence manipulation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unauthorized actor changes or purges security evidence.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unauthorized actor changes or purges security evidence. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-SEC-008.
- **Future verification obligation SV-137:** Attempt unauthorized audit write/delete and preserve evidence.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for audit evidence manipulation.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-017 — Untracked workspace file disappearance

- **Scenario identity and title:** Mandatory S-138, Untracked workspace file disappearance.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Unexpected missing evidence prevents final integrity comparison.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-138:** Hash protected inventory, record absence neutrally and do not recreate without authority.
- **Residual risk:** Untracked workspace file disappearance can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unexpected missing evidence prevents final integrity comparison.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unexpected missing evidence prevents final integrity comparison. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-QA-004.
- **Future verification obligation SV-138:** Compare read-only snapshots and demonstrate discrepancy reporting.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for untracked workspace file disappearance.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-018 — Unauthorized external integration

- **Scenario identity and title:** Mandatory S-139, Unauthorized external integration.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Unapproved egress leaks data or enables remote control.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-139:** Require explicit approval and scoped destinations, inputs and credentials.
- **Residual risk:** Unauthorized external integration can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: unapproved egress leaks data or enables remote control.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Unapproved egress leaks data or enables remote control. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-001.
- **Future verification obligation SV-139:** Deny fixture endpoint outside approved integration list.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for unauthorized external integration.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## TH-OPE-019 — Hosting capability mismatch

- **Scenario identity and title:** Mandatory S-140, Hosting capability mismatch.
- **Source/actor and prerequisites:** Operator error, untrusted external requester or compromised credential. Authorized environment or disposable operational fixture exists
- **Protected asset, component and boundary:** Environment, deployment, audit and recoverable data; Deployment and approved operations owner; TB-11; TB-12; TB-14; TB-15.
- **Classification:** Information disclosure / operational.
- **Scenario and impact:** Provider lacks safe runtime, private storage or recovery controls.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-011, DEC-012, DEC-031.
- **Required additional control CT-140:** Verify actual hosting before introducing sensitive files or release.
- **Residual risk:** Hosting capability mismatch can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: provider lacks safe runtime, private storage or recovery controls.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Provider lacks safe runtime, private storage or recovery controls. **Medium** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Deployment and approved operations owner. NFR-DEPLOY-001, NFR-RECOV-001, FR-SEC-004; DEC-011, DEC-012, DEC-031; STD-OPS-003.
- **Future verification obligation SV-140:** Review provider evidence and block unsupported deployment.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for hosting capability mismatch.
- **Resolution stage:** Before deployment, restore or relevant environment work.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-03 — Publisher impersonation

- **Scenario identity and title:** Additional historical S-141, Publisher impersonation.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** A different publisher claims a trusted publisher identity.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-141:** Verify publisher identity through approved trust anchors and reject unverifiable identity.
- **Residual risk:** Publisher impersonation can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: a different publisher claims a trusted publisher identity.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** A different publisher claims a trusted publisher identity. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-141:** Compare fixture owner identity mismatch against trusted package registration.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for publisher impersonation.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.

## PT-04 — Dependency confusion

- **Scenario identity and title:** Additional historical S-142, Dependency confusion.
- **Source/actor and prerequisites:** Untrusted publisher, compromised dependency, or lifecycle operator. Fixture package or affected enabled operation exists
- **Protected asset, component and boundary:** Packages, runtime and owner data; Plugin Management and Registry; TB-04; TB-05; TB-06; TB-10.
- **Classification:** Tampering.
- **Scenario and impact:** Package resolves a misleading dependency from an unapproved source.
- **Existing architecture controls:** Approved ownership and trust boundaries apply. The owning component remains authoritative and denies unavailable required evidence under DEC-030, DEC-031.
- **Required additional control CT-142:** Resolve approved owner-qualified references and verified versions only.
- **Residual risk:** Dependency confusion can still succeed if the owner boundary or proposed control is bypassed, misconfigured or unsupported; the affected consequence remains: package resolves a misleading dependency from an unapproved source.
- **Likelihood rationale:** Credible where the stated prerequisite is present and the targeted control fails or is absent; environment-specific likelihood is unmeasured.
- **Impact rationale and priority:** Package resolves a misleading dependency from an unapproved source. **High** for treatment sequencing, not a measured probability or accepted risk.
- **Owner and trace:** Plugin Management and Registry. FR-PLUGIN-002, FR-PLUGIN-004, FR-PLUGIN-007; DEC-030, DEC-031; STD-PLG-004.
- **Future verification obligation SV-142:** Offer competing fixture dependency identities and confirm approved resolution only.
- **Expected evidence:** Record isolated fixture identity, expected denial or bounded behavior, relevant response and attributable owner state, and negative outcome for dependency confusion.
- **Resolution stage:** Before corresponding package or lifecycle operation.
- **Mitigation design status:** Documented direction; implementation details and owner risk review pending.
- **Control documented:** Yes. **Implemented:** No. **Technically verified:** No, NOT EXECUTED. **Risk accepted:** No.
