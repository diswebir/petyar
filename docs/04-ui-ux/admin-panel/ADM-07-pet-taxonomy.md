# ADM-07: مدیریت انواع حیوانات و نژادها

## 1. Page ID
`ADM-07`

## 2. Page Name
مدیریت انواع حیوانات و نژادها

## 3. Purpose
تعریف، ویرایش، مرتب‌سازی و فعال/غیرفعال‌سازی انواع حیوانات و نژادهای وابسته.

## 4. Target Role
Admin

## 5. Route
`GET /admin/pets/taxonomy`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-table`, `x-modal`, `x-form.input`, `x-form.toggle`, `x-button`, `x-confirm-modal`

## 8. User Flow
ستون راست: لیست انواع حیوانات؛ کلیک روی هر نوع → ستون چپ: نژادهای آن نوع → افزودن/ویرایش/غیرفعال‌سازی.

## 9. Data Source
`pet_types`, `pet_breeds`.

## 10. Required Permissions
`pet_taxonomy.configure`.

## 11. Actions
افزودن/ویرایش/بایگانی نوع، افزودن/ویرایش/بایگانی نژاد، تغییر ترتیب.

## 12. Validation Rules
نام فارسی الزامی و یکتا در همان سطح.

## 13. Loading State
Skeleton ستون نژاد هنگام انتخاب نوع.

## 14. Empty State
«برای این نوع هنوز نژادی ثبت نشده».

## 15. Error State
رد حذف نوع/نژاد دارای حیوان فعال با پیام راهنما (توصیه به غیرفعال‌سازی).

## 16. Responsive Behavior
دوستونه در دسکتاپ، تک‌ستونه (انتخاب نوع سپس نژاد) در موبایل.

## 17. Acceptance Criteria
تغییرات بلافاصله در فرم‌ها و Modal افزودن حیوان منعکس شوند.

## 18. UI Test Cases
`UI-ADM-07-A`: افزودن نژاد جدید و بررسی نمایش آن در Modal مشتری. `UI-ADM-07-B`: منع حذف نوع دارای حیوان.
