# Shared Vue Runtime and Frontend SDK

Propose a Core-owned shared application context (Vue runtime, navigation and notification facades, component and token contracts) consumed by independently built plugin pages. Evaluate externalizing shared dependencies versus permitting narrowly isolated build-time helpers. A duplicate Vue runtime can break injection, reactivity, context and component identity even if a page renders. Require compatible version ranges, build and runtime dependency evidence, and detect duplicate Vue instances before endorsing a mechanism. No SDK code, dependency selection or final import contract is approved.

Plugins must not patch app internals, register arbitrary global components or replace Core stores. Version components, event semantics, context shape and CSS tokens independently of product/version identity. Document required and optional capabilities and safe incompatibility behavior. Verify cross-build reactivity, notification and navigation consistency, layout identity and Bootstrap styles with two plugins. See PC-17, FR-SPA-006 and [DEC-014](DYNAMIC_FRONTEND_POC_SPECIFICATION.md).

### D-09 — Candidate shared Vue runtime boundary

```mermaid
flowchart LR
 Host[Core application context] --> Runtime[Candidate shared Vue runtime]
 Runtime --> Core[Core pages and SDK components]
 Runtime -. compatibility evidence required .-> A[Independent plugin A]
 Runtime -. compatibility evidence required .-> B[Independent plugin B]
```
