# اهداف فاز `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)

**شناسه فاز:** `P20` | **وضعیت:** `NOT_STARTED`

## ۱. هدف کلان فاز

پیاده‌سازی Web Installer ۸ مرحله‌ای امن، اسکریپت بیلد نهایی `dist/Veterinary-Management-v1.0.0-cPanel.zip` (بدون dev/secrets/فونت اضافی)، تست نصب پاک بدون SSH و تست بازیابی، و تحویل نسخه انتشار.

## ۲. اهداف قابل اندازه‌گیری به تفکیک تسک

1. **P20-T001 — پیاده‌سازی گام ۱ و ۲ Web Installer (خوشامد + توکن نصب + بررسی محیط):** ساخت مسیرهای `/install` (با چک `install.token` + Rate Limit) و `/install/environment` (چک PHP، ۱۴ افزونه، مجوز پوشه، دیسک، آپلود، Timeout، HTTPS و امنیت `.env`).
2. **P20-T002 — پیاده‌سازی گام ۳ Web Installer (تنظیم دیتابیس، تست اتصال و نوشتن `.env`):** دریافت Host/Port/DB/User/Pass، تست اتصال PDO، بررسی نسخه MySQL/MariaDB و InnoDB، تولید `APP_KEY` تصادفی و نوشتن امن `.env` (مجوز `0600`).
3. **P20-T003 — پیاده‌سازی گام ۴ Web Installer (Migration دسته‌ای AJAX و محافظت DB غیرخالی):** اجرای دسته‌ای ۱۳ فایل Migration + `EssentialSeeder` از طریق AJAX (ایمن در برابر `max_execution_time=30s`) با توقف و الزام تأیید صریح در صورت غیرخالی بودن دیتابیس.
4. **P20-T004 — پیاده‌سازی گام ۵ و ۶ Web Installer (حساب مدیر بدون رمز ثابت + تنظیمات اولیه):** ساخت حساب مدیر اولیه با رمز قوی واردشده توسط کاربر (≥ ۱۰ کاراکتر با حرف و عدد؛ بدون رمز پیش‌فرض) و تنظیم نام کلینیک، برند، رنگ، منطقه زمانی و لوگو.
5. **P20-T005 — پیاده‌سازی گام ۷ و ۸ Web Installer (بررسی نهایی، قفل `installed.lock` و حذف توکن):** بررسی نهایی سلامت DB/۴۲ جدول/مدیر/ذخیره‌سازی/`APP_DEBUG=false`، ساخت `installed.lock`، حذف `install.token`، تنظیم `APP_INSTALLED=true` و نمایش دستور دقیق Cron.
6. **P20-T006 — تکمیل اسکریپت بیلد و تولید `dist/Veterinary-Management-v1.0.0-cPanel.zip`:** ساخت اسکریپت کامل تولید بسته Production: `composer install --no-dev --optimize-autoloader --classmap-authoritative`، `npm run build`، هرس فونت‌های غیرضروری `mPDF`، تولید ساختار دوپوشه‌ای، تولید `install.token` تصادفی، حذف `tests/`/`docs/`/`.git`/`.env`/لاگ‌ها، درج `VERSION.txt`، `MANIFEST.sha256` و راهنماهای فارسی.
7. **P20-T007 — تست نصب روی محیط پاک شبیه‌سازی‌شده cPanel (بدون SSH و `exec`):** استخراج `dist/Veterinary-Management-v1.0.0-cPanel.zip` در دایرکتوری کاملاً پاک با `petyar_core/` بیرون وب، `disable_functions` فعال و DB خالی؛ طی کردن تمام ۸ گام از مرورگر (Playwright) بدون هیچ دستور ترمینال.
8. **P20-T008 — تست بکاپ و بازیابی روی محیط تازه‌نصب‌شده:** گرفتن بکاپ رمزنگاری‌شده روی نسخه نصب‌شده از ZIP، تغییر داده‌ها، اجرای بازیابی از `ADM-19` و تأیید بازگشت کامل.
9. **P20-T009 — نهایی‌سازی مستندات انتشار، `RELEASE_NOTES.md` و `RELEASE_CHECKLIST.md`:** ثبت نام دقیق فایل ZIP، حجم واقعی، `SHA-256`، نسخه دقیق PHP/Laravel، وضعیت صادقانه cPanel (`SIMULATED_ONLY` یا `VERIFIED`) و تیک زدن ۲۱ بند `RELEASE_CHECKLIST.md`.
10. **P20-T010 — به‌روزرسانی نهایی `PROJECT_STATE.md`، `HANDOFF.md` و تحویل نسخه `v1.0.0`:** همگام‌سازی نهایی وضعیت پروژه (`200/200` یا ثبت دقیق هر انحراف مصوب)، ماتریس ردیابی و ارائه گزارش تحویل نهایی به کارفرما.

## ۳. شاخص کلیدی موفقیت (KPI خروج از فاز)

- تکمیل و عبور از DoD برای تمام `10` تسک اتمیک (`100%`).
- عبور موفق تمام `30` تست طراحی‌شده (`0` شکست، `0` رگرسیون).
- انطباق کامل با محدودیت‌های cPanel، سیاست `Default-Deny`، تاریخ شمسی/میلادی و قوانین `AGENTS.md`.
- ثبت شواهد واقعی اجرا و به‌روزرسانی `PROJECT_STATE.md`، `HANDOFF.md` و `REQUIREMENTS_TRACEABILITY.md`.
