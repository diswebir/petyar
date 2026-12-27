# ADM-16: مرکز گزارش‌گیری ۱۷گانه

## 1. Page ID
`ADM-16`

## 2. Page Name
مرکز گزارش‌گیری ۱۷گانه

## 3. Purpose
اجرای ۱۷ گزارش مدیریتی با فیلتر ترکیبی، نمودار، جدول صفحه‌بندی‌شده و خروجی CSV/XLSX/PDF/چاپ.

## 4. Target Role
Admin

## 5. Route
`GET /admin/reports` و `GET /admin/reports/{type}`

## 6. Layout
`layouts/app` (+ `layouts/print`)

## 7. Components
`x-card`, `x-table`, `x-chart`, `x-jalali-picker`, `x-form.select`, `x-pagination`, `x-dropdown` (خروجی‌ها)

## 8. User Flow
انتخاب گزارش از فهرست ۱۷گانه → اعمال فیلترهای ترکیبی → مشاهده خلاصه عددی، نمودار و جدول → دانلود CSV/XLSX/PDF یا چاپ.

## 9. Data Source
`ReportingService` (`MOD-08`).

## 10. Required Permissions
`reports.view`, `reports.export`.

## 11. Actions
فیلتر، مرتب‌سازی، جست‌وجو، دانلود CSV/XLSX/PDF، چاپ.

## 12. Validation Rules
بازه تاریخ معتبر؛ کنترل سقف ردیف PDF (`report.pdf_max_rows`).

## 13. Loading State
Skeleton نمودار و جدول؛ نشانگر آماده‌سازی فایل هنگام Export.

## 14. Empty State
Empty State با پیام «در این بازه داده‌ای وجود ندارد».

## 15. Error State
هشدار هنگام تجاوز تعداد ردیف از سقف PDF و پیشنهاد XLSX/CSV.

## 16. Responsive Behavior
فهرست گزارش‌ها به شکل Dropdown در موبایل؛ جدول با اسکرول افقی داخلی.

## 17. Acceptance Criteria
CSV با UTF-8 BOM و بدون Formula Injection؛ PDF با فونت `Vazirmatn` و سربرگ White Label.

## 18. UI Test Cases
`UI-ADM-16-A`: اجرای گزارش بیمه با فیلتر «نزدیک به انقضا». `UI-ADM-16-B`: دانلود CSV و PDF بدون خطا.
