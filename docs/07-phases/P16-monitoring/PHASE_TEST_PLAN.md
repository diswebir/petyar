# P16 — Phase Test Plan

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
| TEST-AUDIT-003 | P16-T001 | INTEGRATION | ثبت خودکار رویدادهای Write | خودکار Feature | NOT_RUN |
| TEST-AUDIT-004 | P16-T001 | INTEGRATION | عدم ثبت مقادیر حساس | خودکار Feature | NOT_RUN |
| TEST-AUDIT-005 | P16-T002 | FEATURE | فیلتر ترکیبی لاگ‌ها | خودکار Feature | NOT_RUN |
| TEST-AUDIT-006 | P16-T002 | PERMISSION | عدم دسترسی نقش غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-AUDIT-007 | P16-T002 | FEATURE | جست‌وجوی متنی امن | خودکار Feature | NOT_RUN |
| TEST-AUDIT-008 | P16-T003 | INTEGRATION | پاک‌سازی طبق سیاست | خودکار PHPUnit | NOT_RUN |
| TEST-AUDIT-009 | P16-T003 | VALIDATION | محدوده تنظیم نگهداری | خودکار PHPUnit | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
