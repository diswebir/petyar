# ROADMAP — نقشه راه پروژه

نسخه سند: 1.0 (PLAN)  
تاریخ: 2026-12-15  
مبنا: بند ۱۸ MASTER_PROMPT

## خلاصه فازها

| Phase | Name | نام فارسی | Dependencies | #Tasks | #Tests | Deliverable |
|---|---|---|---|---|---|---|
| P00 | [Discovery & Requirements Analysis](P00-discovery/PHASE_OVERVIEW.md) | کشف و تحلیل نیازمندی‌ها | — | 7 | 8 | مستندات 00-overview و 01-requirements تأییدشده |
| P01 | [Product & System Architecture](P01-architecture/PHASE_OVERVIEW.md) | معماری محصول و سامانه | P00 | 5 | 8 | مستندات 02-architecture و ADRها |
| P02 | [Database Design](P02-database/PHASE_OVERVIEW.md) | طراحی دیتابیس | P01 | 5 | 7 | مستندات 03-database نهایی (ERD، Schema، Data Dictionary، Index Strategy، Migration Strategy) |
| P03 | [UI/UX & Design System](P03-ui-ux/PHASE_OVERVIEW.md) | طراحی رابط کاربری و سیستم طراحی | P00, P01 | 7 | 8 | مستندات 04-ui-ux شامل Design System، Sitemap، User Flows و صفحات سه پنل |
| P04 | [Project Foundation & Installation Proof](P04-foundation/PHASE_OVERVIEW.md) | پایه پروژه و اثبات نصب | P01, P02 | 8 | 14 | پروژه قابل اجرا + گزارش اثبات نصب در محیط شبیه‌سازی cPanel |
| P05 | [Authentication & Authorization](P05-authentication/PHASE_OVERVIEW.md) | احراز هویت و مجوزدهی | P04 | 5 | 12 | ماژول Auth و Permission قابل تست |
| P06 | [Core Settings & White Label](P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی و برندینگ | P04, P05 | 4 | 11 | ماژول Settings + White Label + زیرساخت Activity Log |
| P07 | [Customer Management](P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان | P05, P06 | 4 | 10 | ماژول Customers + Doctor Assignment |
| P08 | [Pet Management](P08-pets/PHASE_OVERVIEW.md) | مدیریت حیوانات | P07 | 7 | 16 | ماژول Pets + محدودیت ویزیت‌نشده + شناسنامه/بیمه |
| P09 | [Doctor Management](P09-doctors/PHASE_OVERVIEW.md) | مدیریت پزشکان | P05, P07 | 4 | 9 | ماژول Doctors + Doctor Panel پایه |
| P10 | [Calendar & Scheduling](P10-scheduling/PHASE_OVERVIEW.md) | تقویم و زمان‌بندی | P09 | 6 | 16 | ماژول Calendar Engine + تقویم شمسی + Availability Engine |
| P11 | [Booking Engine](P11-booking/PHASE_OVERVIEW.md) | موتور رزرواسیون | P10, P08 | 8 | 27 | ماژول Booking Engine + تست هم‌زمانی واقعی |
| P12 | [Medical Records](P12-medical-records/PHASE_OVERVIEW.md) | پرونده پزشکی | P11 | 4 | 11 | ماژول Medical Records + تکمیل ویزیت و آزادسازی ظرفیت |
| P13 | [Doctor Panel](P13-doctor-panel/PHASE_OVERVIEW.md) | پنل پزشک | P11, P12 | 5 | 11 | پنل پزشک قابل استفاده |
| P14 | [Customer Panel](P14-customer-panel/PHASE_OVERVIEW.md) | پنل مشتری | P11, P12 | 6 | 16 | پنل مشتری قابل استفاده |
| P15 | [Admin Dashboard](P15-admin-dashboard/PHASE_OVERVIEW.md) | داشبورد مدیریت | P11, P12, P13, P14 | 4 | 8 | داشبورد مدیریت + Queryهای بهینه + تست‌های محاسبه |
| P16 | [Monitoring & Audit](P16-monitoring/PHASE_OVERVIEW.md) | مانیتورینگ و ممیزی | P05, P11, P12 | 3 | 7 | ماژول Monitoring & Audit |
| P17 | [Reporting Engine](P17-reporting/PHASE_OVERVIEW.md) | موتور گزارش‌گیری | P12, P15, P16 | 3 | 10 | ماژول Reports + خروجی‌های فایل |
| P18 | [Backup & Integrations](P18-backup/PHASE_OVERVIEW.md) | پشتیبان‌گیری و یکپارچه‌سازی | P06, P16 | 4 | 11 | ماژول Backup + اسکریپت‌های Cron + مستند بازیابی |
| P19 | [Final QA & Optimization](P19-final-qa/PHASE_OVERVIEW.md) | کنترل کیفیت و بهینه‌سازی نهایی | P13, P14, P15, P16, P17, P18 | 5 | 11 | گزارش Final QA + لیست ریسک‌های باقی‌مانده |
| P20 | [Installer & Production Release](P20-release/PHASE_OVERVIEW.md) | نصب‌کننده و انتشار نهایی | P19 | 3 | 9 | Veterinary-Management-v1.0.0-cPanel.zip + راهنمای نصب فارسی |

## نمودار وابستگی فازها

```mermaid
graph LR
  P00["P00 Discovery"] --> P01["P01 Architecture"]
  P01 --> P02["P02 Database"]
  P01 --> P03["P03 UI/UX"]
  P00 --> P03
  P02 --> P04["P04 Foundation"]
  P01 --> P04
  P04 --> P05["P05 Auth"]
  P05 --> P06["P06 Settings"]
  P05 --> P07["P07 Customers"]
  P06 --> P07
  P07 --> P08["P08 Pets"]
  P05 --> P09["P09 Doctors"]
  P07 --> P09
  P09 --> P10["P10 Scheduling"]
  P10 --> P11["P11 Booking"]
  P08 --> P11
  P11 --> P12["P12 Medical"]
  P11 --> P13["P13 Doctor Panel"]
  P12 --> P13
  P11 --> P14["P14 Customer Panel"]
  P12 --> P14
  P11 --> P15["P15 Dashboard"]
  P12 --> P15
  P13 --> P15
  P14 --> P15
  P05 --> P16["P16 Monitoring"]
  P11 --> P16
  P12 --> P16
  P12 --> P17["P17 Reporting"]
  P15 --> P17
  P16 --> P17
  P06 --> P18["P18 Backup"]
  P16 --> P18
  P13 --> P19["P19 QA"]
  P14 --> P19
  P15 --> P19
  P16 --> P19
  P17 --> P19
  P18 --> P19
  P19 --> P20["P20 Release"]
```

> جدول دقیق وابستگی‌ها در `DEPENDENCY_MAP.md` ثبت شده است و گراف فوق فقط نمایشی است.

## تعداد تجمعی

- فازها: 21
- تسک‌های اتمیک: 107
- تست‌های طراحی‌شده: 240

## ترتیب پیشنهادی اجرا و دلیل جابه‌جایی‌های ثبت‌شده

ترتیب شماره‌گذاری فازها با جابه‌جایی‌های زیر نسبت به ترتیب متنی بند ۱۸ MASTER_PROMPT تنظیم شده تا پیش‌نیازهای واقعی رعایت شوند (طبق اختیار بند ۱۸ برای جابه‌جایی با ثبت دلیل):

| جابه‌جایی | دلیل |
|---|---|
| P07 Customers پیش از P09 Doctors، ولی P06 Settings پیش از هر دو | ماژول Setting زیرساخت Activity Log و Branding را دارد و مشتریان به آن وابسته‌اند؛ پزشکان به مشتریان برای Assignment وابسته‌اند. |
| P09 Doctors پیش از P10 Scheduling | برنامه کاری پزشک نیازمند موجودیت پزشک است. |
| P10 Scheduling پیش از P11 Booking | Availability Engine پیش‌نیاز مستقیم موتور رزرو است. |
| P12 Medical پیش از P13 Doctor Panel | فرم ویزیت پنل پزشک به VisitService و medical_entries وابسته است. |
| P15 Admin Dashboard بعد از P13 و P14 | شاخص‌ها نیازمند جریان واقعی نوبت/ویزیت و داده پنل‌ها هستند. |
| P16 Monitoring و P17 Reporting پس از جریان اصلی نوبت/ویزیت | لاگ‌ها و گزارش‌ها داده واقعی جریان‌های اصلی را مصرف می‌کنند. |
| P18 Backup پس از P16 | پشتیبان‌گیری از Activity Log استفاده و در آن ثبت می‌شود. |
| P19 QA پیش از P20 Release | کیفیت نهایی پیش‌نیاز بسته انتشار است. |
