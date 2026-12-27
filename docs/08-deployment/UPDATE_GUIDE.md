# راهنمای به‌روزرسانی (Update Guide)

**شناسه سند:** `DOC-DEP-006` | **نسخه:** `1.0`

برای ارتقا از `v1.0.0` به نسخه‌های بعدی (`v1.x.y`) روی cPanel بدون SSH:
1. **بکاپ کامل بگیرید:** از `/admin/backups` یک بکاپ کامل بگیرید و روی سیستم شخصی خود دانلود کنید.
2. **فایل‌های محافظت‌شده را هرگز پاک نکنید:**
   - `petyar_core/.env`
   - `petyar_core/storage/` (به‌ویژه `app/private/`, `app/backups/`, `app/installed.lock`)
   - `public_html/branding/`
   - `public_html/index.php` (در صورت سفارشی‌سازی مسیر)
3. بسته نسخه جدید را در پوشه موقت Extract کنید و پوشه‌های `app/`, `bootstrap/`, `config/`, `database/`, `lang/`, `resources/`, `routes/`, `vendor/` را در `petyar_core/` و پوشه `build/` را در `public_html/` جایگزین کنید.
4. محتویات `petyar_core/bootstrap/cache/*.php` و `petyar_core/storage/framework/views/*` و `cache/*` را حذف کنید.
5. وارد پنل مدیریت شوید؛ در صورت وجود Migration جدید، از بخش مدیریت → به‌روزرسانی (`/admin/settings?tab=general` یا دستور Cron `migrate --force`) Migrationهای جدید را اجرا کنید.
6. سلامت ورود، تقویم، رزرو و دانلود فایل خصوصی را بررسی کنید.
