# PLUGIN PACKAGE AND LIFECYCLE SECURITY

**Scope and rationale:** Artifact trust, private staging and lifecycle controls. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-030, DEC-031. See the [standards index](README.md) for classifications and rule exceptions.

## STD-PLG-004 — verify publisher trust and artifact identity before activation

**Rule:** MUST verify publisher trust and artifact identity before activation; bind approval to target, digest and plan and recheck before publication. Digest alone does not establish authenticity.

**Required evidence:** Test rejected unknown, changed and revoked publisher evidence; exact trust policy is pending.

## STD-PLG-005 — inspect archive paths, links, duplicates, case collisions and bounded resources in private staging

**Rule:** MUST inspect archive paths, links, duplicates, case collisions and bounded resources in private staging. Publish only validated inventory; never execute untrusted inspection input.

**Required evidence:** Test synthetic invalid archive classes safely with no writes outside staging.

## STD-PLG-006 — recognize trusted PHP shares process authority

**Rule:** MUST recognize trusted PHP shares process authority. Disable business dispatch on stale or uncertain lifecycle state and separately authorize activate, update, uninstall and purge.

**Required evidence:** Inspect eligible registry and host/worker generations; test withdrawn/recovered permission and dispatch behavior.

## STD-PLG-007 — require verified recovery before update, checkpoint file and data changes and preserve owner data on ordinary uninstall

**Rule:** MUST require verified recovery before update, checkpoint file and data changes and preserve owner data on ordinary uninstall.

**Required evidence:** Verify real restore in isolated infrastructure and failure/resumption before enablement.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Reject symlinks and hard links, path traversal, absolute and drive/UNC paths, case/filename collisions, undeclared files and resource exhaustion before publication. Do not run arbitrary package installation scripts. Technical activation does not imply commercial or actor eligibility. Distinct lifecycle and retained purge checks continue under LT-01–LT-12.
