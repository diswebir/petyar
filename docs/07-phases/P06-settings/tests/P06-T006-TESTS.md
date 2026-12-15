# Test Plan — P06-T006: آپلود و اعتبارسنجی دارایی‌های برند (لوگو/فاوآیکون/تصویر ورود)

- **Task**: `P06-T006` — آپلود و اعتبارسنجی دارایی‌های برند (لوگو/فاوآیکون/تصویر ورود)
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-009، NFR-08
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-WL-002

### Test ID
`TEST-WL-002`

### Related Task
`P06-T006`

### Related Requirement
FR-009، NFR-08

### Test Objective
رد فایل با نوع/حجم نامعتبر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
آپلود فایل ≥ سقف

### When
POST آپلود لوگو

### Then
خطای اعتبارسنجی

### Expected Database State
تنظیم مسیر تغییر نکند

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
