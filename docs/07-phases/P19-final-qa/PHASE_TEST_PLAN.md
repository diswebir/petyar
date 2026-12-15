# Phase Test Plan — P19: Final QA & Optimization

## خلاصه
- تعداد تست طراحی‌شده: **6**
- وضعیت‌ها: PASSED=0، NOT_RUN=6

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-E2E-001` | `P19-T001` | End-to-End | سناریوی کامل چرخه کسب‌وکار | `NOT_RUN` |
| `TEST-E2E-002` | `P19-T002` | Concurrency (هم‌زمانی) | اجرای مجدد تست هم‌زمانی در مجموعه نهایی | `NOT_RUN` |
| `TEST-UI-005` | `P19-T003` | Responsive (واکنش‌گرا) | بررسی چیدمان صفحات کلیدی در سه اندازه | `NOT_RUN` |
| `TEST-PERM-006` | `P19-T004` | Permission (دسترسی) | بازبینی جامع ماتریس مجوزها | `NOT_RUN` |
| `TEST-PERF-002` | `P19-T005` | Performance (عملکرد) | عملکرد صفحات کلیدی و گزارش‌ها در حجم متعارف | `NOT_RUN` |
| `TEST-QA-002` | `P19-T006` | Regression (بازگشتی) | اجرای کل مجموعه تست‌ها | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- `TEST-BOOKING-001`
- `TEST-BOOKING-002`
- `TEST-PET-001`
- `TEST-PET-002`
- `TEST-CALENDAR-001`
- `TEST-AUTH-001`
