# ADM-13: مدیریت نوبت‌ها و ثبت نوبت

## 1. Page ID
`ADM-13`

## 2. Page Name
مدیریت نوبت‌ها و ثبت نوبت

## 3. Purpose
فهرست کامل نوبت‌ها با فیلتر وضعیت/پزشک/تاریخ/منبع و فرم ثبت نوبت توسط مدیر.

## 4. Target Role
Admin

## 5. Route
`GET /admin/appointments`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-drawer` (فیلتر), `x-modal` (ثبت نوبت با انتخاب اسلات), `x-jalali-picker`, `x-status-badge`, `x-pagination`, `x-button`

## 8. User Flow
فیلتر نوبت‌ها → باز کردن جزئیات `ADM-14` یا کلیک «ثبت نوبت جدید» (انتخاب مشتری → حیوان → پزشک → نوع مراجعه → تاریخ → اسلات آزاد → ثبت).

## 9. Data Source
`appointments`, `customers`, `pets`, `doctors`, `visit_types`, `AvailabilityEngine`.

## 10. Required Permissions
`appointments.view` (+ `appointments.create`).

## 11. Actions
فیلتر، جست‌وجو، ثبت نوبت (عادی یا فوری با `override_notice_window`)، لینک به تقویم و رزرو دوره‌ای.

## 12. Validation Rules
حیوان متعلق به مشتری؛ اسلات آزاد؛ کنترل `409 Conflict`.

## 13. Loading State
Skeleton جدول و اسلات‌ها.

## 14. Empty State
Empty State و No Search Results.

## 15. Error State
پیام روشن در صورت پر شدن هم‌زمان اسلات (`409`) و رفرش اسلات‌ها.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
ثبت نوبت با `source='admin_panel'` و `created_by` مدیر انجام شود.

## 18. UI Test Cases
`UI-ADM-13-A`: فیلتر بر اساس ۸ وضعیت. `UI-ADM-13-B`: ثبت نوبت جدید و نمایش در جدول.
