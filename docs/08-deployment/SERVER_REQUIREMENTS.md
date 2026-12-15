# Server Requirements — نیازمندی‌های سرور (هاست اشتراکی cPanel)

## 1. حداقل‌های لازم

| جزء | حداقل | پیشنهادی | بررسی |
|---|---|---|---|
| PHP | 8.2 (مسیر جایگزین Laravel 12) | 8.3+ (Laravel 13) | Web Installer Step 2 |
| افزونه‌های PHP | PDO, pdo_mysql, mbstring, openssl, zip, gd یا imagick, fileinfo, json, ctype | + intl | Step 2 |
| دیتابیس | MySQL 5.7+ / MariaDB 10.3+ با InnoDB | MySQL 8 / MariaDB 10.6+ | Step 3 |
| فضای دیسک | حداقل 200MB برای کد + فضای بکاپ/آپلود | 1GB+ | Q-07 |
| سقف آپلود PHP | حداقل 2MB برای تصاویر | 8MB+ | Step 2 |
| حافظه PHP | حداقل 128MB | 256MB | Step 2 |
| زمان اجرا | حداقل 30 ثانیه (بکاپ ممکن است طولانی‌تر باشد) | 60s+ | Step 2 |
| Cron Jobs | پشتیبانی cPanel Cron | — | Q-02 |
| HTTPS | توصیه قوی (الزام عملیاتی) | Let's Encrypt از cPanel | Step 2 |

## 2. موارد ممنوع/غیرلازم

- SSH / Terminal / Docker / Root — **لازم نیست**
- Composer / NPM / Node روی هاست — **لازم نیست** (vendor و دارایی‌ها پیش‌ساخته)
- Redis / Worker دائمی — **لازم نیست**

## 3. ساختار مسیر پیشنهادی روی cPanel

```
/home/USER/
├── petyar/                  # کد برنامه (خارج از public_html)
│   ├── app/  bootstrap/  config/  database/  resources/  routes/  storage/  vendor/  public/
└── public_html/             # دامنه (Document Root) — یا:
    ├── index.php (واردکننده به petyar/public/index.php)
    ├── assets/ (یا symlink/کپی خروجی public/assets)
    └── .htaccess

گزینه جایگزین (ساده‌تر برای کاربر غیرفنی):
public_html/
├── [محتوای پوشه public بسته: index.php, assets/, .htaccess]
└── ../petyar/ (کد خصوصی)
```

جزئیات گام‌به‌گام در `CPANEL_INSTALLATION.md` و `WEB_INSTALLER.md`.

## 4. پوشه‌های نوشتنی

- `storage/` (شامل `storage/app/private`, `storage/framework/*`, `storage/logs`)
- `bootstrap/cache/`
- مسیر فایل پیکربندی محیطی/قفل نصب (`.env` در مسیر خصوصی)

## 5. Cron Jobs (پیشنهاد)

```
*/5 * * * * curl -s "https://DOMAIN/cron/run/TOKEN" >/dev/null 2>&1
```

یا `php /home/USER/petyar/artisan schedule:run` در صورت اجازه cPanel. جزئیات در `CRON_CONFIGURATION.md`.

## 6. تفاوت محیط شبیه‌سازی و هاست واقعی

- در محیط شبیه‌سازی: PHP 8.3 + MySQL 8 + پوشه تمیز؛ محدودیت‌های open_basedir/disable_functions/سقف منابع در نظر گرفته می‌شود اما تضمین کامل نیست.
- تا اجرای نصب روی هاست واقعی cPanel، سازگاری فقط «شبیه‌سازی‌شده» اعلام می‌شود و **VERIFIED** نیست (مطابق قاعده بخش ۳۵ Master Prompt).
