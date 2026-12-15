# System Architecture — معماری سیستم

## 1. نمای کلی

معماری منتخب: **Modular Monolith** بر پایه Laravel (MVC + Service Layer) با دیتابیس MySQL/MariaDB (InnoDB) و Frontend رندرشده سمت سرور (Blade) + Alpine.js + Tailwind پیش‌ساخته. ساختار به‌گونه‌ای است که هر دامنه در یک ماژول مستقل با مرزهای روشن قرار می‌گیرد و ارتباط ماژول‌ها از طریق Serviceها و Eventها انجام می‌شود.

```
                    ┌──────────────────────────┐
                    │        Browser           │
                    │  (RTL / Persian UI)      │
                    └────────────┬─────────────┘
                                 │ HTTPS
                    ┌────────────▼─────────────┐
                    │   public/index.php       │
                    │  (Document Root: public) │
                    └────────────┬─────────────┘
                                 │
                    ┌────────────▼─────────────┐
                    │  HTTP Kernel / Router    │
                    │  Middleware: auth, role, │
                    │  permission, csrf, locale│
                    └────────────┬─────────────┘
                                 │
        ┌────────────────────────┼────────────────────────┐
        │                        │                        │
┌───────▼───────┐        ┌───────▼───────┐        ┌───────▼───────┐
│  Admin Panel  │        │ Doctor Panel  │        │ Customer Panel│
│  Controllers  │        │  Controllers  │        │  Controllers  │
└───────┬───────┘        └───────┬───────┘        └───────┬───────┘
        └────────────────────────┼────────────────────────┘
                                 │
                    ┌────────────▼─────────────┐
                    │    Application Services   │
                    │ (Domain Modules - below)  │
                    └────────────┬─────────────┘
                                 │
                    ┌────────────▼─────────────┐
                    │  Repositories / Eloquent  │
                    │  Models + Query Builders  │
                    └────────────┬─────────────┘
                                 │
                    ┌────────────▼─────────────┐
                    │   MySQL / MariaDB (InnoDB)│
                    └──────────────────────────┘
```

## 2. لایه‌ها

| لایه | مسئولیت | ممنوعیت |
|---|---|---|
| Presentation (Blade/Views + Components) | نمایش، فرم، اعتبارسنجی سمت کلاینت، تعامل Alpine | منطق کسب‌وکار، کوئری دیتابیس |
| HTTP (Controllers + Form Requests) | دریافت درخواست، احراز مجوز، فراخوانی Service، بازگرداندن پاسخ | محاسبات دامنه‌ای پیچیده |
| Application Service | هماهنگی Use Case، تراکنش، Event | دسترسی مستقیم به Request/View |
| Domain (Services/Rules/ValueObjects) | قوانین کسب‌وکار (Availability، State Machine، سقف ویزیت‌نشده) | وابستگی به HTTP |
| Data (Models/Repositories/Migrations) | دسترسی داده، تراکنش، قیدها | قوانین نمایش |
| Cross-cutting | Logging, Audit, Authorization, Settings, Errors | — |

## 3. ماژول‌ها (Modular Monolith)

هر ماژول یک namespace مستقل با Controller/Service/Model/Policy/Request/View دارد. فهرست کامل و وابستگی‌ها در `MODULE_ARCHITECTURE.md`.

| ماژول | مسئولیت اصلی |
|---|---|
| Core | Bootstrap، پیکربندی، Session، Locale، ابزارهای مشترک |
| Auth | ورود/خروج، نشست، نقش‌ها و مجوزها |
| Settings | تنظیمات مرکزی و White Label |
| Customer | CRM مشتریان |
| Pet | حیوانات، انواع/نژادها، شناسنامه، بیمه، وضعیت ویزیت |
| Doctor | پروفایل پزشک، برنامه کاری، اختصاص مشتری |
| Scheduling | ساعات کاری، شیفت، تعطیلات، مرخصی، استثناها |
| Booking | Availability Engine، نوبت‌ها، State Machine، رزرو دوره‌ای، محدودیت‌ها |
| Medical | پرونده پزشکی Append-Only، ویزیت‌ها، بیماری، حساسیت، واکسیناسیون |
| Dashboard | شاخص‌های مدیریتی/پزشک/مشتری |
| Monitoring | Activity/Audit/Error/Booking/Backup Logs |
| Reporting | گزارش‌ها و خروجی‌ها |
| Backup | بکاپ دستی/خودکار، رمزنگاری، پیام‌رسان، بازیابی |
| Installer | Web Installer و Migration در مرورگر |

## 4. جریان یک درخواست (نمونه: رزرو نوبت)

1. مشتری روی «رزرو» کلیک می‌کند → `POST /customer/bookings` با Form Request.
2. Middleware `auth` + `can:booking.create` + کنترل مالکیت حیوان.
3. `BookingService::create()` درون `DB::transaction`:
   - قفل ردیف پزشک/روز (`SELECT ... FOR UPDATE`) یا استفاده از قید یکتایی مؤثر.
   - فراخوانی `AvailabilityEngine::isSlotFree()` با بازه + استراحت.
   - اعمال `BookingLimitGuard` (محدودیت‌های سمت سرور).
   - Snapshot مدت/استراحت، ایجاد نوبت، ثبت رویداد Activity Log.
4. پاسخ موفق (JSON/Redirect) با نوبت Pending و پیام فارسی.

## 5. استراتژی هم‌زمانی و تراکنش

- همه تراکنش‌های رزرو در `REPEATABLE READ`/`READ COMMITTED` با قفل صریح ردیف انجام می‌شوند.
- برای جلوگیری از Double Booking از ترکیب زیر استفاده می‌شود:
  - قفل ردیف (`SELECT ... FOR UPDATE`) روی رکورد پزشک-روز یا یک ردیف قفل مجازی (`booking_locks`).
  - قید یکتایی جزئی روی کلید مؤثر اسلات (`appointments.slot_key` یکتا برای نوبت‌های فعال).
  - کنترل مجدد داخل تراکنش پس از قفل.
- خطای تداخل به‌صورت استثنای دامنه (`SlotUnavailableException`) به پیام کاربر ترجمه می‌شود.

## 6. امنیت معماری

- Document Root روی `public/`؛ فایل‌های خصوصی در `storage/` و `app/` خارج از دسترس وب.
- فایل‌های آپلودی و بکاپ‌ها در `storage/app/private` و تنها از طریق Controller با احراز مجوز ارائه می‌شوند.
- تمام تغییر داده از طریق HTTP متد غیر GET با CSRF.
- مجوزها در Policy/Middleware سرور؛ UI فقط پنهان‌کننده است.

## 7. استقرار (cPanel)

| جزء | محل استقرار |
|---|---|
| کد برنامه | پوشه‌ای خارج از `public_html` (پیشنهاد) یا `public_html` با Document Root روی `public` |
| Public Assets | `public/assets/...` پیش‌ساخته |
| Storage | `storage/` نوشتنی |
| `.env` | تولیدشده توسط Installer در مسیر غیرعمومی |
| Installer | `/install` فقط تا قبل از قفل‌شدن |

جزئیات در `docs/08-deployment/CPANEL_INSTALLATION.md`.

## 8. تصمیم‌های معماری

همه تصمیم‌های مهم (انتخاب استک، هم‌زمانی، ساختار ماژول، استراتژی تاریخ، بکاپ) در `ARCHITECTURE_DECISIONS.md` با قالب ADR ثبت شده‌اند.
