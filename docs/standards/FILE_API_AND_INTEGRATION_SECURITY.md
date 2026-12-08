# FILE API AND INTEGRATION SECURITY

**Scope and rationale:** File mediation, API boundaries and explicit egress. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** FR-MEDIA-001, FR-API-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-SEC-004 — validate uploaded bytes, type and size, store privately with safe owner references and authorize each download

**Rule:** MUST validate uploaded bytes, type and size, store privately with safe owner references and authorize each download. Never execute uploads.

**Required evidence:** Verify malformed, oversized and cross-owner file requests and public path denial.

## STD-SEC-005 — put API operations behind scoped authority, bounded inputs/rate and safe response minimization

**Rule:** MUST put API operations behind scoped authority, bounded inputs/rate and safe response minimization. Browser clients are untrusted.

**Required evidence:** Exercise direct API denial, quotas and error redaction.

## STD-SEC-006 — restrict external integrations to approved hosts, intent, credentials, timeouts and explicit egress

**Rule:** MUST restrict external integrations to approved hosts, intent, credentials, timeouts and explicit egress. No hidden telemetry or remote entitlement enforcement.

**Required evidence:** Review approved destinations, redirect policy and sensitive payload handling.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Apply SSRF defenses at the controlled outbound client: explicit destinations and schemes, verify redirects and resolved targets, deny private/internal destinations unless explicitly approved, and cap time and response size. Treat received data as untrusted.
