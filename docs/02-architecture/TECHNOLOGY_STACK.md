# پشته فنی (Technology Stack)

**شناسه سند:** `DOC-ARC-002` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. جدول پشته فنی منتخب (محیط Production — cPanel)
| لایه | فناوری / بسته منتخب | نسخه حداقل / هدف | مجوز | دلیل انتخاب و سازگاری با cPanel |
|---|---|---|---|---|
| زبان Backend | **PHP** | `>= 8.2` (پیشنهاد `8.3`) | PHP License | پشتیبانی گسترده در cPanel؛ عملکرد مناسب، `readonly`, `Enum`های بومی. |
| فریم‌ورک Backend | **Laravel** | `12.x` (قابل تنظیم به `11.x` در صورت نیاز `OQ-C09`) | MIT | اکوسیستم بالغ، Eloquent، Migrations، Policies، CSRF/Session/RateLimit آماده، نصب کامل `vendor/` بدون SSH. |
| پایگاه داده | **MySQL / MariaDB** | MySQL `8.0+` یا MariaDB `10.6+` (InnoDB) | GPL | استاندارد cPanel؛ تراکنش ACID و قفل `SELECT ... FOR UPDATE`؛ `utf8mb4_unicode_ci`. |
| موتور قالب | **Laravel Blade** | همراه Laravel | MIT | بدون نیاز به Node روی هاست؛ Escape خودکار XSS؛ سرعت رندر بالا. |
| CSS | **Tailwind CSS** | `3.4+` یا `4.x` (بیلدشده با Vite) | MIT | پشتیبانی کامل RTL (Logical Properties: `ms-`, `me-`, `ps-`, `pe-`, `text-start`)؛ خروجی CSS فشرده و کوچک؛ CSS Variables برای White Label. |
| JS تعاملی | **Alpine.js** + ES Modules | `3.14+` | MIT | بسیار سبک (~15KB gzip)، بدون پیچیدگی SPA، ایده‌آل برای Modal، Dropdown، Date Picker و تب‌ها. |
| بیلدر (فقط توسعه) | **Vite** | `5.x` / `6.x` | MIT | کامپایل CSS/JS پیش از انتشار در `public/build/`؛ روی هاست اجرا نمی‌شود. |
| نمودارها | **Chart.js** | `4.4+` | MIT | سبک‌تر از ApexCharts، پشتیبانی مناسب RTL در Tooltip/Legend، خروجی تصویر Canvas برای چاپ/PDF. |
| تقویم شمسی (Backend) | **morilog/jalali** | `3.4+` | MIT | کتابخانه استاندارد، تست‌شده و سازگار با Carbon برای تبدیل شمسی ↔ میلادی و کبیسه. |
| تقویم شمسی (Frontend) | کامپوننت اختصاصی **Alpine.js + jalaali-js** | `jalaali-js 1.2+` | MIT | کنترل کامل روی شنبه-اول، RTL، تعطیلات، کبیسه، دسترس‌پذیری و هماهنگی ۱۰۰٪ با Backend (به‌جای پچ کردن FullCalendar میلادی). |
| فونت فارسی | **Vazirmatn** (WOFF2) | آخرین نسخه پایدار | OFL-1.1 | خوانایی عالی در UI داشبوردی، ارقام فارسی/لاتین، کاملاً Self-Hosted بدون CDN. |
| آیکون‌ها | **Lucide Icons** | آخرین نسخه پایدار | ISC | SVG خطی مینیمال، کامپوننت Blade قابل استفاده مجدد، پشتیبانی `rtl:rotate-180`. |
| خروجی CSV | **PHP Native Stream** | داخلی PHP | — | جریان مستقیم بدون مصرف RAM؛ UTF-8 BOM (`\xEF\xBB\xBF`)؛ خنثی‌سازی Formula Injection. |
| خروجی Excel | **openspout/openspout** | `4.x` | Apache-2.0 | نوشتن جریانی XLSX با مصرف حافظه بسیار کم (`< 20MB`) برخلاف PhpSpreadsheet سنگین. |
| خروجی PDF | **mpdf/mpdf** | `8.2+` | GPL-2.0 | بهترین پشتیبانی واقعی از RTL، اتصال حروف فارسی و فونت `Vazirmatn` بدون نیاز به Chromium یا `wkhtmltopdf` روی cPanel. |
| RBAC | **پیاده‌سازی سبک داخلی + Laravel Gates/Policies** | داخلی | — | حداقل حجم `vendor/`، کنترل دقیق Default-Deny، هماهنگی مستقیم با جداول `roles/permissions`. |
| بکاپ SQL | **موتور Pure-PHP PDO (اختصاصی)** | داخلی | — | بدون نیاز به `exec()` یا `mysqldump`؛ پشتیبانی Chunked و Restore ایمن. |
| فشرده‌سازی و رمزنگاری | **PHP `ZipArchive` + `openssl` (`AES-256-GCM`)** | افزونه‌های داخلی PHP | — | رمزنگاری احرازشده (AEAD) با کلید بازیابی مجزا و HKDF/PBKDF2؛ بدون وابستگی باینری خارجی. |
| کلاینت پیام‌رسان | **Laravel HTTP Client (Guzzle/cURL)** | همراه Laravel | MIT | ارسال به `api.telegram.org` و `tapi.bale.ai` با Timeout و بررسی سقف حجم. |

> **نکته مجوز (License):** `mPDF` دارای مجوز `GPL-2.0-only` است؛ در صورت تمایل به توزیع تجاری بسته بدون الزامات GPL، باید پیش از `P17` جایگزینی (مانند `TCPDF` با `LGPL-3.0`) بررسی شود. این نکته در `ADR-008` و `KNOWN_LIMITATIONS.md` ثبت شده است.

## ۲. ابزارهای فقط توسعه و تست (خارج از بسته `dist/` ZIP)
- **تست Backend:** `PHPUnit 11` / `Pest 3` (Unit, Feature, Integration, Database, Concurrency)
- **تست E2E / UI / Responsive:** `Playwright` (Node.js)
- **کیفیت کد:** `Laravel Pint` (PSR-12)، `PHPStan` / `Larastan` (سطح ۵+)
- **بسته‌بندی انتشار:** اسکریپت PHP/Bash/Python تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip` با حذف کامل `tests/`, `docs/`, فونت‌های اضافی `mPDF` و `--no-dev`.

## ۳. وضعیت واقعی محیط Sandbox فعلی (بازرسی `2026-12-15`)
در بررسی عملی مخزن فعلی:
- ابزارهای موجود: `python3` (`3.11.2`)، `node` (`v22.22.3`)، `npm`، `git`.
- ابزارهای **ناموجود**: `php`، `composer`، `mysql`، `sqlite3`.
- بنابراین در `MODE = PLAN` هیچ مانعی نیست، اما برای شروع `MODE = IMPLEMENT` (`P04` به بعد) باید محیط دارای `PHP >= 8.2`، `Composer` و `MySQL/MariaDB` فراهم شود (`OQ-C13`, `RSK-001`).
