# Test Plan — P10-T011: پیاده‌سازی DoctorScheduleResolver (اشتراک بازه‌های پزشک و کلینیک)

- **Task**: `P10-T011` — پیاده‌سازی DoctorScheduleResolver (اشتراک بازه‌های پزشک و کلینیک)
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-011، FR-012
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-011

### Test ID
`TEST-SCHED-011`

### Related Task
`P10-T011`

### Related Requirement
FR-011، FR-012

### Test Objective
اشتراک بازه پزشک با ساعت کلینیک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کلینیک 09:00-17:00 و پزشک 08:00-12:00

### When
forDate

### Then
بازه مؤثر 09:00-12:00

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-SCHED-012

### Test ID
`TEST-SCHED-012`

### Related Task
`P10-T011`

### Related Requirement
FR-011، FR-012

### Test Objective
پزشک بدون برنامه هفتگی در ساعات کلینیک در دسترس است

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک بدون doctor_schedules

### When
forDate

### Then
بازه‌ها برابر بازه‌های کلینیک باشد

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
