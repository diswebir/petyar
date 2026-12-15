# Test Plan — P10-T006: جدول schedule_exceptions (کلینیک/پزشک) و مدیریت استثناها

- **Task**: `P10-T006` — جدول schedule_exceptions (کلینیک/پزشک) و مدیریت استثناها
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-010، FR-011
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-005

### Test ID
`TEST-SCHED-005`

### Related Task
`P10-T006`

### Related Requirement
FR-010، FR-011

### Test Objective
اعمال استثنای بازه جایگزین برای کلینیک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
روز با بازه 09:00-12:00 و استثنای 10:00-11:00

### When
تولید بازه مؤثر

### Then
بازه مؤثر فقط 10:00-11:00 باشد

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
