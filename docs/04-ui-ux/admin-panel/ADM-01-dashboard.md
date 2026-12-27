# ADM-01: داشبورد مدیریت

## 1. Page ID
`ADM-01`

## 2. Page Name
داشبورد مدیریت

## 3. Purpose
نمایش ۱۸ شاخص کلیدی، تفکیک رزرو از مراجعه انجام‌شده، نمودار روند و عملکرد پزشکان با ۷ فیلتر زمانی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/dashboard`

## 6. Layout
`layouts/app`

## 7. Components
`x-kpi-card`, `x-chart` (خطی/دایره‌ای/ستونی), `x-table`, `x-jalali-picker`, `x-badge`, `x-alert` (هشدار Cron غیرفعال)

## 8. User Flow
انتخاب یکی از ۷ فیلتر زمانی (امروز/دیروز/هفته/ماه/۳ماه/سال/سفارشی) → بارگذاری KPIها و نمودارها → کلیک روی دسترسی سریع یا هر ردیف.

## 9. Data Source
`DashboardService` (`MOD-08`) روی `customers`, `pets`, `doctors`, `appointments`, `visits`, `pet_types`.

## 10. Required Permissions
`dashboard.view` (Admin).

## 11. Actions
تغییر فیلتر زمانی، باز کردن ثبت نوبت/مشتری/بکاپ سریع، رفتن به گزارش کامل.

## 12. Validation Rules
در بازه سفارشی: هر دو تاریخ شمسی معتبر و `from <= to`.

## 13. Loading State
Skeleton کارت‌های KPI و نمودارها هنگام تغییر بازه.

## 14. Empty State
در نبود داده در بازه: نمودار Empty State و مقدار `۰` (نه خالی).

## 15. Error State
بنر خطای قابل تلاش مجدد در خطای بارگذاری AJAX نمودار؛ بنر هشدار در صورت از کار افتادن Cron بیش از ۱۵ دقیقه.

## 16. Responsive Behavior
KPIها: ۴ ستون در دسکتاپ، ۲ ستون در تبلت/موبایل؛ نمودارها زیر هم در `< 1024px`.

## 17. Acceptance Criteria
هر ۱۸ شاخص با فرمول `REPORTING_ENGINE.md` منطبق و عدد رزروها از مراجعات انجام‌شده جدا باشد.

## 18. UI Test Cases
`UI-ADM-01-A`: تغییر ۷ فیلتر زمانی و به‌روزرسانی ارقام. `UI-ADM-01-B`: نمایش تفکیک رزرو و مراجعه در نمودار. `UI-ADM-01-C`: واکنش‌گرایی بدون اسکرول افقی.
