# Project State

> این فایل منبع مرکزی وضعیت واقعی پروژه **پتیار (Petyar)** است و مطابق بخش ۳۰ `MASTER_PROMPT.md` نگهداری می‌شود.

## Project Information

- **Project Name:** پتیار (Petyar) — سامانه جامع مدیریت کلینیک دامپزشکی و پت‌شاپ
- **Current Version:** `0.3.0` (فاز ۳: Reschedule و پوشش گردش‌کارها — نسخه هدف انتشار نهایی: `v1.0.0`)
- **Last Updated:** `2026-12-27` — UTC
- **Execution Mode:** `MODE = IMPLEMENT` (MVP عمودی ساخته شده؛ جزئیات در بخش «به‌روزرسانی اجرایی MVP» پایین)
- **Architecture Status:** `PROPOSED` (معماری Modular Monolith با Laravel 12 / PHP 8.2+ / MySQL 8.0+ یا MariaDB 10.6+ InnoDB؛ ۱۲ تصمیم `ADR-001..ADR-012` در انتظار تأیید کارفرما)
- **Git Branch:** `arena/692e7dbf-petyar`

## به‌روزرسانی اجرایی MVP — 2026-12-27

کارفرما حالت `MODE = PLAN` را لغو و دستور ساخت مستمر تا حداقل نسخه MVP را صادر کرد. برش عمودی MVP طبق `MASTER_PROMPT.md` و مستندات `docs/` پیاده‌سازی شده است (تسک‌های `P04`–`P20` به‌صورت فیزیکی و یکجا پوشش داده شده‌اند، نه تسک‌به‌تسک):

- **پشته MVP:** PHP ≥ 8.2 خالص و بدون وابستگی خارجی (PDO) — تصمیم آگاهانه محیط اجرا: سرور cPanel مقصد PHP خام دارد و محیط توسعه این سندباکس PHP بومی نداشت؛ همان اسکیما/ماژول‌ها/RBAC و نصب‌کننده مستندشده با PDO پیاده‌سازی شد. تولید (cPanel) روی MySQL/MariaDB و توسعه/تست روی SQLite. `ADR-001..012` در `docs/02-architecture/` همچنان `PROPOSED` هستند و این تغییر پشته باید در بازبینی رسمی ثبت شود.
- **پیاده‌سازی شده:** هسته (Router/Session/Auth/CSRF/View/Validator/Jalali/Settings/ActivityLogger/FileService)، اسکیمای کامل ۳۹ جدول (MySQL + SQLite)، Seeder (۳ نقش، ۸۳ مجوز، ۲۶ تنظیم)، نصب‌کننده وب ۸ مرحله‌ای با توکن، احراز هویت با قفل تلاش ناموفق، پنل‌های مدیر/پزشک/مشتری، مشتریان و اختصاص پزشک، حیوانات (سقف ویزیت‌نشده و مجوز عبور)، انواع/نژادها، ساعات کلینیک/تعطیلات/انواع مراجعه/شیفت و مرخصی پزشک، موتور Availability و رزرو (ضد تداخل با تراکنش و قفل دیتابیس)، رزرو دوره‌ای، تکمیل ویزیت و پرونده پزشکی (یادداشت داخلی پنهان از مشتری، اصلاحیه با حسابرسی)، شناسنامه/بیمه/مدارک خصوصی، اعلان درون‌سامانه، گزارش‌ها و خروجی CSV، مانیتورینگ و لاگ حسابرسی، بکاپ PHP (ZIP/AES-256-GCM) و Cron (`scripts/cron.php`).
- **رابط کاربری:** قالب‌های PHP راست‌چین فارسی (Vazirmatn خودمیزبان)، انتخاب‌گر تاریخ جلالی، فونت‌ها و Assets در `public/`؛ شناسه‌های کد انگلیسی.
- **انتشار:** `scripts/build-cpanel-zip.sh` بسته `dist/Veterinary-Management-v{VERSION}-cPanel.zip` با چیدمان دوپوشه‌ای (`petyar_core/` بیرون ریشه وب + `public_html/`) می‌سازد و `.github/workflows/release.yml` روی تگ `v*` تست‌ها را اجرا و ZIP را خودکار به GitHub Release پیوست می‌کند.
- **تست:** `php tests/run.php` — ۵۹ بررسی صادقانه (نصب‌کننده سرتاسری تا تکمیل ویزیت، RBAC پیش‌فرض-بسته، CSRF، پنهان‌سازی یادداشت داخلی مشتری، واحدهای جلالی)؛ در این سندباکس با PHP 8.3 (php-wasm) اجرا و **۵۹/۵۹ پاس** شد. CI با PHP بومی دوباره اجرا می‌کند. ۶۰۰ تست طراحی‌شده `NOT_RUN` باقی می‌مانند.
- **محدودیت‌های شناخته‌شده MVP:** اسکیما ۳۹ جدول (بدون `cache`/`migrations` الگوی Laravel)، بازیابی بکاپ یک‌کلیکه نیست (دستی روی سرور)، بکاپ زمان‌بندی‌شده بدون رمز است (Cron کلید را نمی‌داند)، ارسال تلگرام/بله و خروجی Excel/PDF در MVP نیست، تست هم‌زمانی واقعی (دو درخواست هم‌زمان) اضافه نشده است.

## به‌روزرسانی فاز ۲ — 2026-12-27 (نسخه `0.2.0`)

- **بکاپ کامل:** راستی‌آزمایی از پنل + بازیابی امن با `scripts/restore.php` (تأیید صریح، بکاپ ایمنی خودکار، پشتیبانی رمزنگاری AES-256-GCM و فایل‌های خصوصی). رد کلید بازیابی اشتباه و ستون‌های تولیدشده هنگام Replay مدیریت می‌شوند.
- **پیام‌رسان‌ها:** تحویل خودکار بکاپ به تلگرام/بله با سقف حجم، ماسک مقصد و ثبت در `backup_deliveries`؛ تلاش ناموفق تحویل هرگز بکاپ را شکست نمی‌دهد.
- **خروجی‌ها:** Excel ‏(`.xlsx`) برای گزارش نوبت‌ها و مشتریان بدون کتابخانه خارجی، چاپ تمیز پرونده/گزارش با استایل چاپ.
- **اصلاحات مهم یافت‌شده با تست:** الگوی Router برای `{uuid}` (دانلود فایل همیشه 404 بود)، ترتیب آرگومان `SettingsService::set` در `BackupService` و اینستالر (کلید بازیابی هرگز ذخیره نمی‌شد)، مجوز اضافی روی `/files/{uuid}`.
- **تست:** `php tests/run.php` = **۹۰ پاس / ۰ ناموفق** (فاز D: سخت‌سازی شامل قفل ورود، مالکیت فایل، ریست رمز و ابطال نشست، چرخه بکاپ/بازیابی، XLSX، قفل هم‌زمانی) و `scripts/lint.php` = **۱۰۵ فایل / ۰ خطا** (PHP 8.3 در سندباکس؛ CI روی PHP بومی تکرار می‌کند). تست‌های طراحی‌شده ۶۰۰تایی `docs/` همچنان `NOT_RUN`.
- **انتشار:** شاخه `arena/692e7dbf-petyar` و PR ‏#6؛ پس از Merge، تگ `v0.2.0` روی `main` باعث اجرای Release خودکار و پیوست `dist/Veterinary-Management-v0.2.0-cPanel.zip` می‌شود.

## به‌روزرسانی فاز ۳ — 2026-12-27 (نسخه `0.3.0`)

- **Reschedule (`P11-T010`):** تغییر زمان نوبت توسط مدیر با تراکنش و قفل مرتب دو روز، خروج خود نوبت از بلاکرها، رول‌بک کامل هنگام اسلات پر، تاریخچه/اعلان/لاگ فعالیت؛ فرم در صفحه جزئیات نوبت ادمین.
- **اصلاح مرخصی پزشک:** نگاشت مقادیر فرم (`leave/day_off/special_hours`) به منطق Availability — مرخصی حالا واقعاً اسلات‌ها را می‌بندد.
- **پوشش تست:** سوئیت Phase E با ۶۱ بررسی جدید (تعطیلات/مرخصی/نوع مراجعه، رد/عدم‌حضور/لغو، سری دوره‌ای، آرشیو/غیرفعال‌سازی/رمز، taxonomy و یادداشت، اختصاص پزشک، گزارش و لاگ، نگه‌داری بکاپ، انقضای Cron، آواتار و پرونده پزشکی) — مجموع `tests/run.php` = **۱۵۱ پاس / ۰ ناموفق**، lint ‏**۱۰۵ فایل / ۰ خطا**. نگاشت پوشش: `docs/06-testing/EXECUTABLE_TESTS.md`. تست‌های طراحی‌شده ۶۰۰تایی همچنان عمدتاً `NOT_RUN`.
- **انتشار:** پس از Merge ‏PR ‏#6، تگ `v0.3.0` روی `main` بسته `dist/Veterinary-Management-v0.3.0-cPanel.zip` را خودکار منتشر می‌کند.

## Current Progress

- **Current Phase:** `P00`–`P03` (مستندات طراحی در حالت `REVIEW` پس از اتمام `MODE = PLAN`)
- **Current Task:** ندارد (در انتظار بازبینی و تأیید کارفرما روی `P00`–`P03` و پاسخ به `OQ-C01..C13`)
- **Last Completed Task:** ندارد (`0` تسک `COMPLETED`)
- **Next Task:** تأیید `P00-T001..P03-T009` و سپس شروع `P04-T001` (پس از صدور دستور `MODE = IMPLEMENT` و رفع مانع محیط PHP/MySQL)
- **Total Phases:** `21` (`P00` تا `P20`)
- **Completed Phases:** `0`
- **Total Tasks:** `200`
- **Completed Tasks:** `0`
- **In Review Tasks:** `32` (`P00`–`P03` — فایل‌های مستندات واقعی ایجاد شده و منتظر تأیید کارفرما هستند)
- **Not Started Tasks:** `168` (`P04`–`P20`)
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0` *(توجه: اجرای واقعی `P04` به بعد در صورت عدم تأمین محیط PHP/Composer/MySQL `BLOCKED` خواهد شد — `OQ-C13`)*
- **Progress Percentage:** `0.0%` *(محاسبه‌شده با فرمول دقیق `(Completed Tasks / Total Tasks) * 100 = (0 / 200) * 100 = 0.0%`. تسک‌های `REVIEW` پیش از تأیید رسمی `COMPLETED` محسوب نمی‌شوند.)*

## Phase Summary

| فاز | عنوان | وضعیت | Completed / Total | In Review | درصد واقعی |
|---|---|---|---|---|---|
| `P00` | کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis) | `PLAN_DRAFT` | `0 / 7` | `7` | `0.0%` |
| `P01` | معماری محصول و سیستم (Product & System Architecture) | `PLAN_DRAFT` | `0 / 8` | `8` | `0.0%` |
| `P02` | طراحی پایگاه داده (Database Design) | `PLAN_DRAFT` | `0 / 8` | `8` | `0.0%` |
| `P03` | طراحی رابط کاربری و سیستم طراحی (UI/UX & Design System) | `PLAN_DRAFT` | `0 / 9` | `9` | `0.0%` |
| `P04` | زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P05` | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P06` | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P07` | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P08` | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P09` | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P10` | تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P11` | موتور رزرواسیون ضد تداخل (Booking Engine) | `NOT_STARTED` | `0 / 14` | `0` | `0.0%` |
| `P12` | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P13` | پنل اختصاصی پزشک (Doctor Panel) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P14` | پنل اختصاصی مشتری (Customer Panel) | `NOT_STARTED` | `0 / 9` | `0` | `0.0%` |
| `P15` | داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard) | `NOT_STARTED` | `0 / 8` | `0` | `0.0%` |
| `P16` | مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) | `NOT_STARTED` | `0 / 8` | `0` | `0.0%` |
| `P17` | موتور گزارش‌گیری و خروجی‌ها (Reporting Engine) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P18` | پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations) | `NOT_STARTED` | `0 / 11` | `0` | `0.0%` |
| `P19` | تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |
| `P20` | نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release) | `NOT_STARTED` | `0 / 10` | `0` | `0.0%` |

## Test Summary

- **Total Tests:** `600` (شامل تمام ۷ تست اجباری بخش ۲۳ `MASTER_PROMPT.md`)
- **Passed:** `0`
- **Failed:** `0`
- **Not Run:** `600`
- **Blocked:** `0`

## Pending Decisions

1. **تأیید ورود به `MODE = IMPLEMENT`** و تأیید بسته مستندات `P00`–`P03`.
2. **پاسخ به ۱۳ سؤال بحرانی (`OQ-C01` تا `OQ-C13`)** در `docs/00-overview/OPEN_QUESTIONS.md` (به‌ویژه تک‌کلینیک، نبود ثبت‌نام آزاد، شناسه ورود، نبود مالی/SMS در v1، مشخصات دقیق PHP/MySQL و Cron هاست cPanel هدف، وضعیت تلگرام/بله و تأمین محیط PHP/MySQL برای توسعه).
3. **تأیید ۱۲ تصمیم معماری (`ADR-001` تا `ADR-012`)** در `docs/02-architecture/ARCHITECTURE_DECISIONS.md` (از جمله لایسنس `GPL-2.0` کتابخانه `mPDF` یا جایگزینی با `TCPDF` با لایسنس `LGPL-3.0`).
4. **مرور اختیاری ۸ سؤال غیربحرانی (`OQ-N01` تا `OQ-N08`)** و ۲۰ فرض پیشنهادی (`ASM-001` تا `ASM-020`).

## Known Issues

- هیچ کد اجرایی تولید نشده است؛ بنابراین خطای اجرایی محصول وجود ندارد.
- محدودیت‌های شناخته‌شده طراحی در `docs/09-release/KNOWN_LIMITATIONS.md` (۸ مورد) ثبت شده‌اند.

## Current Blockers

1. **در انتظار تأیید کارفرما (`MODE = PLAN` Gate):** مطابق بخش ۳۸ `MASTER_PROMPT.md`، تا پیش از تأیید صریح کارفرما، تولید هرگونه کد اجرایی محصول ممنوع است.
2. **مانع محیطی برای مرحله `IMPLEMENT` (`RSK-001` / `OQ-C13`):** در Sandbox فعلی فقط `Python 3.11.2`، `Node.js v22.22.3`، `npm` و `git` نصب هستند؛ ابزارهای `php`، `composer`، `mysql` و `sqlite3` نصب **نیستند**. اجرای واقعی `P04` تا `P20` (بیلد Laravel، اجرای Pest، تست هم‌زمانی MySQL InnoDB و تولید `vendor/` در ZIP) نیازمند محیط دارای PHP 8.2+، Composer و MySQL 8.0+ / MariaDB 10.6+ است.

## Recent Changes

- `2026-12-15` (`1405/09/24`): تکمیل کامل بسته مستندات `MODE = PLAN` شامل ۶ فایل ریشه، مستندات `docs/00-overview` تا `docs/09-release`، ۴۲ جدول دیتابیس، ۴۱ صفحه UI (هرکدام ۱۸ بخش)، ۱۲ ماژول، ۲۱ فاز (هرکدام ۱۰ سند)، ۲۰۰ تسک اتمیک (هرکدام ۲۴ بخش)، ۶۰۰ تست‌کیس (هرکدام ۱۶ بخش)، ماتریس ردیابی ۱۰۰٪ (`47/47`) و اجرای اسکریپت راستی‌آزمایی ساختاری.

## Next Recommended Action

1. ارائه گزارش نهایی `MODE = PLAN` مطابق بخش ۳۸ `MASTER_PROMPT.md` به کارفرما و توقف تا دریافت تأیید صریح.
2. پس از دریافت تأیید کارفرما و پاسخ به `OQ-C01..C13`: به‌روزرسانی فرضیات/مستندات در صورت تغییر، نهایی‌سازی وضعیت `P00`–`P03` به `COMPLETED`، و تغییر حالت به `MODE = IMPLEMENT` برای شروع `P04-T001` روی محیط دارای PHP/Composer/MySQL.

## Required Context Files

1. `MASTER_PROMPT.md`
2. `AGENTS.md`
3. `PROJECT_STATE.md` (همین فایل)
4. `HANDOFF.md`
5. `CHANGELOG.md`
6. `docs/00-overview/OPEN_QUESTIONS.md`
7. `docs/00-overview/ASSUMPTIONS.md`
8. `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`
9. `docs/02-architecture/ARCHITECTURE_DECISIONS.md`
10. `docs/07-phases/ROADMAP.md`
