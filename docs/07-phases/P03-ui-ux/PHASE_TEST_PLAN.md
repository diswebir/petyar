# P03 — Phase Test Plan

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
| TEST-UI-001 | P03-T001 | CHECKLIST | پوشش کامل کامپوننت‌ها | بازبینی مستند | NOT_RUN |
| TEST-UI-002 | P03-T001 | CHECKLIST | مستقل نبودن انتقال وضعیت از رنگ | بازبینی مستند | NOT_RUN |
| TEST-UI-003 | P03-T002 | CHECKLIST | تطابق Sitemap با مستندات صفحات | بازبینی مستند | NOT_RUN |
| TEST-UI-004 | P03-T003 | CHECKLIST | پوشش جریان‌های حیاتی | بازبینی مستند | NOT_RUN |
| TEST-UI-005 | P03-T004 | CHECKLIST | پوشش رفتار Responsive | بازبینی مستند | NOT_RUN |
| TEST-UI-006 | P03-T005 | CHECKLIST | کامل بودن Page Specها | بازبینی مستند | NOT_RUN |
| TEST-UI-007 | P03-T006 | CHECKLIST | کامل بودن Page Specهای پزشک | بازبینی مستند | NOT_RUN |
| TEST-UI-008 | P03-T007 | CHECKLIST | کامل بودن Page Specهای مشتری | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
