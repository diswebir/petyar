# Roadmap — نقشه راه پروژه

> حالت جاری پروژه: **PLAN** — فازهای P00 تا P03 خروجی برنامه‌ریزی را تولید کرده‌اند؛ فازهای P04 تا P20 در انتظار تأیید کارفرما و ورود به IMPLEMENT هستند.

## خلاصه فازها

| فاز | عنوان | تعداد تسک | تعداد تست | وابسته به | وضعیت |
|---|---|---|---|---|---|
| `P00` | Discovery & Requirements Analysis | 6 | 6 | — | `PLAN-COMPLETED` |
| `P01` | Product & System Architecture | 7 | 7 | P00 | `PLAN-COMPLETED` |
| `P02` | Database Design | 7 | 7 | P01 | `PLAN-COMPLETED` |
| `P03` | UI/UX & Design System | 10 | 10 | P01 | `PLAN-COMPLETED` |
| `P04` | Project Foundation & Installation Proof | 8 | 8 | P01، P02 | `PLANNED` |
| `P05` | Authentication & Authorization | 8 | 14 | P04 | `PLANNED` |
| `P06` | Core Settings & White Label | 9 | 10 | P05 | `PLANNED` |
| `P07` | Customer Management | 7 | 8 | P06 | `PLANNED` |
| `P08` | Pet Management | 12 | 13 | P07 | `PLANNED` |
| `P09` | Doctor Management | 6 | 6 | P08 | `PLANNED` |
| `P10` | Calendar & Scheduling | 13 | 29 | P09 | `PLANNED` |
| `P11` | Booking Engine | 22 | 32 | P10، P08، P09 | `PLANNED` |
| `P12` | Medical Records | 8 | 10 | P11 | `PLANNED` |
| `P13` | Doctor Panel | 10 | 10 | P12 | `PLANNED` |
| `P14` | Customer Panel | 10 | 16 | P13 | `PLANNED` |
| `P15` | Admin Dashboard | 7 | 8 | P14 | `PLANNED` |
| `P16` | Monitoring & Audit | 7 | 7 | P15 | `PLANNED` |
| `P17` | Reporting Engine | 8 | 9 | P16 | `PLANNED` |
| `P18` | Backup & Integrations | 10 | 14 | P17 | `PLANNED` |
| `P19` | Final QA & Optimization | 6 | 6 | P18 | `PLANNED` |
| `P20` | Installer & Production Release | 9 | 10 | P19 | `PLANNED` |
| **جمع** | — | **190** | **240** | — | — |

## فازهای موازی‌پذیر

- `P03` (UI/UX) با `P02` (Database) هم‌پوشانی زمانی دارد و هر دو پس از `P01` آغاز می‌شوند.
- پس از `P09`، بخش‌هایی از `P10` (JalaliDate در P10-T001) مستقل از فازهای بعدی است.
- `P16`/`P17` پس از تحکیم داده‌های `P12`..`P15` بهترین زمان اجرا را دارند.

## نقاط توقف و تصمیم (Gate)

| Gate | پس از فاز | تأییدیه لازم |
|---|---|---|
| G1 | P03 | تأیید PLAN کامل و تصمیم‌های باز (Q-01، Q-02، Q-21) |
| G2 | P05 | بازبینی امنیتی مدل احراز/مجوز |
| G3 | P11 | تأیید تست اجباری هم‌زمانی و سیاست شبکه اسلات (ADR-014) |
| G4 | P12 | تأیید پرونده Append-Only و همگام‌سازی وضعیت حیوان |
| G5 | P18 | تأیید سیاست کدگذاری و ارسال بکاپ |
| G6 | P19 | تأیید QA نهایی و آمادگی انتشار |
| G7 | P20 | تأیید بسته نهایی و تحویل |

## یادداشت ترتیب فازها

- فاز `P06` (Settings/White Label) پیش از ماژول‌های دامنه‌ای قرار گرفته تا کلیدهای تنظیمات (سقف ویزیت‌نشده، محدودیت رزرو، رنگ برند) پیش از استفاده تعریف شوند — این جابه‌جایی با دلیل ثبت شده وابستگی‌های `P07`.. را ساده می‌کند.
- `P09` (Doctor) پس از `P08` (Pet) آمده اما وابستگی مستقیم به `P08` ندارد؛ این ترتیب برای آماده بودن `DoctorAccessService` (که به مشتری/حیوان نیاز دارد) انتخاب شده.
- `P15` (Admin Dashboard) پس از پنل‌ها آمده تا همه شاخص‌ها داده واقعی داشته باشند.
- `P20` (Installer) در انتها انجام می‌شود تا Installer روی ساختار نهایی Migrationها عمل کند؛ مدل قفل/مراحل پایه در `P20-T001` تعریف و در `P04` Bootstrap اولیه دیده شده است.
