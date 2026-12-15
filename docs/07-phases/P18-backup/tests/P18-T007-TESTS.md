# Test Plan — P18-T007: زمان‌بندی خودکار: Cron endpoint امن + Scheduler Tasks (انقضا، بکاپ، پاکسازی لاگ)

- **Task**: `P18-T007` — زمان‌بندی خودکار: Cron endpoint امن + Scheduler Tasks (انقضا، بکاپ، پاکسازی لاگ)
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027، FR-015
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-BACKUP-006

### Test ID
`TEST-BACKUP-006`

### Related Task
`P18-T007`

### Related Requirement
FR-027، FR-015

### Test Objective
اجرای زمان‌بندی با توکن امن

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
توکن معتبر/نامعتبر

### When
GET /cron/run/{secret}

### Then
معتبر: اجرا و ثبت؛ نامعتبر: 403/404

### Expected Database State
schedule_runs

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

## TEST-BACKUP-007

### Test ID
`TEST-BACKUP-007`

### Related Task
`P18-T007`

### Related Requirement
FR-027، FR-015

### Test Objective
اجرای بکاپ زمان‌بندی‌شده بر اساس تنظیمات

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
schedule_enabled=true و ساعت اجرا

### When
اجرای runner

### Then
بکاپ ایجاد و وضعیت ثبت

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
