# G-11 Review Package: Authorization verification

Status: REVIEW PACKAGE ONLY. G-11 remains PENDING until the owner records a decision. This package does not accept the gate.

Written for: the project owner, to decide whether G-11 is accepted, accepted with qualifications, or held.

Gate (docs/roadmap/QUALITY_GATES_AND_DEFINITION_OF_DONE.md): G-11, Authorization verification, source V-CORE. Requirement: "Fresh next-decision revocation, correct assignment scope and protected admin negative evidence". Consumers: UI-02, PL-01, SEC-REL.

## 1. Requirement by requirement

| Requirement | Evidence | Status |
|---|---|---|
| Fresh next-decision revocation | tests/Feature/Core03RoleAuthorityTest.php: "revoked role stops granting access on the next request" (sequential). tests/Feature/VCoreRaceTest.php: an uncommitted revocation is not seen by a second connection; after commit the next request is refused (10 of 10 runs). tests/Feature/DeactivatedSessionTest.php: an open session of a deactivated user is refused. Owner visual check (two browser sessions, CORE-04): deactivated session refused. | Met for role revocation and deactivation, on psd_test_db. |
| Correct assignment scope | Every test creates its assignment with `ResourceScope::query()->firstOrFail()`, which is the global default scope. No test creates a second scope and checks that an assignment in one scope does not grant access in another. CORE_03_SCOPE.md records that cross-scope behaviour is "untested". | NOT MET. No cross-scope evidence exists. |
| Protected admin negative evidence | tests/Feature/Core04AdministrationTest.php: protected Super Admin cannot be disabled, have permissions stripped, or be moved to trash; a client administrator cannot create a role with a protected permission; the last active Super Admin cannot be removed. tests/Feature/Core04ConcurrencyTest.php: two simultaneous removals of the last two Super Admins leave one (10 of 10 runs). tests/Feature/SuperAdminContinuityTest.php (existing). | Met for the protected catalogue (core.audit.read, core.settings.protected.write) and last-admin continuity. |

## 2. Items that block a clean acceptance

1. **Assignment scope is not tested.** The gate names "correct assignment scope". Current tests use only the global scope. This is the only requirement without evidence.
2. **Guarded delegation is not implemented.** The `admin_delegations` table exists, but no model or code uses it (CORE_03_SCOPE.md). If the gate treats delegation as part of authorization, it is not met. The owner has to decide whether delegation is in G-11 scope.
3. **Route 403 audit** is now recorded (AUDIT-DENIAL, pending owner acceptance). This does not affect G-11 directly, but it is part of the negative evidence trail.

## 3. Options for the owner

1. **Accept G-11 with qualifications** (for private development scope). Record: revocation and protected-admin evidence met; assignment scope untested; delegation not implemented. UI-02 full acceptance can proceed on this basis only if the owner accepts these qualifications for UI-02.
2. **Hold G-11** and add a scope-focused task: cross-scope assignment tests on psd_test_db (a second resource scope, an assignment in scope A must not grant access in scope B). Estimated: one test file, no schema change. Requires a separate scope approval.
3. **Hold G-11** until guarded delegation is decided (in scope or deferred).

Recommended: option 2 for the scope gap, and a written decision on delegation before G-11 is accepted. Accepting with the scope gap open would let UI-02 rely on an untested control.

## 4. Verification commands used for the evidence above

- Full suite on psd_test_db: 278 of 278 passed (after the latest change to the admin styling; no authorization code changed in that stretch).
- VCoreRaceTest and Core04ConcurrencyTest: 10 of 10 runs each.

## 5. Not verified in this package

- Cross-scope behaviour (no test exists).
- Guarded delegation (not implemented).
- Server (code.itassistancebd.com) configuration. Server checks are at upload time.

Owner decision needed: option 1, 2 or 3, and the delegation decision.

## 6. Scope test result (2026-12-15, owner approved adding the test)

File: tests/Feature/CrossScopeAuthorizationTest.php (new, uncommitted).

- Test 2 (same role in the global scope grants access): PASSED.
- Test 1 (role assigned only in a non-global scope must not grant access in the global administration area): FAILED. Expected 403, received 200.

Cause (read from app/Authorization/Authorizer.php, method can()): the query checks that the assignment and its scope are active, but it never compares the scope with the requested target. Any active scope therefore grants the capability everywhere. The gate's "correct assignment scope" requirement is not met by the current code.

Effect on G-11: the gate cannot be accepted. UI-02 full acceptance depends on G-11, so it also stays blocked.

Not changed in this stretch: the authorization logic. A fix needs an owner decision first, because the rule must say how a route names its scope (for example a global-only capability versus a scope-specific one). No authorization code was changed.

Owner decisions needed:
1. Design of scope enforcement: which capabilities are global-only, and how a scoped capability names its target.
2. Whether the failing test stays in the suite (the suite is then red until the fix) or is kept outside the suite until the design is approved.

## 7. Fix applied after the owner decision (2026-12-15)

Owner decisions: global-only default; keep the cross-scope test in the suite.

Change: app/Authorization/Authorizer.php, method can(). The query now also requires the assignment's scope to be the global scope (provider core, type global, target *). An assignment in any other scope grants nothing. The docblock states this rule.

Results on psd_test_db:
- CrossScopeAuthorizationTest: 2 of 2 passed (the non-global case now returns 403; the global case returns 200).
- Full suite: 280 of 280 passed.

Local psd_db (read-only check, scratch script): 0 active role assignments outside the global scope, so no current local user loses access.

Still open for G-11:
- No scoped capability exists yet. A future capability that needs a target will need its own reviewed design.
- Guarded delegation (admin_delegations) is not implemented; the owner has not decided whether it belongs to G-11.
- G-11 acceptance is a separate owner review. UI-02 full acceptance still depends on it.

Changes are uncommitted until the owner says "commit this".

## 8. Owner decision (2026-12-15)

G-11 ACCEPTED WITHIN PRIVATE DEVELOPMENT SCOPE by the owner, with guarded delegation deferred.

Qualifications carried into the gate register:
- Capability checks are global-only; no scoped capability exists yet. A future scoped capability needs its own reviewed design.
- Guarded delegation (admin_delegations) is not implemented and is deferred. It is not part of the accepted G-11 scope.

UI-02 full acceptance is the next owner review; it depended on G-11 and V-CORE, both now accepted.
