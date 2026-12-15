# ADM-08: فهرست پزشکان

## 1. Page ID
`ADM-08`

## 2. Page Name
فهرست پزشکان

## 3. Purpose
مشاهده و مدیریت پزشکان کلینیک، تخصص، وضعیت پذیرش نوبت و تعداد مشتریان اختصاصی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/doctors`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-badge`, `x-button`, `x-form.input`, `x-form.select`, `x-pagination`

## 8. User Flow
جست‌وجو/فیلتر تخصص و وضعیت → مشاهده پروفایل `ADM-09` یا ویرایش/بایگانی.

## 9. Data Source
`doctors`, `users`, شمارش مشتریان فعال و نوبت‌های امروز.

## 10. Required Permissions
`doctors.view`.

## 11. Actions
افزودن پزشک، ویرایش، فعال/غیرفعال پذیرش نوبت، ورود به پروفایل و تقویم.

## 12. Validation Rules
فیلترهای معتبر.

## 13. Loading State
Skeleton جدول.

## 14. Empty State
Empty State اولیه و بدون نتیجه.

## 15. Error State
منع بایگانی پزشک دارای نوبت فعال.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
نمایش رنگ تقویمی پزشک، کد `DOC-...`، مدت و Buffer پیش‌فرض.

## 18. UI Test Cases
`UI-ADM-08-A`: فیلتر پزشکان فعال. `UI-ADM-08-B`: تغییر وضعیت پذیرش نوبت.
