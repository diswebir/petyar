# نقشه راه کامل پروژه پتیار (Roadmap)

**شناسه سند:** `DOC-PHZ-001` | **نسخه:** `0.1.0-plan` | **تاریخ:** `2026-12-15` (`1405/09/24`)  
**مجموع فازها:** `21` (`P00` تا `P20`) | **مجموع تسک‌های اتمیک:** `200` | **مجموع تست‌های طراحی‌شده:** `600`

## ۱. جدول جامع ۲۱ فاز پروژه

| فاز | عنوان فاز | وضعیت | تعداد تسک | تعداد تست | پیش‌نیازهای مستقیم | خروجی اصلی |
|---|---|---|---|---|---|---|
| [`P00`](./P00-discovery/PHASE_OVERVIEW.md) | کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis) | `PLAN_DRAFT` | `7` | `21` | — | `docs/00-overview/` |
| [`P01`](./P01-architecture/PHASE_OVERVIEW.md) | معماری محصول و سیستم (Product & System Architecture) | `PLAN_DRAFT` | `8` | `24` | `P00` | `docs/01-requirements/ و docs/02-architecture/` |
| [`P02`](./P02-database/PHASE_OVERVIEW.md) | طراحی پایگاه داده (Database Design) | `PLAN_DRAFT` | `8` | `24` | `P01` | `docs/03-database/` |
| [`P03`](./P03-ui-ux/PHASE_OVERVIEW.md) | طراحی رابط کاربری و سیستم طراحی (UI/UX & Design System) | `PLAN_DRAFT` | `9` | `27` | `P01` | `docs/04-ui-ux/` |
| [`P04`](./P04-foundation/PHASE_OVERVIEW.md) | زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof) | `NOT_STARTED` | `10` | `30` | `P00`, `P01`, `P02`, `P03` | `app/Modules/Core/, config/, resources/, scripts/` |
| [`P05`](./P05-authentication/PHASE_OVERVIEW.md) | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `NOT_STARTED` | `10` | `30` | `P04` | `app/Modules/Auth/` |
| [`P06`](./P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` | `9` | `27` | `P05` | `app/Modules/Settings/ و هسته app/Modules/Monitoring/` |
| [`P07`](./P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` | `9` | `27` | `P05`, `P06` | `app/Modules/Customers/` |
| [`P08`](./P08-pets/PHASE_OVERVIEW.md) | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` | `11` | `33` | `P06`, `P07` | `app/Modules/Pets/` |
| [`P09`](./P09-doctors/PHASE_OVERVIEW.md) | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` | `9` | `27` | `P05`, `P06`, `P07`, `P08` | `app/Modules/Doctors/` |
| [`P10`](./P10-scheduling/PHASE_OVERVIEW.md) | تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) | `NOT_STARTED` | `11` | `33` | `P06`, `P09` | `app/Modules/Scheduling/` |
| [`P11`](./P11-booking/PHASE_OVERVIEW.md) | موتور رزرواسیون ضد تداخل (Booking Engine) | `NOT_STARTED` | `14` | `42` | `P07`, `P08`, `P09`, `P10` | `app/Modules/Booking/` |
| [`P12`](./P12-medical-records/PHASE_OVERVIEW.md) | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` | `10` | `30` | `P08`, `P09`, `P11` | `app/Modules/Medical/` |
| [`P13`](./P13-doctor-panel/PHASE_OVERVIEW.md) | پنل اختصاصی پزشک (Doctor Panel) | `NOT_STARTED` | `9` | `27` | `P10`, `P11`, `P12` | `resources/views/doctor/ و کنترلرهای Doctor` |
| [`P14`](./P14-customer-panel/PHASE_OVERVIEW.md) | پنل اختصاصی مشتری (Customer Panel) | `NOT_STARTED` | `9` | `27` | `P08`, `P11`, `P12` | `resources/views/customer/ و کنترلرهای Customer` |
| [`P15`](./P15-admin-dashboard/PHASE_OVERVIEW.md) | داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard) | `NOT_STARTED` | `8` | `24` | `P07`, `P08`, `P09`, `P10`, `P11`, `P12` | `app/Modules/Reporting/Dashboard و ADM-01/ADM-12` |
| [`P16`](./P16-monitoring/PHASE_OVERVIEW.md) | مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) | `NOT_STARTED` | `8` | `24` | `P06`, `P07`, `P09`, `P11`, `P12` | `app/Modules/Monitoring/ و ADM-17` |
| [`P17`](./P17-reporting/PHASE_OVERVIEW.md) | موتور گزارش‌گیری و خروجی‌ها (Reporting Engine) | `NOT_STARTED` | `10` | `30` | `P06`, `P12`, `P15`, `P16` | `app/Modules/Reporting/ و ADM-16` |
| [`P18`](./P18-backup/PHASE_OVERVIEW.md) | پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations) | `NOT_STARTED` | `11` | `33` | `P06`, `P16` | `app/Modules/Backup/ و ADM-19` |
| [`P19`](./P19-final-qa/PHASE_OVERVIEW.md) | تضمین کیفیت نهایی و بهینه‌سازی (Final QA & Optimization) | `NOT_STARTED` | `10` | `30` | `P13`, `P14`, `P15`, `P16`, `P17`, `P18` | `tests/ و گزارش QA` |
| [`P20`](./P20-release/PHASE_OVERVIEW.md) | نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release) | `NOT_STARTED` | `10` | `30` | `P19` | `app/Modules/Installer/, scripts/, dist/` |
| **مجموع** | **۲۱ فاز** | — | **`200`** | **`600`** | — | — |

## ۲. موج‌های اجرایی پیشنهادی (Execution Waves)

1. **موج برنامه‌ریزی و طراحی (`P00`–`P03` — ۳۲ تسک، `REVIEW`):** تحلیل، معماری، دیتابیس (۴۲ جدول) و UI/UX (۴۱ صفحه). پیش‌نویس کامل در `MODE = PLAN` آماده شده و منتظر تأیید کارفرما است.
2. **موج زیرساخت و امنیت (`P04`–`P06` — ۲۹ تسک):** پایه‌گذاری Laravel + PoC نصب cPanel (`P04-T009`)، احراز هویت و RBAC (`P05`)، تنظیمات ۱۹دسته، White Label و هسته لاگ/ممیزی (`P06`).
3. **موج داده‌های پایه و پزشکان (`P07`–`P09` — ۲۹ تسک):** مشتریان (`P07-T001..T008`)، حیوانات (`P08`)، پزشکان و اختصاص پزشک (`P09-T001..T008`)، و تکمیل تب پزشک اختصاصی (`P07-T009`) و فیلتر رزرو (`P09-T009`).
4. **موج زمان‌بندی، رزرواسیون و پزشکی (`P10`–`P12` — ۳۵ تسک):** تقویم شمسی و موتور زمان آزاد (`P10`)، موتور رزرواسیون ضد تداخل و دوره‌ای (`P11`)، پرونده پزشکی Append-Only و تکمیل ویزیت (`P12`).
5. **موج پنل‌های کاربری و مدیریت (`P13`–`P15` — ۲۶ تسک):** پنل پزشک (`P13`)، پنل مشتری (`P14`)، داشبورد مدیریت و تقویم تجمیعی (`P15`). *(این سه فاز پس از `P12` قابلیت اجرای موازی یا متوالی دارند.)*
6. **موج مشاهده‌پذیری، گزارش و پشتیبان‌گیری (`P16`–`P18` — ۲۹ تسک):** مانیتورینگ ۷گانه (`P16`)، موتور ۱۷ گزارش و خروجی ۴گانه (`P17`)، بکاپ Pure-PHP رمزنگاری‌شده و پیام‌رسان‌ها (`P18`).
7. **موج تضمین کیفیت و انتشار (`P19`–`P20` — ۲۰ تسک):** QA جامع، استرس هم‌زمانی، امنیت، عملکرد و بهینه‌سازی (`P19`)، Web Installer ۸ مرحله‌ای و تولید بسته `dist/Veterinary-Management-v1.0.0-cPanel.zip` (`P20`).

## ۳. یادداشت مهم درباره زیرفازها و ترتیب وابستگی

- **اختصاص پزشک به مشتری (`P07` و `P09`):** چون `doctor_customer_assignments` به هر دو جدول `customers` (`P07-T001`) و `doctors` (`P09-T001`) وابسته است، تب «پزشک اختصاصی» در پروفایل مشتری (`P07-T009`) پس از `P09-T006` اجرا می‌شود تا هیچ وابستگی چرخه‌ای (Cycle) ایجاد نشود.
- **اثبات اولیه cPanel در `P04-T009`:** برای کشف زودهنگام خطاهای هاست اشتراکی (بدون انتظار تا `P20`)، PoC ساختار دوپوشه‌ای بدون `symlink()` در پایان `P04` اجرا می‌شود.
