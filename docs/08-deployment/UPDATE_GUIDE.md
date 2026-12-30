# راهنمای به‌روزرسانی (Update Guide)

**شناسه سند:** `DOC-DEP-006` | **نسخه:** `0.3.0-mvp` | **مخاطب:** ادمین هاست

این راهنما برای ارتقای یک نصب **موجود** (مثلاً `0.2.x-mvp`) به نسخه جدیدتر است. نصب تازه نیازی به این مراحل ندارد و از `WEB_INSTALLER.md` استفاده می‌کند.

## ۱. پیش از هر چیز: پشتیبان

1. از دیتابیس یک پشتیبان بگیرید:
   ```bash
   php /home/USER/petyar_core/bin/console backup:create
   ```
   فایل ساخته‌شده در `petyar_core/storage/backups/` است؛ آن را دانلود کنید.
2. از `petyar_core/storage/documents/` (مدارک پزشکی) هم یک نسخه کپی بگیرید — پشتیبان دیتابیس فایل‌ها را شامل نمی‌شود.
3. `petyar_core/.env` را جداگانه ذخیره کنید.

## ۲. بسته جدید را باز کنید، بدون حذف داده‌ها

1. ZIP نسخه جدید را در `/home/USER/` آپلود کنید.
2. **فایل‌های این مسیرها را حذف نکنید:**
   - `petyar_core/.env`
   - `petyar_core/storage/` (شامل `app/installed.lock`، `app/install.token`، `logs/`، `backups/`، `documents/`، `app/sessions/`)
   - `public_html/index.php` و `.htaccess` (اگر مسیر `petyar_core` را تغییر داده‌اید)
3. پوشه‌های کد را جایگزین کنید: `petyar_core/{app,bootstrap,config,database,resources,routes,bin,cron,VERSION}` و فایل‌های `public_html_files/` را در `public_html/` بازنویسی کنید.
4. محتوای کش را پاک کنید (اگر وجود دارد): `petyar_core/storage/cache/*` و `petyar_core/storage/app/sessions/*`.
5. مطمئن شوید `petyar_core/storage/documents` با دسترسی نوشتن (0750/0755) وجود دارد.

## ۳. اجرای مهاجرت‌ها (مهم)

بدون این مرحله، جدول‌های جدید (مثل `pet_documents` در `0.3.0`) ساخته نمی‌شوند و صفحه‌ها خطا می‌دهند.

از **cPanel → Cron Jobs** یک اجرای یک‌بارهٔ دستی بسازید (یا اگر SSH دارید، مستقیم اجرا کنید):

```bash
/usr/local/bin/php -q /home/USER/petyar_core/bin/console migrate
```

خروجی نمونه:

```
migrate completed — applied=1, pending_before=1, role/permission defaults re-seeded
```

- فقط مهاجرت‌های جدید اجرا می‌شوند (جدول `migrations` تکراری اجرا نمی‌کند).
- `EssentialSeeder` هم اجرا می‌شود و نقش/مجوز/تنظیمات پیش‌فرض جدید را اضافه می‌کند؛ تکراری نمی‌سازد.
- برای دیدن وضعیت: `php /home/USER/petyar_core/bin/console migrate:status`
- پس از اجرا، آن Cron Job دستی را حذف کنید.

## ۴. بررسی سلامت

1. `https://YOUR-DOMAIN/login` — ورود مدیر.
2. داشبورد، تقویم، یک رزرو آزمایشی و لغو آن.
3. پرونده یک حیوان → کارت «مدارک پزشکی» → بارگذاری یک PDF کوچک و دانلود آن.
4. `php /home/USER/petyar_core/bin/console cron:run` یک‌بار دستی و بررسی `storage/logs/cron.log`.
5. `petyar_core/bin/console version` باید نسخه جدید را نشان دهد.

## ۵. بازگشت (Rollback)

اگر مشکلی پیش آمد: فایل‌های نسخه قبلی را برگردانید، سپس پشتیبان دیتابیس را بازگردانید (`BACKUP_RESTORE.md`). توجه: بازگرداندن کامل، رکوردهای ساخته‌شده بعد از ارتقا را از دست می‌دهد.
