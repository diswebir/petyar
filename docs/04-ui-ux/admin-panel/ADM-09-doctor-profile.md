# ADM-09: پروفایل، برنامه کاری و عملکرد پزشک (ادمین)

## 1. Page ID
`ADM-09`

## 2. Page Name
پروفایل، برنامه کاری و عملکرد پزشک (ادمین)

## 3. Purpose
مشاهده کامل پزشک، ویرایش/تأیید شیفت‌ها و مرخصی‌ها، مشتریان اختصاص‌یافته و شاخص عملکرد.

## 4. Target Role
Admin

## 5. Route
`GET /admin/doctors/{doctor}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-tabs`, `x-kpi-card`, `x-table`, `x-modal`, `x-badge`, `x-button`

## 8. User Flow
تب‌های: اطلاعات حرفه‌ای، برنامه کاری و شیفت‌ها، مرخصی‌ها، مشتریان اختصاصی، نوبت‌ها، گزارش عملکرد.

## 9. Data Source
`doctors`, `doctor_schedules`, `doctor_leaves_and_exceptions`, `doctor_customer_assignments`, `appointments`, `visits`.

## 10. Required Permissions
`doctors.view` (+ `doctor_schedules.configure`, `doctor_schedules.approve`).

## 11. Actions
ویرایش، تأیید/رد شیفت یا مرخصی در انتظار، افزودن شیفت/مرخصی، بازنشانی رمز، باز کردن تقویم پزشک.

## 12. Validation Rules
شیفت پزشک زیرمجموعه کلینیک؛ `start_time < end_time`؛ استراحت میان‌روز داخل شیفت.

## 13. Loading State
Skeleton تب‌ها.

## 14. Empty State
پیام خالی در هر تب.

## 15. Error State
هشدار هنگام ثبت مرخصی روی روز دارای نوبت فعال.

## 16. Responsive Behavior
تب‌های اسکرول‌پذیر در موبایل.

## 17. Acceptance Criteria
آمار عملکرد دقیق (نرخ تکمیل، عدم حضور، لغو) مطابق `REPORTING_ENGINE.md`.

## 18. UI Test Cases
`UI-ADM-09-A`: افزودن شیفت خارج از ساعت کلینیک و خطای `422`. `UI-ADM-09-B`: تأیید مرخصی.
