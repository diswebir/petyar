# Phase Test Plan — P09: Doctor Management

## خلاصه
- تعداد تست طراحی‌شده: **6**
- وضعیت‌ها: PASSED=0، NOT_RUN=6

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-DOCTOR-001` | `P09-T001` | Feature (فیچر) | ایجاد پزشک و ورود موفق | `NOT_RUN` |
| `TEST-DOCTOR-002` | `P09-T002` | Validation (اعتبارسنجی) | اعتبارسنجی مدت ویزیت و استراحت پزشک | `NOT_RUN` |
| `TEST-DOCTOR-003` | `P09-T003` | Feature (فیچر) | CRUD پزشک از پنل مدیریت | `NOT_RUN` |
| `TEST-DOCTOR-005` | `P09-T004` | Feature (فیچر) | اثر غیرفعال‌سازی پزشک | `NOT_RUN` |
| `TEST-PERM-001` | `P09-T005` | Permission (دسترسی) | عدم دسترسی پزشک به پرونده خارج از دامنه | `NOT_RUN` |
| `TEST-DOCTOR-006` | `P09-T006` | Feature (فیچر) | اثر تغییر پزشک بر دسترسی | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- مورد اجباری مستقیم در این فاز تعریف نشده است.
