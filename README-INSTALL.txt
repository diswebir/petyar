پتیار (Petyar) — بسته نصب cPanel نسخه 0.4.0
================================================

نصب در ۵ دقیقه، بدون SSH و ترمینال:

۱) فایل ZIP را در File Manager هاست، یک سطح بالاتر از public_html آپلود و Extract کنید.
   (مثلاً در /home/USERNAME/)

۲) محتویات پوشه public_html_files را (شامل .htaccess مخفی — گزینه Show Hidden Files)
   داخل public_html کپی کنید. پوشه petyar_core همان‌جا (بالاتر از public_html) می‌ماند.

۳) در cPanel یک MySQL Database + User بسازید و آن‌ها را وصل کنید (ALL PRIVILEGES).
   نسخه PHP دامنه را روی 8.2 یا 8.3 بگذارید.

۴) مرورگر را باز کنید:  https://your-domain.com/
   — ویزارد نصب خودکار باز می‌شود.

۵) توکن نصب را از فایل petyar_core/storage/app/install.token بخوانید و وارد کنید،
   سپس ۸ گام ویزارد (محیط، دیتابیس، جداول، حساب مدیر، تنظیمات کلینیک، بررسی، پایان)
   را طی کنید. بعد از پایان، /install قفل می‌شود.

راهنمای کامل: guides/CPANEL-INSTALLATION-QUICK.md