# نمای کلی فاز `P00` — کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis)

**شناسه فاز:** `P00` | **پوشه:** `docs/07-phases/P00-discovery/`  
**وضعیت فاز:** `PLAN_DRAFT` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `7` | **تعداد تست‌های طراحی‌شده:** `21`  
**خروجی / محدوده اصلی:** `docs/00-overview/`

## ۱. خلاصه فاز

تحلیل کامل Master Prompt، شناسایی ابهامات بحرانی/غیربحرانی، تعریف محدوده، فرضیات، ریسک‌ها و معیارهای موفقیت.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** ندارد (نقطه آغاز پروژه)
- **فازهای وابسته به خروجی این فاز:** [`P01`](../P01-architecture/PHASE_OVERVIEW.md), [`P04`](../P04-foundation/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`7` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P00-T001`](./tasks/P00-T001.md) | ذخیره مرجع اصلی MASTER_PROMPT.md و تحلیل اولیه دامنه | `CRITICAL` | `REVIEW` | 3 |
| [`P00-T002`](./tasks/P00-T002.md) | تعریف محدوده دقیق و یکپارچه‌سازی نیازمندی‌های هم‌پوشان | `CRITICAL` | `REVIEW` | 3 |
| [`P00-T003`](./tasks/P00-T003.md) | استخراج و دسته‌بندی سؤالات باز (بحرانی و غیربحرانی) | `CRITICAL` | `REVIEW` | 3 |
| [`P00-T004`](./tasks/P00-T004.md) | ثبت فرضیات پیشنهادی پروژه (Assumptions) | `HIGH` | `REVIEW` | 3 |
| [`P00-T005`](./tasks/P00-T005.md) | تحلیل محدودیت‌های هاست cPanel و محیط Sandbox | `HIGH` | `REVIEW` | 3 |
| [`P00-T006`](./tasks/P00-T006.md) | شناسایی و ثبت ریسک‌های فنی و عملیاتی | `HIGH` | `REVIEW` | 3 |
| [`P00-T007`](./tasks/P00-T007.md) | تعریف اهداف و معیارهای موفقیت پروژه | `MEDIUM` | `REVIEW` | 3 |

## ۴. پرونده‌های استاندارد این فاز

- [`PHASE_OBJECTIVES.md`](./PHASE_OBJECTIVES.md) — اهداف دقیق و قابل اندازه‌گیری
- [`PHASE_REQUIREMENTS.md`](./PHASE_REQUIREMENTS.md) — نیازمندی‌های مرتبط و پوشش تسکی
- [`PHASE_DEPENDENCIES.md`](./PHASE_DEPENDENCIES.md) — وابستگی‌های سطح فاز و تسک
- [`PHASE_TEST_PLAN.md`](./PHASE_TEST_PLAN.md) — طرح تست فاز و تفکیک انواع آزمون
- [`PHASE_ACCEPTANCE_CRITERIA.md`](./PHASE_ACCEPTANCE_CRITERIA.md) — معیارهای پذیرش فاز
- [`PHASE_CHECKLIST.md`](./PHASE_CHECKLIST.md) — چک‌لیست اجرای فاز و دروازه‌های کیفیت
- [`PHASE_PROGRESS.md`](./PHASE_PROGRESS.md) — پیشرفت واقعی و آمار لحظه‌ای
- [`PHASE_REVIEW.md`](./PHASE_REVIEW.md) — بازبینی مستقل پایان فاز
- [`PHASE_COMPLETION_REPORT.md`](./PHASE_COMPLETION_REPORT.md) — گزارش پایان فاز (قالب بخش ۳۷)
