# DOC-05: مشتریان اختصاص‌یافته به پزشک

## 1. Page ID
`DOC-05`

## 2. Page Name
مشتریان اختصاص‌یافته به پزشک

## 3. Purpose
مشاهده مشتریان اختصاص‌یافته به پزشک و حیوانات آن‌ها (بدون یادداشت‌های فقط-مدیر).

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/customers`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-form.input`, `x-badge`, `x-pagination`, `x-button`

## 8. User Flow
جست‌وجو مشتری اختصاصی → مشاهده لیست حیوانات → ورود به `DOC-06` یا ثبت نوبت.

## 9. Data Source
`doctor_customer_assignments` (`is_active=1`, پزشک جاری) + `customers` + `pets`.

## 10. Required Permissions
`customers.view` (ASGN).

## 11. Actions
جست‌وجو، مشاهده حیوانات، رفتن به پرونده پزشکی، ثبت نوبت.

## 12. Validation Rules
پارامتر جست‌وجو.

## 13. Loading State
Skeleton جدول.

## 14. Empty State
«هنوز مشتری‌ای به شما اختصاص داده نشده است».

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
مشتریان سایر پزشکان و یادداشت‌های `visible_to_doctor=0` هرگز نمایش داده نشوند.

## 18. UI Test Cases
`UI-DOC-05-A`: عدم نمایش مشتری منتقل‌شده به پزشک دیگر. `UI-DOC-05-B`: دسترسی سریع به پرونده حیوان.
