# Test Plan — P16-T004: نماهای فعالیت مشتریان و پزشکان به‌صورت جداگانه

- **Task**: `P16-T004` — نماهای فعالیت مشتریان و پزشکان به‌صورت جداگانه
- **Phase**: `P16` — Monitoring & Audit
- **Requirements**: FR-005
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-LOG-006

### Test ID
`TEST-LOG-006`

### Related Task
`P16-T004`

### Related Requirement
FR-005

### Test Objective
نمایش فعالیت پزشکان و مشتریان به‌صورت جداگانه

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
رویدادهای چندنقشی

### When
فیلتر actor_role

### Then
نتیجه فقط رویدادهای همان نقش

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
