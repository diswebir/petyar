# Test Environment — محیط تست

## 1. پیش‌نیازهای محیط توسعه/تست

| جزء | حداقل | یادداشت |
|---|---|---|
| PHP | 8.3 (یا 8.2 برای مسیر جایگزین) | افزونه‌های PDO, mbstring, openssl, zip, gd, fileinfo, intl |
| Composer | 2.x | فقط در توسعه/ساخت بسته؛ روی هاست اجرا نمی‌شود |
| Node | 20+ | فقط برای build دارایی‌ها و Playwright؛ روی هاست لازم نیست |
| دیتابیس | MySQL 8 / MariaDB 10.6+ یا SQLite برای تست‌های سریع | InnoDB |
| مرورگر | Chromium (Playwright) | UI/E2E/Responsive |

## 2. پیکربندی تست

- `phpunit.xml` با متغیرهای `APP_ENV=testing`, `DB_CONNECTION` تست، `CACHE_DRIVER=array`, `SESSION_DRIVER=array`.
- تست‌های دیتابیس با `RefreshDatabase` یا تراکنش.
- تست‌های هم‌زمانی نیازمند اتصال واقعی MySQL (نه SQLite in-memory) برای قفل ردیف.

## 3. ساختار پوشه تست (هدف)

```
tests/
├── Unit/             # JalaliDate، AvailabilityEngine، LimitGuard، StateMachine
├── Feature/          # Auth، Customer، Pet، Booking، Medical، Panels
├── Integration/      # Migration، Backup/Restore، Reports
├── Concurrency/      # BookingConcurrencyTest
├── E2E/              # Playwright (خارج از PHPUnit)
└── Fixtures/         # داده‌های پایه
```

## 4. محیط شبیه‌سازی نصب (برای TEST-INSTALL-001)

- پوشه تازه روی PHP 8.3 + MySQL خالی (مثلاً Docker در توسعه؛ روی هاست واقعی: cPanel).
- آپلود/استخراج ZIP و اجرای `/install` در مرورگر.
- **تفاوت با هاست واقعی cPanel**: محدودیت‌های واقعی (open_basedir، disable_functions، سقف resources، نسخه دقیق MySQL) در محیط شبیه‌سازی کامل نیست؛ لذا تا اجرای واقعی، سازگاری «شبیه‌سازی‌شده» و نه VERIFIED اعلام می‌شود.

## 5. وضعیت فعلی سندباکس (زمان PLAN)

- در سندباکس فعلی PHP/Composer/MySQL نصب نیست؛ بنابراین هیچ تست اجرایی در PLAN اجرا نشده و همه تست‌های کد `NOT_RUN` هستند. این محدودیت در `RISK_REGISTER` (R-11) و `PROJECT_STATE` ثبت شده است.
