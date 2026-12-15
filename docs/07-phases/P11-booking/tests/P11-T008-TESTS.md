# Test Plan — P11-T008: قوانین ثبت نوبت توسط نقش‌ها (مشتری/پزشک/مدیر) و وضعیت اولیه

- **Task**: `P11-T008` — قوانین ثبت نوبت توسط نقش‌ها (مشتری/پزشک/مدیر) و وضعیت اولیه
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-014، BR-13
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-012

### Test ID
`TEST-BOOKING-012`

### Related Task
`P11-T008`

### Related Requirement
FR-014، BR-13

### Test Objective
وضعیت اولیه نوبت بر اساس نقش ثبت‌کننده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری/مدیر/پزشک

### When
ثبت نوبت توسط هر نقش

### Then
مشتری pending؛ دیگران confirmed؛ source درست

### Expected Database State
appointments.status/source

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
