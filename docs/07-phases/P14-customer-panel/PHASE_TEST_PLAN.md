# P14 — Phase Test Plan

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
| TEST-CUS-001 | P14-T001 | FEATURE | شاخص‌های داشبورد مشتری | خودکار Feature | NOT_RUN |
| TEST-CUS-002 | P14-T001 | PERMISSION | عدم نمایش داده مشتری دیگر | خودکار Feature | NOT_RUN |
| TEST-CUS-003 | P14-T002 | FEATURE | نمایش کارت‌های حیوانات و وضعیت | خودکار Feature + Playwright | NOT_RUN |
| TEST-CUS-004 | P14-T002 | PERMISSION | عدم دسترسی به حیوان غیرمالک | خودکار Feature | NOT_RUN |
| TEST-CUS-005 | P14-T003 | UI | ثبت موفق حیوان از Modal | Playwright | NOT_RUN |
| TEST-CUS-006 | P14-T003 | UI | خطای محدودیت حیوان ویزیت‌نشده | Playwright | NOT_RUN |
| TEST-CUS-007 | P14-T003 | FEATURE | جلوگیری از ثبت چندباره | خودکار Feature + Playwright | NOT_RUN |
| TEST-CUS-008 | P14-T003 | VALIDATION | خطاهای فیلد تاریخ تولد و نژاد وابسته | Playwright | NOT_RUN |
| TEST-CUS-009 | P14-T004 | UI | جریان کامل رزرو | Playwright | NOT_RUN |
| TEST-CUS-010 | P14-T004 | UI | خطای اشغال شدن اسلات | Playwright | NOT_RUN |
| TEST-CUS-011 | P14-T004 | FEATURE | اعمال محدودیت در زمان ثبت | خودکار Feature | NOT_RUN |
| TEST-CUS-012 | P14-T004 | FEATURE | Endpoint اسلات‌ها فقط اسلات معتبر برمی‌گرداند | خودکار Feature | NOT_RUN |
| TEST-CUS-013 | P14-T005 | FEATURE | لغو نوبت آینده توسط مشتری | خودکار Feature | NOT_RUN |
| TEST-CUS-014 | P14-T005 | PERMISSION | عدم دسترسی به نوبت دیگری | خودکار Feature | NOT_RUN |
| TEST-CUS-015 | P14-T006 | FEATURE | نمایش سوابق مجاز | خودکار Feature | NOT_RUN |
| TEST-CUS-016 | P14-T006 | PERMISSION | عدم دسترسی به سوابق حیوان دیگر | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
