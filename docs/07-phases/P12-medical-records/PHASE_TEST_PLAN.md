# P12 — Phase Test Plan

## استراتژی تست فاز

- تست‌های رفتاری جدید پیش از پیاده‌سازی نوشته می‌شوند (Red → Green → Refactor → Verify).
- تست‌های Unit برای منطق خالص (تاریخ شمسی، Availability، Recurrence، State Machine).
- تست‌های Feature/Integration برای مسیرهای HTTP، دیتابیس، مجوزها و تراکنش‌ها.
- تست‌های Concurrency برای Booking Engine با اتصال/پردازش واقعی.
- تست‌های UI/E2E با Playwright در فازهای پنل‌ها و QA نهایی.
- تست‌های CHECKLIST برای اسناد و بازبینی‌های مستند.

## پوشش تست فاز

| Test ID | Task | Type | Objective | Method | Status |
|---|---|---|---|---|---|
| TEST-MED-001 | P12-T001 | DB | ساختار پرونده یکتا به ازای حیوان | خودکار PHPUnit | NOT_RUN |
| TEST-MED-002 | P12-T001 | DB | عدم حذف فیزیکی رکورد پزشکی | خودکار PHPUnit | NOT_RUN |
| TEST-PET-002 | P12-T002 | INTEGRATION | تغییر وضعیت حیوان پس از اولین ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-MED-003 | P12-T002 | INTEGRATION | تکمیل مکرر نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-MED-004 | P12-T002 | PERMISSION | پزشک غیرمسئول نمی‌تواند تکمیل کند | خودکار Feature | NOT_RUN |
| TEST-MED-005 | P12-T003 | INTEGRATION | افزودن چند نوع رکورد بدون بازنویسی | خودکار PHPUnit | NOT_RUN |
| TEST-MED-006 | P12-T003 | INTEGRATION | واکسیناسیون و گزارش سررسید | خودکار PHPUnit | NOT_RUN |
| TEST-MED-007 | P12-T003 | INTEGRATION | عدم ثبت متن پرونده در لاگ | خودکار PHPUnit | NOT_RUN |
| TEST-MED-008 | P12-T004 | SECURITY | کنترل دسترسی دانلود مدرک | خودکار Feature | NOT_RUN |
| TEST-MED-009 | P12-T004 | INTEGRATION | آپلود مدرک معتبر | خودکار Feature | NOT_RUN |
| TEST-MED-010 | P12-T004 | SECURITY | رد فایل اجرایی | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
