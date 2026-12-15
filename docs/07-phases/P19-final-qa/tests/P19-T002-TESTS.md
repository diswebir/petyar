# Test Plan — P19-T002: تست هم‌زمانی رزرو مجدد (Regression TEST-BOOKING-001) و تست‌های تاریخ شمسی

- **Task**: `P19-T002` — تست هم‌زمانی رزرو مجدد (Regression TEST-BOOKING-001) و تست‌های تاریخ شمسی
- **Phase**: `P19` — Final QA & Optimization
- **Requirements**: FR-013، FR-020
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-E2E-002

### Test ID
`TEST-E2E-002`

### Related Task
`P19-T002`

### Related Requirement
FR-013، FR-020

### Test Objective
اجرای مجدد تست هم‌زمانی در مجموعه نهایی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو درخواست هم‌زمان

### When
اجرای TEST-BOOKING-001

### Then
فقط یک موفق

### Expected Database State
—

### Expected UI State
—

### Test Type
Concurrency (هم‌زمانی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
