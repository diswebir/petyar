# P13 — Phase Test Plan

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
| TEST-DOC-010 | P13-T001 | FEATURE | شاخص‌های داشبورد پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-011 | P13-T001 | FEATURE | محدودیت داده پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-012 | P13-T002 | FEATURE | تأیید نوبت توسط پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-013 | P13-T002 | FEATURE | لغو با دلیل اجباری | خودکار Feature | NOT_RUN |
| TEST-DOC-014 | P13-T002 | PERMISSION | عدم دسترسی به نوبت پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-015 | P13-T003 | FEATURE | ثبت ویزیت و تکمیل نوبت | خودکار Feature | NOT_RUN |
| TEST-DOC-016 | P13-T003 | FEATURE | نمایش تایم‌لاین پرونده در فرم | خودکار Feature | NOT_RUN |
| TEST-DOC-017 | P13-T003 | VALIDATION | فرم خالی | خودکار Feature | NOT_RUN |
| TEST-DOC-018 | P13-T004 | FEATURE | ذخیره برنامه کاری پزشک | خودکار Feature | NOT_RUN |
| TEST-DOC-019 | P13-T004 | PERMISSION | عدم امکان ویرایش برنامه پزشک دیگر | خودکار Feature | NOT_RUN |
| TEST-DOC-020 | P13-T005 | FEATURE | فهرست بیماران با Scope | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
