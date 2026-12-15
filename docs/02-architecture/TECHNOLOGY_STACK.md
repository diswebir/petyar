# TECHNOLOGY STACK — پشته فناوری

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15 — وضعیت: پیشنهاد تأییدشده در PLAN؛ تصمیم نهایی Q-10

## خلاصه تصمیم

| لایه | انتخاب | نسخه/جزئیات | دلیل اصلی |
|---|---|---|---|
| زبان و Runtime | **PHP** | 8.1 تا 8.3 (حداقل 8.1) | سازگاری گسترده هاست اشتراکی cPanel؛ بدون وابستگی Runtime خارجی |
| معماری | **Modular Monolith + MVC + Service/Repository** | — | سادگی استقرار، تست‌پذیری، هزینه نگهداری پایین |
| فریم‌ورک | **هسته سبک اختصاصی (No heavy framework)** | Router، Middleware، Service، Repository، View، Migrator | کمینه‌کردن ریسک cPanel، نبود نیاز به Artisan/Queue/Redis، اندازه کوچک بسته |
| Database | **MySQL 8 / MariaDB 10.4+** | InnoDB، `utf8mb4_unicode_ci` | الزام MASTER_PROMPT؛ تراکنش و Row Lock |
| دسترسی داده | **PDO با Prepared Statements** | بدون ORM سنگین | کنترل کامل Query/قفل/تراکنش و کارایی روی هاست مشترک |
| قالب‌بندی | **PHP Templates** (Blade-like با `e()`) | Layoutهای `app`, `auth`, `admin`, `doctor`, `customer` | سادگی، escape پیش‌فرض، بدون کامپایل runtime |
| CSS | **Tailwind CSS (CLI) کامپایل‌شده** | خروجی `public/assets/css/app.css` با hash | Design System یکپارچه، بدون CDN |
| JS | **Alpine.js (build شده) + JS ماژولار** | `add-pet-modal.js`, `booking-calendar.js`, `jalali-datepicker.js`, `dashboard-charts.js` | تعامل سبک بدون SPA سنگین |
| Icons | **Lucide** (SVG محلی) | مجموعه SVG inline/آیکون‌فونت محلی | بدون CDN |
| Charts | **ApexCharts** (محلی، بررسی مجوز MIT) | بارگذاری محلی | نمودارهای داشبورد/گزارش |
| تاریخ شمسی | **کتابخانه داخلی `JalaliDate`** | تبدیل دوطرفه، کبیسه، نام ماه فارسی | صفر وابستگی Runtime و تست کامل |
| فونت | **Vazirmatn woff2** (محلی) | وزن‌های Regular/Medium/Bold | زیبایی و خوانایی فارسی |
| احراز هویت | **Session-based** | کوکی HttpOnly/SameSite، چرخش ID، Timeout | سادگی و امنیت روی هاست مشترک |
| مجوزدهی | **RBAC + Policy** | `roles`, `permissions`, `role_permissions`, `Authorizer` | کنترل در Backend و deny-by-default |
| تست | **PHPUnit** (Unit/Feature/Integration/Concurrency) | اجرای CLI در محیط توسعه | استاندارد اکوسیستم PHP |
| E2E | **Playwright** | فقط محیط توسعه/CI | تست UI، Responsive، جریان‌ها |
| زمان‌بندی | **Cron cPanel + `cron/*.php`** | با قفل فایل و لاگ | بدون Worker دائمی |
| Backup | **PHP خالص (PDO dump + ZipArchive)** | بدون `mysqldump`/exec | کار روی هاست محدود |
| PDF فارسی | **mPDF (یا dompdf) با فونت Vazirmatn** — تصمیم نهایی در P17 | MIT/ LGPL بررسی می‌شود | پشتیبانی RTL و شکل‌دهی حروف |
| Excel | **xlsx سبک با ZipArchive/OOXML** یا خروجی HTML-table سازگار | بدون وابستگی سنگین | خروجی قابل باز شدن در Excel/WPS |
| نصب | **Web Installer هشت‌مرحله‌ای** | `app/Modules/Installer` | نصب بدون SSH |
| مستندسازی | **Markdown فارسی** | ساختار `docs/` | انتقال‌پذیری بین Agentها |

## مقایسه گزینه‌های فریم‌ورک (Q-10)

| معیار | Laravel بسته‌بندی‌شده | CodeIgniter 4 | هسته سبک اختصاصی (پیشنهاد) |
|---|---|---|---|
| حجم بسته/vendor | بالا (ده‌ها MB) | متوسط | کم |
| سازگاری cPanel/بدون SSH | خوب اما نیازمند مراقبت (cache/queue/env) | خوب | بسیار خوب |
| نیاز به Node برای asset | در بسته از پیش build شده | بله/اختیاری | خیر (خروجی build در بسته) |
| منحنی یادگیری و هزینه نگهداری | استاندارد شناخته‌شده | متوسط | پایین برای دامنه محدود |
| انعطاف برای منطق رزرو/قفل | خوب | خوب | کامل و شفاف |
| ریسک پنهان (سرویس‌های پیش‌فرض/Redis/worker) | بیشتر | کم | کمینه |
| سرعت توسعه اولیه | بالا | متوسط | متوسط (با الگوهای مستند) |
| **نتیجه** | قابل جایگزینی در صورت تصمیم کارفرما | — | **پیشنهاد اصلی برای کمینه‌کردن ریسک استقرار** |

> در صورت انتخاب Laravel توسط کارفرما (Q-10)، ساختار ماژول‌ها به Service Provider/Controller/Blade/Eloquent نگاشت می‌شود و بخش بزرگی از مستندات (دیتابیس، UI، رفتار) بدون تغییر معتبر می‌ماند؛ برآورد اثر: متوسط تا زیاد در فاز P04–P05.

## وابستگی‌های Composer

هسته در Runtime وابستگی خارجی جز افزونه‌های استاندارد PHP ندارد. وابستگی‌های توسعه/عمومی:

| بسته | هدف | لایسنس | Runtime؟ |
|---|---|---|---|
| `phpunit/phpunit` | تست | BSD-3-Clause | خیر (dev) |
| `mpdf/mpdf` (در صورت تأیید P17) | PDF فارسی | GPL-2.0 (بررسی) | بله (vendor بسته‌بندی‌شده) |
| سایر (در صورت نیاز) | — | — | — |

> هر افزودن وابستگی باید مجوز، اندازه و اثر cPanel آن در ADR ثبت شود. `vendor/` در بسته انتشار قرار می‌گیرد تا روی هاست Composer اجرا نشود.

## وابستگی‌های Node (فقط توسعه)

| بسته | هدف |
|---|---|
| `tailwindcss` + `@tailwindcss/cli` | کامپایل CSS |
| `esbuild` | باندل JS |
| `alpinejs` | تعامل UI (باندل‌شده در app.js) |
| `apexcharts` | نمودار (کپی محلی) |
| `lucide-static` یا SVGهای منتخب | آیکون‌ها |
| `@playwright/test` | E2E |

> هیچ‌کدام در runtime هاست اجرا نمی‌شوند؛ خروجی‌ها در `public/assets/` قرار می‌گیرند.

## الزامات PHP/دیتابیس

- PHP 8.1+ با افزونه‌ها: `pdo_mysql`, `mbstring`, `openssl`, `json`, `zip`, `fileinfo`, `gd`, `curl` (اختیاری برای Integration)، `intl` (اختیاری برای اعداد فارسی).
- `date.timezone = Asia/Tehran` (در bootstrap نیز `date_default_timezone_set`).
- MySQL 8 یا MariaDB 10.4+؛ InnoDB؛ `utf8mb4`؛ `sql_mode` با `STRICT_TRANS_TABLES` توصیه‌شده.

## تصمیم‌های وابسته

ADR-001 (پشته)، ADR-002 (معماری)، ADR-004 (تقویم شمسی)، ADR-008 (PDF)، ADR-009 (دارایی‌ها) در `ARCHITECTURE_DECISIONS.md`.
