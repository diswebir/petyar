# ADM-18: تنظیمات جامع سامانه و White Label

## 1. Page ID
`ADM-18`

## 2. Page Name
تنظیمات جامع سامانه و White Label

## 3. Purpose
مدیریت متمرکز هر ۱۹ دسته تنظیمات و ۱۳ مؤلفه شخصی‌سازی White Label بدون تغییر کد.

## 4. Target Role
Admin

## 5. Route
`GET /admin/settings`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (عمودی ۱۹ دسته), `x-card`, `x-form.input`, `x-form.toggle`, `x-form.select`, `x-form.file`, Color Picker با پیش‌نمایش کنتراست، `x-button`, `x-alert`

## 8. User Flow
انتخاب دسته از منوی راست → ویرایش مقادیر → ذخیره دسته → ثبت خودکار در `audit_logs` و پاک‌سازی کش → اعمال فوری.

## 9. Data Source
`SettingsRepository` (`settings`).

## 10. Required Permissions
`settings.configure` (+ `backups.configure_messengers` برای تب `integration`).

## 11. Actions
ذخیره تنظیمات هر دسته، آپلود لوگو/Favicon/تصویر ورود، بازنشانی رنگ به پیش‌فرض، رفتن به ساعات کاری/تعطیلات.

## 12. Validation Rules
اعتبارسنجی دقیق بر اساس نوع داده و محدودیت جدول `SETTINGS_MODULE.md`؛ رد SVG در آپلود لوگو؛ هشدار کنتراست < `4.5:1`.

## 13. Loading State
Loading روی دکمه ذخیره.

## 14. Empty State
کاربرد ندارد (مقادیر پیش‌فرض همواره Seed شده‌اند).

## 15. Error State
خطای زیر فیلد؛ هشدار هنگام فعال‌سازی IP Whitelist اگر IP فعلی مدیر در لیست نباشد (مسدودسازی خودقفل‌شدن!).

## 16. Responsive Behavior
منوی ۱۹ دسته در موبایل به Select تبدیل می‌شود.

## 17. Acceptance Criteria
تمام ۱۳ مؤلفه White Label بلافاصله پس از ذخیره در کل پنل‌ها و صفحه ورود دیده شوند.

## 18. UI Test Cases
`UI-ADM-18-A`: تغییر رنگ اصلی و بررسی CSS variable. `UI-ADM-18-B`: جلوگیری از فعال‌سازی IP Whitelist بدون IP فعلی مدیر.
