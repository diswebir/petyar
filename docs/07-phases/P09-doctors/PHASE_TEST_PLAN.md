# P09 — Phase Test Plan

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
| TEST-DOC-1001 | P09-T001 | DB | یکتایی پروفایل پزشک به ازای کاربر | خودکار PHPUnit | NOT_RUN |
| TEST-DOC-1002 | P09-T001 | VALIDATION | محدوده مدت ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-DOC-1003 | P09-T002 | FEATURE | ایجاد حساب پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-1004 | P09-T002 | PERMISSION | رد ایجاد توسط غیرمجاز | خودکار Feature | NOT_RUN |
| TEST-DOC-1005 | P09-T002 | INTEGRATION | غیرفعال‌سازی پزشک دارای نوبت آینده | خودکار Feature | NOT_RUN |
| TEST-DOC-1006 | P09-T003 | PERMISSION | پزشک به مشتری غیراختصاصی دسترسی ندارد | خودکار Feature | NOT_RUN |
| TEST-DOC-1007 | P09-T003 | PERMISSION | دسترسی پزشک قبلی پس از انتقال | خودکار Feature | NOT_RUN |
| TEST-DOC-1008 | P09-T003 | INTEGRATION | مراجعه به پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-1009 | P09-T004 | FEATURE | ویرایش محدود پروفایل توسط پزشک | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
