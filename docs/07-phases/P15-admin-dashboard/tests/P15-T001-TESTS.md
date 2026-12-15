# Test Plan — P15-T001: DashboardMetricsService: تعریف و محاسبه شاخص‌ها با فرمول رسمی

- **Task**: `P15-T001` — DashboardMetricsService: تعریف و محاسبه شاخص‌ها با فرمول رسمی
- **Phase**: `P15` — Admin Dashboard
- **Requirements**: FR-004
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-DASH-001

### Test ID
`TEST-DASH-001`

### Related Task
`P15-T001`

### Related Requirement
FR-004

### Test Objective
صحت شاخص‌های پایه داشبورد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
داده آزمایشی با نوبت‌های وضعیت‌های مختلف

### When
فراخوانی سرویس

### Then
اعداد مطابق شمارش مستقیم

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

## TEST-DASH-002

### Test ID
`TEST-DASH-002`

### Related Task
`P15-T001`

### Related Requirement
FR-004

### Test Objective
تفکیک رزروها از مراجعات انجام‌شده

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
۵ نوبت pending/confirmed و ۲ completed

### When
محاسبه شاخص‌ها

### Then
رزرو=۵+۲، مراجعه انجام‌شده=۲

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
