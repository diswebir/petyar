# پتیار (Petyar) — سامانه مدیریت کلینیک دامپزشکی

سامانه‌ای **فارسی، راست‌به‌چپ و کاملاً خصوصی** برای مدیریت کلینیک دامپزشکی: پرونده مشتریان و حیوانات، تقویم شمسی، رزرو نوبت، ویزیت و پرونده پزشکی، برنامه کاری پزشکان، گزارش‌ها، تنظیمات و پشتیبان‌گیری — طراحی‌شده برای **هاست اشتراکی cPanel** بدون SSH، بدون Composer، بدون Node.js و بدون Redis.

- **نسخه فعلی:** `0.4.0-mvp` (MVP قابل نصب و قابل استفاده)
- **وضعیت تست:** `61` تست / `323` بررسی (SQLite) و `329` بررسی روی MySQL 8 با تست هم‌زمانی — همه سبز روی SQLite (PHP-WASM) و روی **MySQL 8 واقعی** در CI
- **هم‌زمانی رزرو:** با دو پردازه موازی روی MySQL 8 تست شده (دقیقاً یک نوبت ثبت می‌شود)
- **وضعیت استقرار:** `NOT_VERIFIED` — روی هاست واقعی cPanel نصب و تأیید نشده است (MySQL 8 و اسکیمای آن در CI تست شده)
- **بسته آماده:** [GitHub Releases — v0.4.0-mvp](https://github.com/diswebir/petyar/releases/tag/v0.4.0-mvp) (ZIP + SHA-256، ساخت خودکار)

## قابلیت‌های MVP

| بخش | امکانات |
|---|---|
| ورود و امنیت | ورود با موبایل، bcrypt، CSRF، محدودیت تلاش ورود، نشست امن، RBAC + Ownership، Default-Deny |
| پنل مدیر | داشبورد، تقویم شمسی، نوبت‌ها، مشتریان، حیوانات، پزشکان و برنامه کاری/مرخصی، گزارش‌ها و خروجی CSV، تنظیمات، گزارش فعالیت، پشتیبان‌گیری |
| پنل پزشک | داشبورد، نوبت‌های من، ثبت ویزیت و پرونده، بارگذاری مدارک پزشکی، بیماران اختصاصی، برنامه کاری و مرخصی |
| پنل مشتری | داشبورد، حیوانات من، رزرو نوبت با ساعت‌های آزاد، نوبت‌های من، مشاهده پرونده ویزیت و دانلود مدارک حیوان |
| مدارک پزشکی | بارگذاری PDF/JPG/PNG/WEBP (حداکثر ۴ مگابایت) توسط کارکنان، ذخیره در `storage/documents` بیرون از `public_html`، دانلود فقط برای مالک حیوان یا کارکنان |
| نصب | نصب‌کننده وب ۴ مرحله‌ای با توکن نصب، بررسی پیش‌نیازها، ساخت دیتابیس، ساخت مدیر |
| اعلان‌ها | اعلان درون‌سامانه‌ای با زنگ بالای صفحه: نوبت جدید برای مدیر/پزشک/مشتری، تغییر وضعیت، ثبت ویزیت، و یادآوری نوبت فردا در Cron (بدون تکرار) |
| نگهداری | Cron روزانه (انقضای نوبت‌های در انتظار، عدم حضور، پشتیبان خودکار، پاک‌سازی، یادآوری نوبت فردا)، پشتیبان Pure-PHP (بدون `mysqldump`/`exec`) |

## پیش‌نیازها

- PHP **8.2+** با افزونه‌های `pdo_mysql` (یا `pdo_sqlite` برای توسعه)، `mbstring`, `openssl`, `zip`, `gd`
- MySQL 8.0+ یا MariaDB 10.6+ (InnoDB)
- دسترسی نوشتن به `petyar_core/storage/`
- همه فایل‌ها Self-Hosted هستند (فونت `Vazirmatn`، CSS، JS) — **هیچ CDN خارجی استفاده نمی‌شود**

## به‌روزرسانی نصب موجود

اگر نسخه قدیمی نصب است، کد را جایگزین کنید و یک‌بار `php petyar_core/bin/console migrate` را اجرا کنید (جزئیات: `docs/08-deployment/UPDATE_GUIDE.md`).

## نصب روی cPanel (خلاصه)

1. فایل `dist/Veterinary-Management-v<version>-cPanel.zip` را در `/home/USER/` آپلود و استخراج کنید.
2. محتویات `public_html_files/` را به `public_html/` منتقل کنید (فایل مخفی `.htaccess` را هم شامل شود).
3. آدرس `https://YOUR-DOMAIN/install` را باز کنید و ۴ مرحله را کامل کنید (توکن نصب در `petyar_core/storage/app/install.token`).
4. پس از نصب، فایل ZIP و توکن نصب را حذف کنید.
5. Cron روزانه را در cPanel بسازید:

```bash
/usr/local/bin/php -q /home/USER/petyar_core/cron/daily.php
```

راهنمای کامل: `docs/08-deployment/CPANEL_INSTALLATION.md`

## ساختار مخزن

```text
app/            هسته و منطق برنامه (Core, Http, Services, Support)
bootstrap/      بوت‌استرپ و ثبت Autoloader
config/         تنظیمات برنامه
database/       مهاجرت‌ها (migrations) و Seederها
resources/      قالب‌های Blade-less (PHP) با RTL فارسی
public/         Front Controller، CSS/JS و فونت‌های Self-Hosted
routes/         جدول مسیرها
tests/          هارنس تست اختصاصی (بدون PHPUnit/Composer)
cron/           ورودی Cron سازگار با cPanel
bin/console     ابزار خط فرمان (cron:run، backup:create، demo:seed)
scripts/        ساخت بسته cPanel
.github/        Workflow تست و انتشار خودکار
docs/           مستندات (از بسته انتشار حذف می‌شود)
```

## اجرای تست‌ها

روی سرور/محلی که PHP دارد:

```bash
php tests/run.php            # همه تست‌ها
php tests/run.php --filter=Booking   # فیلتر بر اساس نام کلاس/متد
```

در این محیط توسعه (بدون PHP بومی) تست‌ها با PHP-WASM اجرا می‌شوند:

```bash
node /tmp/wp/seq.cjs ""      # خروجی TAP + کد خروج
```

## ساخت بسته انتشار

```bash
bash scripts/build-cpanel-zip.sh          # نسخه از فایل VERSION
bash scripts/build-cpanel-zip.sh 1.0.0    # نسخه مشخص
```

خروجی: `dist/Veterinary-Management-v<version>-cPanel.zip` و فایل `SHA-256` کنار آن.
با Push تگ `v*`، گردش‌کار `.github/workflows/release.yml` تست‌ها را اجرا می‌کند، بسته cPanel را می‌سازد و آن را به‌صورت خودکار در **GitHub Releases** منتشر می‌کند.

## محدوده نسخه فعلی

داخل محدوده: مدیریت نوبت و ویزیت، پرونده حیوان، برنامه کاری پزشک، گزارش‌های عملیاتی و CSV، پشتیبان‌گیری.

خارج از محدوده MVP: پیامک/تلگرام/ایمیل (اعلان فقط درون‌سامانه‌ای است)، نوبت‌های تکرارشونده خودکار، پیش‌نمایش/ویرایش تصویر مدارک، PDF/XLSX گزارش‌ها، انبار و فروشگاه، حسابداری، ۲FA و OTP.

فهرست کامل و صادقانه: `docs/09-release/KNOWN_LIMITATIONS.md` و `PROJECT_STATE.md`.
