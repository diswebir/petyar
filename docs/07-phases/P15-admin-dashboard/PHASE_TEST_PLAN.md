# P15 — Phase Test Plan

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
| TEST-DASH-001 | P15-T001 | CHECKLIST | کامل بودن کاتالوگ شاخص‌ها | بازبینی مستند | NOT_RUN |
| TEST-DASH-002 | P15-T001 | CHECKLIST | تفکیک رزرو از مراجعه | بازبینی مستند | NOT_RUN |
| TEST-DASH-003 | P15-T002 | INTEGRATION | صحت شاخص‌های شمارشی | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-004 | P15-T002 | UNIT | مرز بازه‌های زمانی | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-005 | P15-T002 | INTEGRATION | تفکیک رزرو از مراجعه | خودکار PHPUnit | NOT_RUN |
| TEST-DASH-006 | P15-T003 | FEATURE | اعمال فیلتر زمانی در داشبورد | خودکار Feature + Playwright | NOT_RUN |
| TEST-DASH-007 | P15-T003 | FEATURE | حالت خالی و Skeleton | Playwright | NOT_RUN |
| TEST-DASH-008 | P15-T004 | FEATURE | نمای تجمیعی | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
