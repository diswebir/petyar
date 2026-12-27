# DOC-01: داشبورد پزشک

## 1. Page ID
`DOC-01`

## 2. Page Name
داشبورد پزشک

## 3. Purpose
نمای خلاصه روزانه پزشک شامل نوبت‌های امروز، در انتظار تأیید، مشتریان اختصاصی و دسترسی سریع به تقویم و ویزیت.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/dashboard`

## 6. Layout
`layouts/app`

## 7. Components
`x-kpi-card`, `x-card`, `x-table`, `x-status-badge`, `x-button`

## 8. User Flow
ورود پزشک → مشاهده KPIها (نوبت امروز، در انتظار تأیید، ویزیت انجام‌شده این ماه، مشتریان اختصاصی) → لیست نوبت‌های امروز با دکمه‌های سریع تأیید/شروع/مشاهده.

## 9. Data Source
فقط رکوردهای `doctor_id = auth()->user()->doctor->id`.

## 10. Required Permissions
`dashboard.view` (Doctor).

## 11. Actions
تأیید سریع نوبت `pending`، شروع ویزیت، رفتن به تقویم، ثبت نوبت جدید.

## 12. Validation Rules
مطابق State Machine.

## 13. Loading State
Skeleton کارت‌ها.

## 14. Empty State
«امروز نوبتی ثبت نشده است».

## 15. Error State
Toast خطا در خطای تغییر وضعیت.

## 16. Responsive Behavior
۲ ستون KPI در موبایل، لیست کارت‌محور.

## 17. Acceptance Criteria
هیچ داده‌ای از پزشکان دیگر نمایش داده نشود.

## 18. UI Test Cases
`UI-DOC-01-A`: نمایش فقط نوبت‌های پزشک جاری. `UI-DOC-01-B`: تأیید سریع و به‌روزرسانی شمارنده.
