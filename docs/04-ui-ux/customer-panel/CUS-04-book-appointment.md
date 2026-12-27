# CUS-04: رزرو نوبت جدید (مشتری)

## 1. Page ID
`CUS-04`

## 2. Page Name
رزرو نوبت جدید (مشتری)

## 3. Purpose
فرآیند ساده و گام‌به‌گام رزرو نوبت در زمان‌های واقعاً آزاد محاسبه‌شده در Backend.

## 4. Target Role
Customer

## 5. Route
`GET /customer/appointments/create`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-form.select`, `x-jalali-picker` (با نمایش روزهای تعطیل/بسته), شبکه دکمه‌های اسلات آزاد، `x-form.textarea`, `x-button`, `x-alert`

## 8. User Flow
۱) انتخاب حیوان → ۲) انتخاب پزشک (پیش‌فرض پزشک اختصاصی) و نوع مراجعه → ۳) انتخاب تاریخ شمسی → ۴) دریافت AJAX اسلات‌های آزاد و انتخاب اسلات → ۵) توضیح اختیاری و تأیید نهایی.

## 9. Data Source
`pets` مالک، `doctors` مجاز، `visit_types` (`allow_customer_booking=1`)، `AvailabilityEngine`.

## 10. Required Permissions
`appointments.create` (OWN+COND).

## 11. Actions
دریافت اسلات‌های آزاد، ثبت نوبت.

## 12. Validation Rules
حیوان متعلق به مشتری؛ پزشک مجاز؛ اسلات آزاد و در بازه `min_notice..max_advance`؛ رعایت سقف‌های روزانه/هفتگی/فعال.

## 13. Loading State
Skeleton شبکه اسلات‌ها هنگام تغییر پزشک/تاریخ/نوع مراجعه؛ Loading دکمه ثبت.

## 14. Empty State
«در این تاریخ زمان آزادی برای این پزشک وجود ندارد؛ لطفاً روز دیگری انتخاب کنید».

## 15. Error State
در `409 Conflict`: پیام «این زمان لحظاتی پیش رزرو شد» + رفرش خودکار اسلات‌ها؛ در عبور از سقف روزانه/هفتگی: پیام دقیق فارسی.

## 16. Responsive Behavior
تک‌ستونه روان در موبایل؛ دکمه‌های اسلات در شبکه ۲–۳ ستونه لمسی.

## 17. Acceptance Criteria
هیچ اسلاتی در سمت کلاینت محاسبه نشود؛ Buffer و تعطیلات دقیقاً اعمال شوند.

## 18. UI Test Cases
`UI-CUS-04-A`: نمایش اسلات‌های `09:00-09:30` و `09:40-10:10`. `UI-CUS-04-B`: مدیریت `409` با رفرش خودکار اسلات‌ها.
