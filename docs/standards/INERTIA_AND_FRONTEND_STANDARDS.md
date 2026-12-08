# INERTIA AND FRONTEND STANDARDS

**Scope and rationale:** SPA orchestration and reusable forms. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-014, DEC-032, DEC-033. See the [standards index](README.md) for classifications and rule exceptions.

## STD-ENG-007 — resolve eligible routes and page descriptors on the server

**Rule:** MUST resolve eligible routes and page descriptors on the server; Core shell stays persistent for normal Inertia navigation and survives unavailable plugins.

**Required evidence:** Verify direct access, history, refresh, no ordinary document reload and safe Core fallback.

## STD-ENG-008 — treat UI permissions as presentation

**Rule:** MUST treat UI permissions as presentation. Forms submit allowlisted fields, differentiate pending from committed status, and handle conflicts and stale resources safely.

**Required evidence:** Test denied direct requests, duplicate submission and concurrent record changes.

## STD-ENG-009 — put validated filters and paging in canonical URLs, use bounded owner metadata for CRUD, preserve locale fallback and display UTC instants with user timezone

**Rule:** SHOULD put validated filters and paging in canonical URLs, use bounded owner metadata for CRUD, preserve locale fallback and display UTC instants with user timezone.

**Required evidence:** Inspect private URL/history exposure and exercise sorting, pagination and timezone rendering.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
