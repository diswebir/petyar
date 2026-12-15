# DOC-08: رزروهای دوره‌ای بیماران پزشک

## 1. Page ID
`DOC-08`

## 2. Page Name
رزروهای دوره‌ای بیماران پزشک

## 3. Purpose
ایجاد و مدیریت برنامه‌های دوره‌ای (واکسن/چکاپ/پیگیری) برای بیماران خود پزشک.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/recurring`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-modal` (ایجاد + پیش‌نمایش), `x-jalali-picker`, `x-badge`, `x-confirm-modal`

## 8. User Flow
مشابه `ADM-15` با محدودیت خودکار `doctor_id = پزشک جاری`.

## 9. Data Source
`recurring_appointment_series` پزشک جاری.

## 10. Required Permissions
`recurring_bookings.*` (OWN).

## 11. Actions
ایجاد، پیش‌نمایش، ویرایش/لغو تک‌مورد یا آینده.

## 12. Validation Rules
حداکثر ۵۲ تکرار؛ سیاست برخورد معتبر.

## 13. Loading State
Spinner پیش‌نمایش.

## 14. Empty State
Empty State.

## 15. Error State
نمایش تاریخ‌های دارای تداخل.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
پزشک نمی‌تواند برای پزشک دیگر سری دوره‌ای بسازد.

## 18. UI Test Cases
`UI-DOC-08-A`: ساخت سری یادآوری واکسن. `UI-DOC-08-B`: پیش‌نمایش و رد/انتقال روز تعطیل.
