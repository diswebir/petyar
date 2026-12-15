# Test Plan — P10-T007: جدول doctor_schedules و مدیریت برنامه کاری هفتگی پزشک

- **Task**: `P10-T007` — جدول doctor_schedules و مدیریت برنامه کاری هفتگی پزشک
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-011
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-006

### Test ID
`TEST-SCHED-006`

### Related Task
`P10-T007`

### Related Requirement
FR-011

### Test Objective
ذخیره برنامه هفتگی پزشک و اعتبارسنجی بازه‌ها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک و ساعت کلینیک

### When
ذخیره بازه شنبه 10:00-14:00

### Then
ذخیره و اعتبارسنجی موفق در صورت اشتراک با کلینیک

### Expected Database State
ردیف doctor_schedules

### Expected UI State
پیام موفقیت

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

## TEST-SCHED-007

### Test ID
`TEST-SCHED-007`

### Related Task
`P10-T007`

### Related Requirement
FR-011

### Test Objective
رد بازه با پایان قبل از شروع یا هم‌پوشان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک

### When
ذخیره بازه 14:00-10:00

### Then
خطای اعتبارسنجی

### Expected Database State
ذخیره نشود

### Expected UI State
پیام خطا

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
