# SHD-02: صفحات خطاهای سیستمی

## 1. Page ID
`SHD-02`

## 2. Page Name
صفحات خطاهای سیستمی

## 3. Purpose
نمایش پیام‌های فارسی، آرامش‌بخش و ایمن برای خطاهای HTTP بدون افشای Stack Trace یا مسیر سرور.

## 4. Target Role
همه کاربران

## 5. Route
خودکار برای `403`, `404`, `419`, `429`, `500`, `503`

## 6. Layout
`layouts/guest` (تک‌ستونه متمرکز)

## 7. Components
`x-card`, `x-icon`, `x-button`, لوگوی White Label

## 8. User Flow
بروز خطا → نمایش کد خطا، توضیح ساده فارسی، `correlation_id` (در `500`)، و دکمه بازگشت به داشبورد/صفحه ورود یا بارگذاری مجدد.

## 9. Data Source
`settings` عمومی + `correlation_id` تولیدشده در Handler.

## 10. Required Permissions
بدون نیاز به مجوز.

## 11. Actions
بازگشت به داشبورد/ورود، تلاش مجدد (در `419`/`503`).

## 12. Validation Rules
کاربرد ندارد.

## 13. Loading State
فوری (Static Blade).

## 14. Empty State
کاربرد ندارد.

## 15. Error State
قالب بدون وابستگی به دیتابیس در حالت `500`/`503` (Fallback نام برند).

## 16. Responsive Behavior
متمرکز در تمام عرض‌ها (`360px` تا `1920px`).

## 17. Acceptance Criteria
هیچ Stack Trace یا کوئری SQL نمایش داده نشود؛ `correlation_id` در `500` با لاگ مطابقت داشته باشد.

## 18. UI Test Cases
`UI-SHD-02-A`: مشاهده `403` هنگام ورود به مسیر غیرمجاز. `UI-SHD-02-B`: مشاهده `500` با `correlation_id` بدون Stack Trace.
