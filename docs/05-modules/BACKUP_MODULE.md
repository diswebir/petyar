# طراحی ماژول پشتیبان‌گیری و پیام‌رسان (`MOD-11` — Backup & Integrations)

**شناسه سند:** `DOC-MOD-011` | **نیازمندی‌ها:** `FR-027` | **فاز:** `P18` | **جداول مالک:** `backup_records`, `backup_deliveries`

## ۱. اجزای ماژول
- **`PurePhpSqlDumper`:** تولید فایل SQL کامل بدون `exec()`/`mysqldump` با PDO و دسته‌های `500` ردیفی (درج `SET FOREIGN_KEY_CHECKS=0` و صرف‌نظر از داده‌های موقت `sessions`, `cache`, `cache_locks` ضمن حفظ ساختارشان).
- **`BackupArchiveBuilder`:** استفاده از `ZipArchive` برای تجمیع `database.sql`، `manifest.json` (نسخه برنامه، تاریخ UTC، چک‌سام هر فایل، اجزای شامل‌شده)، `storage/app/private/` (در صورت انتخاب: تصاویر حیوانات، مدارک، فایل‌های آپلودشده)، `public/branding/` و تنظیمات غیرمحرمانه/رمزنگاری‌شده.
- **`AesGcmFileEncryptor` (`ADR-010`):** رمزنگاری قطعه‌ای (`1MB`) با `AES-256-GCM`، `salt` ۳۲ بایتی، `PBKDF2-HMAC-SHA256` (`100,000` تکرار) و هدر `PTYRENC1`. قابلیت رمزگشایی و تأیید Auth Tag پیش از بازیابی.
- **`BackupIntegrityChecker`:** محاسبه و تطبیق `SHA-256` و بررسی خوانا بودن آرشیو ZIP و وجود `manifest.json`.
- **`BackupRetentionService`:** پس از هر بکاپ موفق، نسخه‌های قدیمی‌تر از `backup.retention_count` (به‌جز `pre_restore`های ۲۴ ساعت اخیر) را `pruned` (حذف فایل فیزیکی + ثبت در رکورد) می‌کند.
- **`RestoreService`:**
  1. الزام وارد کردن مجدد رمز عبور مدیر و عبارت تأیید صریح.
  2. بررسی `SHA-256` (و در صورت `.enc` بودن، دریافت/بررسی کلید بازیابی و رمزگشایی).
  3. فعال‌سازی `Maintenance Mode`.
  4. گرفتن بکاپ ایمنی خودکار `pre_restore`.
  5. اجرای SQL به‌صورت جریانی (Statement-by-Statement) و بازگردانی فایل‌های خصوصی (جایگزینی اتمیک با پوشه موقت).
  6. پاک‌سازی Cache و خروج از Maintenance Mode + ثبت در `activity_logs` (`backup`).
  7. در صورت خطا: بازگردانی خودکار از `pre_restore` و گزارش خطا.

## ۲. اتصال Telegram Bot و Bale Bot
- **Telegram:** `POST https://api.telegram.org/bot{token}/sendDocument` (سقف فایل استاندارد: `50MB`).
- **Bale:** `POST https://tapi.bale.ai/bot{token}/sendDocument` (سقف فایل: `50MB`؛ قابل تنظیم در `backup.messenger_max_bytes`).
- **دکمه تست اتصال:** فراخوانی `getMe` و ارسال یک پیام متنی تست کوتاه به `chat_id` بدون افشای توکن در پاسخ یا لاگ.
- **قوانین امنیتی سخت‌گیرانه:**
  - ارسال فایل رمزنگاری‌نشده **مطلقاً ممنوع** است (`BR-040`).
  - کلید بازیابی **هرگز** در کپشن یا پیام بعدی تلگرام/بله ارسال نمی‌شود.
  - اگر حجم فایل رمزنگاری‌شده > سقف باشد، وضعیت `skipped_size_limit` ثبت، نسخه محلی حفظ و اعلان به مدیر ارسال می‌شود.
  - توکن ربات در UI به شکل `••••••••1234` ماسک می‌شود و در `settings` با `Crypt::encryptString` ذخیره می‌گردد.

## ۳. زمان‌بندی بدون SSH (cPanel Cron Jobs)
- فرمان استاندارد در cPanel → Cron Jobs (هر ۵ دقیقه یا هر ۱ دقیقه):
  `/usr/local/bin/php /home/USER/petyar_core/artisan schedule:run >/dev/null 2>&1`
- دستور `petyar:backup-scheduled` با قفل `withoutOverlapping()` بررسی می‌کند آیا طبق `backup.schedule_frequency` و `backup.schedule_time` (به وقت `Asia/Tehran`) موعد اجرا رسیده است یا خیر.
- ذخیره آخرین زمان اجرای موفق Cron در `settings` (`system.last_cron_run_at`) تا در داشبورد و صفحه بکاپ، اگر بیش از ۱۵ دقیقه از آخرین اجرای Cron گذشته باشد، هشدار «Cron فعال نیست» نمایش داده شود.
- **شفافیت درباره Pseudo-Cron:** اگر هاستی Cron نداشته باشد، صرفاً مستند می‌شود که اجرای وابسته به بازدید کاربر قابل اتکا نیست و معادل Cron واقعی اعلام نمی‌شود.
