# اهداف فاز `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)

**شناسه فاز:** `P04` | **وضعیت:** `NOT_STARTED`

## ۱. هدف کلان فاز

راه‌اندازی اسکلت Laravel 12 (Modular Monolith)، پیکربندی Tailwind/Vite/Alpine/Vazirmatn/Lucide، سرویس فایل امن، کدساز یکتا، مدیریت خطا و اثبات استقرار دوپوشه‌ای بدون SSH.

## ۲. اهداف قابل اندازه‌گیری به تفکیک تسک

1. **P04-T001 — راه‌اندازی اسکلت Laravel 12 و ثبت ماژول‌های `app/Modules/`:** ایجاد پروژه پایه Laravel 12، تنظیم Autoload PSR-4 برای `App\Modules\` و ساختاردهی پوشه ۱۲ ماژول.
2. **P04-T002 — پیکربندی محیط، `database` session/cache و منطقه زمانی پایه:** پیکربندی Laravel برای کار بدون Redis/Worker با درایور `database` و ذخیره `UTC`.
3. **P04-T003 — راه‌اندازی Vite، Tailwind CSS (RTL)، Alpine.js و Assetهای Self-Hosted:** پیکربندی بیلد Frontend کاملاً آفلاین بدون CDN شامل `Vazirmatn`، `Lucide`، `Chart.js` و `jalaali-js`.
4. **P04-T004 — پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade:** ساخت Layoutهای `app`, `guest`, `installer`, `print` و کامپوننت‌های قابل استفاده مجدد.
5. **P04-T005 — پیاده‌سازی مدیریت خطای متمرکز، `correlation_id` و صفحات خطا (`SHD-02`):** تخصیص `correlation_id` و ساخت ۶ صفحه خطای فارسی (`403/404/419/429/500/503`) بدون Stack Trace.
6. **P04-T006 — پیاده‌سازی هدرهای امنیتی و `.htaccess` / `robots.txt`:** تنظیم هدرهای امنیتی HTTP و `.htaccess` سازگار با Apache/LiteSpeed.
7. **P04-T007 — پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService`:** ساخت `uploaded_files` و `notifications` و سرویس آپلود امن خارج از وب با چک MIME واقعی.
8. **P04-T008 — پیاده‌سازی `SequenceCodeGenerator` و `NotificationService`:** تولید کدهای یکتای داخلی (`CUS-`, `PET-`, `APT-`, `DOC-`) ایمن در هم‌زمانی و سرویس اعلان درون‌سامانه‌ای.
9. **P04-T009 — اثبات اولیه نصب دوپوشه‌ای cPanel (Proof of Concept):** تأیید عملی بوت شدن ساختار دوپوشه‌ای (`petyar_core/` بیرون `public_html/`) بدون SSH، `symlink` و `exec`.
10. **P04-T010 — پیکربندی محیط تست خودکار (Pest + Playwright + Pint):** آماده‌سازی `phpunit.xml` متصل به MySQL تستی، `playwright.config.ts` و `pint.json`.

## ۳. شاخص کلیدی موفقیت (KPI خروج از فاز)

- تکمیل و عبور از DoD برای تمام `10` تسک اتمیک (`100%`).
- عبور موفق تمام `30` تست طراحی‌شده (`0` شکست، `0` رگرسیون).
- انطباق کامل با محدودیت‌های cPanel، سیاست `Default-Deny`، تاریخ شمسی/میلادی و قوانین `AGENTS.md`.
- ثبت شواهد واقعی اجرا و به‌روزرسانی `PROJECT_STATE.md`، `HANDOFF.md` و `REQUIREMENTS_TRACEABILITY.md`.
