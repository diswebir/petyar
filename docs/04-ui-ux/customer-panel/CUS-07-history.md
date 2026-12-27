# CUS-07: تاریخچه مراجعات و واکسیناسیون

## 1. Page ID
`CUS-07`

## 2. Page Name
تاریخچه مراجعات و واکسیناسیون

## 3. Purpose
نمای یکپارچه تمام مراجعات انجام‌شده و واکسیناسیون‌های کل حیوانات مشتری با فیلتر حیوان.

## 4. Target Role
Customer

## 5. Route
`GET /customer/history`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs` (مراجعات / واکسیناسیون), `x-form.select` (حیوان), `x-table`, `x-card`, `x-button` (چاپ), `x-pagination`

## 8. User Flow
انتخاب حیوان (همه یا یکی) → مشاهده خلاصه هر ویزیت (تاریخ، پزشک، شکایت، اقدامات، توصیه‌ها، مراجعه بعدی) یا جدول واکسن‌ها و موعد بعدی.

## 9. Data Source
`visits` (ستون‌های مجاز) و `vaccination_records` مالک جاری.

## 10. Required Permissions
`medical_records.view` (OWN+PUB).

## 11. Actions
فیلتر حیوان، چاپ خلاصه.

## 12. Validation Rules
حیوان انتخابی متعلق به مشتری.

## 13. Loading State
Skeleton لیست.

## 14. Empty State
«هنوز سابقه مراجعه‌ای ثبت نشده است».

## 15. Error State
Toast خطا.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
صفر نشت یادداشت داخلی پزشک؛ تاریخ مراجعه بعدی و دوز بعدی واکسن به‌صورت شمسی.

## 18. UI Test Cases
`UI-CUS-07-A`: فیلتر تاریخچه بر اساس حیوان. `UI-CUS-07-B`: چاپ نسخه بدون یادداشت داخلی.
