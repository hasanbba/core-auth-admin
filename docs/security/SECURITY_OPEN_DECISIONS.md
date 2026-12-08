# Open Security Decisions and PSD-009 Handoff

Preserve all 31 existing OD records and current approval boundaries. Do not select algorithms, trust roots, tools or thresholds here.

| Concern | Pending policy or evidence | Resolution stage |
|---|---|---|
| Identity and protected access | Canonicalization, recovery, MFA, session durations, protected catalogue, emergency recovery and in-flight revocation | Before affected identity and administration implementation |
| Data and deployment | Retention, legal holds, publisher trust/signing, RPO/RTO, cPanel capabilities, HTTP exposure and physical schema review | Before introducing sensitive material or executing protected changes |
| Commercial trust | Cryptography, key custody, binding, transfer, clock trust, offline replay, grace, renewal precedence, revocation and reconciliation | Before enabling licensed distribution |
| Frontend | Supported locales, public themes, WCAG 2.2 AA evidence, performance targets, CSP and dynamic asset compatibility | Future validation; DEC-014 remains mandatory and pending |

## PSD-009 planning obligations

- Record implementation sequence and exact authorization gates for Git initialization, environment/runtime verification, HTTP alternate-path protection, Laravel installation prerequisites, database isolation and physical schema approval. Review DB-A01–03 without assuming adoption.
- Track F-03 plugin executable validation coverage and F-05 contract protocol/schema/authorization/error/transaction/test details. Preserve PV-01–24 and PC-01–28.
- Track SPA-F01 detailed component catalogue: identity, owner, props/events, state, accessibility, security, failures, versions, plugins and tests before frontend implementation.
- Track SPA-F02 loader comparison before DEC-014: browser/runtime, CSS, dependencies, cache, CSP, production deployment, debugging, recovery and operational complexity. No final loader selected.
- Track SPA-F04 scenario-specific negative expectations and evidence before executable validation; SPA-F05 retains historical missing-archive evidence and applies inventory governance.
- Plan implementation and verification of all threat controls, actual publisher policy and license mechanism, hosting and verified restore, accessibility, performance, tool adoption and approved exceptions. Consider a separate AGENTS.md standards-reference amendment only under authorization.
- DEC-014 has 52 scenarios specified and zero executed. Require separate proof authorization and isolated production-like prerequisites; don't schedule actual runtime work here.

F-04 and SPA-F03 are closed at documentation level only. [Report](PSD_008_VALIDATION_AND_IMPLEMENTATION_REPORT.md) · [Technical evidence obligations](SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md).
