# Phase Test Plan — P04: Project Foundation & Installation Proof

## خلاصه
- تعداد تست طراحی‌شده: **8**
- وضعیت‌ها: PASSED=0، NOT_RUN=8

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-ENV-001` | `P04-T001` | Functional (عملکردی) | اجرای برنامه در محیط تازه بدون خطا | `NOT_RUN` |
| `TEST-ENV-002` | `P04-T002` | Unit (واحد) | صحت تنظیم locale/timezone برنامه | `NOT_RUN` |
| `TEST-ENV-003` | `P04-T003` | Unit (واحد) | تبدیل اعداد لاتین/فارسی در Helper | `NOT_RUN` |
| `TEST-UI-001` | `P04-T004` | UI (رابط کاربری) | رندر صحیح Layout RTL با فونت محلی | `NOT_RUN` |
| `TEST-ERR-001` | `P04-T005` | Feature (فیچر) | عدم افشای جزئیات فنی در خطای 500 | `NOT_RUN` |
| `TEST-ENV-004` | `P04-T006` | Integration (یکپارچگی) | اجرای موفق تست نمونه در محیط تست | `NOT_RUN` |
| `TEST-ENV-005` | `P04-T007` | Feature (فیچر) | بررسی خروجی Health-check | `NOT_RUN` |
| `TEST-QA-001` | `P04-T008` | Manual Checklist (چک‌لیست مستند) | اجرای lint و نبود خطای سبک | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- مورد اجباری مستقیم در این فاز تعریف نشده است.
