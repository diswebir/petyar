# نمای کلی فاز `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)

**شناسه فاز:** `P16` | **پوشه:** `docs/07-phases/P16-monitoring/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `8` | **تعداد تست‌های طراحی‌شده:** `24`  
**خروجی / محدوده اصلی:** `app/Modules/Monitoring/ و ADM-17`

## ۱. خلاصه فاز

پیاده‌سازی کامل موتور جست‌وجو و ۱۱ فیلتر ترکیبی لاگ‌های ۷گانه، صفحه `ADM-17`، نمای مجزای روند فعالیت پزشکان و مشتریان، Diff ممیزی و سیاست نگهداری/آرشیو خودکار.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md), [`P11`](../P11-booking/PHASE_OVERVIEW.md), [`P12`](../P12-medical-records/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P17`](../P17-reporting/PHASE_OVERVIEW.md), [`P18`](../P18-backup/PHASE_OVERVIEW.md), [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`8` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P16-T001`](./tasks/P16-T001.md) | پیاده‌سازی سرویس کوئری و ۱۱ فیلتر ترکیبی `activity_logs` | `HIGH` | `NOT_STARTED` | 3 |
| [`P16-T002`](./tasks/P16-T002.md) | پیاده‌سازی سرویس کوئری `audit_logs` و محاسبه Diff خوانای قبل/بعد | `HIGH` | `NOT_STARTED` | 3 |
| [`P16-T003`](./tasks/P16-T003.md) | پیاده‌سازی سرویس روند فعالیت مجزای پزشکان و مشتریان | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P16-T004`](./tasks/P16-T004.md) | پیاده‌سازی صفحه مانیتورینگ ۴تبه (`ADM-17`) و Drawer جزئیات/Diff | `HIGH` | `NOT_STARTED` | 3 |
| [`P16-T005`](./tasks/P16-T005.md) | پیاده‌سازی دستور پاک‌سازی و آرشیو خودکار لاگ‌ها (`petyar:prune-logs`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P16-T006`](./tasks/P16-T006.md) | تکمیل اتصال لاگ‌گذاری تمام ماژول‌های `P07` تا `P12` و تست ممیزی پوشش | `HIGH` | `NOT_STARTED` | 3 |
| [`P16-T007`](./tasks/P16-T007.md) | پیاده‌سازی پاک‌سازی دوره‌ای `login_attempts`، نشست‌های منقضی و اعلان‌های قدیمی | `LOW` | `NOT_STARTED` | 3 |
| [`P16-T008`](./tasks/P16-T008.md) | پیاده‌سازی مشاهده لاگ خطای سیستمی و دکمه کپی `correlation_id` | `LOW` | `NOT_STARTED` | 3 |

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
