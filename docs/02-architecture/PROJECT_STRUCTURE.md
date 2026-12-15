# ساختار پروژه (Project Structure)

**شناسه سند:** `DOC-ARC-004` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

> **توجه:** در وضعیت فعلی (`MODE = PLAN`) تنها فایل‌های ریشه و پوشه `docs/` ایجاد شده‌اند. پوشه‌های سورس‌کد (`app/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`, `tests/`, `scripts/`, `dist/`) از فاز `P04` به بعد ایجاد می‌شوند.

```text
petyar/
├── MASTER_PROMPT.md            # مرجع اصلی نیازمندی‌ها و قوانین
├── AGENTS.md                   # پروتکل همکاری Agentها
├── README.md                   # معرفی پروژه و راهنمای سریع
├── PROJECT_STATE.md            # وضعیت لحظه‌ای پیشرفت و شمارنده‌ها
├── CHANGELOG.md                # تاریخچه تغییرات
├── HANDOFF.md                  # گزارش انتقال کار بین جلسات/Agentها
├── .env.example                # الگوی متغیرهای محیطی (فاقد راز)
├── .gitignore
├── artisan
├── composer.json / composer.lock
├── package.json / package-lock.json
├── vite.config.js
├── tailwind.config.js
├── phpunit.xml
├── playwright.config.ts
│
├── app/
│   ├── Console/Commands/       # ExpirePendingAppointments, RunScheduledBackup, PruneLogs
│   ├── Modules/
│   │   ├── Auth/
│   │   ├── Backup/
│   │   ├── Booking/
│   │   ├── Core/
│   │   ├── Customers/
│   │   ├── Doctors/
│   │   ├── Installer/
│   │   ├── Medical/
│   │   ├── Monitoring/
│   │   ├── Pets/
│   │   ├── Reporting/
│   │   ├── Scheduling/
│   │   └── Settings/
│   └── Providers/
│
├── bootstrap/
├── config/                     # app, auth, database, session, cache, logging, petyar
├── database/
│   ├── factories/              # فقط برای تست (حذف در dist)
│   ├── migrations/             # دسته‌بندی‌شده با تاریخ/ترتیب دقیق
│   └── seeders/                # EssentialSeeder (نقش‌ها، مجوزها، تنظیمات، انواع/نژاد پایه، انواع مراجعه)
│
├── docs/                       # تمام مستندات Markdown (حذف در dist)
├── lang/fa/                    # ترجمه‌ها، پیام‌های اعتبارسنجی، وضعیت‌ها
├── public/                     # محتویات public_html در cPanel
│   ├── .htaccess
│   ├── index.php
│   ├── robots.txt
│   ├── build/                  # خروجی Vite
│   ├── fonts/                  # Vazirmatn WOFF2
│   ├── images/
│   └── branding/               # لوگو، Favicon، تصویر ورود White Label
│
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js
│   │   ├── components/         # jalali-picker.js, jalali-calendar.js, pet-modal.js, charts.js
│   │   └── utils/              # persian-digits.js, jalali.js
│   └── views/
│       ├── components/         # کامپوننت‌های Blade سیستم طراحی
│       ├── layouts/            # guest.blade.php, app.blade.php, print.blade.php, installer.blade.php
│       ├── auth/
│       ├── errors/
│       ├── installer/
│       ├── admin/
│       ├── doctor/
│       ├── customer/
│       └── pdf/                # قالب‌های mPDF فارسی/RTL
│
├── routes/
│   ├── web.php                 # ریشه / و ورود/خروج/فایل خصوصی
│   ├── admin.php               # /admin/*
│   ├── doctor.php              # /doctor/*
│   ├── customer.php            # /customer/*
│   ├── installer.php           # /install/*
│   └── console.php             # Scheduleها
│
├── scripts/
│   └── build-cpanel-zip.sh     # ساخت بسته انتشار dist/Veterinary-Management-v1.0.0-cPanel.zip
│
├── storage/
│   ├── app/
│   │   ├── private/            # pets/, passports/, insurances/, documents/, medical/
│   │   ├── backups/            # فایل‌های بکاپ و pre_restore/
│   │   └── .htaccess           # Deny from all
│   ├── framework/
│   └── logs/
│
├── tests/                      # Unit, Feature, Integration, Concurrency, E2E (حذف در dist)
└── dist/                       # خروجی ZIP نهایی (در .gitignore مگر نسخه release)
```
