# P17 — Phase Test Plan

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
| TEST-REP-001 | P17-T001 | FEATURE | فیلتر و صفحه‌بندی گزارش | خودکار Feature | NOT_RUN |
| TEST-REP-002 | P17-T001 | SECURITY | محدودیت مرتب‌سازی و ورودی | خودکار Feature | NOT_RUN |
| TEST-REP-003 | P17-T001 | PERMISSION | دسترسی گزارش بر اساس نقش | خودکار Feature | NOT_RUN |
| TEST-REP-004 | P17-T002 | INTEGRATION | صحت گزارش مراجعات روزانه/هفتگی/ماهانه | خودکار PHPUnit | NOT_RUN |
| TEST-REP-005 | P17-T002 | INTEGRATION | گزارش عملکرد پزشکان | خودکار PHPUnit | NOT_RUN |
| TEST-REP-006 | P17-T002 | INTEGRATION | گزارش بیمه‌های منقضی | خودکار PHPUnit | NOT_RUN |
| TEST-REP-007 | P17-T002 | FEATURE | گزارش فعالیت کاربران و پشتیبان‌گیری | خودکار Feature | NOT_RUN |
| TEST-REP-008 | P17-T003 | INTEGRATION | CSV فارسی | خودکار PHPUnit | NOT_RUN |
| TEST-REP-009 | P17-T003 | INTEGRATION |  تولید PDF فارسی | خودکار PHPUnit + بازبینی بصری | NOT_RUN |
| TEST-REP-010 | P17-T003 | FEATURE | ثبت Audit خروجی و محدودیت Scope | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
