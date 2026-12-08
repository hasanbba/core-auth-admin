# BACKUP RECOVERY AND INCIDENT STANDARDS

**Scope and rationale:** Restoration, evidence and incident coordination. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** OD-020, OD-025. See the [standards index](README.md) for classifications and rule exceptions.

## STD-OPS-006 — verify appropriate recoverability before risky plugin update or authorized migration

**Rule:** MUST verify appropriate recoverability before risky plugin update or authorized migration. Keep backups private and validate coherent file/data/license/registry restore.

**Required evidence:** Use approved isolated restoration, record checkpoints and verify target and scope.

## STD-OPS-007 — contain unsafe operation, preserve redacted evidence, notify approved owners and record recovery/verification decisions

**Rule:** MUST contain unsafe operation, preserve redacted evidence, notify approved owners and record recovery/verification decisions. Do not silently clean, retry or expose artifacts.

**Required evidence:** Walk through restore failure, custody, safe re-enable and closure under actual evidence; RPO/RTO pending.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
