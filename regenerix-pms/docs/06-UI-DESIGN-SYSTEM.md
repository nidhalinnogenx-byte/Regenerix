# 06 — UI Design System & Component Documentation

## 1. Visual language (evolved from existing olive/green healthcare theme)
- **Primary:** `#4A7C59` (olive green) — headers, primary buttons, active states.
- **Secondary:** `#2E5D3E` (dark olive) — hover/pressed.
- **Accent:** `#D4A574` (warm sand) — highlights, secondary CTAs.
- **Background:** `#F8FAF8` (off-white with green tint) — page bg.
- **Surface:** `#FFFFFF` — cards, modals, tables.
- **Text:** `#1A2E1A` (near-black green) — primary; `#5A755A` — muted.
- **Status colors:** Success `#3A8F3A`, Warning `#D4A530`, Danger `#C0392B`, Info `#3A7BD5`, Neutral `#6B8E6B`.
- **Border:** `#D0E0D0`.
- **Shadow:** `0 2px 8px rgba(26,46,26,0.08)` — cards; `0 8px 24px rgba(26,46,26,0.12)` — modals.
- **Radius:** 8px (cards), 6px (inputs/buttons), 4px (badges), 12px (modals).
- **Typography:** System UI stack (`-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial`) — 14px base, 1.5 line height. Headings: 24/20/18/16px. Monospace for codes/amounts.
- **Spacing:** 4px base unit; 8/12/16/24/32 common.
- **Responsive breakpoints:** <640 mobile, 640-1024 tablet, >1024 desktop.

## 2. Layout
- **Sidebar (left, 260px collapsed / 80px icon-only):** brand, global search, module nav, branch switcher, user menu.
- **Top bar:** breadcrumb, notifications, quick actions.
- **Content area:** max-width 1440px centered; sections with 24px padding.
- **Patient detail:** tabs (Profile / Appointments / Clinical / Billing / Packages / Documents / Communication / Timeline).
- **Calendar:** FullCalendar-like day/week/month with therapist columns, drag-reschedule, conflict highlight.

## 3. Reusable components (to be built as PHP template partials + JS modules)
- `Button` (primary/secondary/ghost/danger, sizes, loading state, icon).
- `Input` / `Select` / `DatePicker` / `Textarea` (label, error, hint, required, disabled).
- `Table` (server-side sort/filter/paginate, row actions, sticky header, responsive card fallback on mobile).
- `Modal` (confirmation, form, detail; ESC/backdrop close, focus trap).
- `Drawer` (side panel for patient quick-view).
- `Toast/Notification` (auto-dismiss, actionable).
- `Badge` / `StatusPill` (semantic colors).
- `Card` / `Panel` (consistent padding, header + actions).
- `Tabs` / `Stepper` (wizards).
- `Avatar` (initials + fallback).
- `Chart` wrappers (Chart.js: bar/line/pie/kpi sparklines).
- `Form` wrapper (client validation + server error mapping).
- `Dropdown` / `Popover`.
- `DataGrid` (complex inline-editable grid for leads/packages).
- `EmptyState` / `LoadingSkeleton`.

## 4. Accessibility
- WCAG 2.1 AA: contrast, focus visible, ARIA labels, landmarks, keyboard navigation, screen-reader announcements for toasts/modals.

## 5. CSS/JS organization
- `assets/pms/css/design-tokens.css` (custom properties).
- `assets/pms/css/components.css` (component styles).
- `assets/pms/css/pages.css` (page-level).
- `assets/pms/js/core.js` (utilities, API, router, state).
- `assets/pms/js/components/` (one file per component).
- `assets/pms/js/pages/` (page-specific init).
No build step — enqueued as-is via `wp_enqueue_script/style` with `RLA_VERSION` cache busting.

## 6. Icons
Inline SVG sprite (`assets/pms/icons/sprite.svg`) — feather/lucide style, 20x20 default.

## 7. Dark mode
Not in Phase 2 scope; design tokens support future toggle.