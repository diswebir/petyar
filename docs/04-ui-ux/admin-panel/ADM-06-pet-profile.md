# ADM-06: پرونده کامل حیوان، شناسنامه و بیمه (ادمین)

## 1. Page ID
`ADM-06`

## 2. Page Name
پرونده کامل حیوان، شناسنامه و بیمه (ادمین)

## 3. Purpose
مشاهده و مدیریت کل مشخصات حیوان، شناسنامه، بیمه، مدارک خصوصی و نمای کامل پرونده پزشکی.

## 4. Target Role
Admin

## 5. Route
`GET /admin/pets/{pet}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-tabs`, `x-badge`, `x-table`, `x-modal` (ویرایش/شناسنامه/بیمه/آپلود مدرک), `x-alert` (هشدار حساسیت)

## 8. User Flow
باز کردن پروفایل → مشاهده تصویر خصوصی، سن محاسبه‌شده، وضعیت ویزیت و بنر حساسیت‌ها → جابه‌جایی بین تب‌ها (مشخصات، شناسنامه، بیمه، پرونده پزشکی، واکسیناسیون، مدارک، نوبت‌ها، Audit).

## 9. Data Source
`pets`, `pet_passports`, `insurance_records`, `pet_documents`, `visits`, `medical_record_entries`, `pet_diseases`, `pet_allergies`, `vaccination_records`.

## 10. Required Permissions
`pets.view` (+ `pet_documents.*`, `medical_records.view`).

## 11. Actions
ویرایش حیوان، تغییر تصویر، ثبت/ویرایش شناسنامه، افزودن/ویرایش بیمه، آپلود/دانلود امن مدرک، بایگانی، ثبت نوبت.

## 12. Validation Rules
تطابق نژاد با نوع؛ `birth_date <= today`؛ بیمه `start_date <= end_date`؛ فایل مطابق MIME و سقف حجم.

## 13. Loading State
Skeleton تب‌ها و پیش‌نمایش تصویر.

## 14. Empty State
پیام خالی در هر تب با دکمه اقدام.

## 15. Error State
خطای آپلود فایل نامعتبر (مثلاً MIME جعلی).

## 16. Responsive Behavior
تب‌های اسکرول‌پذیر در موبایل.

## 17. Acceptance Criteria
وضعیت اعتبار بیمه پویا (معتبر/نزدیک به انقضا/منقضی) نمایش داده شود؛ دانلود مدرک از `/files/private/{uuid}`.

## 18. UI Test Cases
`UI-ADM-06-A`: ثبت شناسنامه و بیمه و بررسی برچسب اعتبار. `UI-ADM-06-B`: نمایش هشدار حساسیت شدید.
