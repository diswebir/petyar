# Test Plan — P10-T005: جدول holidays و مدیریت تعطیلات (رسمی/اختصاصی/اضطراری)

- **Task**: `P10-T005` — جدول holidays و مدیریت تعطیلات (رسمی/اختصاصی/اضطراری)
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-010
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-003

### Test ID
`TEST-SCHED-003`

### Related Task
`P10-T005`

### Related Requirement
FR-010

### Test Objective
اعمال تعطیل سالانه در سال بعد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تعطیل سالانه 1403/01/01

### When
بررسی سال 1404/01/01

### Then
روز به‌عنوان تعطیل شناخته شود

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

## TEST-SCHED-004

### Test ID
`TEST-SCHED-004`

### Related Task
`P10-T005`

### Related Requirement
FR-010

### Test Objective
تعطیلی اضطراری همه اسلات‌های آن روز را حذف می‌کند

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
روز کاری با اسلات آزاد

### When
ثبت تعطیلی اضطراری برای آن روز

### Then
Availability آن روز خالی باشد

### Expected Database State
holiday ثبت شود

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
