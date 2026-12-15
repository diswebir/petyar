# P07 — Phase Test Plan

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
| TEST-CUST-001 | P07-T001 | DB | یکتایی customer_code | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-002 | P07-T001 | DB | ساختار تاریخچه | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-003 | P07-T002 | INTEGRATION | ایجاد مشتری و تولید کد | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-004 | P07-T002 | INTEGRATION | ثبت تاریخچه تغییر | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-005 | P07-T002 | INTEGRATION | بایگانی و جلوگیری از حذف سخت | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-006 | P07-T003 | FEATURE | جست‌وجوی مشتری | خودکار Feature | NOT_RUN |
| TEST-CUST-007 | P07-T003 | FEATURE | ایجاد مشتری از فرم | خودکار Feature | NOT_RUN |
| TEST-CUST-008 | P07-T003 | FEATURE | Empty State و خطای اعتبارسنجی | خودکار Feature | NOT_RUN |
| TEST-CUST-009 | P07-T004 | INTEGRATION | اختصاص و تغییر پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-CUST-010 | P07-T004 | PERMISSION | قواعد دسترسی پس از تغییر پزشک | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
