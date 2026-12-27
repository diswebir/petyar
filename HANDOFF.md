# Agent Handoff — پتیار (Petyar)

**تاریخ:** `2026-12-27` (`1405/10/06`) · **شاخه:** `arena/68504cb1-petyar` · **نسخه:** `0.2.1-mvp` · **حالت:** `MODE = IMPLEMENT`

## چه چیزی ساخته شد

MVP کامل یک سامانه مدیریت کلینیک دامپزشکی با **فریم‌ورک اختصاصی بدون وابستگی** (بدون Composer/Laravel/Node روی هاست):

- هسته: Autoloader (PSR-4، حساس به بزرگی/کوچکی حروف)، Env، Request/Response، Router با پارامتر و میدل‌ور، PDO wrapper با تراکنش/retry، Migrator + Schema builder، Session (دیتابیس + فایل)، Settings، Logger، Auth، Validator، View، Controller، App.
- HTTP: ۲۲ کنترلر، میدل‌ورهای `auth`, `guest`, `role:*`, `perm:*`.
- دامنه: مشتری/حیوان، پزشک/برنامه کاری/مرخصی، نوبت (رزرو، تعارض، چرخه وضعیت، تاریخچه)، ویزیت/پرونده، گزارش، پشتیبان، Cron.
- UI: ۴۳ قالب PHP، RTL فارسی، تقویم شمسی، فونت Vazirmatn و آیکون‌های SVG درون‌خطی (بدون CDN).
- نصب‌کننده وب ۴ مرحله‌ای + توکن نصب + `installed.lock`.
- تست: هارنس اختصاصی TAP با `TestCase` (بوت App به‌ازای هر درخواست، کوکی، factories) — `41` تست.
- انتشار: `scripts/build-cpanel-zip.sh` + `.github/workflows/{tests,release}.yml`.

## تصمیم‌های مهم (و دلیل)

1. **فریم‌ورک اختصاصی جای Laravel:** محیط ساخت PHP/Composer ندارد و الزام پروژه «بدون Composer روی هاست» است. پیاده‌سازی معادل‌های لازم (روتر، PDO، مهاجرت، View، Auth) کوچک و قابل بازبینی است.
2. **بدون `intl`:** تبدیل شمسی/میلادی در `app/Support/Jalali.php` دستی پیاده‌سازی شده و با تست پوشش دارد.
3. **بدون `exec`/`mysqldump`:** پشتیبان‌گیری با پیمایش جدول‌ها و تولید SQL/gzip در PHP.
4. **Default-Deny:** دسترسی‌ها در سرور با `perm:*` و بررسی مالکیت در سرویس‌ها (نه فقط مخفی‌کردن دکمه‌ها).
5. **تاریخ‌ها:** ذخیره ISO/UTC، نمایش و ورودی شمسی؛ ورودی هم `1405/09/24` و هم `2026-12-15` را می‌پذیرد (`parse_date_input`).
6. **نوبت:** بازه رزرو = `start … start+duration+buffer`؛ تداخل با `pending|confirmed|in_progress`؛ وضعیت‌های نهایی تغییرناپذیرند؛ `completed` فقط با ویزیت ثبت‌شده.

## نقشه کد

| مسیر | نقش |
|---|---|
| `public/index.php` | Front Controller (هسته را در `../petyar_core` هم پیدا می‌کند) |
| `bootstrap/app.php` | ثابت‌ها، Autoloader (`App\`→`app/`, `Database\`→`database/`)، Env، ساخت App |
| `app/Core/App.php` | کانتینر، مسیرها، handle درخواست، رندر خطا، سرویس‌ها |
| `app/Core/Router.php` | ثبت/تطبیق مسیرها + اجرای میدل‌ور |
| `routes/web.php` | کل جدول مسیرها (عمومی، نصب، پنل‌ها، API کوچک) |
| `app/Http/Controllers/` | کنترلرها (Admin/Doctor/Customer/Installer/API) |
| `app/Services/` | منطق دامنه (Booking, Medical, Pet, Customer, Doctor, Dashboard, Report, Backup, Cron, Activity) |
| `resources/views/` | قالب‌ها؛ هر View باید در خط اول `page_title('…')` را صدا بزند |
| `database/migrations/` | ۳ مهاجرت (auth/core، customers/pets، scheduling/medical) |
| `tests/` | هارنس تست + `Unit/` و `Feature/` |
| `cron/daily.php` | ورودی Cron (بدون وب) |
| `bin/console` | CLI: `cron:run`, `backup:create`, `demo:seed`, `version` |

## اجرای تست

```bash
php tests/run.php                        # PHP بومی
php tests/run.php --filter=BookingTest    # فیلتر
```

در محیط بدون PHP بومی (همین سندباکس) از PHP-WASM استفاده شده است:

```bash
# یک‌بار: npm i --prefix /tmp/wp @php-wasm/node
node /tmp/wp/seq.cjs ""        # خروجی TAP؛ کد خروج = تعداد خطا
```

نکات محیط WASM:
- `$argv` تعریف نمی‌شود؛ از `$_SERVER['argv']` استفاده کنید.
- خروجی `php.run()` ممکن است در `bytes` باشد؛ `text` همیشه موجود نیست.
- خطای `ErrnoError` یعنی PHP از لایه فایل‌سیستم WASM خطا گرفته؛ معمولاً علت، حذف فایل SQLite قبل از بستن اتصال است.
- `tests/Support/TestCase::tearDown()` ابتدا `App::forgetInstance()` را صدا می‌زند تا اتصال PDO آزاد شود.

## باگ‌های مهمی که در مسیر پیدا و رفع شد

- **تراکنش SQLite در `Database`:** `BEGIN IMMEDIATE` با `exec` اجرا می‌شد و `PDO::inTransaction()` آن را نمی‌دید، بنابراین `commit()`/`rollback()` بی‌اثر بودند (قفل و فایل journal باقی می‌ماند). اکنون وضعیت تراکنش در `Database::$transactionActive` نگهداری می‌شود.
- **`Controller::validate()`:** قبلاً `password_confirmation` را از دست می‌داد؛ اکنون از `post + query` می‌خواند.
- **`Request::create()`:** کوئری‌استرینگ موجود در مسیر را نادیده می‌گرفت؛ اکنون `parse_str` می‌کند (مهم برای فیلترها و خروجی گزارش).

## کارهای بعدی پیشنهادی (به ترتیب)

1. نصب واقعی روی یک هاست cPanel و ثبت شواهد در `docs/09-release/FINAL_QA_REPORT.md`.
2. تست هم‌زمانی رزرو روی MySQL واقعی (دو تراکنش هم‌زمان).
3. بازیابی پشتیبان از داخل پنل + رمزنگاری فایل پشتیبان.
4. اعلان‌ها (SMS/تلگرام) با صف سبک Cron.
5. نوبت‌های تکرارشونده (مهاجرت + سرویس + UI).
6. PDF/XLSX و آپلود مدارک.
7. به‌روزرسانی/کوتاه‌کردن مستندات فازهای قدیمی `docs/07-phases/` که هنوز `PLAN` هستند.

## قواعدی که نباید نقض شوند

- همه فایل‌های حساس و هسته بیرون از `public_html/`.
- هیچ CDN؛ فونت/CSS/JS همه Self-Hosted.
- هیچ `exec`/`shell_exec`/`mysqldump`/Worker دائمی/Redis.
- UI فارسی RTL؛ شناسه‌های کد انگلیسی.
- وضعیت‌ها صادقانه: تا تست واقعی، `NOT_VERIFIED` بنویسید.
