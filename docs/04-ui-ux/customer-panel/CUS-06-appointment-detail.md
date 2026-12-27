# CUS-06: جزئیات نوبت و لغو نوبت (مشتری)

## 1. Page ID
`CUS-06`

## 2. Page Name
جزئیات نوبت و لغو نوبت (مشتری)

## 3. Purpose
مشاهده کد نوبت، زمان شمسی، پزشک، حیوان، وضعیت و امکان لغو در صورت رعایت مهلت قانونی.

## 4. Target Role
Customer

## 5. Route
`GET /customer/appointments/{appointment}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-status-badge`, `x-button`, `x-modal` (تأیید لغو + دلیل), `x-alert`

## 8. User Flow
مشاهده جزئیات → اگر `pending`/`confirmed` و در مهلت لغو (`≥ 6h`): نمایش دکمه «لغو نوبت» → تأیید در Modal → بروزرسانی وضعیت و نمایش پیام.

## 9. Data Source
`appointments` مالک جاری، `appointment_status_history` (فیلترشده).

## 10. Required Permissions
`appointments.view` (OWN), `appointments.cancel` (OWN+COND).

## 11. Actions
لغو نوبت، رفتن به پرونده حیوان، رزرو مجدد.

## 12. Validation Rules
رعایت `cancellation_deadline_hours` و `max_cancellations_per_month`.

## 13. Loading State
Loading روی دکمه لغو.

## 14. Empty State
کاربرد ندارد.

## 15. Error State
در صورت گذشتن از مهلت لغو: نمایش پیام «امکان لغو آنلاین تا ۶ ساعت قبل از نوبت است؛ با کلینیک تماس بگیرید».

## 16. Responsive Behavior
تک‌ستونه متمرکز در موبایل.

## 17. Acceptance Criteria
`internal_notes` هرگز نمایش داده نشود؛ پس از لغو ظرفیت پزشک فوراً آزاد شود.

## 18. UI Test Cases
`UI-CUS-06-A`: لغو موفق در مهلت مجاز. `UI-CUS-06-B`: عدم امکان لغو ۲ ساعت قبل از نوبت.
