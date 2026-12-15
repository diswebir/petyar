# P04 — Phase Test Plan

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
| TEST-FOUND-001 | P04-T001 | FEATURE | مسیریابی پایه و پاسخ 404 | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-002 | P04-T001 | INTEGRATION | عدم دسترسی مستقیم به فایل‌های داخلی | خودکار Integration | NOT_RUN |
| TEST-FOUND-003 | P04-T002 | UNIT | بارگذاری و مقدار پیش‌فرض Config | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-004 | P04-T002 | FEATURE | هدایت به نصب‌کننده در نبود Config | خودکار Feature | NOT_RUN |
| TEST-FOUND-005 | P04-T003 | INTEGRATION | اتصال PDO و prepared statement | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-006 | P04-T003 | INTEGRATION | Rollback در خطای داخل تراکنش | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-007 | P04-T004 | INTEGRATION | اجرای مایگریشن از دیتابیس خالی | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-008 | P04-T004 | INTEGRATION | Idempotency مایگریشن | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-009 | P04-T005 | UNIT | Escape خروجی | خودکار PHPUnit | NOT_RUN |
| TEST-FOUND-010 | P04-T005 | FEATURE | Layout RTL و فونت محلی | خودکار Feature | NOT_RUN |
| TEST-FOUND-011 | P04-T006 | CHECKLIST | عدم وابستگی دارایی‌ها به CDN | خودکار Feature | NOT_RUN |
| TEST-FOUND-012 | P04-T006 | INTEGRATION | صحت build دارایی‌ها | دستی/خودکار در CI | NOT_RUN |
| TEST-FOUND-013 | P04-T007 | INTEGRATION | اجرای PHPUnit روی تست پایه | خودکار CLI توسعه | NOT_RUN |
| TEST-INSTALL-SMOKE-001 | P04-T008 | ACCEPTANCE | نصب بدون ترمینال در محیط شبیه‌سازی | دستی + اسکریپت اسموک در CI | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
