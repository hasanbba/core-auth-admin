# DATABASE TRANSACTION AND MIGRATION STANDARDS

**Scope and rationale:** Concurrency, change safety and recovery. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-028, DEC-029. See the [standards index](README.md) for classifications and rule exceptions.

## STD-DB-004 — identify transaction owners and acquire stable owner locks in deterministic order for critical invariants

**Rule:** MUST identify transaction owners and acquire stable owner locks in deterministic order for critical invariants. Keep unrelated operations outside the lock and recheck authoritative state before commit.

**Required evidence:** Use independent connection negative tests for last admin, capacity, replacement and quota races.

## STD-DB-005 — review ordered migrations for data ownership, supported engines, forward compatibility, failure checkpoints and recovery

**Rule:** MUST review ordered migrations for data ownership, supported engines, forward compatibility, failure checkpoints and recovery. Do not assume DDL and filesystem roll back together.

**Required evidence:** Verify version history, tested restore and interrupted migration outcomes before enablement.

## STD-DB-006 — verify exact isolated target before any destructive schema/test operation and preserve migration authorization gates

**Rule:** MUST verify exact isolated target before any destructive schema/test operation and preserve migration authorization gates.

**Required evidence:** Require target evidence and stop on mismatch.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Retry deadlocks only with bounded attempts where owner operation and idempotency make retries safe; surface exhaustion without partial claims. Validate commit-state invariants independently of response status and keep Core and plugin migration histories separate.
