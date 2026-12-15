# معماری سیستم (System Architecture) — پتیار (Petyar)

**شناسه سند:** `DOC-ARC-001` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

## ۱. مقایسه گزینه‌های معماری
| معیار | Modular Monolith (منتخب) | Layered Monolith ساده | SPA (Vue/React) + API | Microservices |
|---|---|---|---|---|
| سازگاری با cPanel (بدون SSH/Node) | عالی (یک اپلیکیشن + Asset کامپایل‌شده) | عالی | متوسط (پیکربندی CORS/Routing/Auth پیچیده‌تر) | نامناسب (نیاز به چند سرویس/Docker) |
| قابلیت نگهداری و جداسازی ماژول‌ها | بالا (پوشه‌بندی `app/Modules/*`) | پایین در ۲۰ فاز | بالا | بالا ولی سربار سنگین |
| مصرف منابع هاست اشتراکی | پایین | پایین | متوسط | بسیار بالا |
| سرعت توسعه و تست‌پذیری TDD | عالی (تراکنش‌های ACID واحد) | متوسط | متوسط (دوباره‌کاری Validation/State) | پایین |
| هزینه استقرار برای کاربر غیرفنی | بسیار پایین (یک ZIP) | بسیار پایین | متوسط | غیرممکن روی cPanel |

**انتخاب نهایی:** **Modular Monolith** مبتنی بر الگوی **MVC + Service Layer + Policy + FormRequest** در یک برنامه واحد Laravel (`ADR-001`).

---

## ۲. نمای کلان معماری (High-Level Diagram)
```mermaid
flowchart TB
    U[مرورگر کاربر - فارسی/RTL] -->|HTTPS| WEB[Apache / LiteSpeed - public_html/]
    WEB -->|index.php| MW[Middleware Pipeline: InstallLock, SecurityHeaders, Session, CSRF, Auth, IpWhitelist, Role/Permission]
    MW -->|مهمان| AUTH[Login Controller / Blade]
    MW -->|احراز هویت‌شده| ADM[Admin Panel /admin]
    MW -->|احراز هویت‌شده| DOC[Doctor Panel /doctor]
    MW -->|احراز هویت‌شده| CUS[Customer Panel /customer]
    MW -->|دانلود امن| FILE[Private File Controller]

    ADM --> SVC[Application Service Layer - 12 Modules]
    DOC --> SVC
    CUS --> SVC
    FILE --> SVC

    SVC --> POL[Gates & Policies - RBAC + Ownership]
    SVC --> DB[(MySQL 8 / MariaDB 10.6 - InnoDB)]
    SVC --> STG[(Private Storage - petyar_core/storage)]
    SVC -.->|HTTPS اختیاری| BOT[Telegram / Bale Bot API]

    CRON[cPanel Cron Job: schedule:run] --> SVC
```

---

## ۳. لایه‌های معماری در هر ماژول
1. **HTTP / Presentation Layer:** `Controllers` (بسیار لاغر)، `FormRequests` (اعتبارسنجی ورودی)، `Resources/ViewModels` (فرمت‌دهی تاریخ شمسی و داده‌های نمایشی)، `Blade Views + Alpine.js` (صفر منطق تجاری).
2. **Authorization Layer:** `Middleware`های مسیر (`auth`, `active`, `must_change_password`, `permission:...`, `admin_ip_whitelist`) + `Policies` (کنترل مالکیت و قواعد اختصاص پزشک) با سیاست `Default-Deny`.
3. **Application / Service Layer:** کلاس‌های متمرکز منطق تجاری (مثلاً `AvailabilityEngine`, `BookingService`, `RecurringBookingService`, `PetService`, `VisitCompletionService`, `BackupService`). تمام تراکنش‌های `DB::transaction(...)` و قفل‌های `SELECT ... FOR UPDATE` **منحصراً** در این لایه اجرا می‌شوند.
4. **Domain / Data Layer:** `Eloquent Models`، `Enums` (وضعیت‌های نوبت، وضعیت ویزیت، نقش‌ها، کانال‌های لاگ)، `Value Objects` و `Query/Report Builders` بهینه‌سازی‌شده (بدون N+1).
5. **Infrastructure Layer:** `ActivityLogger`، `AuditLogger`، `SettingsRepository` (با Cache دیتابیسی)، `JalaliDateService`، `PrivateStorageService`، `PurePhpSqlDumper`، `AesGcmFileEncryptor`، `MessengerClient`، `Pdf/Xlsx/Csv Exporter`.

---

## ۴. معماری استقرار دوپوشه‌ای در cPanel
برای رعایت کامل اصل امنیتی «نگهداری فایل‌های حساس خارج از مسیر عمومی وب»:
```text
/home/cpaneluser/
├── petyar_core/           <-- خارج از وب (غیرقابل دسترس از مرورگر)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── lang/
│   ├── resources/
│   ├── routes/
│   ├── storage/           <-- uploads/private, backups, logs, framework, app/installed.lock
│   ├── vendor/            <-- پیش‌نصب‌شده (--no-dev)
│   ├── artisan
│   └── .env               <-- تولیدشده توسط Web Installer (مجوز 0600)
│
└── public_html/           <-- ریشه وب (Document Root)
    ├── .htaccess          <-- Rewrite به index.php + هدرهای امنیتی + مسدودسازی dotfiles
    ├── index.php          <-- اشاره به ../petyar_core/vendor و ../petyar_core/bootstrap/app.php
    ├── build/             <-- CSS/JS کامپایل‌شده Vite
    ├── fonts/             <-- Vazirmatn WOFF2 (Self-Hosted)
    ├── images/            <-- تصاویر پیش‌فرض و فایل‌های برندینگ عمومی (لوگو/Favicon/پس‌زمینه ورود)
    └── robots.txt         <-- Disallow: /
```
> **نکته کلیدی درباره `storage:link`:** از `symlink()` استفاده **نمی‌شود** زیرا در برخی هاست‌های cPanel غیرفعال است. فایل‌های عمومی برندینگ (لوگو/Favicon/تصویر ورود) مستقیماً با نام کنترل‌شده و پس از اعتبارسنجی در `public_html/branding/` ذخیره می‌شوند و فایل‌های خصوصی (تصاویر حیوانات، شناسنامه، بیمه، مدارک پزشکی، بکاپ) در `petyar_core/storage/app/private/` نگهداری و از طریق کنترلر امن سرو می‌شوند.

---

## ۵. مدیریت هم‌زمانی و نشست بدون Redis/Worker
- **Session Driver:** `database` (جدول `sessions`) — امن، بدون مشکل دسترسی پوشه فایل در cPanel، قابل ابطال فوری هنگام غیرفعال‌سازی کاربر.
- **Cache & Rate Limit Driver:** `database` (جداول `cache`, `cache_locks`).
- **Queue Driver:** `sync` برای عملیات سریع؛ عملیات سنگین (بکاپ، ارسال تلگرام/بله، انقضای نوبت، پاک‌سازی لاگ) از طریق **cPanel Cron Job** (`php artisan schedule:run`) و به‌صورت Chunked اجرا می‌شوند.
- **Concurrency Locking:** قفل ردیفی InnoDB روی `doctor_booking_locks` (برای رزرو) و `customers` (برای سقف حیوان ویزیت‌نشده) درون `DB::transaction` با retry کنترل‌شده روی Deadlock (`3` بار).
