# Product proposal: plugin catalogue, client deployment and distribution

Status: PROPOSED, NOT APPROVED. This document recommends options. It does not choose a plugin, approve any build task, or change any roadmap status. Each decision in section 5 needs an explicit owner answer.

Written for: the project owner, to decide which plugins to build first, how clients receive them, and how they are sold.

## 1. Facts from the repository

- No fixed plugin catalogue. OD-017 says the platform uses dynamic discovery and extensible entitlements, not a fixed list of plugins (docs/OPEN_REQUIREMENTS_DECISIONS.md).
- Licensing applies per plugin and per installation, not per branch (OD-029).
- Commercial terms are not decided: licence types, pricing, activation, renewal, expiry and enforcement (OD-021). Offline licence behaviour is also not decided (OD-022).
- Client administrators manage only configurable capabilities inside their installation, never framework privileges (OD-002, owner decision D7).
- Production target is cPanel shared hosting. Client hosting cannot be assumed to have Composer, Node or a persistent queue worker (docs/architecture/plugins/PLUGIN_DEVELOPMENT_AND_DISTRIBUTION_GUIDE.md).
- Plugins run in the same PHP process as the core and are not a security sandbox (AGENTS.md). Only trusted, signed packages may be installed.
- Branch Management is the planned optional reference plugin (docs/plugins/BRANCH_MANAGEMENT_SRS.md). Payroll and E-commerce are not in the roadmap.

## 2. Client deployment options

| Option | How it works | Advantages | Disadvantages |
|---|---|---|---|
| A. One installation per client (Recommended for the first releases) | Each client gets a separate install with its own database and plugin set. | Data isolation is simple. Shared-hosting limits are easy to meet. A client problem does not affect other clients. | Updates must be pushed to many installs. Each install needs its own licence. |
| B. One multi-tenant installation | All clients share one install and database, separated by tenant. | One update reaches all clients. | Requires a tenant model in the core, which is not in the roadmap. Cross-tenant data leaks become a serious risk. Much larger scope. |

Recommendation: Option A. Option B is a separate, large architecture decision and should not start until there is evidence of demand.

## 3. Plugin catalogue options

Criteria used: reuse across clients, clear data model, dependence on external services, legal or regulatory variation, and fit with the core CRUD and lifecycle.

| Candidate | Reuse across clients | Main risk | External dependency | Initial view |
|---|---|---|---|---|
| Branch Management | High. Already the reference plugin. | Multi-root hierarchy and capacity rules are complex. | None | Already in the roadmap. Keep as the first plugin. |
| Payroll | High, but rules change by country and employer | Tax and labour law vary by client, and errors have legal consequences. | Tax tables or statutory updates, which change over time | Needs a client-by-client requirements study before a build decision. |
| E-commerce | High | Payments. Card data handling must stay outside this build unless separately approved. | Payment gateway | Needs a payment-provider decision first. |

Recommendation: start with Branch Management, which is already planned. Choose Payroll or E-commerce for the second plugin based on which one a real client has asked for and will pay for. Do not build either until its requirements, legal scope and payment or tax provider are decided.

## 4. Distribution options

| Option | How it works | Fit with current design |
|---|---|---|
| A. Direct delivery by the owner (Recommended first) | The owner sends a signed package and a licence to each client. | Matches the signed publisher allowlist (D3) and the issuer-held licence keys (D1). |
| B. Private catalogue from the issuer | Clients see a list of approved packages in the admin area and install from it. | Needs the revocation and publisher policy (PL-D02) and a catalogue service. |
| C. Public marketplace | Third-party publishers list and sell plugins. | Needs publisher onboarding, review, dispute handling and a larger trust model. Out of scope now. |

Recommendation: Option A now. Option B after PL-D02 is accepted. Option C is not recommended until the first two plugins are proven.

## 5. Decisions the owner needs to make

1. Client deployment: Option A (one install per client) or Option B (multi-tenant)?
2. First plugins: Branch Management only, or Branch Management plus Payroll or E-commerce? If one of the two, which one?
3. Distribution: Option A (direct delivery), Option B (private catalogue), or Option C (public marketplace)?
4. Commercial terms (OD-021): licence type, price model and renewal period. Until these are decided, no plugin can be sold.
5. Offline licence behaviour (OD-022): is a grace period allowed when a client cannot reach the licence check?

## 6. Not covered by this proposal

- Pricing, legal terms, licence agreements, tax rules, payment-provider contracts.
- Client support process and update schedule.
- Any build task. No plugin is approved for implementation.
