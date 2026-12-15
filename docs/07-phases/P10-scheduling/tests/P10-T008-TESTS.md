# Test Plan — P10-T008: جدول doctor_leaves و مدیریت مرخصی/روز عدم فعالیت

- **Task**: `P10-T008` — جدول doctor_leaves و مدیریت مرخصی/روز عدم فعالیت
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-011
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-008

### Test ID
`TEST-SCHED-008`

### Related Task
`P10-T008`

### Related Requirement
FR-011

### Test Objective
حذف اسلات‌های متداخل با مرخصی ساعتی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک با بازه 09:00-12:00 و مرخصی 10:00-11:00

### When
محاسبه Availability

### Then
اسلات‌های متداخل با 10:00-11:00 حذف شوند

### Expected Database State
—

### Expected UI State
—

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

## TEST-SCHED-009

### Test ID
`TEST-SCHED-009`

### Related Task
`P10-T008`

### Related Requirement
FR-011

### Test Objective
رد مرخصی با پایان قبل از شروع

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
پزشک

### When
ثبت مرخصی نامعتبر

### Then
خطای اعتبارسنجی

### Expected Database State
—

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
