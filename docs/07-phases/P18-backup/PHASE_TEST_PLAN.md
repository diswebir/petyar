# P18 — Phase Test Plan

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
| TEST-BACKUP-001 | P18-T001 | INTEGRATION | پشتیبان‌گیری دیتابیس و فایل | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-002 | P18-T001 | INTEGRATION | قفل اجرای هم‌زمان | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-003 | P18-T002 | INTEGRATION | بازیابی کامل بکاپ | خودکار PHPUnit (پردازش جدا) | NOT_RUN |
| TEST-BACKUP-004 | P18-T002 | FEATURE | تأیید صریح و مجوز | خودکار Feature | NOT_RUN |
| TEST-BACKUP-005 | P18-T002 | INTEGRATION | پشتیبان ایمنی پیش از بازیابی | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-006 | P18-T003 | UNIT | انتخاب نوع بکاپ طبق سیاست | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-007 | P18-T003 | INTEGRATION | نگهداری تعداد نسخه‌ها | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-008 | P18-T003 | INTEGRATION | اجرای Cron قفل‌دار | خودکار CLI | NOT_RUN |
| TEST-BACKUP-009 | P18-T004 | UNIT | رمزگذاری و رمزگشایی بکاپ | خودکار PHPUnit | NOT_RUN |
| TEST-BACKUP-010 | P18-T004 | INTEGRATION | ارسال ناموفق نسخه محلی را حفظ می‌کند | خودکار PHPUnit با HTTP Mock | NOT_RUN |
| TEST-BACKUP-011 | P18-T004 | FEATURE | ماسک توکن و تست اتصال | خودکار Feature با HTTP Mock | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
