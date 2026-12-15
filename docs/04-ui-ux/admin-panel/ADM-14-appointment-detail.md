# ADM-14: جزئیات نوبت و تاریخچه وضعیت

## 1. Page ID
`ADM-14`

## 2. Page Name
جزئیات نوبت و تاریخچه وضعیت

## 3. Purpose
مشاهده کامل اطلاعات نوبت، اسنپ‌شات مدت/Buffer، انجام گذارهای مجاز وضعیت و دیدن تاریخچه کامل تغییرات.

## 4. Target Role
Admin

## 5. Route
`GET /admin/appointments/{appointment}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-status-badge`, `x-button`, `x-modal` (لغو/رد با دلیل اجباری), `x-alert`, تایم‌لاین تاریخچه

## 8. User Flow
مشاهده مشخصات مشتری/حیوان/پزشک/زمان/Buffer → اجرای دکمه‌های فقط-مجاز State Machine → ثبت دلیل در لغو/رد → مشاهده تایم‌لاین `appointment_status_history`.

## 9. Data Source
`appointments`, `appointment_status_history`, `visits` (در صورت تکمیل).

## 10. Required Permissions
`appointments.view` (+ `approve`, `cancel`, `complete`, `mark_no_show`).

## 11. Actions
تأیید، رد، لغو، شروع ویزیت، عدم حضور، تغییر زمان (Reschedule)، لینک به پرونده حیوان و ویزیت.

## 12. Validation Rules
دلیل اجباری برای لغو و رد (≥ ۵ کاراکتر)؛ گذار مطابق State Machine.

## 13. Loading State
Loading روی دکمه تغییر وضعیت.

## 14. Empty State
در نبود ویزیت: «هنوز ویزیتی برای این نوبت ثبت نشده».

## 15. Error State
نمایش خطای `422` در گذار نامعتبر.

## 16. Responsive Behavior
دوستونه در دسکتاپ، تک‌ستونه در موبایل.

## 17. Acceptance Criteria
فقط دکمه‌های گذار مجاز وضعیت فعلی نمایش داده شوند؛ تمام تغییرات با نام کاربر و زمان شمسی ثبت شوند.

## 18. UI Test Cases
`UI-ADM-14-A`: رد کردن لغو بدون دلیل. `UI-ADM-14-B`: تأیید نوبت و افزودن ردیف به تایم‌لاین.
