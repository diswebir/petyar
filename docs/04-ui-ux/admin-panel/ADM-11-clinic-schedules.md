# ADM-11: ساعات کاری کلینیک، تعطیلات و انواع مراجعه

## 1. Page ID
`ADM-11`

## 2. Page Name
ساعات کاری کلینیک، تعطیلات و انواع مراجعه

## 3. Purpose
مدیریت شیفت‌های هفتگی کلینیک (چندبازه)، تعطیلات رسمی/اختصاصی/اضطراری، ساعات ویژه و انواع مراجعه.

## 4. Target Role
Admin

## 5. Route
`GET /admin/schedules/clinic`

## 6. Layout
`layouts/app`

## 7. Components
`x-tabs`, `x-card`, `x-table`, `x-modal`, `x-jalali-picker`, `x-form.input` (`time`), `x-badge`, `x-button`

## 8. User Flow
۳ تب: ۱) ساعات کاری هفتگی (شنبه تا جمعه با امکان چند شیفت صبح/عصر) ۲) تعطیلات و استثناها (+ ایمپورت JSON تعطیلات) ۳) انواع مراجعه (`visit_types`).

## 9. Data Source
`clinic_schedules`, `holidays_and_exceptions`, `visit_types`.

## 10. Required Permissions
`clinic_schedules.configure`.

## 11. Actions
افزودن/ویرایش/حذف شیفت، افزودن تعطیلی/ساعت ویژه، ایمپورت JSON تعطیلات، CRUD انواع مراجعه.

## 12. Validation Rules
`start_time < end_time`؛ عدم هم‌پوشانی دو شیفت فعال در یک روز؛ برای `special_hours` هر دو ساعت الزامی.

## 13. Loading State
Loading روی عملیات ذخیره.

## 14. Empty State
نشانگر «تعطیل» برای روز بدون شیفت فعال (مثل جمعه).

## 15. Error State
نمایش هشدار و تعداد نوبت‌های فعال هنگام ثبت تعطیلی روی روز پر.

## 16. Responsive Behavior
کارت جداگانه برای هر روز هفته در موبایل.

## 17. Acceptance Criteria
تغییر ساعت یا ثبت تعطیلی بلافاصله در `AvailabilityEngine` منعکس شود.

## 18. UI Test Cases
`UI-ADM-11-A`: افزودن دو شیفت صبح و عصر. `UI-ADM-11-B`: ثبت تعطیلی اضطراری و بررسی بسته شدن اسلات.
