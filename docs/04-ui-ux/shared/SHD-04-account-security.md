# SHD-04: امنیت حساب و تغییر رمز عبور

## 1. Page ID
`SHD-04`

## 2. Page Name
امنیت حساب و تغییر رمز عبور

## 3. Purpose
تغییر رمز عبور کاربر جاری و اجرای الزام تغییر رمز پس از بازنشانی توسط مدیر (`must_change_password`).

## 4. Target Role
Admin / Doctor / Customer

## 5. Route
`GET /account/security`, `POST /account/security/password`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-form.input` (با نمایش/مخفی), `x-button`, `x-alert`, `x-toast`

## 8. User Flow
ورود به صفحه (یا هدایت اجباری پس از Reset) → وارد کردن رمز فعلی، رمز جدید و تکرار → ذخیره → باطل شدن سایر نشست‌ها و Toast موفقیت.

## 9. Data Source
`users` کاربر جاری.

## 10. Required Permissions
`auth` (کاربر فقط رمز خودش را تغییر می‌دهد).

## 11. Actions
تغییر رمز عبور، مشاهده تاریخ آخرین ورود و خروج از سایر دستگاه‌ها.

## 12. Validation Rules
رمز فعلی صحیح؛ رمز جدید ≥ `user.password_min_length` (پیش‌فرض ۸)، متفاوت از رمز فعلی، تطابق با تکرار.

## 13. Loading State
دکمه غیرفعال با Spinner.

## 14. Empty State
در حالت عادی بدون بنر اجباری؛ در حالت `must_change_password=1` بنر هشدار ثابت.

## 15. Error State
نمایش خطای زیر فیلد برای رمز فعلی نادرست یا عدم تطابق.

## 16. Responsive Behavior
کارت متمرکز `max-w-xl`، تمام‌عرض در موبایل.

## 17. Acceptance Criteria
تغییر رمز موفق پرچم `must_change_password` را `0` کرده و رویداد `auth` ثبت کند.

## 18. UI Test Cases
`UI-SHD-04-A`: مسدودسازی سایر صفحات تا زمان تغییر رمز اجباری. `UI-SHD-04-B`: تغییر موفق رمز و خروج سایر نشست‌ها.
