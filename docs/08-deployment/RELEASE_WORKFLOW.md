# گردش‌کار انتشار خودکار بسته cPanel در GitHub Release

**شناسه سند:** `DOC-DEP-008` | **تاریخ:** `2026-12-27`

## هدف
از نسخه MVP به بعد، برای هر نسخه یک بسته نصب آماده cPanel — بدون ساخت دستی ZIP روی سیستم توسعه‌دهنده — به‌صورت خودکار در GitHub Release همان نسخه منتشر شود.

## فایل‌ها
| فایل | نقش |
|---|---|
| `.github/workflows/ci.yml` | روی Push به `main`، هر PR و دستی اجرا می‌شود: تست‌های PHPUnit روی SQLite، کامپایل همه Bladeها، تست imports اسکیمای `database/schema.sql` روی MySQL 8 واقعی (`scripts/verify-cpanel-schema.php`)، و Smoke-Test ساخت ZIP (بررسی محتویات و نبود مسیرهای ممنوع). |
| `.github/workflows/release-cpanel.yml` | روی تگ `v*.*.*` یا اجرای دستی: تست ← `composer install --no-dev` ← `php scripts/build-cpanel-zip.php` ← آپلود Artifact ← انتشار در GitHub Release با `gh release` (ساخت Release جدید یا به‌روزرسانی دارایی‌های Release موجود با `--clobber`). |
| `scripts/build-cpanel-zip.php` | سازنده بسته دوپوشه‌ای؛ نسخه از `--version` یا فایل `VERSION`؛ خروجی `dist/Veterinary-Management-v<VERSION>-cPanel.zip` + فایل `.sha256`. |
| `VERSION` | تنها منبع شماره نسخه پیش‌فرض (در MVP: `0.1.0`). |

## انتشار یک نسخه جدید
```bash
# 1) شماره نسخه را در VERSION ببندید (مثلاً 1.0.0) و CHANGELOG.md را تکمیل کنید.
# 2) تگ بزنید و Push کنید؛ همین تگ، تریگر انتشار است:
git tag v1.0.0
git push origin v1.0.0
```
نتیجه: در تب **Releases** گیت‌هاب، Release تگ `v1.0.0` با دو دارایی ساخته می‌شود: `Veterinary-Management-v1.0.0-cPanel.zip` و چک‌سام آن. ZIP شامل `petyar_core/` (با `vendor/` آماده، بدون `.env`)، `public_html/` (با `index.php`، `install.php`، دارایی‌ها و فونت‌ها) و `INSTALL.txt` است.

## انتشار دستی (بدون تگ)
از تب Actions، گردش‌کار `Release — cPanel package` را با Run workflow اجرا کنید؛ با `publish_release=true` و (اختیاری) شماره نسخه دلخواه، همان مسیر ساخت و انتشار طی می‌شود. بدون این گزینه فقط Artifact ساخته می‌شود و Release دست نمی‌خورد.

## تضمین‌های بسته
- هرگز وارد ZIP نمی‌شوند: `.env`، `docs/`، `tests/`، `.git/`، `node_modules/`، کش‌های `storage`.
- `vendor/` با `--no-dev --optimize-autoloader` ساخته می‌شود تا روی cPanel نیازی به Composer نباشد.
- قبل از انتشار، وجود `petyar_core/vendor/autoload.php`، `public_html/install.php` و `petyar_core/database/schema.sql` و نبود مسیر ممنوع بررسی می‌شود؛ در صورت خطا انتشار متوقف می‌شود.

## محدودیت صادقانه
ساخت و انتشار ZIP خودکار است، اما «تأیید نصب روی cPanel واقعی» با این گردش‌کار اثبات نمی‌شود؛ برای ادعای `VERIFIED` باید یک بار روی هاست واقعی cPanel نصب و تست شود (در MVP وضعیت: `NOT_VERIFIED_ON_REAL_CPANEL`).
