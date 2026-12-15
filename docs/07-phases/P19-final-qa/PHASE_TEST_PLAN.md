# P19 — Phase Test Plan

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
| TEST-QA-001 | P19-T001 | E2E | سناریوی کامل مشتری تا ویزیت | Playwright | NOT_RUN |
| TEST-QA-002 | P19-T001 | E2E | سناریوی بکاپ و بازیابی از UI | Playwright + PHPUnit | NOT_RUN |
| TEST-QA-003 | P19-T002 | PERFORMANCE | زمان پاسخ صفحات کلیدی | اسکریپت بنچمارک | NOT_RUN |
| TEST-QA-004 | P19-T002 | PERFORMANCE | عدم N+1 در فهرست‌ها | Query Logger | NOT_RUN |
| TEST-QA-005 | P19-T003 | SECURITY | IDOR در همه مسیرهای شناسه‌دار | خودکار PHPUnit | NOT_RUN |
| TEST-QA-006 | P19-T003 | SECURITY | XSS و CSRF | خودکار PHPUnit | NOT_RUN |
| TEST-QA-007 | P19-T003 | SECURITY | عدم افشای خطا در Production | خودکار PHPUnit | NOT_RUN |
| TEST-QA-008 | P19-T004 | UI | تست Responsive صفحات کلیدی | Playwright | NOT_RUN |
| TEST-QA-009 | P19-T004 | UI | RTL و دسترس‌پذیری پایه | Playwright + بازبینی | NOT_RUN |
| TEST-QA-010 | P19-T005 | REGRESSION | اجرای کامل مجموعه تست | خودکار CI | NOT_RUN |
| TEST-QA-011 | P19-T005 | TRACEABILITY | تطابق ماتریس ردیابی | بازبینی مستند | NOT_RUN |

## معیار خروج تست‌ها

- هر تست اجرا شده و نتیجه واقعی با شاهد ثبت شده باشد.
- تست اجرانشده فقط با `NOT_RUN`/`BLOCKED` و دلیل ثبت شود.
- هیچ تست FAILED بدون توجیه باقی نماند.
