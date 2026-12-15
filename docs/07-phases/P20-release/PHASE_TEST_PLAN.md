# P20 — Phase Test Plan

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
| TEST-INSTALL-001 | P20-T001 | ACCEPTANCE | نصب کامل بدون ترمینال | Playwright + تست دستی | NOT_RUN |
| TEST-INSTALL-002 | P20-T001 | FEATURE | قفل نصب‌کننده پس از نصب | خودکار Feature | NOT_RUN |
| TEST-INSTALL-003 | P20-T001 | FEATURE | خطای اتصال دیتابیس و توقف | خودکار Feature | NOT_RUN |
| TEST-INSTALL-004 | P20-T001 | FEATURE | حفاظت از دیتابیس دارای داده | خودکار Feature | NOT_RUN |
| TEST-RELEASE-001 | P20-T002 | INSTALLATION | نصب ZIP روی محیط پاک | دستی + اسکریپت | NOT_RUN |
| TEST-RELEASE-002 | P20-T002 | CHECKLIST | پاک بودن بسته | اسکریپت بازبینی | NOT_RUN |
| TEST-RELEASE-003 | P20-T002 | CHECKLIST | صحت مستند راهنما | بازبینی مستند | NOT_RUN |
| TEST-RELEASE-004 | P20-T003 | CHECKLIST | تطابق مستندات با بسته واقعی | بازبینی مستند | NOT_RUN |
| TEST-RELEASE-005 | P20-T003 | CHECKLIST | صداقت گزارش وضعیت | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
