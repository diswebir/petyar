# P05 — Phase Test Plan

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
| TEST-AUTH-001 | P05-T001 | FEATURE | نمایش صفحه ورود بدون داده خصوصی | خودکار Feature | NOT_RUN |
| TEST-AUTH-002 | P05-T001 | FEATURE | ورود موفق و هدایت نقش‌محور | خودکار Feature | NOT_RUN |
| TEST-AUTH-003 | P05-T001 | FEATURE | قفل موقت پس از تلاش‌های ناموفق | خودکار Feature | NOT_RUN |
| TEST-AUTH-004 | P05-T002 | FEATURE | خروج امن | خودکار Feature | NOT_RUN |
| TEST-AUTH-005 | P05-T002 | FEATURE | انقضای بی‌کاری | خودکار Feature | NOT_RUN |
| TEST-AUTH-006 | P05-T003 | UNIT | Deny by default | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-007 | P05-T003 | PERMISSION | مسیرها بدون مجوز قابل دسترسی نیستند | خودکار Feature | NOT_RUN |
| TEST-AUTH-008 | P05-T003 | PERMISSION | ماتریس نقش‌ها مطابق سند | خودکار Feature | NOT_RUN |
| TEST-AUTH-009 | P05-T004 | INTEGRATION | ثبت و ماسک اطلاعات حساس | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-010 | P05-T004 | INTEGRATION | عدم توقف عملیات در خطای لاگ | خودکار PHPUnit | NOT_RUN |
| TEST-AUTH-011 | P05-T005 | FEATURE | قفل شدن نصب‌کننده | خودکار Feature | NOT_RUN |
| TEST-AUTH-012 | P05-T005 | FEATURE | عدم فعال شدن نصب‌کننده با حذف قفل | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
