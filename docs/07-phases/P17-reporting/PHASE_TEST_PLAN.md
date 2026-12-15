# Phase Test Plan — P17: Reporting Engine

## خلاصه
- تعداد تست طراحی‌شده: **9**
- وضعیت‌ها: PASSED=0، NOT_RUN=9

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-RPT-001` | `P17-T001` | Unit (واحد) | ثبت و بازیابی تعریف گزارش در Registry | `NOT_RUN` |
| `TEST-RPT-002` | `P17-T002` | Feature (فیچر) | صحت گزارش مشتریان/حیوانات | `NOT_RUN` |
| `TEST-RPT-003` | `P17-T002` | Feature (فیچر) | گزارش بیمه‌های منقضی و نزدیک انقضا | `NOT_RUN` |
| `TEST-RPT-004` | `P17-T003` | Feature (فیچر) | صحت گزارش مراجعات و تفکیک رزرو/مراجعه | `NOT_RUN` |
| `TEST-RPT-005` | `P17-T004` | Feature (فیچر) | گزارش عملکرد پزشک با محدودیت دسترسی | `NOT_RUN` |
| `TEST-RPT-006` | `P17-T005` | Feature (فیچر) | خروجی CSV فارسی صحیح | `NOT_RUN` |
| `TEST-RPT-007` | `P17-T006` | Feature (فیچر) | تولید PDF فارسی/RTL | `NOT_RUN` |
| `TEST-RPT-008` | `P17-T007` | Feature (فیچر) | نمایش و فیلتر گزارش از UI | `NOT_RUN` |
| `TEST-RPT-009` | `P17-T008` | Regression (بازگشتی) | اجرای رگرسیون گزارش‌ها | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- مورد اجباری مستقیم در این فاز تعریف نشده است.
