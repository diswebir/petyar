# Phase Requirements — P20: Installer & Production Release

## نیازمندی‌های تحت پوشش (خلاصه)
- `NFR-01`
- `NFR-02`
- `NFR-21`
- `NFR-03`

## نگاشت تسک → نیازمندی
| Task ID | عنوان | نیازمندی‌ها |
|---|---|---|
| `P20-T001` | InstallationManager: وضعیت نصب، قفل و مراحل مجاز | NFR-21 |
| `P20-T002` | Web Installer- Step1 Welcome + Step2 Environment Check | NFR-01، NFR-02 |
| `P20-T003` | Web Installer - Step3 Database Configuration + تست اتصال | NFR-02 |
| `P20-T004` | Web Installer - Step4 Database Installation (Migration) + بررسی داده موجود | NFR-02، NFR-21 |
| `P20-T005` | Web Installer - Step5 Admin Account + Step6 Initial Settings | NFR-21 |
| `P20-T006` | Web Installer - Step7 Verification و Step8 Complete + قفل‌کردن نصب | NFR-21 |
| `P20-T007` | آماده‌سازی Production: تنظیمات امن، حذف Debug و بهینه‌سازی config/route/view cache | NFR-09، NFR-25 |
| `P20-T008` | ساخت بسته ZIP نهایی (Veterinary-Management-v1.0.0-cPanel.zip) و تست نصب پاک | NFR-02 |
| `P20-T009` | مستندات نصب cPanel، به‌روزرسانی، عیب‌یابی و یادداشت انتشار | NFR-16 |
