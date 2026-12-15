# Test Plan — P11-T013: تأیید و رد نوبت توسط پزشک/مدیر (Confirm/Reject)

- **Task**: `P11-T013` — تأیید و رد نوبت توسط پزشک/مدیر (Confirm/Reject)
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-016
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BOOKING-022

### Test ID
`TEST-BOOKING-022`

### Related Task
`P11-T013`

### Related Requirement
FR-016

### Test Objective
تأیید نوبت توسط پزشک

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت pending برای پزشک

### When
POST confirm

### Then
status=confirmed و تاریخچه

### Expected Database State
appointments.status=confirmed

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

## TEST-BOOKING-023

### Test ID
`TEST-BOOKING-023`

### Related Task
`P11-T013`

### Related Requirement
FR-016

### Test Objective
رد نوبت با دلیل و آزادسازی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
نوبت pending

### When
POST reject با دلیل

### Then
status=rejected و حذف slot

### Expected Database State
appointments.status=rejected، slot حذف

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
