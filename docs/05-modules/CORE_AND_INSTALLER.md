# طراحی ماژول هسته مشترک، فایل‌ها، اعلان‌ها و نصب‌کننده (`MOD-12`)

**شناسه سند:** `DOC-MOD-012` | **نیازمندی‌ها:** `FR-030`, `FR-031`, `FR-032`, `FR-033` | **فاز:** `P04`, `P08`, `P13`, `P14`, `P20` | **جداول مالک:** `uploaded_files`, `notifications`, `cache`, `cache_locks`, `migrations`

## ۱. سرویس ذخیره‌سازی امن فایل (`PrivateStorageService` — `FR-030`)
- تمام فایل‌های خصوصی در `petyar_core/storage/app/private/{category}/{Y}/{m}/{uuid}.{ext}` ذخیره می‌شوند (نام فایل اصلی کاربر هرگز در مسیر دیسک استفاده نمی‌شود).
- اعتبارسنجی سه‌لایه:
  1. بررسی پسوند مجاز (لیست سفید از `settings`).
  2. بررسی MIME واقعی با `finfo_file` (جلوگیری از آپلود `.php` با پسوند `.jpg`).
  3. بررسی حجم ≤ سقف مجاز + جلوگیری از Double Extension مخرب (مانند `shell.php.jpg`) و پردازش مجدد تصاویر (Re-encode با GD در صورت نیاز برای حذف EXIF/Payload).
- **مسیر دانلود امن:** `GET /files/private/{uuid}` → Middleware `auth` + `PrivateFilePolicy::download($user, $file)` بر اساس `owner_type`/`owner_id` (مثال: تصویر حیوان فقط برای مالک، پزشک مجاز و مدیر) → هدرهای `X-Content-Type-Options: nosniff`، `Cache-Control: private, max-age=3600` و `Content-Disposition: inline/attachment` با نام پاک‌سازی‌شده.
- فایل‌های عمومی برندینگ (لوگو، Favicon، تصویر ورود) فقط توسط مدیر، با همان اعتبارسنجی سه‌لایه (فقط تصاویر Raster امن؛ **SVG ممنوع** برای جلوگیری از Stored XSS!) در `public/branding/` ذخیره می‌شوند.

## ۲. سرویس تولید کد یکتای داخلی (`SequenceCodeGenerator`)
تولید کدهای خوانا و بدون تداخل:
- مشتری: `{CUS}-{JALALI_YEAR}-{00001}`
- حیوان: `{PET}-{JALALI_YEAR}-{00001}`
- نوبت: `{APT}-{JALALI_YEAR}-{000001}`
- پزشک: `DOC-{0001}`
با استفاده از `cache_locks` / ردیف قفل‌شده درون تراکنش تا در درخواست‌های هم‌زمان کد تکراری تولید نشود.

## ۳. سرویس اعلان‌های درون‌سامانه‌ای (`NotificationService` — `FR-031`)
- `notify(userId, type, title, body, actionUrl?, severity='info')`
- `markAsRead(notification, user)` و `markAllAsRead(user)`
- `unreadCount(user)` (نمایش روی آیکون زنگ Header).
- Interface `ExternalNotificationChannel` (برای توسعه آتی SMS/Email بدون تغییر سرویس‌های دامنه).

## ۴. نصب‌کننده تحت وب ۸ مرحله‌ای (`Installer` — `FR-032`)
جزئیات کامل هر ۸ گام در `docs/08-deployment/WEB_INSTALLER.md` مستند شده است. مکانیزم قفل دوگانه:
1. پیش از نصب: نیاز به فایل/توکن `petyar_core/storage/app/install.token` (که کاربر در گام ۱ یا هنگام Extract بسته تولید/مشاهده می‌کند) تا شخص ثالث نتواند در حین آپلود، نصب را به نام خود تمام کند.
2. پس از گام ۸: نوشتن `petyar_core/storage/app/installed.lock` + حذف `install.token` + تغییر `APP_INSTALLED=true` در `.env`. Middleware سراسری `EnsureNotInstalled` تمام درخواست‌های `/install*` را با `404` مسدود می‌کند و `EnsureInstalled` تا قبل از نصب، مسیر `/` را به `/install` هدایت می‌نماید.
