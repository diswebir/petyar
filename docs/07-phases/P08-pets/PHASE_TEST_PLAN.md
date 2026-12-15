# P08 — Phase Test Plan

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
| TEST-PET-003 | P08-T001 | INTEGRATION | CRUD فهرست‌ها با وابستگی | خودکار PHPUnit | NOT_RUN |
| TEST-PET-004 | P08-T001 | INTEGRATION | جلوگیری از حذف نوع دارای ارجاع | خودکار PHPUnit | NOT_RUN |
| TEST-PET-005 | P08-T002 | DB | پیش‌فرض وضعیت ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-006 | P08-T002 | DB | عدم ذخیره ستون سن | خودکار PHPUnit | NOT_RUN |
| TEST-PET-001 | P08-T003 | INTEGRATION | رد حیوان چهارم ویزیت‌نشده | خودکار PHPUnit | NOT_RUN |
| TEST-PET-007 | P08-T003 | INTEGRATION | آزادسازی ظرفیت پس از ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-008 | P08-T003 | INTEGRATION | عدم تغییر وضعیت با ثبت/تأیید نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-PET-009 | P08-T003 | PERMISSION | کنترل مالکیت حیوان | خودکار Feature | NOT_RUN |
| TEST-PET-010 | P08-T004 | FEATURE | ایجاد حیوان توسط مدیر | خودکار Feature | NOT_RUN |
| TEST-PET-011 | P08-T004 | FEATURE | نمایش وضعیت ویزیت در فهرست | خودکار Feature | NOT_RUN |
| TEST-PET-012 | P08-T005 | INTEGRATION | آپلود تصویر معتبر | خودکار PHPUnit | NOT_RUN |
| TEST-PET-013 | P08-T005 | SECURITY | رد فایل جعلی و دسترسی غیرمجاز | خودکار PHPUnit | NOT_RUN |
| TEST-PET-014 | P08-T006 | INTEGRATION | محاسبه وضعیت بیمه | خودکار PHPUnit | NOT_RUN |
| TEST-PET-015 | P08-T006 | VALIDATION | رد بازه تاریخ نامعتبر | خودکار PHPUnit | NOT_RUN |
| TEST-PET-016 | P08-T006 | FEATURE | گزارش بیمه‌های در آستانه انقضا | خودکار Feature | NOT_RUN |
| TEST-PET-017 | P08-T007 | INTEGRATION | صحت شمارش وضعیت ویزیت | خودکار PHPUnit | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
