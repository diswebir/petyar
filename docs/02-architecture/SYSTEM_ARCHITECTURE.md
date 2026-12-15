# SYSTEM ARCHITECTURE — معماری سیستم

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. نمای کلان

```mermaid
flowchart TB
  subgraph Client["مرورگر کاربر (فارسی/RTL)"]
    UI["Templates + Tailwind + Alpine/JS\nJalaliDatePicker, Charts"]
  end

  subgraph Web["لایه ورودی وب"]
    HT[".htaccess → public/index.php"]
    R["Router + Middleware\n(Auth, Permission, CSRF, Audit)"]
  end

  subgraph Modules["لایه ماژول‌های دامنه (Service API)"]
    AUTH[Auth/Access]
    SET[Settings/Branding]
    CUST[Customers]
    PETS[Pets]
    DOC[Doctors]
    SCHED[Scheduling/Calendar]
    BOOK[Booking/Availability]
    MED[Medical]
    DASH[Dashboard]
    AUDIT[Audit]
    REP[Reports]
    BK[Backup]
    INST[Installer]
  end

  subgraph Data["لایه داده و زیرساخت"]
    REPO["Repositories + PDO"]
    DB[(MySQL/MariaDB InnoDB)]
    FS["storage/ (uploads, backups, cache, logs)"]
    CRON["cron/*.php (Cron cPanel)"]
  end

  UI --> HT --> R --> AUTH & SET & CUST & PETS & DOC & SCHED & BOOK & MED & DASH & AUDIT & REP & BK & INST
  Modules --> REPO --> DB
  BOOK --> FS
  BK --> FS
  CRON --> BOOK & BK & AUDIT
```

## 2. لایه‌ها و قواعد وابستگی

| لایه | مسئولیت | مجاز به استفاده از | ممنوع |
|---|---|---|---|
| **Presentation (Views/Templates + JS)** | نمایش، فرم، تعامل | DTOهای آماده از Controller، helpers | منطق تجاری، Query مستقیم |
| **HTTP (Router/Middleware/Controllers)** | مسیریابی، احراز هویت، مجوز، CSRF، ورودی/خروجی | Service ماژول‌ها | Query دیتابیس مستقیم (بجز موارد استثنای مستند) |
| **Application Services** | قواعد تجاری، تراکنش، هماهنگی، رویدادها | Repositoryها، Serviceهای ماژول‌های مجاز | دسترسی به Request/Response خام در منطق |
| **Repositories** | Query، قفل، نقشه‌برداری | PDO، قواعد Scope | منطق تجاری پیچیده |
| **Core** | Config، Session، Csrf، View، Migrator، JalaliDate، Upload | — | وابستگی به ماژول دامنه |

**قاعده:** جهت وابستگی همیشه از Presentation به Core/Data است؛ ماژول‌های دامنه فقط از طریق Service API ماژول‌های پایین‌دست خود استفاده می‌کنند (گراف در `MODULE_ARCHITECTURE.md`).

## 3. چرخه یک درخواست

```text
Request → public/index.php
  → bootstrap (config, timezone, error handler, session, autoload)
  → Router::match
  → Middleware pipeline:
       InstallerGuard → AuthGuard → PermissionGuard → CsrfGuard → AuditWrite
  → Controller (اعتبارسنجی ورودی → فراخوانی Service → تولید View/JSON)
  → Response (HTML/Redirect/JSON/File)
```

- خطاها به `ErrorHandler` مرکزی می‌رسند: در Production صفحه فارسی عمومی + ثبت در `error_logs`؛ در Development جزئیات فنی برای توسعه‌دهنده.
- همه پاسخ‌های HTML با Layout نقش مربوطه و `dir="rtl" lang="fa"` رندر می‌شوند.

## 4. جریان داده کلیدی: رزرو

```mermaid
sequenceDiagram
  participant C as مشتری
  participant UI as صفحه رزرو
  participant B as BookingController/Service
  participant AE as AvailabilityEngine
  participant DB as MySQL
  C->>UI: انتخاب پزشک/تاریخ شمسی
  UI->>B: GET /api/slots?doctor&date
  B->>AE: slots(...)
  AE->>DB: schedules/holidays/leaves/appointments
  AE-->>B: فهرست اسلات آزاد + علت بسته بودن
  B-->>UI: JSON
  C->>UI: تأیید اسلات
  UI->>B: POST /customer/bookings (CSRF)
  B->>DB: BEGIN
  B->>DB: SELECT ... FOR UPDATE (slot_locks doctor+date)
  B->>DB: بازخوانی نوبت‌های فعال روز و بررسی هم‌پوشانی [start, effective_end)
  B->>DB: INSERT appointment + history
  B->>DB: COMMIT (یا ROLLBACK و SlotUnavailable)
  B-->>UI: نتیجه/خطای فارسی
```

## 5. امنیت در معماری

- **احراز هویت:** Session؛ همه مسیرها به‌جز `/login` و `/install/*` پشت `AuthGuard`.
- **مجوز:** `PermissionGuard` + Policy/Scope در Repository؛ `Authorizer::can()` deny-by-default.
- **ورودی:** Validator مرکزی + CSRF Token برای همه POST/PUT/DELETE.
- **خروجی:** `e()` اجباری در View؛ JSON با `json_encode` و هدر صحیح.
- **فایل:** خارج از وب‌روت یا `.htaccess` محافظ + Endpoint دانلود با مجوز و Audit.
- **خطا:** عدم نمایش Stack Trace در Production.

## 6. رخدادهای دامنه (Domain Events)

پس از Commit تراکنش پردازش می‌شوند (In-process، بدون Queue خارجی):

| رویداد | ناشر | مصرف‌کننده | اثر |
|---|---|---|---|
| `AppointmentCreated` | Booking | Audit، Dashboard cache | ثبت لاگ، ابطال کش |
| `AppointmentStatusChanged` | Booking | Audit، Dashboard | ثبت history/لاگ |
| `AppointmentCompleted` | Medical/Visit | Pets، Dashboard، Audit | `visit_status` حیوان، شاخص‌ها |
| `PetVisited` | Pets | Customer dashboard | اعلان/داده داشبورد |
| `SettingsChanged` | Settings | Audit، Branding cache | ابطال کش |
| `BackupCompleted` / `BackupFailed` | Backup | Audit | وضعیت و پیام |
| `UnauthorizedAccessAttempt` | Auth | Audit | ثبت امنیتی |

## 7. کش

- **Settings:** کش فایل (`storage/cache/settings.php`) با ابطال روی `SettingsChanged`.
- **Availability:** کش کوتاه‌مدت اختیاری (≤ ۶۰ ثانیه) با ابطال روی تغییر نوبت/برنامه/تعطیلات/مرخصی — هرگز مبنای نهایی ثبت نیست.
- **Dashboard:** کش کوتاه‌مدت اختیاری با ابطال روی رویدادهای نوبت/ویزیت.
- در نبود Redis، کش فایل کافی است؛ قواعد صحت بر سرعت مقدم است.

## 8. زمان‌بندی (Cron)

| اسکریپت | پیشنهاد بازه | وظیفه |
|---|---|---|
| `cron/backup.php` | هر ساعت (خود تصمیم می‌گیرد اجرا کند) | بکاپ طبق سیاست روزانه/هفتگی/ماهانه، هرس قدیمی‌ها، ارسال اختیاری |
| `cron/expire.php` | هر ۱۵ دقیقه | انقضای Pending، آزادسازی ظرفیت |
| `cron/cleanup.php` | روزانه | نگهداری لاگ‌ها، پاک‌سازی Sessionهای قدیمی و فایل‌های موقت |

هر اسکریپت: قفل انحصاری فایل، مسیر CLI-only (یا محافظت وب)، لاگ اجرا، خروج با کد وضعیت.

## 9. استقرار

- **بسته ZIP** شامل `public_html`-سازگار با ساختار: `index.php` و `.htaccess` در `public/`؛ در استقرار روی هاست، یا کل پروژه در `public_html` با `.htaccess` محافظ مسیرهای داخلی، یا `public/` به داکیومنت‌روت نگاشت می‌شود (راهنما در `CPANEL_INSTALLATION.md`).
- **پوشه‌های خصوصی** (`app/`, `config/`, `storage/`, `database/`, `docs/`, `vendor/`) با `.htaccess` `Deny from all` محافظت می‌شوند (Apache/LiteSpeed) و در صورت پشتیبانی، خارج از document root قرار می‌گیرند.
- **نصب:** `/install` → ساخت `config/config.php` → مایگریشن → حساب مدیر → قفل.
- **بدون SSH:** هیچ مرحله‌ای از نصب/ارتقا نیازمند ترمینال نیست؛ ارتقا از طریق جایگزینی فایل‌ها + صفحه/اسکریپت مایگریشن وب.

## 10. محدودیت‌ها و مرزهای معماری

- بدون Microservice، بدون Queue Broker، بدون WebSocket، بدون Redis اجباری.
- بدون ORM سنگین: Repositoryهای صریح و تست‌پذیر.
- بدون SPA: صفحات سرور-رندر + JS سبک.
- بدون وب‌سایت عمومی.

## 11. نقشه مستندات مرتبط

`TECHNOLOGY_STACK.md`، `MODULE_ARCHITECTURE.md`، `PROJECT_STRUCTURE.md`، `PERMISSION_MATRIX.md`، `ERROR_HANDLING.md`، `ARCHITECTURE_DECISIONS.md`، `docs/03-database/*`، `docs/05-modules/*`.
