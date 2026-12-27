# DOC-09: گزارش عملکرد اختصاصی و اعلان‌ها

## 1. Page ID
`DOC-09`

## 2. Page Name
گزارش عملکرد اختصاصی و اعلان‌ها

## 3. Purpose
نمایش شاخص‌های عملکرد شخصی پزشک و مرکز اعلان‌های او.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/performance`

## 6. Layout
`layouts/app`

## 7. Components
`x-kpi-card`, `x-chart`, `x-jalali-picker`, `x-table`, `x-button` (چاپ/CSV), لیست اعلان‌ها

## 8. User Flow
انتخاب بازه زمانی → مشاهده تعداد کل رزرو، تکمیل‌شده، لغوشده، عدم حضور، نرخ تکمیل، نمودار روند و لیست اعلان‌ها.

## 9. Data Source
`ReportingService` (محدود به پزشک جاری) + `notifications`.

## 10. Required Permissions
`reports.view` (OWN).

## 11. Actions
تغییر بازه، چاپ/CSV عملکرد خود، خوانده‌شدن اعلان‌ها.

## 12. Validation Rules
بازه زمانی معتبر.

## 13. Loading State
Skeleton نمودارها.

## 14. Empty State
Empty State در نبود نوبت در بازه.

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
چیدمان تک‌ستونه در موبایل.

## 17. Acceptance Criteria
آمار دقیقاً محدود به پزشک جاری و بدون نمایش آمار سایر پزشکان.

## 18. UI Test Cases
`UI-DOC-09-A`: تغییر بازه و محاسبه نرخ تکمیل. `UI-DOC-09-B`: علامت‌گذاری همه اعلان‌ها به‌عنوان خوانده‌شده.
