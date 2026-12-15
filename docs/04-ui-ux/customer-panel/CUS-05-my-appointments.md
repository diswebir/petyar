# CUS-05: نوبت‌های من و مراجعات دوره‌ای

## 1. Page ID
`CUS-05`

## 2. Page Name
نوبت‌های من و مراجعات دوره‌ای

## 3. Purpose
مشاهده نوبت‌های آینده، گذشته و برنامه‌های مراجعات دوره‌ای (با تفکیک یادآوری از رزرو قطعی).

## 4. Target Role
Customer

## 5. Route
`GET /customer/appointments`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (آینده / گذشته / مراجعات دوره‌ای), `x-table`, `x-status-badge`, `x-badge` (یادآوری), `x-pagination`, `x-button`

## 8. User Flow
انتخاب تب → مشاهده وضعیت و کد نوبت → ورود به `CUS-06`.

## 9. Data Source
`appointments` و `recurring_appointment_series` مالک جاری.

## 10. Required Permissions
`appointments.view` (OWN).

## 11. Actions
فیلتر وضعیت، مشاهده جزئیات، دکمه «رزرو نوبت جدید».

## 12. Validation Rules
فیلتر معتبر.

## 13. Loading State
Skeleton لیست.

## 14. Empty State
«هنوز نوبتی ثبت نکرده‌اید» + دکمه رزرو.

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
یادآوری‌های دوره‌ای با برچسب واضح «یادآوری — نیاز به رزرو قطعی» از نوبت‌های قطعی تفکیک شوند.

## 18. UI Test Cases
`UI-CUS-05-A`: تفکیک تب آینده و گذشته. `UI-CUS-05-B`: نمایش برچسب یادآوری دوره‌ای.
