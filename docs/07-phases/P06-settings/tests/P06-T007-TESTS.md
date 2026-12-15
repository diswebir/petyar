# Test Plan — P06-T007: اعمال White Label در همه پنل‌ها و گزارش چاپی + تست‌های WL

- **Task**: `P06-T007` — اعمال White Label در همه پنل‌ها و گزارش چاپی + تست‌های WL
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-009
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-WL-003

### Test ID
`TEST-WL-003`

### Related Task
`P06-T007`

### Related Requirement
FR-009

### Test Objective
یکپارچگی برند در سه پنل

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تنظیمات برند

### When
باز کردن داشبورد هر سه نقش

### Then
عنوان/لوگو/فوتر یکسان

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
