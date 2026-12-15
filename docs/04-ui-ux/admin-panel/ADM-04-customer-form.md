# ADM-04: ایجاد و ویرایش مشتری

## 1. Page ID
`ADM-04`

## 2. Page Name
ایجاد و ویرایش مشتری

## 3. Purpose
فرم استاندارد ثبت مشتری جدید (همراه با حساب کاربری) و ویرایش مشتری موجود.

## 4. Target Role
Admin

## 5. Route
`GET /admin/customers/create`, `GET /admin/customers/{customer}/edit`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-form.field`, `x-form.input`, `x-form.textarea`, `x-form.select`, `x-form.toggle`, `x-button`

## 8. User Flow
تکمیل اطلاعات هویتی، تماس، حساب کاربری (موبایل/نام کاربری/رمز اولیه یا تولید خودکار)، پزشک اختصاصی اولیه → ذخیره → هدایت به `ADM-03`.

## 9. Data Source
`customers`, `users`, لیست پزشکان فعال.

## 10. Required Permissions
`customers.create` / `customers.edit`.

## 11. Actions
ذخیره، انصراف، تولید رمز تصادفی امن.

## 12. Validation Rules
نام/نام خانوادگی الزامی؛ موبایل فرمت ایران (`09XXXXXXXXX`) یکتا بین فعال‌ها؛ کد ملی ۱۰ رقمی معتبر در صورت ورود؛ رمز عبور ≥ ۸ در ایجاد.

## 13. Loading State
دکمه ذخیره Loading و غیرفعال.

## 14. Empty State
کاربرد ندارد.

## 15. Error State
نمایش خطای اعتبارسنجی زیر هر فیلد با حفظ ورودی‌های قبلی (`old`).

## 16. Responsive Behavior
فرم دوستونه در دسکتاپ، تک‌ستونه در موبایل.

## 17. Acceptance Criteria
ثبت موفق مشتری هم‌زمان `users` + نقش `customer` + کد `CUS-...` بسازد.

## 18. UI Test Cases
`UI-ADM-04-A`: خطای موبایل تکراری. `UI-ADM-04-B`: ثبت موفق و هدایت به پروفایل.
