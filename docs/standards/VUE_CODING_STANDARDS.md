# VUE CODING STANDARDS

**Scope and rationale:** Vue 3 component and shell ownership. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-002, DEC-032. See the [standards index](README.md) for classifications and rule exceptions.

## STD-VUE-001 — use Vue 3 Composition API for new components, typed-by-contract props, explicit emitted intent and owner-scoped data

**Rule:** MUST use Vue 3 Composition API for new components, typed-by-contract props, explicit emitted intent and owner-scoped data.

**Required evidence:** Review component inputs, emitted events, and browser/server authority separation.

## STD-VUE-002 — keep state local unless shell-wide sharing is justified

**Rule:** SHOULD keep state local unless shell-wide sharing is justified. Clean listeners and effects, avoid optimistic administrative success and preserve persistent layout.

**Required evidence:** Verify navigation, cleanup, pending, failure and accessible focus states.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).

## Review details

Composables own a bounded reactive concern, expose explicit inputs/outputs, clean up subscriptions and do not mutate caller-owned state or authorize requests. Use semantic slots and safe fallbacks for unavailable contributions.
