# Dependency Map — نقشه وابستگی فازها

## 1. گراف وابستگی فازها

```mermaid
graph LR
  P00 --> P01
  P01 --> P02
  P01 --> P03
  P01 --> P04
  P02 --> P04
  P04 --> P05
  P05 --> P06
  P06 --> P07
  P07 --> P08
  P08 --> P09
  P09 --> P10
  P10 --> P11
  P08 --> P11
  P09 --> P11
  P11 --> P12
  P12 --> P13
  P13 --> P14
  P14 --> P15
  P15 --> P16
  P16 --> P17
  P17 --> P18
  P18 --> P19
  P19 --> P20
```

## 2. جدول وابستگی‌ها

| فاز | عنوان | پیش‌نیازهای فاز | خروجی کلیدی | فازهای وابسته |
|---|---|---|---|---|
| `P00` | Discovery & Requirements Analysis | — | مستندات دامنه/نیازمندی/فرضیات/ریسک | `P01` |
| `P01` | Product & System Architecture | `P00` | معماری، استک، ماژول، مجوزها، ADR | `P02`، `P03`، `P04` |
| `P02` | Database Design | `P01` | ERD، اسکیما، قواعد، ایندکس، Migration | `P04` |
| `P03` | UI/UX & Design System | `P01` | Design System، Sitemap، User Flow، مستند صفحات | — |
| `P04` | Project Foundation & Installation Proof | `P01`، `P02` | اسکلت پروژه، Core، Layout، محیط تست | `P05` |
| `P05` | Authentication & Authorization | `P04` | احراز هویت، نشست، RBAC، Scope | `P06` |
| `P06` | Core Settings & White Label | `P05` | تنظیمات، White Label، Activity Log پایه | `P07` |
| `P07` | Customer Management | `P06` | CRM مشتریان و اختصاص پزشک | `P08` |
| `P08` | Pet Management | `P07` | حیوانات، نوع/نژاد، تصویر، سقف ویزیت‌نشده، بیمه | `P09`، `P11` |
| `P09` | Doctor Management | `P08` | پزشکان، حساب، دامنه دسترسی | `P10`، `P11` |
| `P10` | Calendar & Scheduling | `P09` | تقویم شمسی، ساعات کاری، تعطیلات، Availability | `P11` |
| `P11` | Booking Engine | `P10`، `P08`، `P09` | موتور رزرو، ضد هم‌زمانی، State Machine، دوره‌ای، محدودیت‌ها | `P12` |
| `P12` | Medical Records | `P11` | پرونده پزشکی Append-Only، ویزیت، تکمیل | `P13` |
| `P13` | Doctor Panel | `P12` | پنل پزشک | `P14` |
| `P14` | Customer Panel | `P13` | پنل مشتری و Modal افزودن حیوان | `P15` |
| `P15` | Admin Dashboard | `P14` | داشبورد مدیریت و تقویم تجمیعی | `P16` |
| `P16` | Monitoring & Audit | `P15` | مانیتورینگ و Audit | `P17` |
| `P17` | Reporting Engine | `P16` | گزارش‌گیری و خروجی‌ها | `P18` |
| `P18` | Backup & Integrations | `P17` | بکاپ، رمزنگاری، پیام‌رسان، بازیابی | `P19` |
| `P19` | Final QA & Optimization | `P18` | QA نهایی، رگرسیون، عملکرد | `P20` |
| `P20` | Installer & Production Release | `P19` | Web Installer، ZIP نصب‌پذیر، مستندات انتشار | — |

## 3. مسیر بحرانی (Critical Path)

`P00 → P01 → P02 → P04 → P05 → P06 → P07 → P08 → P09 → P10 → P11 → P12 → P13 → P14 → P15 → P16 → P17 → P18 → P19 → P20`

تأخیر در `P02` (دیتابیس) و `P11` (Booking) کل زنجیره را متوقف می‌کند. `P03` (UI/UX) موازی با `P02` قابل انجام است و پیش‌نیاز نرم `P04` است.

## 4. وابستگی‌های سخت بین تسک‌ها

- تست‌های اجباری به تسک‌های صریح متصل‌اند: TEST-BOOKING-001 → P11-T006، TEST-BOOKING-002 → P11-T003، TEST-PET-001 → P08-T009/P14-T004، TEST-PET-002 → P08-T010/P12-T005، TEST-CALENDAR-001 → P10-T001، TEST-AUTH-001 → P05-T002، TEST-INSTALL-001 → P20-T006، TEST-RESTORE-001 → P18-T005.
- AvailabilityEngine (P10-T012) پیش‌نیاز سخت BookingService و مسیر رزرو مشتری است.
- تغییر وضعیت حیوان (P08-T010) به رویداد تکمیل ویزیت (P12-T005) وابسته است.
