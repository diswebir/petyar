# PROJECT STRUCTURE — ساختار پروژه و قواعد نام‌گذاری

نسخه: 1.0 (PLAN) — تاریخ: 2026-12-15

## 1. ساختار دایرکتوری‌ها (هدف فاز P04)

```text
petyar/
├── public/                      # Document Root (تنها مسیر عمومی)
│   ├── index.php                # Front Controller
│   ├── .htaccess                # Rewrite + محافظت
│   └── assets/
│       ├── css/app.css          # خروجی Build (با hash نسخه)
│       ├── js/app.js
│       ├── fonts/Vazirmatn-*.woff2
│       ├── icons/               # SVGهای Lucide منتخب
│       └── vendor/              # ApexCharts محلی
│
├── app/
│   ├── bootstrap.php
│   ├── Core/
│   │   ├── Router.php, Request.php, Response.php, Config.php, Session.php,
│   │   ├── Csrf.php, View.php, Database.php, Transaction.php, Migrator.php,
│   │   ├── JalaliDate.php, UploadService.php, ErrorHandler.php, InstallerLock.php
│   │   ├── Middleware/ (Auth, Permission, Csrf, InstallerGuard, AuditWrite)
│   │   └── Exceptions/
│   └── Modules/
│       ├── Auth/      (Controllers, Services, Repositories, Policies, Views, Seeders)
│       ├── Audit/
│       ├── Settings/
│       ├── Customers/
│       ├── Pets/
│       ├── Doctors/
│       ├── Scheduling/
│       ├── Booking/
│       ├── Medical/
│       ├── Dashboard/
│       ├── Reports/
│       ├── Backup/
│       └── Installer/
│
├── config/
│   ├── config.example.php       # نمونه بدون اطلاعات حساس
│   └── config.php               # تولید نصب‌کننده (gitignore)
│
├── database/
│   ├── migrations/              # 0001_*.php ... به ترتیب عددی
│   └── seeders/
│
├── resources/
│   ├── assets/                  # ورودی Tailwind و JS (فقط توسعه)
│   │   ├── css/app.css
│   │   └── js/app.js, js/modules/*.js
│   └── views/
│       ├── layouts/ (app, auth, admin, doctor, customer, error, print)
│       └── components/ (alert, button, badge, modal, ...)
│
├── storage/                     # خارج از وب‌روت یا محافظت‌شده
│   ├── app/uploads/{pets,documents,brand}
│   ├── backups/
│   ├── cache/
│   ├── logs/
│   ├── sessions/
│   └── install.lock
│
├── cron/
│   ├── backup.php
│   ├── expire.php
│   └── cleanup.php
│
├── tests/                       # فقط محیط توسعه (از بسته Production حذف)
│   ├── Unit/ Feature/ Integration/ Concurrency/ Security/ e2e/
│   ├── Factories/
│   ├── TestCase.php
│   └── bootstrap.php
│
├── docs/                        # مستندات پروژه (از بسته Production حذف/تفکیک)
├── dist/                        # بسته‌های انتشار
├── scripts/                     # اسکریپت‌های build/release (فقط توسعه)
├── vendor/                      # وابستگی PHP (dev؛ در بسته انتشار بسته‌بندی‌شده)
├── composer.json
├── package.json
├── phpunit.xml
├── .htaccess (root محافظ در حالت استقرار کل پروژه در public_html)
└── README.md
```

## 2. قواعد نام‌گذاری

| موضوع | قاعده | مثال |
|---|---|---|
| جدول | snake_case جمع انگلیسی | `appointments`, `medical_entries` |
| ستون | snake_case انگلیسی | `doctor_id`, `effective_end_at` |
| کلید اصلی | `id` | `BIGINT UNSIGNED AUTO_INCREMENT` |
| کلید خارجی | `{singular}_id` | `customer_id` |
| کلاس | PascalCase | `BookingService` |
| متد/متغیر | camelCase | `assertCanBook()` |
| ثابت | UPPER_SNAKE | `STATUS_CONFIRMED` |
| فایل کلاس | هم‌نام کلاس | `BookingService.php` |
| فایل View | snake_case | `appointments/show.php` |
| مسیرها | kebab-case، جمع | `/admin/customers/{id}/appointments` |
| نام مجوز | `{module}.{resource}.{action}` یا `{resource}.{action}` | `customers.view`, `appointments.approve`, `settings.edit` |
| رویداد | PascalCase گذشته | `AppointmentCreated` |
| مایگریشن | `NNNN_verb_noun.php` | `0018_create_appointments_tables.php` |
| متغیر CSS | `--color-{name}` | `--color-primary` |

## 3. قواعد مسیردهی (Routing)

- پنل‌ها با پیشوند نقش: `/admin/*`, `/doctor/*`, `/customer/*`.
- `/` → در حالت عادی → `/login` (یا داشبورد نقش اگر وارد شده باشد).
- `/login`, `POST /logout`, `/install/*` عمومی/نصب.
- APIهای داخلی JSON با پیشوند `/api/` و همان Middlewareهای احراز هویت/مجوز.
- شناسه‌ها در مسیر: `{id}` عددی؛ اعتبارسنجی و کنترل مالکیت در Policy.
- متدها: GET خواندن، POST ایجاد/اکشن، PUT/PATCH به‌روزرسانی (یا POST با `_method` برای سازگاری فرم)، DELETE حذف/بایگانی.

## 4. قواعد فایل‌ها و امنیت ساختار

- تنها `public/` در معرض وب است.
- `.htaccess` ریشه در استقرار درون `public_html` مسیرهای `app/`, `config/`, `storage/`, `database/`, `resources/`, `tests/`, `docs/`, `vendor/`, `cron/` را مسدود می‌کند.
- `.gitignore` شامل: `config/config.php`, `storage/*` (جز `.gitkeep`), `vendor/` (اختیاری)، `node_modules/`, `dist/*.zip` (اختیاری).
- فایل‌های بسته Production در P20 از طریق allowlist ساخته می‌شوند (نه حذف تصادفی).

## 5. تنظیمات Build و تست (فقط توسعه)

- `npm run build` → Tailwind CLI + esbuild → `public/assets/*` با نسخه‌گذاری.
- `composer install` در توسعه؛ در بسته انتشار `vendor/` از پیش موجود است.
- `vendor/bin/phpunit` → Unit/Feature/Integration/Concurrency.
- `npx playwright test` → E2E و Responsive.

## 6. نگاشت به مستندات

- جزئیات ماژول‌ها: `MODULE_ARCHITECTURE.md`
- لایه‌ها و جریان: `SYSTEM_ARCHITECTURE.md`
- قواعد خطا: `ERROR_HANDLING.md`
- تصمیم‌ها: `ARCHITECTURE_DECISIONS.md`
