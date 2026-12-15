# P00 — Discovery & Requirements Analysis

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P00 |
| Phase Name | Discovery & Requirements Analysis |
| نام فارسی | کشف و تحلیل نیازمندی‌ها |
| Directory | `docs/07-phases/P00-discovery/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

تبدیل درخواست اولیه کارفرما و MASTER_PROMPT به یک تحلیل قابل ردیابی: محدوده دقیق، نیازمندی‌های شناسه‌دار، ابهامات، فرضیات، ریسک‌ها و معیارهای موفقیت.

## Deliverable

مستندات 00-overview و 01-requirements تأییدشده

## Exit Criteria (خلاصه)

هیچ نیازمندی تأییدشده‌ای بدون شناسه، منبع، معیار پذیرش و وضعیت ابهام نباشد؛ سؤالات مسدودکننده ثبت و برای آن‌ها فرض پیش‌فرض مشخص شده باشد.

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
- `tasks/` — سند مستقل هر تسک اتمیک (7 تسک)
- `tests/` — سند مشخصات تست هر تسک (7 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P00-T001](tasks/P00-T001.md) | تدوین کاتالوگ نیازمندی‌های عملکردی FR-001 تا FR-027 | HIGH | — | 2 |
| [P00-T002](tasks/P00-T002.md) | تدوین نیازمندی‌های غیرعملکردی NFR (امنیت، عملکرد، قابلیت استقرار، نگهداشت‌پذیری) | HIGH | — | 1 |
| [P00-T003](tasks/P00-T003.md) | ثبت فرضیات، سؤالات باز و تصمیم‌های پیش‌فرض | CRITICAL | — | 1 |
| [P00-T004](tasks/P00-T004.md) | تدوین دامنه، اهداف، ذی‌نفعان و خارج از دامنه پروژه | MEDIUM | — | 1 |
| [P00-T005](tasks/P00-T005.md) | ثبت ریسک‌ها، تحلیل اثر و برنامه کاهش | HIGH | P00-T003 | 1 |
| [P00-T006](tasks/P00-T006.md) | تدوین فهرست قوانین تجاری کلیدی (Business Rules) و مرجع آن‌ها | HIGH | P00-T001 | 1 |
| [P00-T007](tasks/P00-T007.md) | تدوین User Stories و معیارهای پذیرش داستان‌ها | MEDIUM | P00-T001, P00-T004 | 1 |
