# Test Plan — P14-T007: فرم رزرو نوبت مشتری با نمایش اسلات‌های آزاد سرور

- **Task**: `P14-T007` — فرم رزرو نوبت مشتری با نمایش اسلات‌های آزاد سرور
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-012، FR-014
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-CP-005

### Test ID
`TEST-CP-005`

### Related Task
`P14-T007`

### Related Requirement
FR-012، FR-014

### Test Objective
رزرو موفق نوبت توسط مشتری

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری با حیوان و اسلات آزاد

### When
POST رزرو

### Then
نوبت pending ایجاد و اسلات اشغال

### Expected Database State
appointments+slot

### Expected UI State
پیام «در انتظار تأیید»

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

## TEST-CP-006

### Test ID
`TEST-CP-006`

### Related Task
`P14-T007`

### Related Requirement
FR-012، FR-014

### Test Objective
نمایش پیام تداخل هم‌زمان و بازخوانی اسلات‌ها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
اسلات هم‌زمان اشغال شد

### When
POST رزرو

### Then
پیام «این زمان دیگر آزاد نیست» و اسلات حذف

### Expected Database State
—

### Expected UI State
پیام + بازخوانی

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

## TEST-CP-007

### Test ID
`TEST-CP-007`

### Related Task
`P14-T007`

### Related Requirement
FR-012، FR-014

### Test Objective
رد رزرو مشتری در صورت عبور از محدودیت‌ها

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مشتری در سقف روزانه

### When
POST رزرو

### Then
پیام سقف

### Expected Database State
—

### Expected UI State
پیام خطا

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
