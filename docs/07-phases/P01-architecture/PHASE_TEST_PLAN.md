# P01 — Phase Test Plan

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
| TEST-DOC-009 | P01-T001 | CHECKLIST | انسجام PRD با نیازمندی‌ها | بازبینی مستند | NOT_RUN |
| TEST-ARCH-001 | P01-T002 | CHECKLIST | سازگاری انتخاب با محدودیت cPanel | بازبینی مستند | NOT_RUN |
| TEST-ARCH-002 | P01-T002 | CHECKLIST | ثبت ADR | بازبینی مستند | NOT_RUN |
| TEST-ARCH-003 | P01-T003 | CHECKLIST | مرز ماژول‌ها بدون چرخه | بازبینی مستند | NOT_RUN |
| TEST-ARCH-004 | P01-T003 | CHECKLIST | وجود قواعد نام‌گذاری و ساختار | بازبینی مستند | NOT_RUN |
| TEST-ARCH-005 | P01-T004 | CHECKLIST | پوشش کامل عملیات در ماتریس | بازبینی مستند | NOT_RUN |
| TEST-ARCH-006 | P01-T004 | CHECKLIST | پوشش قواعد مالکیت | بازبینی مستند | NOT_RUN |
| TEST-ARCH-007 | P01-T005 | CHECKLIST | وجود قرارداد برای رویدادهای حیاتی | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
