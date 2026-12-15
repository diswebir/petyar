# P11 — Phase Test Plan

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
| TEST-BOOK-001 | P11-T001 | DB | قیود ساختاری نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-002 | P11-T001 | DB | یکتایی نوبت فعال در یک زمان شروع برای یک پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-003 | P11-T002 | UNIT | انتقال‌های مجاز و نامجاز | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-004 | P11-T002 | INTEGRATION | ثبت تاریخچه و Audit | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-005 | P11-T002 | PERMISSION | نقش غیرمجاز نمی‌تواند تأیید کند | خودکار Feature | NOT_RUN |
| TEST-BOOKING-001 | P11-T003 | CONCURRENCY | جلوگیری از رزرو هم‌زمان یک زمان | خودکار PHPUnit Concurrency (۲ proc_open موازی) | NOT_RUN |
| TEST-BOOK-006 | P11-T003 | INTEGRATION | رد اسلات هم‌پوشان با start متفاوت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-007 | P11-T003 | INTEGRATION | ثبت موفق و ذخیره اسنپ‌شات | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-008 | P11-T003 | INTEGRATION | عدم ثبت نیمه‌رکورد در خطا | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-009 | P11-T004 | FEATURE | رزرو توسط مشتری برای حیوان خود | خودکار Feature | NOT_RUN |
| TEST-BOOK-010 | P11-T004 | PERMISSION | رزرو برای حیوان غیرمالک | خودکار Feature | NOT_RUN |
| TEST-BOOK-011 | P11-T004 | FEATURE | رزرو توسط پزشک/مدیر | خودکار Feature | NOT_RUN |
| TEST-BOOK-012 | P11-T005 | INTEGRATION | سقف رزرو روزانه مشتری | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-013 | P11-T005 | INTEGRATION | حداقل فاصله تا نوبت و حداکثر بازه آینده | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-014 | P11-T005 | INTEGRATION | انقضای نوبت Pending | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-015 | P11-T005 | INTEGRATION | نوبت لغوشده در شمارش محدودیت لحاظ نشود | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-016 | P11-T006 | INTEGRATION | لغو توسط مشتری و آزادسازی اسلات | خودکار PHPUnit | NOT_RUN |
| TEST-BOOK-017 | P11-T006 | PERMISSION | لغو نوبت دیگری ممنوع | خودکار Feature | NOT_RUN |
| TEST-BOOK-018 | P11-T006 | INTEGRATION | NoShow فقط پس از زمان نوبت | خودکار PHPUnit | NOT_RUN |
| TEST-REC-001 | P11-T007 | UNIT | محاسبه رخدادهای هفتگی و هر دو هفته | خودکار PHPUnit | NOT_RUN |
| TEST-REC-002 | P11-T007 | INTEGRATION | پیش‌نمایش و ثبت مجموعه | خودکار PHPUnit | NOT_RUN |
| TEST-REC-003 | P11-T007 | INTEGRATION | برخورد با روز تعطیل | خودکار PHPUnit | NOT_RUN |
| TEST-REC-004 | P11-T007 | INTEGRATION | لغو یک رخداد و لغو مجموعه | خودکار PHPUnit | NOT_RUN |
| TEST-REC-005 | P11-T007 | CONCURRENCY | عدم تداخل مجموعه با رزرو هم‌زمان | خودکار PHPUnit Concurrency | NOT_RUN |
| TEST-BOOK-019 | P11-T008 | FEATURE | تغییر نما و ناوبری شمسی | خودکار Feature + Playwright | NOT_RUN |
| TEST-BOOK-020 | P11-T008 | PERMISSION | پزشک تقویم پزشک دیگر را نمی‌بیند | خودکار Feature | NOT_RUN |
| TEST-BOOK-021 | P11-T008 | FEATURE | نمایش غیررنگی وضعیت | خودکار Feature | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
