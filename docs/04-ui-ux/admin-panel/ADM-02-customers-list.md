# ADM-02: فهرست مشتریان

## 1. Page ID
`ADM-02`

## 2. Page Name
فهرست مشتریان

## 3. Purpose
مشاهده، جست‌وجو، فیلتر پیشرفته، بایگانی و مدیریت کلیه مشتریان کلینیک.

## 4. Target Role
Admin

## 5. Route
`GET /admin/customers`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-drawer` (فیلتر پیشرفته), `x-form.input`, `x-form.select`, `x-jalali-picker`, `x-pagination`, `x-button`, `x-badge`, `x-confirm-modal`

## 8. User Flow
مشاهده لیست صفحه‌بندی‌شده → جست‌وجو (نام/موبایل/کد) یا فیلتر (وضعیت، پزشک اختصاصی، دارای حیوان ویزیت‌نشده، تاریخ ثبت) → مشاهده پروفایل، ویرایش یا بایگانی.

## 9. Data Source
`CustomerQueryService` (`customers`, `users`, `pets` count, `doctor_customer_assignments`).

## 10. Required Permissions
`customers.view` (ایجاد/ویرایش/بایگانی با مجوزهای متناظر).

## 11. Actions
افزودن مشتری، جست‌وجو، فیلتر، مرتب‌سازی، خروجی سریع CSV، بایگانی/بازیابی، ورود به پروفایل.

## 12. Validation Rules
پارامترهای فیلتر و تاریخ شمسی معتبر.

## 13. Loading State
Skeleton جدول هنگام فیلتر.

## 14. Empty State
حالت خالی اولیه («هنوز مشتری ثبت نشده» + CTA) و حالت «نتیجه‌ای یافت نشد» + دکمه پاک کردن فیلتر.

## 15. Error State
هشدار هنگام تلاش برای بایگانی مشتری دارای نوبت فعال.

## 16. Responsive Behavior
در موبایل تبدیل جدول به کارت‌های فشرده؛ فیلترها درون Drawer.

## 17. Acceptance Criteria
بدون N+1 Query؛ تعداد حیوانات کل و ویزیت‌نشده دقیق باشد؛ کد `CUS-...` با `dir=ltr`.

## 18. UI Test Cases
`UI-ADM-02-A`: جست‌وجو با نام/موبایل/کد. `UI-ADM-02-B`: فیلتر پزشک اختصاصی و نمایش No Search Results.
