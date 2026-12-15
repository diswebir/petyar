# Test Plan — P10-T010: پیاده‌سازی ClinicScheduleResolver (بازه‌های مؤثر کلینیک در یک روز)

- **Task**: `P10-T010` — پیاده‌سازی ClinicScheduleResolver (بازه‌های مؤثر کلینیک در یک روز)
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-010، FR-012
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-010

### Test ID
`TEST-SCHED-010`

### Related Task
`P10-T010`

### Related Requirement
FR-010، FR-012

### Test Objective
بازه‌های مؤثر کلینیک در تعطیل و غیرتعطیل

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ساعت کاری + تعطیل

### When
فراخوانی forDate برای دو تاریخ

### Then
تعطیل: خالی؛ غیرتعطیل: بازه‌های کاری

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
