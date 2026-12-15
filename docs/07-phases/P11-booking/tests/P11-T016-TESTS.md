# Test Plan — P11-T016: جدول recurring_schedules و مدل برنامه دوره‌ای

- **Task**: `P11-T016` — جدول recurring_schedules و مدل برنامه دوره‌ای
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-017
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RECUR-001

### Test ID
`TEST-RECUR-001`

### Related Task
`P11-T016`

### Related Requirement
FR-017

### Test Objective
ایجاد برنامه دوره‌ای و خواندن آن

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده معتبر

### When
ایجاد RecurringSchedule

### Then
ذخیره و خواندن صحیح

### Expected Database State
recuring_schedules ردیف

### Expected UI State
—

### Test Type
Database (دیتابیس)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
