# راهنمای عیب‌یابی (Troubleshooting)

**شناسه سند:** `DOC-DEP-007` | **نسخه:** `1.0`

| مشکل / علامت | علت محتمل | راه‌حل |
|---|---|---|
| خطای `500 Internal Server Error` با `ERR-...` | خطای مجوز پوشه، افزونه غیرفعال PHP یا تنظیم اشتباه `.env` | شناسه `ERR-...` را در `petyar_core/storage/logs/laravel.log` جست‌وجو کنید؛ `APP_DEBUG` را در Production روشن **نگذارید**. |
| صفحه سفید یا `Failed to open stream` | مسیر `petyar_core` در `public_html/index.php` اشتباه است | `public_html/index.php` را باز کرده و مسیر نسبی به `petyar_core` را اصلاح کنید. |
| خطای `404` روی همه صفحات جز `/login` | فایل `.htaccess` منتقل نشده یا `mod_rewrite` غیرفعال است | در File Manager گزینه *Show Hidden Files* را فعال و وجود `public_html/.htaccess` را بررسی کنید. |
| عدم اجرای بکاپ خودکار / هشدار «Cron فعال نیست» | Cron Job تنظیم نشده یا مسیر باینری PHP اشتباه است | در cPanel → Cron Jobs دستور را با `/usr/local/bin/ea-php83` (مطابق نسخه PHP) اصلاح و خروجی موقت را بررسی کنید. |
| عدم نمایش فونت فارسی یا آیکون | فایل‌های `public_html/fonts/` یا `build/` ناقص آپلود شده‌اند | وجود `public_html/build/manifest.json` و `public_html/fonts/Vazirmatn*.woff2` را بررسی کنید. |
| شکست ارسال بکاپ به تلگرام (`skipped_size_limit` یا Timeout) | حجم بکاپ > `50MB` یا محدودیت دسترسی سرور به `api.telegram.org` | فایل محلی حفظ شده است؛ از **Bale Bot** استفاده کنید یا بکاپ را دستی دانلود کنید (یا فقط دیتابیس را برای ارسال پیام‌رسان انتخاب کنید). |
| خطای `403` ناخواسته در پنل مدیریت پس از تغییر اینترنت | فعال بودن لیست سفید IP و تغییر IP مدیر | از طریق phpMyAdmin در جدول `settings` مقدار `security.admin_ip_whitelist_enabled` را به `0` تغییر داده و جدول `cache` را خالی (`TRUNCATE`) کنید. |
| خطای `419 Page Expired` هنگام ارسال فرم | انقضای نشست یا تنظیم اشتباه `SESSION_SECURE_COOKIE` بدون HTTPS | صفحه را رفرش کنید؛ اگر سایت هنوز روی HTTP است (توصیه نمی‌شود)، `SESSION_SECURE_COOKIE=false` را بررسی کنید. |
| خطای `max_execution_time` هنگام خروجی PDF | تعداد ردیف گزارش بسیار زیاد است | بازه زمانی را محدود کنید یا از خروجی `Excel (XLSX)` / `CSV` استفاده کنید. |
