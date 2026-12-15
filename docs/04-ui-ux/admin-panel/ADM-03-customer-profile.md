# ADM-03: پروفایل کامل مشتری

## 1. Page ID
`ADM-03`

## 2. Page Name
پروفایل کامل مشتری

## 3. Purpose
نمایش متمرکز تمام اطلاعات مشتری، حیوانات، نوبت‌ها، مراجعات، اختصاص پزشک، یادداشت‌های مدیریتی و تاریخچه تغییرات.

## 4. Target Role
Admin

## 5. Route
`GET /admin/customers/{customer}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-tabs`, `x-table`, `x-pet-card`, `x-badge`, `x-modal` (اختصاص پزشک / بازنشانی رمز), `x-confirm-modal`, `x-alert`

## 8. User Flow
مشاهده خلاصه بالای صفحه → جابه‌جایی بین ۷ تب (اطلاعات پایه، حیوانات، نوبت‌ها، مراجعات، پزشک اختصاصی و تاریخچه، یادداشت‌های مدیریتی، تاریخچه تغییرات).

## 9. Data Source
`customers`, `users`, `pets`, `appointments`, `visits`, `doctor_customer_assignments`, `customer_notes`, `audit_logs`.

## 10. Required Permissions
`customers.view` (+ `customer_notes.*`, `doctor_assignments.*`, `users.reset_password`).

## 11. Actions
ویرایش، بایگانی، بازنشانی رمز عبور (نمایش یک‌باره رمز موقت)، اختصاص/تغییر پزشک با دلیل، افزودن/حذف یادداشت مدیریتی، افزودن حیوان، ثبت نوبت.

## 12. Validation Rules
دلیل تغییر پزشک (اختیاری/توصیه‌شده)؛ متن یادداشت الزامی (≤ ۵۰۰۰ کاراکتر).

## 13. Loading State
Skeleton هنگام تعویض تب.

## 14. Empty State
پیام خالی اختصاصی برای هر تب (مثلاً «هنوز یادداشتی ثبت نشده»).

## 15. Error State
Toast خطا در صورت شکست اکشن.

## 16. Responsive Behavior
تب‌ها در موبایل افقی اسکرول‌پذیر؛ هدر پروفایل عمودی.

## 17. Acceptance Criteria
رمز موقت فقط یک بار نمایش داده شود و کپی شود؛ تاریخچه اختصاص پزشک کامل باشد.

## 18. UI Test Cases
`UI-ADM-03-A`: تغییر پزشک اختصاصی و ثبت در تب تاریخچه. `UI-ADM-03-B`: افزودن یادداشت مدیریتی با پرچم محرمانه.
