# DOC-07: برنامه کاری، شیفت‌ها و مرخصی پزشک

## 1. Page ID
`DOC-07`

## 2. Page Name
برنامه کاری، شیفت‌ها و مرخصی پزشک

## 3. Purpose
تنظیم شیفت‌های هفتگی، استراحت میان‌روز، مدت استاندارد ویزیت، Buffer و مرخصی‌های اختصاصی پزشک.

## 4. Target Role
Doctor

## 5. Route
`GET /doctor/schedule`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs`, `x-card`, `x-form.input`, `x-jalali-picker`, `x-modal`, `x-badge` (وضعیت تأیید در صورت فعال بودن), `x-alert` (نمایش ساعات کلینیک به‌عنوان راهنما)

## 8. User Flow
مشاهده ساعات کلینیک → تنظیم شیفت هر روز + استراحت میان‌روز → تنظیم مدت ویزیت و Buffer → ثبت مرخصی روزانه/ساعتی.

## 9. Data Source
`clinic_schedules`, `doctor_schedules`, `doctor_leaves_and_exceptions`, `doctors`.

## 10. Required Permissions
`doctor_schedules.configure` (OWN).

## 11. Actions
افزودن/ویرایش/حذف شیفت، ذخیره مدت/Buffer، ثبت/لغو مرخصی.

## 12. Validation Rules
شیفت پزشک الزاماً داخل ساعات کلینیک؛ استراحت داخل شیفت؛ مدت `5..480`؛ Buffer `0..180`؛ `start_date <= end_date`.

## 13. Loading State
Loading روی ذخیره.

## 14. Empty State
«برای این روز شیفتی تعریف نشده».

## 15. Error State
خطای روشن در صورت خروج از ساعت کلینیک؛ هشدار در صورت وجود نوبت فعال روی روز مرخصی.

## 16. Responsive Behavior
کارت‌های روز هفته زیر هم در موبایل.

## 17. Acceptance Criteria
اگر `doctor.schedule_requires_approval=true` باشد، شیفت جدید با وضعیت `pending` ذخیره شود.

## 18. UI Test Cases
`UI-DOC-07-A`: رد شیفت خارج از ساعت کلینیک. `UI-DOC-07-B`: ثبت مرخصی و حذف اسلات‌های آن روز.
