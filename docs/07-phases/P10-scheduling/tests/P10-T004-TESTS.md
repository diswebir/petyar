# Test Plan — P10-T004: جدول clinic_hours و مدیریت ساعات کاری کلینیک

- **Task**: `P10-T004` — جدول clinic_hours و مدیریت ساعات کاری کلینیک
- **Phase**: `P10` — Calendar & Scheduling (Jalali + Availability Engine)
- **Requirements**: FR-010
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SCHED-001

### Test ID
`TEST-SCHED-001`

### Related Task
`P10-T004`

### Related Requirement
FR-010

### Test Objective
رد بازه هم‌پوشان در یک روز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
بازه 09:00-12:00 برای شنبه

### When
افزودن بازه 11:00-13:00 همان روز

### Then
خطای اعتبارسنجی

### Expected Database State
رکورد اضافه نشود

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

## TEST-SCHED-002

### Test ID
`TEST-SCHED-002`

### Related Task
`P10-T004`

### Related Requirement
FR-010

### Test Objective
ذخیره چند بازه صبح و عصر در یک روز

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
شنبه

### When
تعریف 09:00-12:00 و 16:00-20:00

### Then
هر دو ذخیره شوند و در Resolver مؤثر باشند

### Expected Database State
دو رکورد clinic_hours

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
