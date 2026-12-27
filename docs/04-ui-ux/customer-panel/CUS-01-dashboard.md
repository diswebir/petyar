# CUS-01: داشبورد مشتری

## 1. Page ID
`CUS-01`

## 2. Page Name
داشبورد مشتری

## 3. Purpose
نمایش ۱۱ مؤلفه خلاصه حیوانات، نزدیک‌ترین نوبت، نوبت‌های آینده/دوره‌ای، پزشک اختصاصی و دسترسی‌های سریع.

## 4. Target Role
Customer

## 5. Route
`GET /customer/dashboard`

## 6. Layout
`layouts/app`

## 7. Components
`x-kpi-card`, `x-card`, `x-status-badge`, `x-button`, `x-modal` (افزودن سریع حیوان), لیست اعلان‌ها

## 8. User Flow
ورود مشتری → مشاهده ۳ KPI (کل حیوانات، ویزیت‌شده، ویزیت‌نشده + سهمیه) → کارت نزدیک‌ترین نوبت → کارت پزشک اختصاصی → نوبت‌های آینده و دوره‌ای → آخرین مراجعات → اعلان‌ها.

## 9. Data Source
داده‌های فقط `customer_id` جاری (`pets`, `appointments`, `visits`, `doctor_customer_assignments`, `notifications`).

## 10. Required Permissions
`dashboard.view` (OWN).

## 11. Actions
دکمه سریع «رزرو نوبت»، دکمه سریع «افزودن حیوان»، مشاهده جزئیات نوبت، خواندن اعلان‌ها.

## 12. Validation Rules
کاربرد ندارد.

## 13. Loading State
Skeleton کارت‌ها.

## 14. Empty State
حالت خوشامد برای مشتری بدون حیوان («اولین حیوان خود را ثبت کنید»).

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
تک‌ستونه مرتب در موبایل با اولویت نزدیک‌ترین نوبت و دکمه‌های سریع.

## 17. Acceptance Criteria
پوشش کامل هر ۱۱ مؤلفه `FR-021`؛ صفر داده از سایر مشتریان.

## 18. UI Test Cases
`UI-CUS-01-A`: بررسی صحت شمارنده‌های کل/ویزیت‌شده/نشده. `UI-CUS-01-B`: نمایش پزشک اختصاصی.
