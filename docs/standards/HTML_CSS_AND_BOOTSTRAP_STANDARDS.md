# HTML CSS AND BOOTSTRAP STANDARDS

**Scope and rationale:** Semantic markup, accessible Bootstrap presentation. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-003, OD-027. See the [standards index](README.md) for classifications and rule exceptions.

## STD-HTML-001 — use semantic landmarks, labels and buttons, visible focus, keyboard controls and accessible validation feedback

**Rule:** MUST use semantic landmarks, labels and buttons, visible focus, keyboard controls and accessible validation feedback.

**Required evidence:** Check keyboard order, accessible names, modal focus restoration and negative error cases.

## STD-HTML-002 — use Bootstrap 5

**Rule:** MUST use Bootstrap 5.3 and shared semantic tokens with scoped plugin styles, responsive layout and supported light/dark states. Do not add Tailwind automatically.

**Required evidence:** Review CSS scope, visual regression and responsive behavior.

## STD-HTML-003 — design toward proposed WCAG 2

**Rule:** SHOULD design toward proposed WCAG 2.2 AA with contrast, localization expansion and non-color status cues. Do not claim compliance absent evidence.

**Required evidence:** Check representative pages with keyboard, contrast and assistive workflows.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
