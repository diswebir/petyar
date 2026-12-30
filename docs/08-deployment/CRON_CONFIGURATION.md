# تنظیم Cron در cPanel

**شناسه سند:** `DOC-DEP-004` | **مخاطب:** مدیر کلینیک / ادمین هاست | **نسخه:** `0.2.2-mvp`

سامانه هیچ Worker دائمی ندارد. تمام کارهای زمان‌بندی‌شده با **یک Cron Job روزانه** انجام می‌شوند.

## ۱. ساخت Cron Job

در cPanel → **Cron Jobs** → *Add New Cron Job*:

| فیلد | مقدار |
|---|---|
| Common Settings | `Once Per Day` (یا `0 2 * * *` برای ساعت ۲ بامداد) |
| Command | `/usr/local/bin/php -q /home/USER/petyar_core/cron/daily.php` |

- مسیر PHP را با مسیر واقعی هاست خود جایگزین کنید. اگر مطمئن نیستید، در cPanel → *MultiPHP Manager* نسخه PHP و در *Select PHP Version* مسیر باینری را ببینید. مسیرهای رایج: `/usr/local/bin/php`, `/usr/local/bin/ea-php83`, `/opt/cpanel/ea-php83/root/usr/bin/php`.
- `USER` را با نام کاربری هاست خود جایگزین کنید.

## ۲. کارهایی که اجرا می‌شود (`cron/daily.php`)

1. **انقضای نوبت‌های تأییدنشده:** نوبت‌های `pending` که `expires_at` آن‌ها گذشته است به `expired` می‌روند و بازه آزاد می‌شود.
2. **ثبت عدم حضور:** نوبت‌های `confirmed` روزهای گذشته که ویزیت ندارند به `no_show` تغییر می‌کنند (برای درستی گزارش‌ها).
3. **پشتیبان خودکار روزانه:** اگر در *تنظیمات → پشتیبان‌گیری* فعال شده باشد، حداکثر **یک نسخه در روز** ساخته می‌شود (gzip + چکسام SHA-256).
4. **پاک‌سازی:** پشتیبان‌های خودکار قدیمی‌تر از «مدت نگهداری» حذف می‌شوند و نشست‌های منقضی پاک می‌شوند.
5. **یادآوری نوبت فردا:** برای هر نوبت `pending`/`confirmed` فردا، یک اعلان درون‌سامانه‌ای برای مشتری و یک اعلان برای پزشک ساخته می‌شود. کلید یکتا (`reminder:<appointment-id>`) مانع تکرار در اجراهای چندبارهٔ روز می‌شود.

اجرای دوباره در همان روز بی‌خطر است (idempotent).

## ۳. بررسی سلامت اجرا

- خروجی موفق:
  ```text
  cron:run completed — expired=0, no_show=1, backup=petyar-backup-20261227-021500.sql.gz, pruned=0, sessions=3, reminders=4
  ```
- لاگ برنامه: `petyar_core/storage/logs/app.log`
- لاگ Cron (در صورت هدایت خروجی): `petyar_core/storage/logs/cron.log`
- اگر فایل پشتیبان ساخته نمی‌شود: دسترسی نوشتن `petyar_core/storage/backups` (0755) و فعال بودن گزینه پشتیبان خودکار در تنظیمات را بررسی کنید.

## ۴. اجرای دستی (اختیاری)

اگر هاست اجازه اجرای CLI بدهد (اکثر هاست‌های اشتراکی در Cron Job اجازه می‌دهند):

```bash
php /home/USER/petyar_core/bin/console cron:run
php /home/USER/petyar_core/bin/console backup:create
php /home/USER/petyar_core/bin/console demo:seed
```

> **توجه:** ماژول «نبض سلامت Cron» و مسیر HTTP مخصوص Cron در MVP وجود ندارد؛ پایش از طریق لاگ و صفحه «گزارش فعالیت» انجام می‌شود.
