# FRONTEND SECURITY STANDARDS

**Scope and rationale:** SPA assets, presentation and browser trust. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-014, DEC-032, DEC-033. See the [standards index](README.md) for classifications and rule exceptions.

## STD-FSEC-001 — allow only trusted registered page descriptors and validated static assets

**Rule:** MUST allow only trusted registered page descriptors and validated static assets. Encode text, reject unsafe HTML/URLs and arbitrary imports, and avoid unapproved remote origins.

**Required evidence:** Use production-like CSP and negative descriptor/asset fixtures after authorization.

## STD-FSEC-002 — minimize Inertia props and browser persistence

**Rule:** MUST minimize Inertia props and browser persistence; recheck permissions, commercial status and scope on the server. Stale tabs and incompatible assets use safe Core fallback with bounded recovery.

**Required evidence:** Inspect history/storage and stale submissions; do not replay unsafe writes automatically.

## STD-FSEC-003 — restrictive compatible CSP with validated origins and headers

**Rule:** PROPOSED restrictive compatible CSP with validated origins and headers. Trusted same-context plugin JS is not sandboxed.

**Required evidence:** Evaluate available mechanisms through DEC-014 and security review; no blanket unsafe-inline/eval policy.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Publish declared immutable revisions only after inventory and ownership checks. Reject private sources and unsafe forms of HTML/JS, validate asset provenance and lock entry points to reviewed origins. Confirm stale authorization, history cleanup, frame policy and browser security headers on a real candidate.
