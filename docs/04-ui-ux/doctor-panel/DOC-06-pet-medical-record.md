# DOC-06: پرونده پزشکی حیوان (پزشک)

## 1. Page ID
`DOC-06`

## 2. Page Name
پرونده پزشکی حیوان (پزشک)

## 3. Purpose
مشاهده تایم‌لاین کامل پزشکی حیوان و افزودن ورودی/بیماری/حساسیت/واکسن/مدرک یا اصلاح (Amend) با دلیل.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/pets/{pet}/medical`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-tabs`, `x-alert` (بنر حساسیت و حالت Read-Only پزشک قبلی), `x-modal` (افزودن رکورد / Amend با دلیل), `x-badge`, `x-button`

## 8. User Flow
بررسی سطح دسترسی (`FULL` یا `SELF_READ_ONLY`) → مشاهده تب‌های تایم‌لاین ویزیت‌ها، بیماری‌ها، حساسیت‌ها، واکسیناسیون، مدارک، شناسنامه/بیمه → ثبت ورودی جدید (در حالت `FULL`).

## 9. Data Source
`DoctorAccessService` + جداول `MOD-05` و `MOD-03`.

## 10. Required Permissions
`medical_records.view` (`ASGN` یا `SELF_VIS`).

## 11. Actions
افزودن یادداشت پزشکی (با تیک داخلی)، بیماری، حساسیت، واکسن، پیوست مدرک، اصلاح ویزیت خود در مهلت مجاز، چاپ خلاصه.

## 12. Validation Rules
فیلدهای الزامی هر رکورد؛ `amendment_reason` اجباری در اصلاح؛ `administered_date <= today`.

## 13. Loading State
Skeleton تایم‌لاین.

## 14. Empty State
«هنوز سابقه پزشکی برای این حیوان ثبت نشده است».

## 15. Error State
بازگشت `403` برای حیوان غیرمجاز.

## 16. Responsive Behavior
تب‌های اسکرول‌پذیر در موبایل.

## 17. Acceptance Criteria
در حالت `SELF_READ_ONLY` (پزشک قبلی)، دکمه‌های افزودن مخفی و فقط ویزیت‌های خود او نمایش داده شود.

## 18. UI Test Cases
`UI-DOC-06-A`: افزودن واکسن و حساسیت و بروزرسانی بنر. `UI-DOC-06-B`: نمایش Read-Only برای پزشک قبلی.
