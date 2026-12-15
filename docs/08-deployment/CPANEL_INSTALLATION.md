# cPanel Installation — راهنمای نصب روی هاست اشتراکی cPanel (بدون SSH)

> مخاطب: کاربر غیربرنامه‌نویس. همه گام‌ها از طریق مرورگر و پنل cPanel انجام می‌شود.

## گام ۱ — دریافت بسته
- فایل `Veterinary-Management-v1.0.0-cPanel.zip` را از پوشه `dist/` دریافت کنید.

## گام ۲ — ایجاد دیتابیس در cPanel
1. وارد cPanel → بخش **MySQL Databases** شوید.
2. یک Database جدید بسازید (مثلاً `petyar_db`).
3. یک User جدید بسازید و رمز قوی تعیین کنید.
4. کاربر را به دیتابیس با **ALL PRIVILEGES** اضافه کنید.
5. نام کامل Database/User/Host را یادداشت کنید (cPanel معمولاً پیشوند حساب را اضافه می‌کند، مثل `user_petyar_db`).

## گام ۳ — آپلود و استخراج بسته
1. cPanel → **File Manager** → وارد مسیر موردنظر شوید (پوشه خانه یا `public_html`).
2. فایل ZIP را با **Upload** آپلود کنید.
3. روی فایل راست‌کلیک → **Extract** → استخراج در پوشه هدف.
4. ساختار خروجی باید شامل پوشه‌های کد و پوشه `public` باشد (طبق ساختار بسته).

## گام ۴ — تنظیم Document Root یا مسیر عمومی
- حالت A (توصیه‌شده): در cPanel → **Domains/Subdomains**، Document Root دامنه را روی پوشه `.../petyar/public` قرار دهید.
- حالت B (اگر تغییر Document Root ممکن نیست): محتوای پوشه `public` بسته (شامل `index.php`, `assets/`, `.htaccess`) را در `public_html` قرار دهید و مسیر کد خصوصی را در `index.php` تنظیم کنید (راهنمای داخل فایل تنظیمات نمونه).

## گام ۵ — اجرای Web Installer
1. در مرورگر آدرس `https://YOUR-DOMAIN/install` را باز کنید.
2. مراحل: Welcome → Environment Check → Database Config → Database Installation → Admin Account → Initial Settings → Verification → Complete.
3. در گام Database اطلاعات گام ۲ را وارد کنید و «تست اتصال» بزنید.
4. حساب مدیر را با رمز قوی بسازید.

## گام ۶ — قفل شدن نصب و ورود
- پس از تکمیل، Installer قفل می‌شود.
- به `/login` هدایت می‌شوید؛ با حساب مدیر وارد شوید.

## گام ۷ — تنظیم Cron (اختیاری/اختصاصی)
- cPanel → **Cron Jobs** → افزودن دستور نمونه از `CRON_CONFIGURATION.md`.
- برای بکاپ خودکار، انقضای نوبت‌های Pending و پاکسازی لاگ ضروری است.

## گام ۸ — تنظیمات پس از نصب
- تنظیمات کلینیک، ساعات کاری، تعطیلات، برند (White Label)، انواع حیوانات/نژادها، پزشکان.
- بررسی دسترسی پوشه‌ها در صورت خطای «writable».

## عیب‌یابی سریع
- خطای اتصال دیتابیس: نام کامل User/Database با پیشوند cPanel، دسترسی ALL PRIVILEGES.
- خطای 500: بررسی `storage/logs` و پیکربندی `.env` (مسیر خصوصی).
- خطای writable: تنظیم مجوز پوشه‌های `storage/` و `bootstrap/cache/`.
- خطای 404 در `/install`: بررسی Document Root و فایل `.htaccess`.
