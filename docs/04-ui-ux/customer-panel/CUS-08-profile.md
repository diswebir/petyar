# CUS-08: پروفایل مشتری، پزشک اختصاصی و اعلان‌ها

## 1. Page ID
`CUS-08`

## 2. Page Name
پروفایل مشتری، پزشک اختصاصی و اعلان‌ها

## 3. Purpose
مشاهده و ویرایش فیلدهای مجاز پروفایل مشتری، مشاهده اطلاعات پزشک اختصاصی و مدیریت اعلان‌ها.

## 4. Target Role
Customer

## 5. Route
`GET /customer/profile`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (اطلاعات من / پزشک اختصاصی / اعلان‌ها), `x-card`, `x-form.input`, `x-form.textarea`, `x-button`, `x-badge`

## 8. User Flow
ویرایش تلفن دوم/نشانی/تماس اضطراری/ایمیل (موبایل و کد ملی فقط خواندنی) → یا مشاهده کارت پزشک اختصاصی → یا خواندن اعلان‌ها.

## 9. Data Source
`customers`, `users`, `doctor_customer_assignments` (فعال), `notifications`.

## 10. Required Permissions
`customers.view` (OWN), `customers.edit` (OWN فیلد مجاز).

## 11. Actions
ذخیره تغییرات مجاز، رفتن به تغییر رمز (`SHD-04`)، رزرو با پزشک اختصاصی، خوانده‌شدن اعلان‌ها.

## 12. Validation Rules
فرمت ایمیل و تلفن دوم معتبر.

## 13. Loading State
Loading روی ذخیره.

## 14. Empty State
در نبود پزشک اختصاصی: «هنوز پزشک اختصاصی تعیین نشده است».

## 15. Error State
خطای زیر فیلد؛ تغییر موبایل/کد ملی حتی در دست‌کاری POST نادیده گرفته شود.

## 16. Responsive Behavior
تک‌ستونه در موبایل.

## 17. Acceptance Criteria
فیلدهای غیرمجاز (`mobile`, `national_code`, `customer_code`) از طریق Mass Assignment قابل تغییر نباشند.

## 18. UI Test Cases
`UI-CUS-08-A`: ویرایش موفق نشانی. `UI-CUS-08-B`: نادیده گرفتن تغییر دستی موبایل در POST.
