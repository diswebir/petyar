# استراتژی تست و توسعه مبتنی بر تست (Test Strategy)

**شناسه سند:** `DOC-TST-001` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. فلسفه TDD و Test-First
توسعه تمام فازهای اجرایی (`P04`–`P20`) تابع چرخه اجباری **RED → GREEN → REFACTOR → VERIFY** است:
1. پیش از نوشتن کد هر رفتار جدید، تست اجرایی آن در پوشه `tests/` نوشته و اجرا می‌شود تا شکست مورد انتظار (`RED`) تأیید گردد.
2. حداقل کد صحیح برای عبور تست نوشته می‌شود (`GREEN`).
3. کد بدون تغییر رفتار بهسازی می‌شود (`REFACTOR`).
4. تست‌های تسک جاری + تست‌های بازگشتی مرتبط اجرا می‌شوند (`VERIFY`) و خروجی واقعی در بخش ۲۰ فایل تسک ثبت می‌گردد.

برای تسک‌های غیرکدنویسی (`P00`–`P03` و مستندات)، از **چک‌لیست ارزیابی مستند و اسکریپت بررسی سازگاری** استفاده می‌شود.

## ۲. هرم تست و پوشش ۱۹ نوع تست
| نوع تست | ابزار | پوشه | زمان اجرا |
|---|---|---|---|
| Unit Tests | Pest / PHPUnit | `tests/Unit/` | پس از هر تسک |
| Date Conversion Tests | Pest / PHPUnit | `tests/Unit/Calendar/` | پس از `P10` و در هر Regression |
| Integration Tests | Pest / PHPUnit (MySQL/MariaDB) | `tests/Integration/` | پس از هر تسک سرویس/DB |
| Database Tests | Pest / PHPUnit | `tests/Database/` | پس از هر Migration |
| Feature / Functional Tests | Pest / PHPUnit (HTTP) | `tests/Feature/` | پس از هر تسک |
| Validation Tests | Pest / PHPUnit | `tests/Feature/Validation/` | پس از هر فرم/Request |
| Authentication Tests | Pest / PHPUnit | `tests/Feature/Auth/` | پس از `P05` و در هر Regression |
| Permission Tests | Pest / PHPUnit | `tests/Feature/Permissions/` | پس از `P05` و در هر Regression |
| Concurrency Tests | PHP parallel processes + MySQL InnoDB | `tests/Concurrency/` | در `P08`, `P11`, `P19` |
| Backup & Restore Tests | Pest / PHPUnit (Clean DB swap) | `tests/Integration/Backup/` | در `P18`, `P19`, `P20` |
| UI / Responsive / E2E Tests | Playwright (`360/768/1280/1920`) | `tests/e2e/` | در `P13`, `P14`, `P15`, `P19` |
| Performance Tests | PHPUnit benchmark + `EXPLAIN` | `tests/Performance/` | در `P19` |
| Installation Tests | اسکریپت تست محیط پاک + Playwright | `tests/Install/` | در `P04`, `P20` |
| Regression Tests | کل مجموعه `Unit + Feature + Integration` | `tests/` | پایان هر فاز |
| Acceptance Tests | E2E + چک‌لیست `AC-001..AC-033` | `docs/09-release/` | پیش از انتشار (`P20`) |

## ۳. قوانین غیرقابل نقض تست
- فایل‌های تست Markdown (`docs/07-phases/*/tests/*-TESTS.md`) **مشخصات** هستند و جایگزین تست‌های اجرایی پوشه `tests/` نیستند.
- بدون خروجی واقعی اجرا، هیچ تستی `PASSED` ثبت نمی‌شود (`Rule 11`).
- در نبود ابزار اجرا (مانند نبود PHP/MySQL در Sandbox فعلی)، وضعیت `NOT_RUN` (در فاز PLAN) یا `BLOCKED` (در فاز IMPLEMENT) ثبت می‌شود (`Rule 12`).
- تست‌های هم‌زمانی (`TEST-BOOKING-001` و سقف `unvisited`) **حتماً باید روی MySQL/MariaDB InnoDB واقعی** اجرا شوند (SQLite برای تست قفل هم‌زمانی پذیرفته نیست!).
- حذف یا ضعیف کردن تست معتبر برای سبز شدن بیلد ممنوع است (`Rule 13`).
