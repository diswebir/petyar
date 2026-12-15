# Test Plan — P14-T002: حیوانات من: نمایش کارت‌محور با وضعیت ویزیت (رنگ+آیکون+متن)

- **Task**: `P14-T002` — حیوانات من: نمایش کارت‌محور با وضعیت ویزیت (رنگ+آیکون+متن)
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-022، FR-023
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CP-002

### Test ID
`TEST-CP-002`

### Related Task
`P14-T002`

### Related Requirement
FR-022، FR-023

### Test Objective
نمایش کارت‌های حیوان با تمایز وضعیت ویزیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با حیوان visited و unvisited

### When
GET /customer/pets

### Then
دو کارت با Badge/آیکون/متن متفاوت

### Expected Database State
—

### Expected UI State
کارت‌ها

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

## TEST-CP-003

### Test ID
`TEST-CP-003`

### Related Task
`P14-T002`

### Related Requirement
FR-022، FR-023

### Test Objective
عدم نمایش حیوانات مشتری دیگر

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو مشتری

### When
GET /customer/pets

### Then
فقط حیوانات خودم

### Expected Database State
—

### Expected UI State
—

### Test Type
Permission (دسترسی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
