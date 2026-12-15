# Test Plan — P15-T002: فیلترهای زمانی داشبورد (امروز..سال/سفارشی) بر مبنای تقویم شمسی

- **Task**: `P15-T002` — فیلترهای زمانی داشبورد (امروز..سال/سفارشی) بر مبنای تقویم شمسی
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004، FR-020
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DASH-003

### Test ID
`TEST-DASH-003`

### Related Task
`P15-T002`

### Related Requirement
FR-004، FR-020

### Test Objective
محاسبه درست بازه‌های زمانی شمسی

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
تاریخ مرجع مشخص

### When
DateRangeResolver

### Then
بازه‌ها دقیق و هفته از شنبه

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
