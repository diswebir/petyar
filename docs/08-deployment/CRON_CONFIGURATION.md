# Cron Configuration — تنظیم زمان‌بندی در cPanel

## 1. وظایف زمان‌بندی‌شده

| وظیفه | توضیح | پیشنهاد بازه |
|---|---|---|
| انقضای نوبت‌های Pending | `BookingExpiryService::expireDue()` | هر ۵ دقیقه |
| بکاپ زمان‌بندی‌شده | `BackupService` بر اساس `backup.frequency/run_hour` | هر ۵–۱۵ دقیقه بررسی |
| ارسال بکاپ به پیام‌رسان | `RemoteSender` در صورت فعال بودن | همراه بکاپ |
| پاکسازی لاگ‌ها | `LogRetentionService::prune()` | روزانه |

## 2. روش فعال‌سازی (بدون SSH)

1. cPanel → **Cron Jobs**.
2. Add New Cron Job با یکی از دو روش زیر:

### روش A — فراخوانی endpoint امن (توصیه‌شده برای هاست اشتراکی)
```
*/5 * * * * curl -s "https://YOUR-DOMAIN/cron/run/YOUR_CRON_TOKEN" > /dev/null 2>&1
```
- `YOUR_CRON_TOKEN` از تنظیمات امنیتی/نصب‌کننده تولید می‌شود (رشته تصادفی طولانی) و در `settings` (secret) ذخیره می‌شود.
- endpoint فقط با توکن معتبر اجرا می‌شود و در `schedule_runs` ثبت می‌گردد.

### روش B — اجرای artisan (در صورت اجازه cPanel برای PHP CLI)
```
*/5 * * * * /usr/local/bin/php /home/USER/petyar/artisan schedule:run >> /dev/null 2>&1
```
- مسیر PHP و پروژه بسته به هاست متفاوت است؛ در صورت نبود CLI از روش A استفاده شود.

## 3. قوانین و محدودیت‌ها
- پشتیبان‌گیری وابسته به بازدید کاربران **معادل Cron معتبر نیست**؛ فقط Cron cPanel اتکاپذیر است.
- در صورت نبود Cron یا `curl`، محدودیت به‌صورت شفاف گزارش و امکان اجرای دستی/درخواست‌محور با هشدار مستند می‌شود.
- هر اجرا در `schedule_runs` (job_key، status، زمان) ثبت می‌شود.

## 4. تست سلامت Cron
- پس از تنظیم، اجرای دستی URL را در مرورگر/ابزار تست کنید و رکورد `schedule_runs` را بررسی کنید.
