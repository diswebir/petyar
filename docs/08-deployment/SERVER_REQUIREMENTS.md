# SERVER REQUIREMENTS — الزامات سرور و هاست

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. محیط هدف

- **هاست اشتراکی cPanel** (LiteSpeed/Apache، PHP-FPM یا CGI)، بدون SSH/Terminal/Composer/NPM در زمان اجرا.
- نام محصول: **Petyar** — سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ (نسخه هدف: `1.0.0`).

## 2. الزامات نرم‌افزاری (سخت‌گیرانه)

| مورد | حداقل | توصیه | یادداشت |
|---|---|---|---|
| PHP | 8.1 | 8.2 / 8.3 | 8.4 هنوز تأییدنشده (Q-07) — نصب‌کننده هشدار می‌دهد |
| افزونه PHP | `pdo_mysql`, `mbstring`, `openssl`, `json`, `zip`, `fileinfo`, `gd`, `curl` | همچنین `intl` (اختیاری)، `dom`, `xml` | نبود هر افزونه ضروری → توقف نصب با پیام روشن |
| دیتابیس | MySQL 8.0 یا MariaDB 10.4+ (InnoDB، utf8mb4) | MariaDB 10.11 / MySQL 8.4 | Generated Columns و CHECK باید پشتیبانی شود (در نصب‌کننده بررسی می‌شود) |
| وب‌سرور | Apache با `.htaccess` (mod_rewrite) یا LiteSpeed | — | NGINX خالص پشتیبانی نمی‌شود مگر با config معادل مستند |
| SSL | توصیه قوی (Let's Encrypt از cPanel) | الزامی برای محیط واقعی | کوکی‌ها در HTTPS با `Secure` |
| فضای دیسک | 500MB آزاد (نصب) + فضای آپلود/بکاپ | 2GB+ | فضای بکاپ جداگانه/retention |
| حافظه PHP | 128MB | 256MB | برای PDF/بکاپ |
| `max_execution_time` | 60 ثانیه | 120+ | بکاپ در CLI/Cron؛ عملیات بلند با هشدار |
| `upload_max_filesize` / `post_max_size` | 10MB / 12MB | 20MB / 24MB | هماهنگ با تنظیمات uploads |

## 3. الزامات cPanel

| مورد | نیاز | یادداشت |
|---|---|---|
| **Cron Jobs** | توصیه قوی (بکاپ، انقضا، پاک‌سازی) | A-08؛ در نبود، عملکردهای زمان‌بندی‌شده غیرفعال با هشدار |
| MySQL Databases | یک دیتابیس + کاربر با دسترسی کامل | نام دیتابیس/کاربر در نصب‌کننده وارد می‌شود |
| File Manager | برای استخراج ZIP | یا آپلود از کامپیوتر |
| Subdomain/Domain | دامنه یا زیردامنه متصل به `public_html` | نصب در دامنه اصلی یا زیرپوشه پشتیبانی می‌شود (مستند در CPANEL_INSTALLATION) |
| PHP Selector (MultiPHP Manager) | انتخاب نسخه PHP | نسخه‌های قابل انتخاب بررسی در نصب‌کننده |
| دسترسی نوشتن | `storage/` و `config/` قابل نوشتن | نصب‌کننده بررسی می‌کند |
| خروجی `mail()`/SMTP | **لازم نیست** | MVP بدون ایمیل خودکار (Q-05) |

## 4. عدم نیازها (No-Go Assumptions)

- بدون SSH/Terminal؛ تمام عملیات نصب/مایگریشن/بکاپ از وب یا Cron.
- بدون Node/NPM در سرور؛ دارایی‌ها **از قبل Build شده** در بسته.
- بدون Composer در سرور؛ وابستگی‌های کمی (در صورت وجود) در بسته همراه‌اند و autoload ساده PHP استفاده می‌شود.
- بدون Redis/Memcached؛ Cache فایل‌محور اختیاری در `storage/cache`.
- بدون صف (Queue) خارجی؛ کارهای زمان‌بندی‌شده با Cron.
- بدون دسترسی root یا سرویس systemd.
- بدون نیاز به `exec()` برای عملکرد اصلی (بکاپ fallback PHP Dumper دارد؛ در صورت وجود `exec` + `mysqldump` استفاده ترجیحی).

## 5. بررسی محیط (Environment Check) — مرحله ۲ نصب‌کننده

| بررسی | معیار قبولی | شدت خطا |
|---|---|---|
| PHP Version | 8.1 ≤ v < 8.4 | بلوکه‌کننده |
| Extensions | همه ضروری‌ها فعال | بلوکه‌کننده برای pdo_mysql؛ دیگر افزونه‌ها بسته به قابلیت (openssl/zip برای بکاپ — هشدار/بلوکه برای رمزگذاری) |
| Writable | `storage/`، `storage/cache/`، `storage/logs/`، `storage/backups/`، `config/` | بلوکه‌کننده |
| DB Server | اتصال PDO موفق با utf8mb4 | بلوکه‌کننده |
| InnoDB/Generated Columns | پشتیبانی تأیید | بلوکه‌کننده |
| `date.timezone` | `Asia/Tehran` یا قابل تنظیم در bootstrap | هشدار |
| `mbstring.func_overload` | خاموش | هشدار |
| `display_errors` (تولید) | خاموش برای محیط تولید | هشدار |
| HTTPS | فعال | هشدار (توصیه) |
| Cron | وجود قابلیت (راهنما) | اطلاعاتی/هشدار |

## 6. ساختار مسیر پیشنهادی روی هاست

```
public_html/                 ← فقط محتوای پوشه public/ بسته
   index.php, .htaccess, assets/, media/
   storage → (خارج از public_html)  یا در صورت محدودیت: storage با .htaccess deny
config/config.php            ← تولید نصب‌کننده (خارج از public_html در صورت امکان)
```
- **مسیر ترجیحی:** نصب در دامنه/زیردامنه به‌گونه‌ای که می‌توان `public/` را ریشه دامنه قرار داد (`document root`)؛ در غیر این صورت بسته در `public_html` با `.htaccess` محافظ مسیرهای داخلی کار می‌کند (A-15).
- هیچ فایل حساس (`config/`, `storage/`, `app/`, `database/`, `vendor/` در صورت وجود) نباید مستقیماً از وب قابل خواندن باشد؛ `.htaccess` deny + Endpoint دانلود امن.

## 7. محدودیت‌های موردپذیرش

- timeout/CPU هاست مشترک: بکاپ‌های بزرگ ممکن است به مرحله‌بندی/CLI نیاز داشته باشند (R-19).
- پشتیبانی نکردن NGINX خالص.
- تست واقعی روی هاست تا زمان نصب staging در IMPLEMENT/RELEASE «VERIFIED» اعلام نمی‌شود (قانون ۶).
- نسخه‌های دقیق هاست (Q-07/Q-08/Q-09) قبل از IMPLEMENT نهایی می‌شوند.
