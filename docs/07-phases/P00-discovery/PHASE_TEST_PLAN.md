# Phase Test Plan — P00: Discovery & Requirements Analysis

## خلاصه
- تعداد تست طراحی‌شده: **6**
- وضعیت‌ها: PASSED=6، NOT_RUN=0

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-DOC-001` | `P00-T001` | Manual Checklist (چک‌لیست مستند) | بازبینی کامل بودن پوشش نیازمندی‌های Master Prompt | `PASSED` |
| `TEST-DOC-002` | `P00-T002` | Manual Checklist (چک‌لیست مستند) | بررسی پوشش محدودیت‌های cPanel در سند سرور | `PASSED` |
| `TEST-DOC-003` | `P00-T003` | Manual Checklist (چک‌لیست مستند) | بازبینی تفکیک سؤالات و فرض موقت | `PASSED` |
| `TEST-DOC-004` | `P00-T004` | Manual Checklist (چک‌لیست مستند) | بازبینی کامل بودن فرضیات | `PASSED` |
| `TEST-DOC-005` | `P00-T005` | Manual Checklist (چک‌لیست مستند) | بازبینی پوشش ریسک‌های کلیدی | `PASSED` |
| `TEST-DOC-006` | `P00-T006` | Manual Checklist (چک‌لیست مستند) | بازبینی انطباق دامنه با Master Prompt | `PASSED` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- مورد اجباری مستقیم در این فاز تعریف نشده است.
