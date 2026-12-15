# Test Plan — P11-T014: لغو نوبت توسط مشتری با سیاست لغو و ثبت دلیل

- **Task**: `P11-T014` — لغو نوبت توسط مشتری با سیاست لغو و ثبت دلیل
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-016، FR-018
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-016

### Test ID
`TEST-BOOKING-016`

### Related Task
`P11-T014`

### Related Requirement
FR-016، FR-018

### Test Objective
سیاست لغو مشتری پس از cutoff

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت با شروع کمتر از cancel_cutoff آینده

### When
لغو توسط مشتری

### Then
رد با پیام؛ مدیر/پزشک مجاز

### Expected Database State
status تغییر نکند

### Expected UI State
پیام خطا

### Test Type
Feature (فیچر)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
