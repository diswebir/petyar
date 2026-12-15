# طراحی نصب‌کننده تحت وب ۸ مرحله‌ای (Web Installer)

**شناسه سند:** `DOC-DEP-003` | **نیازمندی:** `FR-032` | **فاز:** `P20`

## ۱. امنیت پیش و پس از نصب
- **پیش از نصب:** تمام درخواست‌های `/install/*` نیازمند تأیید توکن یک‌بارمصرف موجود در `petyar_core/storage/app/install.token` هستند (ثبت در نشست PHP پس از گام ۱). فایل `install.token` در محیط خارج از وب قرار دارد؛ بنابراین تنها مالک cPanel می‌تواند آن را بخواند. همچنین Rate Limit (حداکثر ۵ تلاش اشتباه در ۱۵ دقیقه) روی فرم توکن اعمال می‌شود.
- **پس از نصب:** در گام ۸، فایل `petyar_core/storage/app/installed.lock` (حاوی timestamp و نسخه نصب) ایجاد، `install.token` حذف و `APP_INSTALLED=true` نوشته می‌شود. Middleware `EnsureNotInstalled` تمام مسیرهای `/install*` را با `404 Not Found` مسدود می‌کند.

## ۲. جزئیات ۸ گام
| گام | مسیر | عملیات Backend | شرط عبور |
|---|---|---|---|
| **۱. خوشامد** | `GET/POST /install` | نمایش نسخه، پیش‌نیازها و بررسی `install.token` | تطابق کامل (`hash_equals`) |
| **۲. بررسی محیط** | `GET /install/environment` | چک نسخه PHP، افزونه‌های اجباری، نسخه MySQL/MariaDB (پس از گام ۳ نیز تأیید می‌شود)، قابل نوشتن بودن `storage/`, `bootstrap/cache/`, `public/branding/`، فضای دیسک، `upload_max_filesize`, `max_execution_time`, `memory_limit`، وضعیت HTTPS، و نبود دسترسی مستقیم وب به `.env` | تمام موارد اجباری سبز |
| **۳. تنظیم دیتابیس** | `GET/POST /install/database` | دریافت Host/Port/DB/User/Pass، تست اتصال PDO، بررسی موتور InnoDB و نسخه MySQL/MariaDB، نوشتن امن `.env` با تولید `APP_KEY` تصادفی ۲۵۶بیتی (بدون افشای رمز در HTML) | اتصال موفق + InnoDB فعال |
| **۴. نصب دیتابیس** | `GET/POST /install/migrate` | بررسی `SHOW TABLES`؛ اگر `> 0` باشد الزام عبارت تأیید صریح (و عدم پاک‌سازی بدون تأیید)؛ اجرای Migrationها به‌صورت دسته‌ای (AJAX Chunked) + `EssentialSeeder` | ۰ خطا، ثبت ۴۲ جدول |
| **۵. حساب مدیر** | `GET/POST /install/admin` | دریافت نام، موبایل، نام کاربری (اختیاری)، ایمیل (اختیاری)، رمز عبور (حداقل ۱۰ کاراکتر با حروف+عدد) و تکرار؛ ساخت `users` + نقش `admin` (بدون رمز ثابت/پیش‌فرض) | اعتبارسنجی موفق |
| **۶. تنظیمات اولیه** | `GET/POST /install/settings` | نام مجموعه، نام برند، تلفن، نشانی، منطقه زمانی (`Asia/Tehran`)، رنگ اصلی، آپلود اختیاری لوگو | اعتبارسنجی موفق |
| **۷. بررسی نهایی** | `GET /install/verify` | بررسی مجدد اتصال DB، وجود تمام ۴۲ جدول، نقش‌ها/مجوزها، وجود حداقل ۱ مدیر، نوشتن/حذف فایل تست در `storage/app/private` و `backups`، و `APP_DEBUG=false` | ۱۰۰٪ سبز |
| **۸. اتمام و قفل** | `GET/POST /install/finish` | ساخت `installed.lock`، حذف `install.token`، پاک‌سازی کش، نمایش دستور دقیق Cron Job با مسیر واقعی سرور، و دکمه «ورود به سامانه» | وجود `installed.lock` |
