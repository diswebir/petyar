# CPANEL INSTALLATION — راهنمای نصب روی هاست cPanel

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15  
بسته: `dist/Veterinary-Management-v1.0.0-cPanel.zip`

> این راهنما برای **نصب بدون SSH** نوشته شده است. همه مراحل از cPanel و مرورگر انجام می‌شود. نصب‌کننده وب ۸ مرحله‌ای دارد (جزئیات: `WEB_INSTALLER.md`).

## 0. پیش‌نیازها (پیش از آپلود)

- [ ] دامنه یا زیردامنه (مثلاً `petyar.example.com`) به هاست متصل است.
- [ ] نسخه PHP روی 8.1، 8.2 یا 8.3 تنظیم شده است (cPanel → **MultiPHP Manager**).
- [ ] افزونه‌های `pdo_mysql`, `mbstring`, `openssl`, `zip`, `fileinfo`, `gd`, `curl` فعال‌اند (**MultiPHP INI Editor** / **Select PHP Version** → Extensions).
- [ ] یک **MySQL Database** و یک **MySQL User** در cPanel → **MySQL Databases** ساخته شده و کاربر با All Privileges به دیتابیس اضافه شده است.
- [ ] فایل ZIP از قبل ساخته شده است (ساخت bسته در P20: `scripts/build-release.sh` روی کامپیوتر توسعه‌دهنده، نه هاست).
- [ ] از کلیدها/رمزهای موجود نسخه قبلی (در صورت ارتقا) پشتیبان گرفته شده است.

## 1. آپلود و استخراج بسته

1. cPanel → **File Manager** → وارد شوید به پوشه مقصد نصب.
   - حالت توصیه‌شده: در دامنه/زیردامنه، **Document Root** را طوری تنظیم کنید که به پوشه `public/` اشاره کند (در صورت پشتیبانی cPanel). در غیر این صورت اجازه دهید `public/` داخل `public_html` باشد و `.htaccess` همراه بسته مسیرها را مدیریت می‌کند.
2. **Upload** فایل `Veterinary-Management-v1.0.0-cPanel.zip` را انتخاب و آپلود کنید.
3. روی ZIP → **Extract**. پوشه‌ای با نام بسته ساخته می‌شود. محتوای آن را طبق حالت نصب خود در محل مناسب نگه دارید:
   - **حالت A (Document Root = public):** کل پوشه بسته را در مسیر خارج از `public_html` (مثلاً `/home/USERNAME/petyar/`) قرار دهید و Document Root دامنه را روی `/home/USERNAME/petyar/public` تنظیم کنید (cPanel → Domains → Document Root).
   - **حالت B (بدون تنظیم Document Root):** محتوای بسته را در `public_html` قرار دهید؛ `.htaccess` ریشه، درخواست‌ها را به `public/index.php` هدایت و پوشه‌های حساس را مسدود می‌کند. (این حالت به‌عنوان حالت سازگاری پشتیبانی می‌شود اما حالت A توصیه می‌شود.)
4. پوشه‌های `storage/` و `config/` باید قابل نوشتن باشند (سطح دسترسی معمول 755/775 کافی است؛ در صورت نیاز از File Manager → Permissions).
5. فایل ZIP را از روی هاست **پاک کنید** (پس از استخراج موفق).

## 2. ساخت دیتابیس (اگر قبلاً ساخته نشده)

1. **MySQL Databases** → نام دیتابیس (مثلاً `user_petyar`) → Create.
2. **Add New User** با رمز قوی → سپس **Add User To Database** با دسترسی ALL.
3. اطلاعات زیر را برای مرحله ۳ نصب‌کننده یادداشت کنید: نام دیتابیس، نام کاربر، رمز، Host (معمولاً `localhost`).

## 3. اجرای نصب‌کننده وب

1. مرورگر → آدرس دامنه: `https://your-domain.example/install` (یا مستقیماً ریشه دامنه؛ در صورت نبود نصب، هدایت به `/install` انجام می‌شود).
2. مراحل ۱ تا ۸ را کامل کنید (`WEB_INSTALLER.md`):
   - ۱ خوش‌آمد → ۲ بررسی محیط → ۳ اتصال دیتابیس → ۴ نصب جداول → ۵ حساب مدیر → ۶ تنظیمات اولیه → ۷ بررسی نهایی → ۸ پایان.
3. پس از مرحله ۸: `storage/install.lock` ساخته می‌شود، `/install` قفل می‌شود و به `/login` هدایت می‌شوید.
4. با حساب مدیریت وارد شوید و رمز را مطابق سیاست تغییر دهید (`must_change_password` در صورت رمز موقت).

## 4. تنظیم Cron Jobs (پیشنهادی/توصیه‌شده)

cPanel → **Cron Jobs** → Add New Cron Job:

| کار | فرمان (نمونه با مسیر واقعی) | زمان‌بندی پیشنهادی |
|---|---|---|
| بکاپ/زمان‌بندی | `/usr/local/bin/php /home/USERNAME/petyar/cron/backup.php` | `*/15 * * * *` (سرویس خودش روز/هفته/ماه را تشخیص می‌دهد) |
| انقضای Pending | `/usr/local/bin/php /home/USERNAME/petyar/cron/expire.php` | `*/5 * * * *` یا `* * * * *` |
| پاک‌سازی لاگ/بکاپ | `/usr/local/bin/php /home/USERNAME/petyar/cron/cleanup.php` | `30 3 * * *` |

> مسیر PHP CLI را از cPanel (PHP Selector) یا پشتیبانی هاست دریافت کنید؛ گاهی `/usr/bin/php` یا `/opt/alt/php82/usr/bin/php` است. جزئیات: `CRON_CONFIGURATION.md`.

## 5. تنظیمات پس از نصب (چک‌لیست)

- [ ] HTTPS فعال و ریدایرکت HTTP→HTTPS (cPanel → Domains / Force HTTPS).
- [ ] نام مجموعه، لوگو، رنگ‌ها (White Label) در `تنظیمات → برند`.
- [ ] ساعات کاری کلینیک (`تنظیمات ← ساعات کاری` / `ADM-SCHED-001`).
- [ ] حداقل یک پزشک و برنامه کاری او.
- [ ] تنظیمات بکاپ و اتصال تلگرام/بله (اختیاری) + ذخیره Recovery Key در محل امن.
- [ ] اجرای اولین بکاپ دستی و تأیید سلامت (SHA-256/حجم).
- [ ] تنظیم `display_errors=Off` در PHP تولید.
- [ ] تست ورود هر سه نقش و مسیرهای اصلی.

## 6. ارتقا (Update)

→ `UPDATE_GUIDE.md` (پشتیبان‌گیری پیش از ارتقا، جایگزینی فایل‌ها، اجرای مایگریشن از مسیر ارتقا، پاک‌سازی کش).

## 7. عیب‌یابی سریع

→ `TROUBLESHOOTING.md` (خطای 500/403، صفحه سفید، خطای اتصال دیتابیس، عدم نوشتن storage، خطای Cron، قفل شدن نصب‌کننده).

## 8. نکات امنیتی

- فایل بسته/مستندات داخلی (`MASTER_PROMPT.md`، `docs/`، `.env*`، `tests/`، `node_modules/`، فایل‌های `.git`) نباید در بسته توزیع باشد (تأیید در `RELEASE_CHECKLIST.md` / TEST-RELEASE-002).
- فایل `config/config.php` حاوی اطلاعات اتصال دیتابیس است؛ خارج از وب‌روت یا محافظت‌شده باشد و هرگز در Git/لاگ نمایش داده نشود.
- لینک نصب پس از نصب قفل است؛ در صورت نیاز به نصب مجدد باید `storage/install.lock` از File Manager حذف و دیتابیس جدید استفاده شود (با احتیاط).
