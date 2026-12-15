# CRON CONFIGURATION — تنظیم Cron Jobs در cPanel

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. چرا Cron؟

هاست اشتراکی بدون SSH/دیمون امکان اجرای کارهای زمان‌بندی‌شده را از طریق **cPanel → Cron Jobs** می‌دهد. سامانه سه اسکریپت CLI دارد:

| اسکریپت | مسئولیت | فاز مالک |
|---|---|---|
| `cron/expire.php` | تبدیل نوبت‌های `pending` منقضی به `expired`؛ ثبت تاریخچه | P11 |
| `cron/backup.php` | تعیین نوع بکاپ (daily/weekly/monthly) بر اساس زمان‌بندی تنظیمات؛ اجرای بکاپ رمزگذاری‌شده؛ ارسال به پیام‌رسان؛ هرس | P18 |
| `cron/cleanup.php` | پاک‌سازی لاگ‌ها طبق Retention؛ حذف `slot_locks` قدیمی؛ حذف فایل‌های موقت/قدیمی بکاپ؛ رویدادهای دوره‌ای منقضی (در صورت نیاز) | P16/P18 |

## 2. الزامات مشترک اسکریپت‌های CLI

- Bootstrap مشترک `cron/_bootstrap.php` (بدون Session/CSRF؛ فقط CLI): تشخیص SAPI (`php_sapi_name() === 'cli'`؛ اجرای وب ممنوع 403)، بارگذاری Config، اتصال DB، Logger.
- **قفل تک‌اجرا:** هر اسکریپت قفل فایل `storage/locks/{name}.lock` با `flock(LOCK_EX|LOCK_NB)` می‌گیرد؛ اگر قفل بود → خروج با کد 0 و پیام «در حال اجرا» (بدون خطا).
- **خروجی لاگ:** نوشتن در `storage/logs/cron-{name}.log` (چرخش ساده) + رکورد در `activity_logs` (category=system) با خلاصه اجرا؛ خروجی‌های خطا با کد غیرصفر.
- **Idempotency:** اجرای مکرر بی‌اثر یا بی‌خطر است.
- **زمان:** همه مقایسه‌ها UTC؛ زمان‌بندی تنظیمات (مثل `backup.schedule_times`) به وقت `Asia/Tehran` تفسیر می‌شود.

## 3. دستورات Cron پیشنهادی

> مسیر PHP CLI و مسیر نصب را با مقادیر واقعی هاست جایگزین کنید (مثال: `/home/USERNAME/petyar`). مسیر PHP در cPanel معمولاً یکی از این‌هاست: `/usr/local/bin/php`, `/usr/bin/php`, `/opt/alt/php82/usr/bin/php` (بررسی در PHP Selector یا پشتیبانی هاست).

| کار | دستور | زمان‌بندی | یادداشت |
|---|---|---|---|
| انقضای نوبت‌های Pending | `/usr/local/bin/php /home/USERNAME/petyar/cron/expire.php` | `*/5 * * * *` | یا هر دقیقه در صورت load کم |
| بکاپ زمان‌بندی‌شده | `/usr/local/bin/php /home/USERNAME/petyar/cron/backup.php` | `*/15 * * * *` | سرویس بر اساس تنظیمات تصمیم می‌گیرد |
| پاک‌سازی/هرس | `/usr/local/bin/php /home/USERNAME/petyar/cron/cleanup.php` | `30 3 * * *` | شبانه |

**اجرای دستی (برای آزمون):** در cPanel → Cron Jobs می‌توانید دستور را با «Run now» (در صورت پشتیبانی) یا زمان‌بندی موقت یک دقیقه بعد اجرا کنید؛ خروجی‌ها در `storage/logs/cron-*.log` قابل بررسی است (از File Manager).

## 4. متغیرهای محیطی/مسیر

- اسکریپت‌ها مسیر پروژه را از `__DIR__ . '/..'` می‌گیرند؛ نیازی به تنظیم cwd نیست.
- در صورت وجود `PATH` محدود در Cron، فقط مسیر مطلق PHP استفاده شود.
- اگر هاست PHP CLI نسخه دیگری دارد: `php -v` را با دستور تست بررسی کنید یا از مسیر نسخه همان PHP استفاده کنید (مثلاً `/opt/alt/php82/usr/bin/php`).

## 5. اگر Cron در هاست موجود نبود

- در نصب‌کننده/تنظیمات هشدار فعال می‌شود.
- گزینه‌های جایگزین (مستند در `KNOWN_LIMITATIONS` و `TROUBLESHOOTING`): اجرای دستی Endpointهای محافظت‌شده Admin (فقط با مجوز `backup.run`/`system.run_cron` و ثبت Audit)؛ یا سرویس Cron خارجی که همان URL امن را با توکن زمان‌دار فراخوانی می‌کند (نیازمند تأیید کارفرما؛ در ۱.۰ پیشنهاد نمی‌شود).
- رفتار سامانه در نبود Cron: انقضای Pending روی خواندن (lazy expiry در `BookingLimits`/`AvailabilityEngine` در صورت لزوم)، بکاپ فقط دستی.

## 6. تست‌ها

| Test ID | پوشش |
|---|---|
| TEST-BOOK-014 | انقضای نوبت Pending (منطق سرویس؛ اجرای Cron در IMPLEMENT) |
| TEST-BACKUP-008 | اجرای Cron قفل‌دار backup |
| TEST-AUDIT-008/009 | پاک‌سازی Retention و محدوده تنظیم |

## 7. عیب‌یابی Cron

| نشانه | علت رایج | راه‌حل |
|---|---|---|
| خروجی خالی/خطا در لاگ Cron | مسیر PHP یا مسیر پروژه اشتباه | مسیر مطلق را بررسی کنید |
| «در حال اجرا است» | اجرای قبلی طولانی | وقفه/قفل؛ بررسی `storage/locks` |
| بکاپ تکراری در روز | زمان‌بندی نامناسب/تغییر ساعت | سرویس idempotency `(type,date)` دارد؛ تنظیمات زمان را بررسی کنید |
| خطای مجوز فایل | `storage/` نانوشتنی | Permission 755/775 |
| خطای دیتابیس | `config/config.php` نامعتبر/DB در دسترس نیست | TROUBLESHOOTING |
