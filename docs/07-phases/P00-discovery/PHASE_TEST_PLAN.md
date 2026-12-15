# P00 — Phase Test Plan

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
| TEST-DOC-001 | P00-T001 | CHECKLIST | اطمینان از پوشش کامل FRهای اعلام‌شده | بازبینی مستند | NOT_RUN |
| TEST-DOC-002 | P00-T001 | CHECKLIST | یکتایی شناسه‌ها | بازبینی مستند | NOT_RUN |
| TEST-DOC-003 | P00-T002 | CHECKLIST | سنجش‌پذیری NFRها | بازبینی مستند | NOT_RUN |
| TEST-DOC-004 | P00-T003 | CHECKLIST | پوشش ابهامات مطرح‌شده در MASTER_PROMPT | بازبینی مستند | NOT_RUN |
| TEST-DOC-005 | P00-T004 | CHECKLIST | شفافیت دامنه | بازبینی مستند | NOT_RUN |
| TEST-DOC-006 | P00-T005 | CHECKLIST | پوشش ریسک‌های کلیدی | بازبینی مستند | NOT_RUN |
| TEST-DOC-007 | P00-T006 | CHECKLIST | پوشش قوانین تجاری حیاتی | بازبینی مستند | NOT_RUN |
| TEST-DOC-008 | P00-T007 | CHECKLIST | پوشش FRها با داستان‌ها | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
