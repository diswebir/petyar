# Changelog — تاریخچه تغییرات

قالب بر پایه Keep a Changelog؛ نسخه‌گذاری معنایی.

## [Unreleased] — PLAN v0.1.0 (Documentation Release)

### Added
- `MASTER_PROMPT.md` (کامل، ۳۸ بخش).
- مستندات دامنه: `docs/00-overview/*` (Overview, Scope, Goals, Assumptions, Open Questions, Risk Register, Docs Index).
- نیازمندی‌ها: `docs/01-requirements/*` (PRD, FR-001..FR-027, NFR-01..NFR-25, Business Rules, User Stories, Acceptance Criteria, Traceability Matrix).
- معماری: `docs/02-architecture/*` (System Architecture, Technology Stack, Module Architecture, Project Structure, Permission Matrix, Error Handling, ADR-001..ADR-014).
- دیتابیس: `docs/03-database/*` (ERD، اسکیمای ۴۰ جدول، Data Dictionary، Database Rules، Index Strategy، Migration Strategy).
- UI/UX: `docs/04-ui-ux/*` (Design System, Component Library, Color System, Typography, Sitemap, User Flows, Responsive Rules, صفحات سه پنل).
- ماژول‌ها: `docs/05-modules/*` (Auth, Customer, Pet, Doctor, Medical, Calendar Engine, Booking Engine, Reporting Engine, Monitoring, Settings, Backup).
- تست: `docs/06-testing/*` (Test Strategy, Master Test Plan با ۲۴۰ تست، Test Data, Environment, Regression, Coverage, Results, `verify_traceability.py`).
- فازها: `docs/07-phases/P00..P20` هرکدام با ۱۰ سند فاز + `tasks/` (۱۹۰ تسک اتمیک) + `tests/` (۲۴۰ تست طراحی‌شده)؛ `ROADMAP.md`، `DEPENDENCY_MAP.md`، `MASTER_TASK_LIST.md`.
- استقرار/انتشار: `docs/08-deployment/*`، `docs/09-release/*`.
- فایل‌های وضعیت: `AGENTS.md`، `PROJECT_STATE.md`، `HANDOFF.md`، `CHANGELOG.md`، به‌روزرسانی `README.md`.

### Notes
- در این نسخه **هیچ کد محصولی تولید نشده** (حالت PLAN).
- ۳۰ چک‌لیست مستند بازبینی PLAN در P00–P03 پس از بازبینی `PASSED` ثبت شد؛ ۲۱۰ تست اجرایی کد در P04–P20 `NOT_RUN` هستند (محیط PLAN فاقد PHP/Composer/MySQL است و کد هنوز ساخته نشده).
- ابهام TEST-BOOKING-002 به‌عنوان Q-21 و ADR-014 ثبت شد و نیازمند تأیید کارفرماست.
- اسکریپت بررسی سازگاری مستندات (`docs/06-testing/verify_traceability.py`) با نتیجه ۰ خطا اجرا شد.
