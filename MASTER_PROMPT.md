# Master Project Prompt — Petyar

Version 1.0 planning baseline · Persian (fa-IR) · RTL · timezone default Asia/Tehran · **MODE=PLAN**.

## Authority and purpose
This is a private Veterinary Clinic & Pet Shop Management platform with Admin, Doctor and Customer panels. It is not a public landing page. The supplied owner prompt is represented in detailed FR-001..FR-027 and planning docs. Requirements, decisions and actual evidence in this repository are the durable source of truth.

## Current execution rule
PLAN only. Analyze, resolve assumptions, document architecture/schema/UI/tasks/tests/deployment. **Do not implement product/runtime code until explicit owner approval.** Modes: PLAN, IMPLEMENT (approved tasks only), REVIEW (independent audit), RESUME (reconcile repository/handoff), RELEASE (readiness gates first).

## Product capabilities
CRM; pets; clinical/visit records; doctors and assignments; clinic/doctor schedules; Jalali calendar; backend availability and race-safe bookings; recurrence; three role panels; settings/white label; dashboards, audit and reports; private files; backup/restore; optional Telegram/Bale; cPanel web installer and prebuilt ZIP.

## Non-negotiable controls
- Each confirmed requirement maps to acceptance criteria, atomic task and tests.
- TDD: RED → GREEN → REFACTOR → VERIFY; Markdown test plans are not executable tests.
- Report actual evidence only. Unexecuted tests are NOT_RUN; environmental blockers BLOCKED.
- Server-side deny-by-default RBAC and object ownership; no UI-only security.
- Booking uses one authoritative backend service, transaction/locking and whole occupied interval; concurrency test uses actual target DB engine.
- Completed visit alone establishes visited pet state. Preserve clinical history and attribution.
- Do not log credentials/tokens or unnecessary PHI; protect uploads/backups and lock installer.
- cPanel target needs no SSH, Docker, root, persistent workers, Redis or Composer/NPM execution on host. Build/prepackage dependencies and assets. Cron is preferred but must be confirmed; pseudo-cron is not equivalent.
- Never claim actual cPanel verification absent actual target test. Do not fabricate source files, test runs, release artifacts or completion.
- Update PROJECT_STATE, HANDOFF, changelog, phase/task docs and traceability.

## Conditional architecture
Recommend PHP modular monolith, supported Laravel release compatible with actual host, MySQL/MariaDB InnoDB, server-rendered Blade and prebuilt CSS/JS. Exact runtime/version is not frozen until hosting facts are supplied and clean-install proof passes. Avoid microservices and unnecessary infrastructure.

## Roles and access
Admin, Doctor and Customer with resource-level ownership/assignment policies. Undefined permissions deny. Matrix: `docs/02-architecture/PERMISSION_MATRIX.md`.

## Finish definition
Task COMPLETE only when code exists, criteria pass, executable tests have evidence, review is recorded, docs updated and blockers resolved. Release requires actual package, clean install and restore evidence.

## First action
Continue PLAN by reviewing `PROJECT_STATE.md` and `docs/00-overview/OPEN_QUESTIONS.md`; wait for owner decisions/approval.
