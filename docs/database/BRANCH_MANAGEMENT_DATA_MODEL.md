# Optional Branch Management Data Model

The optional plugin owns branch_hierarchy_guard, branches, branch_codes, branch_memberships and branch_primary_memberships. Its only shared account dependency is a one-way reference to Core users. Core cannot reference these tables as a prerequisite for login or authorization. Generic scope resolution occurs through the published contract.

Use adjacency with nullable parents for multiple roots. A topology transaction validates target eligibility, self-parent prohibition, cycles, configured depth and authorization impact for dynamically evaluated explicit descendant grants. Closure and materialized paths are alternatives if measured traversal costs warrant them. A topology revision is considered in freshness checks. Fail safely if a required resolver is unavailable.

A branch's immutable surrogate ID persists through editable business codes. Branch code history retains the canonical string while a nullable reservation value controls uniqueness. Current alias selection uses a nullable unique owning branch claim. Code change and reservation release require authority and audit. Never use a branch code as identity proof or a commercial license.

One direct relationship per branch and user supports membership state changes and preserves evidence through audit. A primary row is optional and keyed by user. Its composite FK ensures the membership belongs to that user. Eligibility is transaction-enforced. Disqualifying membership changes clear the primary atomically without selecting an alternative.

Use nullable capacity for explicitly unlimited, and a finite number including zero only through authorized settings. Serialize active direct membership assignment, reactivation and capacity reduction on the branch row. Reject reductions below active usage and lock both branches in stable order for transfers. No parent inheritance or child aggregation. Commercial quotas remain independent. Archive or transfer with impact checks. Block unsafe transitions and avoid implicit destructive cascades.

