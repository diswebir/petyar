# Test Plan — P11-T018: ایجاد رخدادهای دوره‌ای با اعمال قوانین ضدتداخل/تعطیلات/محدودیت

- **Task**: `P11-T018` — ایجاد رخدادهای دوره‌ای با اعمال قوانین ضدتداخل/تعطیلات/محدودیت
- **Phase**: `P11` — Booking Engine
- **Requirements**: FR-017
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-RECUR-004

### Test ID
`TEST-RECUR-004`

### Related Task
`P11-T018`

### Related Requirement
FR-017

### Test Objective
ایجاد سری دوره‌ای با رد نمونه‌های برخورددار

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
یک روز تعطیل و یک اسلات پرشده در سری

### When
createSeries

### Then
نمونه‌های معتبر ساخته و برخورددارها رد شوند

### Expected Database State
appointments فقط برای نمونه‌های معتبر

### Expected UI State
گزارش خلاصه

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
