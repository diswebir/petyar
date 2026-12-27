# DOC-04: جزئیات نوبت و ثبت ویزیت

## 1. Page ID
`DOC-04`

## 2. Page Name
جزئیات نوبت و ثبت ویزیت

## 3. Purpose
مدیریت نوبت و ثبت کامل اطلاعات ویزیت، بیماری، حساسیت، واکسن و تکمیل مراجعه (تغییر خودکار حیوان به Visited).

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/appointments/{appointment}`

## 6. Layout
`layouts/app`

## 7. Components
`x-card`, `x-status-badge`, `x-alert` (هشدار حساسیت شدید), `x-form.textarea`, `x-form.input`, `x-jalali-picker` (مراجعه بعدی), `x-form.file`, `x-button`

## 8. User Flow
مشاهده مشخصات حیوان + بنر حساسیت‌ها + خلاصه آخرین ویزیت → شروع ویزیت → تکمیل فرم ویزیت (و افزودن بیماری/حساسیت/واکسن/مدرک) → کلیک «ثبت و تکمیل ویزیت».

## 9. Data Source
`appointments`, `pets`, `pet_allergies` فعال، آخرین `visits`.

## 10. Required Permissions
`appointments.view` (OWN) + `medical_records.create` + `appointments.complete`.

## 11. Actions
تأیید، رد، لغو، شروع ویزیت، ثبت و تکمیل ویزیت، ثبت عدم حضور، لینک ایجاد رزرو دوره‌ای.

## 12. Validation Rules
`chief_complaint` و `actions_taken` الزامی؛ وزن و دما عددی معتبر؛ `next_visit_date >= today`؛ تفکیک `internal_doctor_note` (مخفی از مشتری).

## 13. Loading State
Loading روی دکمه تکمیل + جلوگیری از Double-Submit.

## 14. Empty State
برای حیوان `unvisited`: بنر «اولین مراجعه این حیوان است؛ با تکمیل ویزیت وضعیت آن به ویزیت‌شده تغییر می‌کند».

## 15. Error State
خطای زیر فیلد بدون پاک شدن متن نوشته‌شده.

## 16. Responsive Behavior
فرم تک‌ستونه روان در تبلت و موبایل.

## 17. Acceptance Criteria
تکمیل ویزیت نوبت را `completed` و حیوان را `visited` کند و هیچ ویزیت قبلی را بازنویسی نکند.

## 18. UI Test Cases
`UI-DOC-04-A`: نمایش هشدار اولین ویزیت و تکمیل موفق. `UI-DOC-04-B`: الزام `chief_complaint`.
