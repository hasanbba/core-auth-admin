# Events, Hooks, Services and Deferred Work

Use explicit service calls for synchronous commands, validation and operations needing immediate consistency. Consumers declare required or optional capability and version, and invoke owner contracts with validated request context. Use events for committed domain facts, not authorization shortcuts. Publish after commit where appropriate. Event names and payload schemas are owner-qualified, versioned and redacted. Register only eligible listeners. Handle duplicate delivery idempotently and record failures without assuming exactly-once or a required external broker.

Hooks are named, bounded extension points with explicit input, output, deterministic ordering and failure rules. Prefer no hook when a direct owner service is sufficient. Validate outputs, isolate ordinary callback errors where feasible and fail safely for required checks. Optional hook failure can omit only the optional enhancement. A hook cannot override authorization, required entitlement, protected settings or ownership.

Jobs and schedules declare owner, operation, service or actor authority, resource context, compatibility, and idempotency and concurrency policy. Recheck role, plugin, dependencies, scope and applicable commercial restrictions at execution. Disabled plugin jobs stop, defer or quarantine under approved policy; preserve evidence and avoid blind retry. Prevent duplicate schedules with bounded locks and verified host capability. No persistent workers are mandatory on cPanel. Evaluate bounded scheduled execution only with provider evidence.

```mermaid
flowchart LR
 Owner[Owning service] --> Commit[Commit authoritative operation]
 Commit --> Event[Versioned event]
 Event --> Subscriber[Eligible subscriber or deferred job]
 Owner --> Hook[Bounded validated hook]
 Hook --> Check[Core policy remains authoritative]
 Subscriber --> Recheck[Recheck actor and plugin eligibility]
```
