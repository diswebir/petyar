# نمای کلی فاز `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)

**شناسه فاز:** `P20` | **پوشه:** `docs/07-phases/P20-release/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `10` | **تعداد تست‌های طراحی‌شده:** `30`  
**خروجی / محدوده اصلی:** `app/Modules/Installer/, scripts/, dist/`

## ۱. خلاصه فاز

پیاده‌سازی Web Installer ۸ مرحله‌ای امن، اسکریپت بیلد نهایی `dist/Veterinary-Management-v1.0.0-cPanel.zip` (بدون dev/secrets/فونت اضافی)، تست نصب پاک بدون SSH و تست بازیابی، و تحویل نسخه انتشار.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** ندارد (فاز پایانی انتشار)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`10` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P20-T001`](./tasks/P20-T001.md) | پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T002`](./tasks/P20-T002.md) | پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T003`](./tasks/P20-T003.md) | پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T004`](./tasks/P20-T004.md) | پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T005`](./tasks/P20-T005.md) | پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T006`](./tasks/P20-T006.md) | تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T007`](./tasks/P20-T007.md) | تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T008`](./tasks/P20-T008.md) | تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P20-T009`](./tasks/P20-T009.md) | نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md` | `HIGH` | `NOT_STARTED` | 3 |
| [`P20-T010`](./tasks/P20-T010.md) | به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0` | `HIGH` | `NOT_STARTED` | 3 |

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
