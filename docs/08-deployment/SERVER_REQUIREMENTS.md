# پیش‌نیازهای سرور و هاست (Server Requirements)

**شناسه سند:** `DOC-DEP-001` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. حداقل و پیشنهاد مشخصات هاست cPanel
| مؤلفه | حداقل الزامی | پیشنهادی |
|---|---|---|
| سیستم کنترل پنل | cPanel (Apache 2.4 یا LiteSpeed) | cPanel با `mod_rewrite` و SSL (AutoSSL) |
| نسخه PHP | `8.2.0` | `8.3.x` |
| پایگاه داده | MySQL `8.0+` یا MariaDB `10.6+` | MySQL `8.0+` یا MariaDB `10.11+` |
| موتور دیتابیس | `InnoDB` (اجباری) | `InnoDB` با `utf8mb4_unicode_ci` |
| `memory_limit` | `128M` | `256M` |
| `max_execution_time` | `60` ثانیه | `120` ثانیه |
| `upload_max_filesize` | `10M` | `20M` |
| `post_max_size` | `12M` | `25M` |
| فضای دیسک آزاد | `500MB` (برنامه + فایل‌ها) | `2GB+` (با آرشیو بکاپ) |
| دسترسی HTTPS | توصیه‌شده شدید (اجباری در عملیات واقعی) | SSL فعال با Redirect خودکار |

## ۲. افزونه‌های PHP مورد نیاز
- **اجباری:** `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `ctype`, `json`, `xml`, `bcmath`, `fileinfo`, `intl`, `zip`, `gd`, `curl`, `filter`, `hash`, `session`.
- **توصیه‌شده (برای بهینه‌سازی):** `opcache`, `zlib`.
- تمام این موارد در گام ۲ **Web Installer** به‌صورت خودکار بررسی و نمایش داده می‌شوند.

## ۳. مواردی که سامانه به آن‌ها **نیاز ندارد**
- SSH / Terminal روی هاست
- Docker / دسترسی Root
- Node.js / NPM روی هاست
- Composer روی هاست
- Redis / Memcached
- Supervisor / Background Worker دائمی
- توابع PHP معمولاً غیرفعال: `exec()`, `shell_exec()`, `system()`, `passthru()`, `proc_open()`, `popen()`, `symlink()`.

## ۴. مجوزهای نوشتن (File Permissions)
- پوشه‌های قابل نوشتن (`0755` یا در سرورهای خاص `0775`؛ هرگز `0777` مگر ناچاری موقت):
  - `petyar_core/storage/` (و تمام زیرپوشه‌ها: `app/private`, `app/backups`, `framework`, `logs`)
  - `petyar_core/bootstrap/cache/`
  - `public_html/branding/`
- فایل `.env` پس از نصب: `0600` (یا `0640`).
