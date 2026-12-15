# Phase Test Plan — P20: Installer & Production Release

## خلاصه
- تعداد تست طراحی‌شده: **10**
- وضعیت‌ها: PASSED=0، NOT_RUN=10

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-INSTALL-002` | `P20-T001` | Installation (نصب) | قفل شدن Installer پس از نصب | `NOT_RUN` |
| `TEST-INSTALL-003` | `P20-T002` | Installation (نصب) | بررسی محیط و توقف در نبود پیش‌نیاز | `NOT_RUN` |
| `TEST-INSTALL-004` | `P20-T003` | Installation (نصب) | تست اتصال دیتابیس معتبر و نامعتبر | `NOT_RUN` |
| `TEST-INSTALL-005` | `P20-T004` | Installation (نصب) | اجرای Migration و Seeder پایه در نصب تازه | `NOT_RUN` |
| `TEST-INSTALL-006` | `P20-T005` | Installation (نصب) | ایجاد مدیر اولیه با اعتبارسنجی رمز | `NOT_RUN` |
| `TEST-INSTALL-001` | `P20-T006` | Installation (نصب) | نصب کامل محصول بدون ابزار خط فرمان روی محیط سازگار cPanel | `NOT_RUN` |
| `TEST-RELEASE-001` | `P20-T007` | Manual Checklist (چک‌لیست مستند) | بازبینی فایل‌های بسته برای عدم وجود داده/تنظیمات توسعه | `NOT_RUN` |
| `TEST-INSTALL-007` | `P20-T008` | Installation (نصب) | نصب موفق از بسته ZIP روی محیط پاک | `NOT_RUN` |
| `TEST-RELEASE-002` | `P20-T008` | Manual Checklist (چک‌لیست مستند) | بازبینی فهرست فایل‌های انتشار و checksum | `NOT_RUN` |
| `TEST-RELEASE-003` | `P20-T009` | Manual Checklist (چک‌لیست مستند) | بازبینی کامل بودن راهنمای نصب برای کاربر غیربرنامه‌نویس | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- `TEST-INSTALL-001`
- `TEST-RESTORE-001`
