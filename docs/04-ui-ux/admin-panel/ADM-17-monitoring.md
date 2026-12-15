# ADM-17: مانیتورینگ، لاگ‌های فعالیت و ممیزی

## 1. Page ID
`ADM-17`

## 2. Page Name
مانیتورینگ، لاگ‌های فعالیت و ممیزی

## 3. Purpose
مشاهده و فیلتر ۱۱گانه تمام ۷ نوع لاگ، نمای مجزای فعالیت پزشکان و مشتریان، و مشاهده جزئیات Diff ممیزی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/monitoring`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (همه لاگ‌ها / Audit / فعالیت پزشکان / فعالیت مشتریان), `x-table`, `x-drawer` (فیلتر و جزئیات JSON Diff), `x-badge`, `x-jalali-picker`, `x-pagination`

## 8. User Flow
انتخاب تب → اعمال فیلترهای ۱۱گانه → کلیک روی ردیف برای دیدن جزئیات پاک‌سازی‌شده (و مقایسه قبل/بعد در Audit).

## 9. Data Source
`activity_logs`, `audit_logs`, `users`.

## 10. Required Permissions
`monitoring.view` (+ `monitoring.export`).

## 11. Actions
فیلتر، جست‌وجوی متنی، مشاهده Diff، خروجی CSV لاگ فیلترشده.

## 12. Validation Rules
فیلترهای معتبر.

## 13. Loading State
Skeleton جدول.

## 14. Empty State
Empty State و No Search Results.

## 15. Error State
خطای بارگذاری با تلاش مجدد.

## 16. Responsive Behavior
کارت‌محور در موبایل؛ Drawer تمام‌عرض.

## 17. Acceptance Criteria
هیچ رمز، توکن یا متن محرمانه پرونده پزشکی در جزئیات نمایش داده نشود.

## 18. UI Test Cases
`UI-ADM-17-A`: فیلتر ترکیبی کانال `auth` + وضعیت `failed`. `UI-ADM-17-B`: بررسی `[REDACTED]` روی کلیدهای حساس.
