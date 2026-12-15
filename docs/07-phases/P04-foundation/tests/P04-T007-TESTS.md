# Test Plan — P04-T007: Health-check و اثبات اجرای بدون SSH (Bootstrap)

- **Task**: `P04-T007` — Health-check و اثبات اجرای بدون SSH (Bootstrap)
- **Phase**: `P04` — Project Foundation & Installation Proof
- **Requirements**: NFR-02، NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-ENV-005

### Test ID
`TEST-ENV-005`

### Related Task
`P04-T007`

### Related Requirement
NFR-02، NFR-21

### Test Objective
بررسی خروجی Health-check

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
برنامه اجرا شده

### When
GET /health

### Then
پاسخ 200 با وضعیت ok و چک اجزا

### Expected Database State
—

### Expected UI State
JSON/صفحه وضعیت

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
