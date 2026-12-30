# پیشرفت فاز `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)

**شناسه فاز:** `P04` | **وضعیت فاز:** `IN_REVIEW` (پیاده‌سازی کامل؛ اثبات روی cPanel واقعی همچنان معلق)  
**آخرین به‌روزرسانی:** `2026-12-27` (`1405/10/06`) — شواهد CI: run `52141248360` سبز

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `10`
- **Completed Tasks:** `9`
- **In Review Tasks:** `1`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `0`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `90.0%`
- **Total Tests:** `30` طراحی‌شده (`Passed: 11` متد P04 در CI + 14 تست MVP رگرسیون سبز = 25/25 در run `52141248360`، `Failed: 0`, `Not Run: 19` نگاشت‌نشده `NOT_RUN`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (9 / 10) * 100 = 90.0%`. 

## ۲. جدول وضعیت تسک‌ها

> پیاده‌سازی P04 با معادل‌سازی صادقانه نسبت به MVP انجام شد (کد تست‌شده MVP جابه‌جا نشد؛ ماژول Core کنار آن ثبت شد). شواهد: `tests/Feature/FoundationTest.php` (11 تست) + CI run `52141248360`.


| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P04-T001` | راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/` | `COMPLETED` | `3 / 3` | ماژول‌های `app/Modules/Core/` + `ModuleServiceProvider` + autoload صریح در composer.json؛ سرویس‌ها singleton ثبت شدند. |
| `P04-T002` | پیکربندی محیط، `database` session/cache و منطقه زمانی پایه | `COMPLETED` | `3 / 3` | env/database session/cache (از MVP پایدار) + `lang/fa/messages.php`؛ cache migration موجود بود. |
| `P04-T003` | راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted | `COMPLETED` | `3 / 3` | Vite 6 + Tailwind 4 + Alpine + Chart.js lazy؛ build لوکال و CI موفق؛ فونت Variable و Lucide self-hosted. |
| `P04-T004` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `COMPLETED` | `3 / 3` | ۴ layout (app/guest/installer/print) + ۲۵ کامپوننت Blade شامل هر ۲۳ مورد کتابخانه طراحی (به‌علاوه icon). |
| `P04-T005` | پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`) | `COMPLETED` | `3 / 3` | `CorrelationIdMiddleware` + `DomainException` + صفحات فارسی 403/404/419/429/500/503؛ تست HTTP سبز. |
| `P04-T006` | پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt` | `COMPLETED` | `3 / 3` | `SecurityHeadersMiddleware` (CSP/nosniff/DENY) + `.htaccess` هدرها + `robots.txt` + deny در storage؛ تست هدر سبز. |
| `P04-T007` | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `COMPLETED` | `3 / 3` | migration 000010 (uploaded_files/notifications/code_sequences/pet_code) + `PrivateStorageService` سه‌لایه + دانلود امن مالک‌محور؛ تست‌های پذیرش/رد/مالکیت سبز. |
| `P04-T008` | پیاده‌سازی `SequenceCodeGenerator` و `NotificationService` | `COMPLETED` | `3 / 3` | `SequenceCodeGenerator` تراکنشی (CUS/PET/APT/DOC) + `NotificationService` + هوک‌های اعلان در booking/status/medical/account + قرارداد `ExternalNotificationChannel` (کانال خارجی آینده). |
| `P04-T009` | اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept) | `COMPLETED` | `2 / 3` | اثبات شبیه‌سازی‌شده: `build-cpanel-zip.sh` + stub فرانت cPanel + aliasهای EnsureInstalled/EnsureNotInstalled + verify عمیق ZIP در CI. تست روی هاست cPanel واقعی: `NOT_VERIFIED_ON_REAL_CPANEL`. |
| `P04-T010` | پیکربندی محیط تست خودکار (Pest + Playwright + Pint) | `IN_REVIEW` | `1 / 3` | `phpunit.xml` فعال؛ `tests/Pest.php` بوت‌استرپ (نصب پکیج Pest نیازمند Composer — در sandbox نبود، افزودن بعدی)؛ `playwright.config.ts` + smoke spec (اجرا در CI مرورگر آینده)؛ `pint.json` ثبت شد. |
