# TEST ENVIRONMENT — محیط آزمون

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. وضعیت محیط فعلی (PLAN sandbox)

| مؤلفه | نتیجه بررسی | پیامد |
|---|---|---|
| PHP | **نصب نیست** | اجرای PHPUnit/Feature/Concurrency ممکن نیست |
| Composer | **نصب نیست** | نصب وابستگی‌های توسعه ممکن نیست |
| MySQL / MariaDB | **نصب نیست** | تست‌های دیتابیس/قید/هم‌زمانی ممکن نیست |
| SQLite | نصب نیست | (و به‌عنوان جایگزین DB هدف پذیرفته نیست) |
| Node / npm | Node v22.22.3، npm 10.9.8 | Playwright قابل نصب است اما سرور PHP برای E2E وجود ندارد |
| Python | 3.11.2 | فقط اسکریپت‌های مستندسازی |

**نتیجه:** هیچ تستی در PLAN قابل اجرا نیست؛ همه ۲۴۰ تست `NOT_RUN` هستند و هیچ ادعای PASSED وجود ندارد. این محدودیت در `TEST_RESULTS.md` و `KNOWN_LIMITATIONS` ثبت می‌شود.

## 2. محیط هدف IMPLEMENT (موردنیاز)

| مؤلفه | حداقل | توصیه | یادداشت |
|---|---|---|---|
| PHP CLI | 8.1 | 8.2/8.3 | افزونه‌ها: `pdo_mysql`, `mbstring`, `openssl`, `json`, `zip`, `fileinfo`, `gd`, `curl`, `dom`, `xml` |
| Composer | 2.x | 2.x | فقط توسعه/CI (در بسته cPanel اجرا نمی‌شود) |
| MySQL | 8.0 | 8.4 LTS | `sql_mode` شامل `STRICT_TRANS_TABLES`؛ `innodb` |
| MariaDB | 10.4 | 10.11/11.x | سازگاری Generated Columns/CHECK باید در هر دو آزمون شود |
| Node.js | 20 LTS | 22 LTS | فقط Build دارایی‌ها و Playwright (توسعه) |
| Playwright | آخرین پایدار | — | مرورگرها Chromium/Firefox/WebKit؛ فقط dev |
| وب‌سرور E2E | PHP built-in (`php -S`) یا Apache | Apache + mod_rewrite | برای تست .htaccess مسیرها |

## 3. راه‌اندازی پیشنهادی (دستی مستند برای IMPLEMENT)

```bash
# در محیط توسعه با PHP/DB (نه در sandbox فعلی)
cp .env.example .env.testing   # DB_TEST_* و TEST_DEFAULT_PASSWORD (فایل در بسته نهایی نیست)
mysql -e "CREATE DATABASE petyar_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php database/migrate.php --env=testing
composer test                  # PHPUnit (Unit/Feature/Integration)
npm ci && npx playwright test  # E2E (dev-only)
php tests/Concurrency/run.php TEST-BOOKING-001   # اجرای دو پردازش هم‌زمان
```
> اسکریپت‌های دقیق در IMPLEMENT در `scripts/` و `composer.json` تعریف می‌شوند؛ نام‌های بالا طرح اولیه است.

## 4. متغیرهای محیط آزمون (نمونه — بدون مقدار واقعی)

| متغیر | کاربرد |
|---|---|
| `APP_ENV=testing` | بارگذاری Config آزمون، خاموش‌کردن نمایش خطا در پاسخ |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | اتصال دیتابیس آزمون |
| `TEST_DEFAULT_PASSWORD` | رمز کاربران تست (تصادفی هر محیط؛ در مخزن نیست) |
| `CLOCK_NOW` (اختیاری) | زمان ثابت تست (FrozenClock) |
| `PLAYWRIGHT_BASE_URL` | آدرس سرور E2E |

## 5. Matrix هدف (باید در CI/دستی پوشش یابد)

| ترکیب | PHP | DB | هدف |
|---|---|---|---|
| M1 | 8.1 | MariaDB 10.6 | سازگاری حداقلی |
| M2 | 8.2 | MySQL 8.0 | هدف اصلی |
| M3 | 8.3 | MariaDB 10.11 | سازگاری جدید |

## 6. محدودیت‌های شناخته‌شده

- تست روی **هاست واقعی cPanel** در PLAN انجام نشده است؛ سازگاری cPanel فقط پس از نصب واقعی در IMPLEMENT/RELEASE می‌تواند VERIFIED شود (تا آن زمان در مستندات «تأییدنشده» علامت می‌خورد).
- اجرای تست‌های `CONCURRENCY` نیازمند MySQL/MariaDB واقعی است و در SQLite قابل اتکا نیست.
- Playwright در بسته نهایی cPanel موجود نیست و نباید باشد (`TEST-RELEASE-002`).

## 7. به‌روزرسانی این سند

- پس از هر تغییر محیط (نسخه PHP/DB، DevOps) این سند و در صورت لزوم `TECHNOLOGY_STACK.md`/`CPANEL_INSTALLATION.md` به‌روزرسانی و در `CHANGELOG.md` ثبت می‌شود.
