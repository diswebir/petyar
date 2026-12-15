# DOC-02: تقویم اختصاصی پزشک

## 1. Page ID
`DOC-02`

## 2. Page Name
تقویم اختصاصی پزشک

## 3. Purpose
تقویم شمسی اختصاصی پزشک در سه نمای روزانه، هفتگی و ماهانه با نمایش اسلات آزاد، نوبت‌ها، شیفت و مرخصی.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/calendar`

## 6. Layout
`layouts/app`

## 7. Components
`x-jalali-calendar`, `x-form.select` (وضعیت), `x-form.input` (جست‌وجوی مشتری), `x-drawer` (جزئیات نوبت), `x-modal` (ثبت نوبت از تقویم)

## 8. User Flow
انتخاب نما (روز/هفته/ماه) → فیلتر وضعیت/جست‌وجوی مشتری → کلیک روی اسلات آزاد برای ثبت نوبت داخل کلینیک یا روی نوبت برای مدیریت سریع.

## 9. Data Source
`appointments`, `doctor_schedules`, `doctor_leaves_and_exceptions`, `holidays_and_exceptions` (فقط پزشک جاری).

## 10. Required Permissions
`appointments.view` (OWN).

## 11. Actions
جابه‌جایی تاریخ، فیلتر، ثبت نوبت، تأیید/رد/لغو از Drawer، لینک سریع به `DOC-06`.

## 12. Validation Rules
تاریخ و فیلتر معتبر.

## 13. Loading State
Skeleton تقویم.

## 14. Empty State
نمایش «روز مرخصی» / «تعطیل کلینیک» / «بدون نوبت».

## 15. Error State
Toast خطا با تلاش مجدد.

## 16. Responsive Behavior
پیش‌فرض نمای روزانه در موبایل.

## 17. Acceptance Criteria
نمایش دقیق اسلات آزاد با لحاظ Buffer؛ شروع هفته از شنبه.

## 18. UI Test Cases
`UI-DOC-02-A`: تعویض نماهای روز/هفته/ماه. `UI-DOC-02-B`: ثبت نوبت از روی اسلات آزاد.
