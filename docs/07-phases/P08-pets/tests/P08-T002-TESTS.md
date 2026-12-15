# Test Plan — P08-T002: جدول pets، مدل و روابط

- **Task**: `P08-T002` — جدول pets، مدل و روابط
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-002
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-004

### Test ID
`TEST-PET-004`

### Related Task
`P08-T002`

### Related Requirement
FR-002

### Test Objective
ایجاد حیوان و محاسبه سن از تاریخ تولد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
حیوان با birth_date مشخص

### When
خواندن age attribute

### Then
سن محاسبه‌شده درست (ذخیره نمی‌شود)

### Expected Database State
ستون سن وجود ندارد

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
