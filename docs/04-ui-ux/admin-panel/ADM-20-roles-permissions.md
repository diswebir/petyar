# ADM-20: مدیریت نقش‌ها و ماتریس مجوزها

## 1. Page ID
`ADM-20`

## 2. Page Name
مدیریت نقش‌ها و ماتریس مجوزها

## 3. Purpose
مشاهده و تنظیم ماتریس مجوزهای RBAC برای نقش‌های سیستمی و سفارشی آتی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/roles`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-table` (ماتریس ماژول × ۹ عملیات), Checkbox, `x-modal` (نقش جدید), `x-button`, `x-badge`

## 8. User Flow
انتخاب نقش → مشاهده/تغییر تیک مجوزها → ذخیره → ابطال کش مجوزها و ثبت در `audit_logs`.

## 9. Data Source
`roles`, `permissions`, `role_permission`.

## 10. Required Permissions
`roles.configure`.

## 11. Actions
ایجاد نقش سفارشی، ویرایش مجوزها، حذف نقش سفارشی بدون کاربر.

## 12. Validation Rules
نام نقش یکتا؛ جلوگیری از حذف ۳ نقش سیستمی؛ جلوگیری از لغو `roles.*` روی نقش `admin`.

## 13. Loading State
Loading روی ذخیره.

## 14. Empty State
کاربرد ندارد.

## 15. Error State
پیام خطا هنگام تلاش برای حذف نقش دارای کاربر.

## 16. Responsive Behavior
آکاردئون به تفکیک ماژول در موبایل.

## 17. Acceptance Criteria
تغییر مجوز بلافاصله در درخواست بعدی کاربر دارای آن نقش اعمال شود.

## 18. UI Test Cases
`UI-ADM-20-A`: غیرفعال بودن تیک `roles.configure` روی نقش `admin`. `UI-ADM-20-B`: لغو یک مجوز و تست `403`.
