# UI-02 Review Package: full acceptance of the administration shell

Status: ACCEPTED IN FULL WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15), with qualifications in section 6. The bounded scope UI-02-P01 was accepted on 2026-12-08 and 2026-12-14.

Written for: the project owner, to decide whether UI-02 is accepted in full, accepted with qualifications, or held.

Prerequisites (both accepted, 2026-12-15): V-CORE (private scope), G-11 (private scope, guarded delegation deferred).

## 1. Acceptance criteria (from docs/roadmap/TASK_REGISTER.md, UI-02)

1. Direct URL and browser history work, and in-app navigation does not reload the page.
2. Denied links never authorize: a link the user cannot open, or a direct request for it, is refused on the server.
3. The Core fallback stays available: the administration shell works when no business plugin is active.

## 2. Evidence by criterion

### Criterion 2 (denied links never authorize): evidence found
- The shared navigation list shows a link only when the user holds the matching capability (app/Http/Middleware/HandleInertiaRequests.php). The list is presentation only.
- Server refusal is tested for protected routes: /admin/audit (AuditDenialTest, Core05AuditAndBoundariesTest), /admin/plugins (PluginsPageTest), plugin and role mutations (PluginActivationTest, Core03RoleAuthorityTest, Core04AdministrationTest).
- Gap: no test checks that a user without a capability does NOT receive the matching link in the navigation props. The hiding is therefore verified only by reading the code, not by a test.

### Criterion 1 (direct URL, history, no reload): partial
- Existing shell test: tests/Feature/PrivateAdministrationShellTest.php (navigation as presentation metadata). It does not test history or reload behaviour.
- Browser check (psd.test): pending. The last attempt was interrupted because the browser session had signed out. The owner must sign in again in the tab before this check can run. Planned check: direct URL load, in-app link click keeps the same page instance (no full reload), browser back and forward restore the page.

### Criterion 3 (Core fallback): not verified in this review
- The home page name is plugin-provided. HandleInertiaRequests shows the "Home page name" link only while an active plugin provides the home page. The Core home page without a plugin is the default path, but no test for it was found in this review.
- Plugin deactivation is tested (PluginActivationTest: explicit deactivation returns to installed-inactive). Whether the admin shell keeps working with the plugin off is not covered by a named test.

## 3. Gaps to close before full acceptance (proposed, not started)

1. A test that a user without core.user.read does not receive the Users link, and so on for each capability (navigation props test).
2. The browser check for criterion 1 (requires owner sign-in).
3. A test that the admin shell and its pages work with the home plugin inactive (Core fallback).

Each gap needs a short scope before implementation, per the project workflow.

## 4. Owner decision options

1. Accept UI-02 in full now, with qualifications: the link-visibility test and the Core fallback test are not yet in the suite, and the browser check is not recorded.
2. Hold UI-02 full acceptance until gaps 1 to 3 are closed (recommended).
3. Accept criteria 2 and 3 with qualification, and hold criterion 1 until the browser check.

## 5. Not verified in this package

- Browser behaviour (criterion 1) on this review date.
- Server (code.itassistancebd.com) configuration. Server checks are at upload time.
- Dynamic plugin frontend loading (remains unproven, out of UI-02 scope).

Status note: no owner acceptance is recorded in this document.

## 6. Owner decision (2026-12-15)

ACCEPTED IN FULL WITHIN PRIVATE DEVELOPMENT SCOPE (OWNER, 2026-12-15), with the qualifications below. The earlier HOLD is superseded.

Qualifications recorded with this acceptance:
- The browser check (criterion 1) covered one sidebar link and back navigation, not every page.
- Core fallback after plugin deactivation (gap 3) is proven by AdminShellGapTest at HTTP and database level; it was not repeated in the browser.
- Dynamic plugin frontend loading remains unproven and is outside this acceptance.
- Production deployment is not authorized.

## 7. Gap evidence (2026-12-15)

Test file: tests/Feature/AdminShellGapTest.php (committed in 49e91b6). AdminShellGapTest: 5 of 5 passed (65 assertions). Full suite on psd_test_db: 285 of 285 passed (1145 assertions).

- Gap 1 (link visibility, denied links refused on the server): PASSED.
  - A user with only core.user.read sees exactly one link (Users).
  - The same user receives 403 on the other five admin pages.
  - An administrator sees six links (no business plugin active).
- Gap 2 (Core fallback, no business plugin active): PASSED.
  - The shell loads, no "Home page name" link is shown, and all six admin pages return 200.
  - Qualification: this proves the default state (no plugin ever active).
- Gap 3 (Core fallback after deactivation): PASSED.
  - The test copies the real plugins/home-name-animation into a temporary plugins root, activates it, and confirms the "Home page name" link appears.
  - It deactivates the plugin through DELETE /admin/plugins/home-name-animation/activation with no session errors.
  - The link is gone, all six admin pages return 200, and technical_state is installed_inactive.
  - The temporary plugins tree is removed in tearDown.
- Criterion 1 (browser, psd.test, signed-in session, 2026-12-15): PASSED.
  - Sidebar link "Roles" from the dashboard: the page changed without a full reload (a window marker survived; navigation entry type "navigate" was the initial page load only).
  - Browser back returned to /dashboard with the marker still present.
  - Direct URL loads for admin pages (checked earlier in this session).

Qualifications still open:
- Browser check covered one sidebar link and back navigation, not every page.
- Gap 3 is proven at the HTTP and database level in a test; it was not repeated in the browser.

Owner decision needed: accept UI-02 in full with these qualifications (recommended), or keep it held. No acceptance is recorded here.
