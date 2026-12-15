# Test Plan — P08-T003: PetService: ایجاد/ویرایش با اعتبارسنجی کامل

- **Task**: `P08-T003` — PetService: ایجاد/ویرایش با اعتبارسنجی کامل
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-002
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-007

### Test ID
`TEST-PET-007`

### Related Task
`P08-T003`

### Related Requirement
FR-002

### Test Objective
اعتبارسنجی‌های ایجاد حیوان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ورودی‌های نامعتبر (تاریخ آینده، وزن منفی)

### When
درخواست ایجاد

### Then
خطاهای فیلدی

### Expected Database State
رکورد ساخته نشود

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
