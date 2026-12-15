# نمای کلی فاز `P05` — احراز هویت و کنترل دسترسی (Authentication & Authorization)

**شناسه فاز:** `P05` | **پوشه:** `docs/07-phases/P05-authentication/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `10` | **تعداد تست‌های طراحی‌شده:** `30`  
**خروجی / محدوده اصلی:** `app/Modules/Auth/`

## ۱. خلاصه فاز

پیاده‌سازی ورود خصوصی بدون صفحه عمومی، نشست دیتابیسی، محدودیت تلاش ورود، تغییر رمز اجباری، لیست سفید IP اختیاری و RBAC با سیاست Default-Deny.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P04`](../P04-foundation/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P07`](../P07-customers/PHASE_OVERVIEW.md), [`P09`](../P09-doctors/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`10` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P05-T001`](./tasks/P05-T001.md) | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P05-T002`](./tasks/P05-T002.md) | ایجاد Migrationها، مدل‌ها و Seeder نقش‌ها و مجوزها | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P05-T003`](./tasks/P05-T003.md) | پیاده‌سازی صفحه ورود (`SHD-01`)، ورود/خروج و هدایت ریشه `/` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P05-T004`](./tasks/P05-T004.md) | پیاده‌سازی محدودیت تلاش ورود ناموفق و قفل موقت | `HIGH` | `NOT_STARTED` | 3 |
| [`P05-T005`](./tasks/P05-T005.md) | پیاده‌سازی `EnsureUserIsActive` و ابطال فوری نشست | `HIGH` | `NOT_STARTED` | 3 |
| [`P05-T006`](./tasks/P05-T006.md) | پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P05-T007`](./tasks/P05-T007.md) | پیاده‌سازی لیست سفید IP اختیاری پنل مدیریت | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P05-T008`](./tasks/P05-T008.md) | پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P05-T009`](./tasks/P05-T009.md) | پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P05-T010`](./tasks/P05-T010.md) | ایجاد فایل‌های Route سه پنل و `RouteAuthorizationTest` | `CRITICAL` | `NOT_STARTED` | 3 |

## ۴. پرونده‌های استاندارد این فاز

- [`PHASE_OBJECTIVES.md`](./PHASE_OBJECTIVES.md) — اهداف دقیق و قابل اندازه‌گیری
- [`PHASE_REQUIREMENTS.md`](./PHASE_REQUIREMENTS.md) — نیازمندی‌های مرتبط و پوشش تسکی
- [`PHASE_DEPENDENCIES.md`](./PHASE_DEPENDENCIES.md) — وابستگی‌های سطح فاز و تسک
- [`PHASE_TEST_PLAN.md`](./PHASE_TEST_PLAN.md) — طرح تست فاز و تفکیک انواع آزمون
- [`PHASE_ACCEPTANCE_CRITERIA.md`](./PHASE_ACCEPTANCE_CRITERIA.md) — معیارهای پذیرش فاز
- [`PHASE_CHECKLIST.md`](./PHASE_CHECKLIST.md) — چک‌لیست اجرای فاز و دروازه‌های کیفیت
- [`PHASE_PROGRESS.md`](./PHASE_PROGRESS.md) — پیشرفت واقعی و آمار لحظه‌ای
- [`PHASE_REVIEW.md`](./PHASE_REVIEW.md) — بازبینی مستقل پایان فاز
- [`PHASE_COMPLETION_REPORT.md`](./PHASE_COMPLETION_REPORT.md) — گزارش پایان فاز (قالب بخش ۳۷)
