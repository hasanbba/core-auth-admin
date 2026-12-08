# Persistent Administration Layout and Design System

Core owns the persistent authenticated shell: top navigation, responsive side navigation, breadcrumbs, account and session actions, scoped status, main content slot and shared feedback. Place landmarks and a skip link in the shell, maintain focus on navigation or validation errors, and preserve menu state across normal visits. A plugin supplies page content and eligible menu metadata; it cannot replace the root shell, inject arbitrary layout code or mutate unrelated global state. A Core-owned unavailable panel remains usable when a plugin page cannot resolve.

Use the approved Bootstrap 5.3 component and responsive grid conventions with a thin shared design layer. Define semantic tokens for surface/text, status, emphasis, focus, borders, spacing, typography, elevation, motion and active/disabled states. Map them to Bootstrap variables and approved light/dark themes; plugin UI consumes tokens and scoped styles instead of overriding global classes. Preserve semantic status cues beyond color. No Tailwind or mandatory alternate UI system. Detailed visual tokens and breakpoints require verification across widths, keyboard, contrast and theme states. See FR-SPA-003/004 and [shared components](SHARED_COMPONENT_ARCHITECTURE.md).

### D-03 — Persistent administration shell

```mermaid
flowchart TD
 Shell[Persistent Core layout] --> Header[Header identity and status]
 Shell --> Nav[Responsive eligible navigation]
 Shell --> Slot[Authorized page content slot]
 Shell --> Feedback[Core feedback and unavailable surface]
 Plugin[Eligible plugin page] --> Slot
```
