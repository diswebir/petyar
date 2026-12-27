# DOC-03: مدیریت نوبت‌های پزشک

## 1. Page ID
`DOC-03`

## 2. Page Name
مدیریت نوبت‌های پزشک

## 3. Purpose
فهرست نوبت‌های پزشک با تب‌های سریع (در انتظار، امروز، آینده، گذشته) و اکشن‌های مدیریت نوبت.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/appointments`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs`, `x-table`, `x-status-badge`, `x-modal` (رد/لغو با دلیل / ثبت نوبت), `x-pagination`

## 8. User Flow
انتخاب تب → جست‌وجو یا فیلتر → تأیید/رد/لغو یا باز کردن `DOC-04`.

## 9. Data Source
`appointments` پزشک جاری.

## 10. Required Permissions
`appointments.view` (OWN).

## 11. Actions
تأیید، رد (دلیل اجباری)، لغو (دلیل اجباری)، عدم حضور، ثبت نوبت جدید.

## 12. Validation Rules
دلیل اجباری برای رد و لغو.

## 13. Loading State
Skeleton جدول.

## 14. Empty State
Empty State متناسب با هر تب.

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
پزشک فقط نوبت‌های خودش را می‌بیند؛ رد/لغو بدون دلیل مسدود شود.

## 18. UI Test Cases
`UI-DOC-03-A`: فیلتر تب «در انتظار تأیید». `UI-DOC-03-B`: رد نوبت با دلیل و آزادسازی ظرفیت.
