# P18 — Backup & Integrations

## Phase Identity

| Field | Value |
|---|---|
| Phase ID | P18 |
| Phase Name | Backup & Integrations |
| نام فارسی | پشتیبان‌گیری و یکپارچه‌سازی |
| Directory | `docs/07-phases/P18-backup/` |
| Status | NOT_STARTED |
| Priority | HIGH |

## Phase Objective

پیاده‌سازی پشتیبان‌گیری دستی/خودکار، زمان‌بندی Cron، رمزگذاری، نگهداری نسخه‌ها، بازیابی کنترل‌شده و اتصال اختیاری Telegram/Bale.

## Deliverable

ماژول Backup + اسکریپت‌های Cron + مستند بازیابی

## Exit Criteria (خلاصه)

پشتیبان‌گیری و بازیابی یک نسخه واقعی آزمایش و مستند می‌شود؛ فایل پشتیبان پیش از ارسال رمزگذاری می‌شود و شکست ارسال نسخه محلی معتبر را از بین نمی‌برد.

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
- `tasks/` — سند مستقل هر تسک اتمیک (4 تسک)
- `tests/` — سند مشخصات تست هر تسک (4 سند)

## Task Index

| Task ID | Title | Priority | Dependencies | #Tests |
|---|---|---|---|---|
| [P18-T001](tasks/P18-T001.md) | پیاده‌سازی موتور پشتیبان‌گیری دیتابیس و فایل‌ها (SQL dump + آرشیو) بدون نیاز به SSH | CRITICAL | P06-T001, P16-T001 | 2 |
| [P18-T002](tasks/P18-T002.md) | پیاده‌سازی بازیابی کنترل‌شده بکاپ با مجوز مدیریتی و آزمایش بازیابی واقعی | CRITICAL | P18-T001 | 3 |
| [P18-T003](tasks/P18-T003.md) | پیاده‌سازی زمان‌بندی بکاپ خودکار، سیاست نگهداری و Cronهای cPanel | HIGH | P18-T001, P11-T005 | 3 |
| [P18-T004](tasks/P18-T004.md) | پیاده‌سازی رمزگذاری بکاپ و اتصال اختیاری Telegram/Bale با تست اتصال | MEDIUM | P18-T003 | 3 |
