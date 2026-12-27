# پیشرفت فاز `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)

**شناسه فاز:** `P20` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `10`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `10`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `30` (`Passed: 0`, `Failed: 0`, `Not Run: 30`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 10) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P20-T001` | پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T002` | پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T003` | پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T004` | پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T005` | پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T006` | تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T007` | تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T008` | تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T009` | نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md` | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P20-T010` | به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0` | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
