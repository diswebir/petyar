# CUS-02: حیوانات من (کارت‌محور + Modal افزودن)

## 1. Page ID
`CUS-02`

## 2. Page Name
حیوانات من (کارت‌محور + Modal افزودن)

## 3. Purpose
نمایش کارت‌محور حیوانات مشتری با تمایز چندبعدی ویزیت‌شده/نشده و Modal حرفه‌ای افزودن حیوان.

## 4. Target Role
Customer

## 5. Route
`GET /customer/pets`

## 6. Layout
`layouts/app`

## 7. Components
`x-pet-card`, `x-modal` (فرم دسته‌بندی‌شده افزودن حیوان), `x-form.file` (پیش‌نمایش), `x-form.select` (وابسته), `x-jalali-picker`, `x-alert` (نوار سهمیه ویزیت‌نشده), `x-button`, `x-toast`

## 8. User Flow
مشاهده نوار سهمیه («ویزیت‌نشده: X از ۳») → مشاهده کارت‌های حیوانات → فیلتر همه/ویزیت‌شده/نشده → کلیک «افزودن حیوان» → پر کردن Modal → ثبت → افزودن کارت و به‌روزرسانی سهمیه.

## 9. Data Source
`pets` مالک جاری، `PetVisitStatusService::getUnvisitedQuota`, آخرین ویزیت، نوبت بعدی، `pet_types`/`pet_breeds`.

## 10. Required Permissions
`pets.view` (OWN), `pets.create` (OWN+COND).

## 11. Actions
افزودن حیوان (در صورت وجود ظرفیت)، مشاهده پروفایل، رزرو نوبت برای هر حیوان.

## 12. Validation Rules
نام و نوع الزامی؛ نژاد متعلق به نوع؛ `birth_date <= today`؛ تصویر `jpg/png/webp` ≤ `3MB`؛ سقف `unvisited` (پیش‌فرض ۳).

## 13. Loading State
Skeleton کارت‌ها؛ Loading دکمه ثبت Modal و غیرفعال‌سازی برای جلوگیری از Double-Submit.

## 14. Empty State
Empty State با CTA «افزودن اولین حیوان».

## 15. Error State
در تکمیل سقف (`3/3`): نمایش راهنمای واضح و دکمه «رزرو نوبت»؛ خطای اعتبارسنجی لحظه‌ای و سمت سرور.

## 16. Responsive Behavior
۳ ستون دسکتاپ، ۲ ستون تبلت، ۱ ستون موبایل؛ Modal تمام‌صفحه/فوتر چسبان در موبایل.

## 17. Acceptance Criteria
هر کارت شامل تمام ۱۰ مؤلفه `FR-022`؛ تمایز `visited`/`unvisited` با Badge+رنگ+آیکون+متن+طراحی کارت.

## 18. UI Test Cases
`UI-CUS-02-A`: پیش‌نمایش تصویر و تغییر نژاد با تغییر نوع. `UI-CUS-02-B`: رد ثبت حیوان چهارم ویزیت‌نشده. `UI-CUS-02-C`: جلوگیری از Double-Submit.
