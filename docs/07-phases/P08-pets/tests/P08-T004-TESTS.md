# Test Plan — P08-T004: محاسبه سن و نمایش آن در Presenter

- **Task**: `P08-T004` — محاسبه سن و نمایش آن در Presenter
- **Phase**: `P08` — Pet Management
- **Requirements**: FR-002
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-008

### Test ID
`TEST-PET-008`

### Related Task
`P08-T004`

### Related Requirement
FR-002

### Test Objective
محاسبه صحیح سن

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تاریخ‌های مختلف

### When
فراخوانی PetAge::forDate

### Then
خروجی «۲ سال و ۳ ماه» و موارد مرزی

### Expected Database State
—

### Expected UI State
—

### Test Type
Unit (واحد)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
