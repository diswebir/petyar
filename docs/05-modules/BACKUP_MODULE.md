# ماژول پشتیبان‌گیری و بازیابی (Backup & Restore Module)

- **کد ماژول:** `Backup`
- **فازها:** P18 (هسته + UI + Cron + پیام‌رسان)، P16 (مشاهده لاگ بکاپ)، P19 (تست بازیابی)
- **مالکیت داده:** `backup_records`, `backup_logs`
- **وابستگی:** Settings, Auth, UploadService, Core (Logger)

## 1. هدف و دامنه

- پشتیبان‌گیری کامل/انتخابی: Database + Uploaded Files + Pet Images + Documents + Required Settings؛ نسخه‌بندی، سلامت (SHA-256)، رمزگذاری (FR-027).
- بازیابی کنترل‌شده با تأیید صریح + پشتیبان ایمنی خودکار.
- زمان‌بندی روزانه/هفتگی/ماهانه، نگهداشت نسخه‌ها و هرس.
- ارسال به پیام‌رسان (Telegram/Bale) به‌صورت رمزگذاری‌شده؛ **کلید بازیابی جدا از فایل** ارسال می‌شود و درون فایل/همراه آن نیست.
- اجرای Cron روی هاست بدون SSH (cPanel Cron).

## 2. فرمت آرشیو و رمزگذاری

| بخش | توضیح |
|---|---|
| نام فایل | `backup_{type}_{YYYYMMDD-HHMMSS}.zip` |
| محتوا | `database.sql` (dump کامل با CREATE/DROP مناسب)، `files/uploads/...`، `files/documents/...`، `files/pet_photos/...`، `manifest.json` (version, created_at, sections, row counts, app_version, sha256 files) |
| رمزگذاری | AES-256-GCM روی آرشیو نهایی با کلید مشتق‌شده از **Recovery Key** (`HKDF`/`PBKDF2` + salt و nonce ذخیره‌شده در header رمزنگاری‌شده)؛ خروجی `.enc` یا zip رمزگذاری‌شده `backup_....zip.enc` |
| Recovery Key | ۲۴ بایت تصادفی (Base32 خوانا، گروه‌بندی‌شده، e.g. `XXXX-XXXX-XXXX-…`)؛ تولید یک‌بار و نمایش یک‌بار به مدیر با تأکید ذخیره امن؛ ذخیره فقط hash تأییدی (اختیاری) برای اعتبارسنجی؛ **هرگز در فایل بکاپ یا لاگ نیست** |
| ارسال | فایل `.enc` در پیام پیام‌رسان؛ کلید بازیابی در پیام جداگانه/کانال امن یا از قبل نزد مدیر؛ متن پیام فقط نام/حجم/زمان/راهنما |

- در صورت غیرفعال بودن رمزگذاری (`backup.encrypt=0`، تصمیم مهندسی؛ حداکثر حجم فایل آپلود A-09/Q-09): آرشیو zip ساده (هشدار امنیتی نمایش داده می‌شود؛ پیش‌فرض روشن).
- رمزگشایی: `openssl_decrypt` با AES-256-GCM (پسوند openssl در بررسی محیط نصب‌کننده الزامی است — R-03/R-18).

## 3. Service API

```php
BackupService::run(string $type = 'manual', array $sections = [], ?User $actor = null): BackupRecord
BackupService::schedule(): void               // تعیین نوع (daily/weekly/monthly) بر اساس زمان اجرا
BackupService::purge(): array                 // هرس نسخه‌ها طبق retention
BackupService::verify(int $backupId): BackupHealth
RestoreService::restore(int $backupId, string $confirmation, User $actor): RestoreReport
EncryptionService::encryptArchive(string $path, string $recoveryKey): string
EncryptionService::decryptArchive(string $path, string $recoveryKey): string
RecoveryKeyService::generate(): string  // یک‌بار نمایش
MessengerSender::send(BackupRecord $rec, string $provider): DeliveryResult
MessengerSender::testConnection(string $provider): TestResult
```

## 4. قواعد دامنه

1. **اجرای هم‌زمان ممنوع:** قفل فایل `storage/backups/.lock` با `flock(LOCK_EX|LOCK_NB)`؛ درخواست دوم → پیام «بکاپ دیگری در حال اجراست» (TEST-BACKUP-002).
2. **مراحل اجرا:** ثبت رکورد `running` → ساخت dump با `mysqldump` در صورت وجود یا Dumper PHP داخلی (PDO-based، fallback بدون نیاز به exec) → کپی فایل‌ها → manifest → zip → sha256 → رمزگذاری → ذخیره در `storage/backups/` → به‌روزرسانی رکورد `completed` (حجم، checksum، مسیر) → ارسال پیام‌رسان (اختیاری) → هرس.
3. **دسترسی فایل بکاپ:** خارج از وب‌روت؛ دانلود فقط از Endpoint مدیریتی با Policy + Audit (`backup.download`).
4. **بازیابی:** اعتبارسنجی وجود/سلامت/checksum → تأیید صریح (تایپ `clinic_name` یا عبارت `RESTORE`) → بکاپ ایمنی خودکار پیش از تغییر → import دیتابیس (با پشتیبان موقت) → بازگردانی فایل‌ها → پاک‌سازی کش → گزارش نتیجه `{restored_sections, rows, files, warnings}` → Audit. شکست در میانه: تلاش برای بازگردانی بکاپ ایمنی و گزارش خطا (TEST-BACKUP-003..005).
5. **زمان‌بندی:** `cron/backup.php` (پیش‌فرض هر ۱۵ دقیقه یا ساعتی؛ سرویس بر اساس `backup.schedule_times` تصمیم می‌گیرد و از ثبت تکراری همان روز جلوگیری می‌کند với کلید idempotency `(type, date)`). پیشنهاد cPanel: `*/15 * * * *` — اجرای `schedule()` نوع را تعیین می‌کند.
6. **Retention:** `retention_daily/weekly/monthly`؛ هرس فقط پس از موفقیت بکاپ جدید؛ حذف منطقی رکورد (`status=deleted`) + حذف فایل.
7. **ارسال‌کننده:** Telegram (`https://api.telegram.org/bot<token>/sendDocument`) و Bale (`https://tapi.bale.ai/bot<token>/sendDocument`) با cURL و timeout؛ خطای شبکه → ثبت `backup_logs(failed)` ولی **نسخه محلی حفظ می‌شود**. در صورت بزرگ بودن فایل (> حد مجاز پیام‌رسان، تنظیم‌پذیر ~45MB) پیام راهنما/ارسال لینک محلی/عدم ارسال. توکن‌ها ماسک در UI/لاگ.
8. **تست اتصال:** endpoint امنیتی سبک (`getMe`/sendMessage تست) بدون افشای توکن؛ نتیجه به سرور مدیریتی برمی‌گردد.
9. **Dumper PHP fallback:** در صورت نبود `mysqldump` یا `exec` غیرفعال، `SchemaDumper` با SHOW CREATE TABLE + SELECT بATCHی داده‌ها + پشتیبانی از رویدادها/ترریگرها (در صورت وجود)؛ محدودیت‌ها در `KNOWN_LIMITATIONS` ثبت.
10. **صحت و اعتبار:** SHA-256 هر فایل، بازبینی zip با `ZipArchive::open` و `CHECKCONS`، تعداد ردیف در manifest، تست بازیابی در P19 (TEST-QA-002، TEST-BACKUP-003).

## 5. رویدادها

`backup.started`, `backup.completed`, `backup.failed`, `backup.restored`, `backup.purged`, `backup.sent`, `backup.send_failed`.

## 6. صفحات مرتبط

ADM-BAK-001/002/003/004، ADM-MON-001 (تب Backup)، ADM-REP-002 (گزارش backup_status).

## 7. تست‌های طراحی‌شده

TEST-BACKUP-001 (دیتابیس/فایل)، TEST-BACKUP-002 (قفل هم‌زمان)، TEST-BACKUP-003 (بازیابی کامل)، TEST-BACKUP-004 (تأیید/مجوز)، TEST-BACKUP-005 (پشتیبان ایمنی)، TEST-BACKUP-006 (نوع طبق سیاست)، TEST-BACKUP-007 (نگهداشت/هرس)، TEST-BACKUP-008 (Cron قفل‌دار)، TEST-BACKUP-009 (رمزگذاری/رمزگشایی)، TEST-BACKUP-010 (شکست ارسال)، TEST-BACKUP-011 (ماسک توکن/تست اتصال)؛ TEST-QA-002 (سناریو UI)، TEST-RELEASE-001 (نصب روی محیط پاک).

## 8. ریسک‌ها و تصمیم‌های باز

- R-18 (نبود openssl/zip یا exec در هاست): چک پیش‌نیاز در نصب‌کننده + fallback Dumper.
- R-19 (فایل بزرگ/Timeout): batch dump، زمان‌بندی شبانه، هشدار حجم.
- R-20 (امنیت کلید بازیابی): نمایش یک‌بار، ذخیره‌نشدن؛ راهنمای کاربر در `CPANEL_INSTALLATION`/`BACKUP_RESTORE`.
- A-08/Q-08 (Cron هاست)، A-09/Q-09 (محدودیت فضا/آپلود) و رمزگذاری پیش‌فرض روشن (تصمیم مهندسی برای تأیید).
