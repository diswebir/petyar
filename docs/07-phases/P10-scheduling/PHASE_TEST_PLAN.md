# P10 — Phase Test Plan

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
| TEST-CALENDAR-001 | P10-T001 | UNIT | تبدیل دوطرفه دقیق با حالت‌های مرزی | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-002 | P10-T001 | UNIT | رد تاریخ نامعتبر | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-003 | P10-T001 | UNIT | نام ماه و شروع هفته | خودکار PHPUnit | NOT_RUN |
| TEST-CALENDAR-004 | P10-T002 | UI | انتخاب تاریخ در Date Picker | Playwright | NOT_RUN |
| TEST-CALENDAR-005 | P10-T002 | UNIT | فرمت‌بندی نمایش | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-001 | P10-T003 | INTEGRATION | ذخیره چند شیفت در روز | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-002 | P10-T003 | VALIDATION | رد هم‌پوشانی بازه‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-003 | P10-T004 | INTEGRATION | ذخیره برنامه پزشک | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-004 | P10-T004 | VALIDATION | رد بازه خارج از کلینیک | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-005 | P10-T004 | INTEGRATION | ثبت مرخصی | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-006 | P10-T005 | INTEGRATION | بررسی تعطیلی روز | خودکار PHPUnit | NOT_RUN |
| TEST-SCHED-007 | P10-T005 | INTEGRATION | بستن اضطراری بازه | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-002 | P10-T006 | UNIT | بررسی فاصله استراحت بین دو ویزیت | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-003 | P10-T006 | UNIT | گام‌گذاری و تولید زنجیره‌ای اسلات‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-004 | P10-T006 | INTEGRATION | حذف اسلات‌های رزروشده و مرخصی و تعطیل | خودکار PHPUnit | NOT_RUN |
| TEST-BOOKING-005 | P10-T006 | UNIT | حذف اسلات‌های گذشته | خودکار PHPUnit | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
