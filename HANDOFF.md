# Agent Handoff

## Last completed work
Completed planning baseline and recorded all owner selections. No product implementation started.

## Current task / mode
PLAN complete as a documented baseline; stay in PLAN because owner selected “فقط PLAN را تکمیل کن”. Do not start product coding without a new explicit MODE=IMPLEMENT instruction.

## Owner decisions
One clinic per install; no retail/POS/finance v1; cPanel PHP 8.2+, MySQL 8.x/InnoDB, Cron and hosting features selected; admin-invited customers plus public registration requests requiring admin approval; phone/SMS auth with provider TBD; admin IP restriction; active doctors clinic-wide read, treating doctor writes; append-only corrections; customer edits base pet details and sees approved summary; one pet owner; booking defaults Pending 30m, cancel until 24h, late cancellation to manager, no fee, configurable limits (1/day, 3/week, 3 active, 24h lead, 90-day horizon), Jalali recurrence with last-day-of-short-month and skip holidays, post-visit buffer; unvisited cap 3; local daily DB+private-files backup, 7 copies, Cron, no messenger; Persian/Asia-Tehran/kg/CSV; reporting/notifications/import features beyond CSV currently out of scope; log retention baseline 12m operational/24m sensitive audit; medical data per approved archive/legal policy.

Details: `docs/00-overview/OWNER_DECISIONS.md`.

## Remaining dependencies
SMS provider; numeric staging/host evidence (exact versions/extensions/limits); actual cPanel install proof; safe admin IP allowlist/lockout recovery; local legal review of retention.

## Tests/database
No executable tests or migrations. Logical DB proposal only. Test documents are plans, NOT_RUN.

## Next exact action
Remain in PLAN and report baseline complete. Only upon future explicit approval: validate P04 hosting proof before implementation; do not implement SMS auth integration before provider selection.

## Required context
`MASTER_PROMPT.md`, `AGENTS.md`, `PROJECT_STATE.md`, `docs/00-overview/OWNER_DECISIONS.md`, `docs/00-overview/OPEN_QUESTIONS.md`, `docs/02-architecture/TECHNOLOGY_STACK.md`, `docs/07-phases/ROADMAP.md`.
