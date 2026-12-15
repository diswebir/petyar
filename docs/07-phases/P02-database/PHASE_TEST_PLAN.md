# Phase Test Plan — P02: Database Design

## خلاصه
- تعداد تست طراحی‌شده: **7**
- وضعیت‌ها: PASSED=7، NOT_RUN=0

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-DOC-014` | `P02-T001` | Manual Checklist (چک‌لیست مستند) | بازبینی پوشش موجودیت‌های پیشنهادی | `PASSED` |
| `TEST-DOC-015` | `P02-T002` | Manual Checklist (چک‌لیست مستند) | بازبینی سازگاری اسکیما با FRهای ذخیره داده | `PASSED` |
| `TEST-DOC-016` | `P02-T003` | Manual Checklist (چک‌لیست مستند) | بازبینی هم‌خوانی Enumهای فرهنگ داده با اسکیما | `PASSED` |
| `TEST-DOC-017` | `P02-T004` | Manual Checklist (چک‌لیست مستند) | بازبینی قواعد یکپارچگی در برابر BRها | `PASSED` |
| `TEST-DOC-018` | `P02-T005` | Manual Checklist (چک‌لیست مستند) | بازبینی ایندکس کوئری‌های کلیدی | `PASSED` |
| `TEST-DOC-019` | `P02-T006` | Manual Checklist (چک‌لیست مستند) | بازبینی ایمنی Migrationهای مخرب | `PASSED` |
| `TEST-DOC-020` | `P02-T007` | Manual Checklist (چک‌لیست مستند) | بازبینی نگاشت FR→جدول | `PASSED` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- مورد اجباری مستقیم در این فاز تعریف نشده است.
