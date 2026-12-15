# Test Plan — P07-T001: جدول customers، مدل و تولیدکننده کد مشتری

- **Task**: `P07-T001` — جدول customers، مدل و تولیدکننده کد مشتری
- **Phase**: `P07` — Customer Management
- **Requirements**: FR-001
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CUST-001

### Test ID
`TEST-CUST-001`

### Related Task
`P07-T001`

### Related Requirement
FR-001

### Test Objective
ایجاد مشتری و کد یکتا

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دیتابیس تست

### When
ایجاد دو مشتری

### Then
کدهای متمایز C-0001/C-0002

### Expected Database State
دو ردیف با کد یکتا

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
