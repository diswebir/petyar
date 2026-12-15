# P01 — Product & System Architecture

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P01 |
| Phase Name | Product & System Architecture |
| نام فارسی | معماری محصول و سامانه |
| Directory | `docs/07-phases/P01-architecture/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

تعیین معماری Modular Monolith، انتخاب تکنولوژی سازگار با cPanel، طراحی ماژول‌ها، مرزها، ماتریس مجوز و ساختار پروژه.

## Deliverable

مستندات 02-architecture و ADRها

## Exit Criteria (خلاصه)

هر تصمیم فنی مهم ADR دارد؛ مرز ماژول‌ها و وابستگی مجاز آن‌ها مستند است؛ Permission Matrix نهایی و تأییدشده است.

## Phase Documents

- `PHASE_OBJECTIVES.md` — اهداف تفصیلی و خروجی‌ها
- `PHASE_REQUIREMENTS.md` — نیازمندی‌های تحت پوشش و نگاشت آن‌ها
- `PHASE_DEPENDENCIES.md` — وابستگی‌ها و ترتیب اجرا
- `PHASE_TEST_PLAN.md` — برنامه تست و پوشش
- `PHASE_ACCEPTANCE_CRITERIA.md` — معیارهای پذیرش فاز
- `PHASE_CHECKLIST.md` — چک‌لیست اجرا
- `PHASE_PROGRESS.md` — وضعیت لحظه‌ای تسک‌ها و تست‌ها
- `PHASE_REVIEW.md` — ثبت نتایج بازبینی
- `PHASE_COMPLETION_REPORT.md` — گزارش پایان فاز
- `tasks/` — سند مستقل هر تسک اتمیک (5 تسک)
- `tests/` — سند مشخصات تست هر تسک (5 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P01-T001](tasks/P01-T001.md) | تهیه سند PRD محصول | HIGH | P00-T001, P00-T002, P00-T004 | 1 |
| [P01-T002](tasks/P01-T002.md) | ارزیابی و انتخاب تکنولوژی سازگار با cPanel و ثبت ADR | CRITICAL | — | 2 |
| [P01-T003](tasks/P01-T003.md) | طراحی معماری سیستم (Modular Monolith، لایه‌بندی، مرز ماژول‌ها) | CRITICAL | P01-T002 | 2 |
| [P01-T004](tasks/P01-T004.md) | طراحی Permission Matrix و RBAC سه‌نقشی | CRITICAL | P01-T003 | 2 |
| [P01-T005](tasks/P01-T005.md) | تعریف قرارداد سرویس‌ها و رویدادهای بین‌ماژولی | MEDIUM | P01-T003 | 1 |
