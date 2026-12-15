# P02 — Phase Test Plan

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
| TEST-DB-001 | P02-T001 | CHECKLIST | پوشش موجودیت‌های الزامی MASTER_PROMPT | بازبینی مستند | NOT_RUN |
| TEST-DB-002 | P02-T001 | CHECKLIST | نبود ستون مشتق‌شده غیرضروری | بازبینی مستند | NOT_RUN |
| TEST-DB-003 | P02-T002 | CHECKLIST | کامل بودن مشخصات جدول | بازبینی مستند | NOT_RUN |
| TEST-DB-004 | P02-T002 | CHECKLIST | پوشش دیکشنری داده | بازبینی مستند | NOT_RUN |
| TEST-DB-005 | P02-T003 | CHECKLIST | نگاشت ایندکس به Query | بازبینی مستند | NOT_RUN |
| TEST-DB-006 | P02-T004 | CHECKLIST | امنیت اجرای مایگریشن | بازبینی مستند | NOT_RUN |
| TEST-DB-007 | P02-T005 | CHECKLIST | اثبات نظری جلوگیری از Race | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
