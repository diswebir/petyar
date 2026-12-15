# Test Plan — P13-T008: برنامه کاری و مرخصی پزشک از پنل شخصی

- **Task**: `P13-T008` — برنامه کاری و مرخصی پزشک از پنل شخصی
- **Phase**: `P13` — Doctor Panel
- **Requirements**: FR-011
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-013

### Test ID
`TEST-SCHED-013`

### Related Task
`P13-T008`

### Related Requirement
FR-011

### Test Objective
ویرایش برنامه هفتگی توسط خود پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک وارد

### When
POST /doctor/schedule

### Then
ذخیره فقط برای پزشک جاری

### Expected Database State
doctor_schedules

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
