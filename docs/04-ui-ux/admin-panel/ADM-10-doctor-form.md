# ADM-10: ایجاد و ویرایش پزشک

## 1. Page ID
`ADM-10`

## 2. Page Name
ایجاد و ویرایش پزشک

## 3. Purpose
فرم ایجاد حساب و پروفایل پزشک جدید یا ویرایش اطلاعات حرفه‌ای و پیش‌فرض‌های زمانی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/doctors/create`, `GET /admin/doctors/{doctor}/edit`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-form.input`, `x-form.textarea`, `x-form.file`, `x-form.toggle`, `x-button`

## 8. User Flow
تکمیل نام، موبایل/نام کاربری، رمز (در ایجاد)، تخصص، شماره نظام، مدت ویزیت (پیش‌فرض ۳۰)، Buffer (پیش‌فرض ۱۰)، رنگ تقویم، تصویر → ذخیره.

## 9. Data Source
`doctors`, `users`, `settings` (پیش‌فرض‌ها).

## 10. Required Permissions
`doctors.create` / `doctors.edit`.

## 11. Actions
ذخیره، انصراف.

## 12. Validation Rules
تخصص الزامی؛ مدت `5..480`؛ Buffer `0..180`؛ رنگ HEX معتبر؛ موبایل یکتا.

## 13. Loading State
Loading روی دکمه ذخیره.

## 14. Empty State
کاربرد ندارد.

## 15. Error State
خطای زیر فیلد + یادآوری «تغییر مدت/Buffer روی نوبت‌های قبلی اثر نمی‌گذارد».

## 16. Responsive Behavior
دوستونه در دسکتاپ، تک‌ستونه در موبایل.

## 17. Acceptance Criteria
ساخت هم‌زمان `users` + نقش `doctor` + `doctors` با کد `DOC-...`.

## 18. UI Test Cases
`UI-ADM-10-A`: رد Buffer منفی. `UI-ADM-10-B`: ثبت موفق پزشک جدید.
