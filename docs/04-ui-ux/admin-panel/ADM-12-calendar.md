# ADM-12: تقویم تجمیعی و تفکیکی پزشکان

## 1. Page ID
`ADM-12`

## 2. Page Name
تقویم تجمیعی و تفکیکی پزشکان

## 3. Purpose
مشاهده تقویم شمسی کلینیک برای همه پزشکان (تجمیعی) یا تک‌پزشک با نمای روز/هفته/ماه و ثبت نوبت مستقیم.

## 4. Target Role
Admin

## 5. Route
`GET /admin/calendar`

## 6. Layout
`layouts/app`

## 7. Components
`x-jalali-calendar`, `x-form.select` (پزشک/وضعیت), `x-form.input` (جست‌وجوی مشتری), `x-drawer` (جزئیات نوبت), `x-modal` (ثبت نوبت سریع), `x-badge`

## 8. User Flow
انتخاب پزشک (همه یا یک نفر) و نما (روز/هفته/ماه) → مشاهده نوبت‌ها، شیفت‌ها، تعطیلات و اسلات آزاد → کلیک روی نوبت (Drawer جزئیات) یا اسلات آزاد (Modal ثبت نوبت).

## 9. Data Source
`CalendarController` (JSON از `appointments`, `holidays_and_exceptions`, `AvailabilityEngine`).

## 10. Required Permissions
`appointments.view`.

## 11. Actions
جابه‌جایی روز/هفته/ماه، رفتن به «امروز»، فیلتر پزشک/وضعیت، جست‌وجو، ثبت نوبت، تغییر وضعیت سریع از Drawer.

## 12. Validation Rules
تاریخ و فیلترهای معتبر.

## 13. Loading State
Skeleton شبکه تقویم هنگام واکشی AJAX.

## 14. Empty State
نمایش «تعطیل» یا «بدون نوبت».

## 15. Error State
Toast خطا با دکمه تلاش مجدد.

## 16. Responsive Behavior
در موبایل نمای پیش‌فرض روزانه؛ نوار فیلتر داخل Drawer.

## 17. Acceptance Criteria
شروع هفته از شنبه؛ روزهای تعطیل متمایز؛ لینک مستقیم به پرونده حیوان از Drawer.

## 18. UI Test Cases
`UI-ADM-12-A`: تعویض بین نمای تجمیعی و تک‌پزشک. `UI-ADM-12-B`: ثبت نوبت از روی اسلات آزاد.
