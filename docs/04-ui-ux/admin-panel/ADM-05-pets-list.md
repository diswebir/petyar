# ADM-05: فهرست حیوانات

## 1. Page ID
`ADM-05`

## 2. Page Name
فهرست حیوانات

## 3. Purpose
مدیریت جامع کلیه حیوانات کلینیک با فیلتر نوع، نژاد، وضعیت ویزیت و مالک.

## 4. Target Role
Admin

## 5. Route
`GET /admin/pets`

## 6. Layout
`layouts/app`

## 7. Components
`x-table`, `x-form.select` (وابسته), `x-badge`, `x-pagination`, `x-button`, `x-modal` (ثبت حیوان با گزینه Override سقف)

## 8. User Flow
جست‌وجو (نام/کد/میکروچیپ/مالک) → فیلتر (نوع، نژاد، وضعیت ویزیت، دارای بیمه) → باز کردن پرونده `ADM-06`.

## 9. Data Source
`pets`, `customers`, `pet_types`, `pet_breeds`, آخرین ویزیت.

## 10. Required Permissions
`pets.view` (+ `pets.create`, `pets.override_unvisited_limit`).

## 11. Actions
افزودن حیوان، فیلتر، جست‌وجو، مشاهده پرونده، بایگانی، رفتن به مدیریت انواع/نژاد.

## 12. Validation Rules
پارامترهای فیلتر معتبر.

## 13. Loading State
Skeleton جدول.

## 14. Empty State
Empty State و No Search Results.

## 15. Error State
بنر خطا در صورت خطای شبکه.

## 16. Responsive Behavior
کارت‌محور در موبایل.

## 17. Acceptance Criteria
تمایز بصری `visited`/`unvisited` با رنگ+آیکون+برچسب؛ نمایش سن محاسبه‌شده پویا.

## 18. UI Test Cases
`UI-ADM-05-A`: فیلتر وضعیت `unvisited`. `UI-ADM-05-B`: ثبت حیوان توسط مدیر با Override و ثبت دلیل.
