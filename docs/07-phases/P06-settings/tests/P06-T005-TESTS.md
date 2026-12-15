# Test Plan — P06-T005: تنظیمات White Label (نام برند، لوگو، فاوآیکون، تصویر ورود، رنگ‌ها، فوتر)

- **Task**: `P06-T005` — تنظیمات White Label (نام برند، لوگو، فاوآیکون، تصویر ورود، رنگ‌ها، فوتر)
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-009
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-WL-001

### Test ID
`TEST-WL-001`

### Related Task
`P06-T005`

### Related Requirement
FR-009

### Test Objective
اعمال نام و رنگ برند در Layout و صفحه ورود

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تنظیمات برند تغییر داده شده

### When
GET /login و داشبورد

### Then
نام و CSS Variable رنگ مطابق تنظیمات

### Expected Database State
—

### Expected UI State
برند به‌روز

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
