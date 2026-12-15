# Test Plan — P18-T003: رمزنگاری بکاپ (AES-256-GCM) با کلید خارج از بکاپ

- **Task**: `P18-T003` — رمزنگاری بکاپ (AES-256-GCM) با کلید خارج از بکاپ
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027، NFR-22
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-003

### Test ID
`TEST-BACKUP-003`

### Related Task
`P18-T003`

### Related Requirement
FR-027، NFR-22

### Test Objective
رمزنگاری و رمزگشایی بکاپ

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
فایل بکاپ

### When
encrypt سپس decrypt

### Then
محتوا یکسان و بدون کلید غیرقابل خواندن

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
