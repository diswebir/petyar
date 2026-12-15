# P06 — Phase Test Plan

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
| TEST-SET-001 | P06-T001 | UNIT | اعتبارسنجی نوع و محدوده | خودکار PHPUnit | NOT_RUN |
| TEST-SET-002 | P06-T001 | INTEGRATION | ابطال کش پس از تغییر | خودکار PHPUnit | NOT_RUN |
| TEST-SET-003 | P06-T001 | INTEGRATION | ثبت Audit تغییر تنظیم | خودکار PHPUnit | NOT_RUN |
| TEST-SET-004 | P06-T002 | FEATURE | ذخیره دسته تنظیمات | خودکار Feature | NOT_RUN |
| TEST-SET-005 | P06-T002 | PERMISSION | رد ذخیره توسط غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-SET-006 | P06-T002 | FEATURE | نمایش ماسک‌شده مقادیر حساس | خودکار Feature | NOT_RUN |
| TEST-SET-007 | P06-T003 | FEATURE | اعمال نام و لوگو در همه Layoutها | خودکار Feature | NOT_RUN |
| TEST-SET-008 | P06-T003 | INTEGRATION | آپلود امن فایل برند | خودکار Feature | NOT_RUN |
| TEST-SET-009 | P06-T003 | VALIDATION | رد فایل نامعتبر | خودکار Feature | NOT_RUN |
| TEST-AUDIT-001 | P06-T004 | INTEGRATION | ثبت ساختاریافته تغییر مدل | خودکار PHPUnit | NOT_RUN |
| TEST-AUDIT-002 | P06-T004 | INTEGRATION | فیلترپذیری با ایندکس | خودکار PHPUnit | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
