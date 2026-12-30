# پتیار (Petyar) — سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ

> **وضعیت فعلی:** نسخه **‏`v0.3.0`** (MVP ‏`v0.1.0` + فاز زیرساخت P04 + فاز احراز هویت P05) پیاده‌سازی شده است (شاخه `arena/6d670f3a-petyar`، ‏`2026-12-27`). نسخه هدف مستندات کامل: `v1.0.0`.
> سامانه‌ای کاملاً خصوصی، فارسی (RTL) با تقویم شمسی (نمایش شمسی، ذخیره میلادی/UTC) برای کلینیک‌های دامپزشکی، طراحی‌شده برای نصب روی هاست اشتراکی **cPanel بدون SSH/Node/Composer روی هاست**.

## چه چیزی در MVP هست؟

- **سه پنل مجزا با RBAC:** مدیر، پزشک، مشتری — ورود با موبایل/نام کاربری، قفل تلاش‌های ناموفق، اجبار تغییر رمز اولیه، بدون ثبت‌نام آزاد.
- **مدیر:** داشبورد (آمار و نوبت امروز)، CRUD مشتریان (+ساخت حساب ورود و پزشک اختصاصی)، حیوانات، پزشکان (+ساخت حساب ورود)، انواع حیوان، ثبت/مدیریت نوبت‌ها، مشاهده پرونده پزشکی، تنظیمات کلینیک و رنگ برند (White Label سبک).
- **پزشک:** داشبورد، تقویم روز، نوبت‌های من و تغییر وضعیت، مشتریان/حیوانات مرتبط با خود، ثبت ویزیت (تشخیص/درمان) که نوبت را «انجام‌شده» می‌کند، پروفایل.
- **مشتری:** داشبورد، مدیریت حیوانات خودم، رزرو نوبت (با نمایش ساعت‌های پر پزشک)، نوبت‌های من و لغو، تاریخچه و پرونده پزشکی حیواناتم، پروفایل.
- **رزرو ضدتداخل:** بررسی تداخل پزشک/حیوان داخل تراکنش روی سرور (مناسب MySQL/InnoDB با قفل ردیف).
- **پرونده پزشکی Append-Only:** پس از ثبت قابل ویرایش/حذف نیست (در MVP مسیر ویرایش وجود ندارد).
- **تقویم شمسی:** تبدیل میلادی↔شمسی با الگوریتم ۳۳ساله (تست‌شده)، نمایش تاریخ‌ها با ارقام و نام ماه‌های فارسی؛ ذخیره در دیتابیس میلادی.
- **نصب‌کننده تحت وب cPanel:** `public_html/install.php` مستقل از Laravel (بدون SSH) — بررسی محیط ← اتصال دیتابیس ← نصب جداول (`database/schema.sql`) ← حساب مدیر ← تنظیمات کلینیک ← فعال‌سازی و خودحذفی نصب‌کننده.
- **بسته انتشار دوپوشه‌ای:** `petyar_core/` (خارج از `public_html`) + `public_html/`، بدون `.env`/`docs`/`tests`، همراه `vendor/` آماده.

### افزوده‌های فاز P04 ‏(`v0.2.0`)
- **ماژول Core** (`app/Modules/Core/`): ذخیره‌سازی خصوصی فایل با اعتبارسنجی سه‌لایه MIME واقعی (`PrivateStorageService`) و دانلود امن مالک‌محور، اعلان درون‌سامانه‌ای (`NotificationService`) با UI در هر سه پنل، تولید کدهای متوالی جلالی (`CUS/PET/APT/DOC`)، قرارداد کانال اعلان خارجی.
- **امنیت و خطا:** هدرهای امنیتی (CSP، nosniff، DENY) + `correlation_id` ‏(`ERR-…`) + صفحات خطای فارسی ۴۱۹/۴۲۹/۵۰۰/۵۰۳ و `DomainException` متمرکز.
- **فرانت:** بیلد Vite/Tailwind 4/Alpine (assets پیش‌ساخته در زیپ)، سیستم طراحی ۲۳ کامپوننتی Blade، فونت متغیر وزیرمتن و آیکون‌های Lucide به‌صورت self-hosted.
- مدارک خصوصی حیوان (آپلود/دانلود امن) در صفحات حیوان هر سه پنل؛ کد خودکار `PET-…` برای هر حیوان.

### افزوده‌های فاز P05 ‏(`v0.3.0`)
- **احراز هویت سخت‌گیرانه:** قفل دیتابیسی تلاش ورود (۵ شکست در ۱۵ دقیقه، ‏`login_attempts`)، پیام خطای یکسان ضد Enumeration، اخراج فوری کاربر غیرفعال و ابطال همه نشست‌هایش، صفحه امنیت حساب (`/account/security`) با ابطال نشست‌های دیگر.
- **RBAC متمرکز:** ‏`PermissionService` با کش دیتابیسی و Default-Deny واقعی (مجوز تعریف‌نشده حتی برای مدیر رد است)؛ ماتریس مجوزها در `/admin/roles` با قفل‌های حفاظتی نقش مدیر و نقش‌های سیستمی.
- **لیست سفید IP پنل مدیریت** (اختیاری، IPv4/IPv6 و CIDR) از صفحه تنظیمات.
- موبایل کاربر بایگانی‌شده قابل ثبت مجدد است (یکتایی فقط بین کاربران فعال).

### خارج از محدوده MVP (در نقشه راه `docs/` برای نسخه‌های بعدی)
گزارش‌گیری و خروجی Excel/PDF، بکاپ خودکار رمزنگاری‌شده و تلگرام/بله، شیفت‌ها و تقویم ماهانه کامل، یادآورها/اعلان‌ها، آپلود مدارک و بیمه تفصیلی، پرداخت/پیامک. جزئیات در `docs/07-phases/ROADMAP.md`.

## اجرای توسعه (لوکال)

پیش‌نیاز: PHP `>= 8.2`، Composer 2، برای تست فقط SQLite کافی است (MySQL برای Production/cPanel).

```bash
composer install
cp .env.example .env
php artisan key:generate
# در .env مقدار PETYAR_INSTALLED=false است؛ برای اجرای لوکال پس از migrate آن را true کنید:
php artisan migrate --seed
# سپس در .env خط PETYAR_INSTALLED=true بگذارید
php artisan serve
# داده نمونه (اختیاری، فقط توسعه): php artisan db:seed --class=DemoSeeder
#   مدیر: 09120000000 / admin12345 | پزشک: 09120000001 / doctor12345 | مشتری: 09120000002 / customer12345
php artisan test
```

## بسته cPanel و انتشار خودکار GitHub Release

ساخت دستی بسته (در محیط دارای PHP):

```bash
composer install --no-dev --optimize-autoloader
php scripts/build-cpanel-zip.php            # خروجی: dist/Veterinary-Management-v0.1.0-cPanel.zip (+ .sha256)
```

انتشار خودکار با GitHub Actions (فایل [`release-cpanel.yml`](.github/workflows/release-cpanel.yml)):

1. روی شاخه، تست‌ها و ساخت بسته در هر Push/PR با [`ci.yml`](.github/workflows/ci.yml) اجرا و ZIP به‌صورت Artifact ضمیمه می‌شود؛ اسکیمای MySQL هم جداگانه روی MySQL 8 واقعی تست می‌شود.
2. برای انتشار نسخه، کافی است تگ بسازید و Push کنید:
   ```bash
   git tag v1.0.0
   git push origin v1.0.0
   ```
   Workflow پس از تست، بسته `Veterinary-Management-v1.0.0-cPanel.zip` و فایل checksum را خودکار در **GitHub Release** همان تگ قرار می‌دهد.
3. انتشار دستی هم از بخش Actions → `Release — cPanel package` → Run workflow (با انتخاب `publish_release`) ممکن است.

شماره نسخه از فایل [`VERSION`](VERSION) خوانده می‌شود (در انتشار تگی، شماره تگ ملاک است). جزئیات فرایند در `docs/08-deployment/RELEASE_WORKFLOW.md`.

## راهنمای نصب روی cPanel (کاربر نهایی)

`INSTALL.txt` داخل ZIP را ببینید: استخراج در Home ← نگه‌داشتن `petyar_core` خارج از `public_html` ← کپی محتویات `public_html` بسته داخل `public_html` هاست ← مراجعه به دامنه و تکمیل نصب‌کننده ← تنظیم Cron هر ۵ دقیقه:

```bash
/usr/local/bin/ea-php83 /home/USERNAME/petyar_core/artisan schedule:run
```

## ساختار کد

| مسیر | توضیح |
|---|---|
| `app/Models` | User/Role/Customer/Doctor/Pet/Appointment/MedicalRecord و… |
| `app/Http/Controllers/{Admin,Doctor,Customer,Auth}` | سه پنل + ورود |
| `app/Services` | `BookingService` (ضدتداخل)، `SettingsService`، `AuditService` |
| `app/Support` | `Jalali` (تبدیل شمسی)، `Fa` (ارقام/موبایل فارسی) |
| `database/migrations` + `database/schema.sql` | اسکیمای Laravel و آینه MySQL برای نصب‌کننده |
| `public/install.php` | نصب‌کننده مستقل cPanel |
| `scripts/build-cpanel-zip.php` | ساخت بسته انتشار دوپوشه‌ای |
| `scripts/cpanel/` | قالب `index.php`/`.htaccess` و `INSTALL.txt` بسته |
| `docs/` | مستندات کامل برنامه (۷۲۳ فایل طراحی) |
| `.github/workflows/` | CI و انتشار خودکار cPanel در Release |

پشته: PHP 8.2+/Laravel 12، MySQL 8/MariaDB 10.6+ (InnoDB) در Production و SQLite در تست، Blade + CSS/JS پیش‌ساخته Self-Hosted (بدون CDN و بدون Node روی هاست)، فونت Vazirmatn.

> مستندات معماری و فازها در `docs/`؛ وضعیت لحظه‌ای در `PROJECT_STATE.md` و `HANDOFF.md`.
