# Test Plan — P07-T002: CustomerService: CRUD و اعتبارسنجی (یکتایی موبایل)

- **Task**: `P07-T002` — CustomerService: CRUD و اعتبارسنجی (یکتایی موبایل)
- **Phase**: `P07` — Customer Management
- **Requirements**: FR-001
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CUST-002

### Test ID
`TEST-CUST-002`

### Related Task
`P07-T002`

### Related Requirement
FR-001

### Test Objective
رد موبایل تکراری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری موجود

### When
ایجاد مشتری با همان موبایل

### Then
خطای اعتبارسنجی «موبایل تکراری»

### Expected Database State
رکورد جدید ساخته نشود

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

## TEST-CUST-003

### Test ID
`TEST-CUST-003`

### Related Task
`P07-T002`

### Related Requirement
FR-001

### Test Objective
ایجاد/ویرایش مشتری و ثبت تاریخچه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر admin

### When
POST/PUT مشتری

### Then
ذخیره و رکورد change_histories

### Expected Database State
customers + change_histories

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
