# نمای کلی فاز `P02` — طراحی پایگاه داده (Database Design)

**شناسه فاز:** `P02` | **پوشه:** `docs/07-phases/P02-database/`  
**وضعیت فاز:** `PLAN_DRAFT` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `8` | **تعداد تست‌های طراحی‌شده:** `24`  
**خروجی / محدوده اصلی:** `docs/03-database/`

## ۱. خلاصه فاز

طراحی ERD، اسکیمای کامل ۴۲ جدول InnoDB، دیکشنری داده، قوانین یکپارچگی/Soft Delete/ممیزی، ایندکس‌ها و استراتژی Migration.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P01`](../P01-architecture/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P04`](../P04-foundation/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`8` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P02-T001`](./tasks/P02-T001.md) | طراحی نمودار ERD جامع (۴۲ جدول) | `HIGH` | `REVIEW` | 3 |
| [`P02-T002`](./tasks/P02-T002.md) | طراحی اسکیمای جداول Auth و RBAC (TBL-01..09) | `CRITICAL` | `REVIEW` | 3 |
| [`P02-T003`](./tasks/P02-T003.md) | طراحی اسکیمای جداول مشتریان و پزشکان (TBL-10..13) | `CRITICAL` | `REVIEW` | 3 |
| [`P02-T004`](./tasks/P02-T004.md) | طراحی اسکیمای جداول حیوانات، فایل‌ها، شناسنامه و بیمه (TBL-14..20) | `CRITICAL` | `REVIEW` | 3 |
| [`P02-T005`](./tasks/P02-T005.md) | طراحی اسکیمای جداول زمان‌بندی و رزرواسیون (TBL-21..29) | `CRITICAL` | `REVIEW` | 3 |
| [`P02-T006`](./tasks/P02-T006.md) | طراحی اسکیمای جداول پرونده پزشکی (TBL-30..35) | `CRITICAL` | `REVIEW` | 3 |
| [`P02-T007`](./tasks/P02-T007.md) | طراحی اسکیمای تنظیمات، مانیتورینگ، بکاپ و اعلان‌ها (TBL-36..42) | `HIGH` | `REVIEW` | 3 |
| [`P02-T008`](./tasks/P02-T008.md) | تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration | `HIGH` | `REVIEW` | 3 |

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
