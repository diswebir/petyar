# CUS-03: پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز (مشتری)

## 1. Page ID
`CUS-03`

## 2. Page Name
پروفایل حیوان، شناسنامه، بیمه و سوابق مجاز (مشتری)

## 3. Purpose
مشاهده و ویرایش مشخصات حیوان، مدیریت شناسنامه و بیمه و مشاهده خلاصه سوابق پزشکی و واکسیناسیون مجاز.

## 4. Target Role
Customer

## 5. Route
`GET /customer/pets/{pet}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-tabs`, `x-badge`, `x-modal` (ویرایش/شناسنامه/بیمه), `x-table`, `x-button`

## 8. User Flow
باز کردن کارت حیوان → تب‌های مشخصات، شناسنامه، بیمه، سوابق مراجعات (بدون یادداشت داخلی)، واکسیناسیون، مدارک مجاز.

## 9. Data Source
`pets`, `pet_passports`, `insurance_records`, `visits` (فقط ستون‌های غیرمحرمانه), `vaccination_records`, `pet_documents` (`is_visible_to_customer=1`).

## 10. Required Permissions
`pets.view` (OWN), `pet_documents.*` (OWN).

## 11. Actions
ویرایش مشخصات، آپلود تصویر، ثبت/ویرایش شناسنامه و بیمه، دانلود مدرک مجاز، رزرو نوبت، حذف منطقی (فقط اگر ویزیت/نوبت فعال ندارد).

## 12. Validation Rules
تطابق نژاد با نوع؛ بیمه `start_date <= end_date`؛ فایل مجاز.

## 13. Loading State
Skeleton تب‌ها.

## 14. Empty State
Empty State اختصاصی هر تب.

## 15. Error State
بازگشت `403` برای حیوان مشتری دیگر.

## 16. Responsive Behavior
تب‌های اسکرول‌پذیر در موبایل.

## 17. Acceptance Criteria
`internal_doctor_note` و `is_internal_note=1` و `customer_notes` **هرگز** در HTML/JSON این صفحه نباشند.

## 18. UI Test Cases
`UI-CUS-03-A`: عدم وجود یادداشت داخلی پزشک در صفحه. `UI-CUS-03-B`: افزودن بیمه‌نامه و نمایش وضعیت اعتبار.
