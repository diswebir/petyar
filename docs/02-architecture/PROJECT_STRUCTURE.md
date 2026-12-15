# Project Structure — ساختار پروژه (برنامه‌ریزی‌شده)

این ساختار **هدف‌گذاری‌شده** است و در فاز P04 ایجاد می‌شود. در PLAN هیچ فایل کد محصولی ساخته نمی‌شود.

## 1. ساختار ریشه

```
petyar/
├── MASTER_PROMPT.md
├── AGENTS.md
├── PROJECT_STATE.md
├── HANDOFF.md
├── CHANGELOG.md
├── README.md
├── docs/                      # مستندات برنامه‌ریزی (همین مخزن)
├── app/                       # کد برنامه Laravel
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Providers/
│   └── Modules/
│       ├── Core/
│       ├── Auth/
│       ├── Settings/
│       ├── Monitoring/
│       ├── Customer/
│       ├── Doctor/
│       ├── Scheduling/
│       ├── Pet/
│       ├── Booking/
│       ├── Medical/
│       ├── Dashboard/
│       ├── Reporting/
│       ├── Backup/
│       └── Installer/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── schema/
├── public/
│   ├── index.php
│   └── assets/                # CSS/JS/فونت/آیکون پیش‌ساخته
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── components/
│   │   ├── admin/
│   │   ├── doctor/
│   │   ├── customer/
│   │   └── install/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   ├── admin.php
│   ├── doctor.php
│   ├── customer.php
│   └── install.php
├── storage/
│   ├── app/
│   │   ├── private/           # آپلودها و بکاپ‌ها (خارج از دسترس وب)
│   │   └── public/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Unit/
│   ├── Feature/
│   ├── Integration/
│   └── E2E/
├── vendor/                    # از پیش آماده در بسته ZIP
├── dist/                      # بسته‌های انتشار
│   └── Veterinary-Management-v1.0.0-cPanel.zip
├── .env.example
├── composer.json
├── package.json
└── phpunit.xml
```

## 2. نگاشت ساختار به فازها

| مسیر | فاز ایجادکننده |
|---|---|
| `docs/` | P00–P03 (همین حالا) |
| زیرساخت Laravel، `app/Modules/Core` | P04 |
| `Auth`, `Installer` پایه | P04–P05 |
| `Settings`, `Monitoring` | P06 |
| `Customer`, `Pet`, `Doctor` | P07–P09 |
| `Scheduling`, `Booking`, `Medical` | P10–P12 |
| پنل‌ها و `Dashboard`, `Reporting` | P13–P17 |
| `Backup` و `dist/` | P18, P20 |

## 3. قواعد نام‌گذاری

- کلاس‌ها/فایل‌ها: PascalCase انگلیسی معنادار. جدول‌ها: snake_case جمع انگلیسی (`appointments`, `medical_records`).
- کلیدهای مجوز: `resource.action` (مثل `customer.view`).
- مسیرها: پیشوند نقش (`/admin/...`, `/doctor/...`, `/customer/...`).
- متن‌های قابل نمایش: فارسی در فایل‌های زبان `lang/fa/`.
