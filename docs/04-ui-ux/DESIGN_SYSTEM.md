# Design System (draft)

Persian-first, RTL-first, calm clinical style; desktop dashboard focus with mobile usable. Semantic tokens: primary/secondary, success/warning/danger/info, canvas/surface/border/text. Use 4px spacing base, consistent radii/elevation. Vazirmatn local font candidate; verify license and glyph behavior. No fixed hex palette before contrast/visual review.

Components: app shell, nav, breadcrumbs, forms, selects/date picker, tables, filters, pet/KPI cards, badges, modals/drawers, alerts/toasts, skeletons, empty/error/denied states, pagination, calendars, charts and upload preview.

Every state: default, focus, disabled, loading, empty, success, validation/server error, denied, connection issue, no results. Status conveys label+icon as well as color. Keyboard focus, labels, focus trap/return, chart text alternative and contrast review required.

Responsive: sidebar desktop; compact/tablet; drawer/mobile. At 320/768/1280/wide test RTL, no accidental overflow; tables have card/scroll alternative; calendar has agenda view. Exact palette and screenshots require design review; nothing implemented yet.
