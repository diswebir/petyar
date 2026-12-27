# ماتریس نقش‌ها و مجوزها (RBAC Permission Matrix)

**شناسه سند:** `DOC-ARC-005` | **نسخه:** `1.0` | **تاریخ:** `2026-12-15` (`1405/09/24`)

**سیاست پایه:** `Default-Deny` — هر عملی که در جدول زیر صراحتاً با مجوز مشخص نشده باشد (`—`) غیرمجاز است (`403 Forbidden`). تمام کنترل‌ها در **Backend** (Middleware + Policy) اجرا می‌شوند.

**راهنمای نمادها:**
- `ALL` = دسترسی کامل روی کل رکوردها
- `OWN` = فقط رکوردهای متعلق به خود کاربر (مشتری: خودش و حیواناتش؛ پزشک: برنامه/نوبت/عملکرد خودش)
- `ASGN` = مشتریان/حیوانات اختصاص‌یافته به پزشک (یا دارای نوبت فعال با او)
- `SELF_VIS` = فقط رکوردهایی که خود پزشک ثبت کرده (برای پزشک قبلی Read-Only)
- `PUB` = فقط بخش غیرمحرمانه (بدون یادداشت داخلی پزشک یا مدیریتی)
- `COND` = مشروط به قانون تجاری (مثلاً نداشتن نوبت فعال، رعایت مهلت لغو، یا داخل ساعات کلینیک)
- `—` = غیرمجاز (`403`)

## ۱. ماتریس جامع عملیات (پوشش هر ۹ عملیات استاندارد)

| منبع / ماژول | کلید پایه مجوز | نقش | View | Create | Edit | Delete | Archive | Approve | Cancel | Export | Configure |
|---|---|---|---|---|---|---|---|---|---|---|---|
| **داشبورد** | `dashboard` | Admin | `ALL` | — | — | — | — | — | — | — | — |
| | | Doctor | `OWN` | — | — | — | — | — | — | — | — |
| | | Customer | `OWN` | — | — | — | — | — | — | — | — |
| **مشتریان** | `customers` | Admin | `ALL` | `ALL` | `ALL` | — (Soft) | `COND` | — | — | `ALL` | — |
| | | Doctor | `ASGN` | — | — | — | — | — | — | — | — |
| | | Customer | `OWN` | — | `OWN` (فیلد مجاز) | — | — | — | — | — | — |
| **یادداشت مدیریتی مشتری** | `customer_notes` | Admin | `ALL` | `ALL` | `OWN/ALL` | `ALL` | — | — | — | — | — |
| | | Doctor | `ASGN` (اگر `visible_to_doctor`) | — | — | — | — | — | — | — | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **پزشکان** | `doctors` | Admin | `ALL` | `ALL` | `ALL` | — (Soft) | `COND` | — | — | `ALL` | — |
| | | Doctor | `OWN` | — | `OWN` (پروفایل) | — | — | — | — | — | — |
| | | Customer | `PUB` (برای رزرو) | — | — | — | — | — | — | — | — |
| **اختصاص پزشک** | `doctor_assignments` | Admin | `ALL` | `ALL` | `ALL` | — | `ALL` | — | — | — | — |
| | | Doctor | `ASGN` | — | — | — | — | — | — | — | — |
| | | Customer | `OWN` (فقط پزشک فعلی) | — | — | — | — | — | — | — | — |
| **حیوانات** | `pets` | Admin | `ALL` | `ALL` (+Override) | `ALL` | — (Soft) | `COND` | — | — | `ALL` | — |
| | | Doctor | `ASGN` | — | `ASGN` (وزن/توضیح) | — | — | — | — | — | — |
| | | Customer | `OWN` | `COND` (سقف `unvisited`) | `OWN` | — | `COND` (بدون ویزیت/نوبت) | — | — | — | — |
| **انواع و نژاد حیوان** | `pet_taxonomy` | Admin | `ALL` | `ALL` | `ALL` | `COND` | `ALL` | — | — | — | `ALL` |
| | | Doctor | `ALL` | — | — | — | — | — | — | — | — |
| | | Customer | `ALL` (فعال‌ها) | — | — | — | — | — | — | — | — |
| **شناسنامه و بیمه** | `pet_documents` | Admin | `ALL` | `ALL` | `ALL` | `ALL` (Soft) | `ALL` | — | — | `ALL` | — |
| | | Doctor | `ASGN` | `ASGN` | `ASGN` | — | — | — | — | — | — |
| | | Customer | `OWN` | `OWN` | `OWN` | — | — | — | — | — | — |
| **پرونده پزشکی و ویزیت** | `medical_records` | Admin | `ALL` | `ALL` | `COND` (Amend+Audit) | — (ممنوع) | — | — | — | `ALL` | — |
| | | Doctor | `ASGN` / `SELF_VIS` | `ASGN` | `SELF_VIS` (Amend) | — (ممنوع) | — | — | — | `OWN` | — |
| | | Customer | `OWN+PUB` | — | — | — | — | — | — | `OWN+PUB` (چاپ) | — |
| **ساعات کلینیک و تعطیلات** | `clinic_schedules` | Admin | `ALL` | `ALL` | `ALL` | `ALL` | — | — | — | — | `ALL` |
| | | Doctor | `ALL` | — | — | — | — | — | — | — | — |
| | | Customer | `PUB` (در تقویم) | — | — | — | — | — | — | — | — |
| **ساعات پزشک و مرخصی** | `doctor_schedules` | Admin | `ALL` | `ALL` | `ALL` | `ALL` | — | `ALL` | — | — | `ALL` |
| | | Doctor | `OWN` | `OWN+COND` | `OWN+COND` | `OWN` | — | — | — | — | `OWN+COND` |
| | | Customer | — (فقط اسلات آزاد) | — | — | — | — | — | — | — | — |
| **نوبت‌ها** | `appointments` | Admin | `ALL` | `ALL` | `ALL` | — (ممنوع) | — | `ALL` | `ALL` | `ALL` | `ALL` |
| | | Doctor | `OWN` | `OWN` | `OWN` | — (ممنوع) | — | `OWN` (تأیید/رد) | `OWN` (با دلیل) | `OWN` | — |
| | | Customer | `OWN` | `OWN+COND` | — | — (ممنوع) | — | — | `OWN+COND` (مهلت) | — | — |
| **رزروهای دوره‌ای** | `recurring_bookings` | Admin | `ALL` | `ALL` | `ALL` | — | — | — | `ALL` | — | — |
| | | Doctor | `OWN` | `OWN` | `OWN` | — | — | — | `OWN` | — | — |
| | | Customer | `OWN` | — (قابل تغییر) | — | — | — | — | `OWN+COND` | — | — |
| **گزارش‌ها** | `reports` | Admin | `ALL` (۱۷ گزارش) | — | — | — | — | — | — | `ALL` (CSV/XLSX/PDF) | — |
| | | Doctor | `OWN` (عملکرد خود) | — | — | — | — | — | — | `OWN` (چاپ/CSV) | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **مانیتورینگ و لاگ‌ها** | `monitoring` | Admin | `ALL` | — | — | `COND` (پاک‌سازی نگهداری) | `ALL` | — | — | `ALL` | `ALL` |
| | | Doctor | — | — | — | — | — | — | — | — | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **تنظیمات و White Label** | `settings` | Admin | `ALL` | — | `ALL` | — | — | — | — | — | `ALL` |
| | | Doctor | — | — | — | — | — | — | — | — | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **نقش‌ها و مجوزها** | `roles` | Admin | `ALL` | `ALL` | `ALL` (جز حذف سیستمی) | `COND` (غیرسیستمی) | — | — | — | — | `ALL` |
| | | Doctor | — | — | — | — | — | — | — | — | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **پشتیبان‌گیری و بازیابی** | `backups` | Admin | `ALL` | `ALL` | — | `ALL` | — | `ALL` (تأیید Restore) | — | `ALL` (دانلود) | `ALL` |
| | | Doctor | — | — | — | — | — | — | — | — | — |
| | | Customer | — | — | — | — | — | — | — | — | — |
| **اعلان‌ها** | `notifications` | Admin/Doc/Cus | `OWN` | — (سیستمی) | `OWN` (خوانده‌شده) | — | — | — | — | — | — |

## ۲. مجوزهای ویژه (Granular Special Permissions)
- `pets.override_unvisited_limit`: فقط `admin` — ثبت حیوان جدید برای مشتری حتی پس از تکمیل سقف ویزیت‌نشده (با ثبت دلیل در `audit_logs`).
- `appointments.override_notice_window`: `admin`, `doctor` — ثبت نوبت فوری داخل کلینیک بدون رعایت `min_notice_minutes`.
- `appointments.complete`: `admin`, `doctor` — تکمیل ویزیت و تغییر وضعیت حیوان به `visited`.
- `appointments.mark_no_show`: `admin`, `doctor` — ثبت عدم حضور.
- `backups.restore`: فقط `admin` (با تأیید مجدد رمز عبور مدیر پیش از اجرا).
- `backups.configure_messengers`: فقط `admin` — تنظیم و تست Telegram/Bale.
- `users.reset_password`: فقط `admin` — تولید رمز موقت و فعال‌سازی `must_change_password`.

## ۳. قوانین پیاده‌سازی Default-Deny
- در `Gate::before` حتی برای `admin` نیز از `return true` کورکورانه استفاده نمی‌شود؛ تمام مجوزها به‌صورت صریح در جدول `role_permission` برای نقش `admin` seed می‌شوند و تنها برای جلوگیری از قفل شدن مدیر، مجوزهای `roles.view`, `roles.edit`, `roles.configure` روی نقش سیستمی `admin` غیرقابل لغو هستند.
- هر مسیر بدون Middleware `permission:...` یا Policy در تست خودکار `RouteAuthorizationTest` شکست می‌خورد (`P19`).
