# Test Plan — P14-T006: اعتبارسنجی لحظه‌ای، Backend و رفت‌وبرگشت پس از ثبت حیوان

- **Task**: `P14-T006` — اعتبارسنجی لحظه‌ای، Backend و رفت‌وبرگشت پس از ثبت حیوان
- **Phase**: `P14` — Customer Panel
- **Requirements**: FR-024
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-PET-016

### Test ID
`TEST-PET-016`

### Related Task
`P14-T006`

### Related Requirement
FR-024

### Test Objective
جلوگیری از ثبت مکرر حیوان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
دو درخواست تکراری سریع

### When
POST /customer/pets

### Then
فقط یک رکورد ساخته شود

### Expected Database State
یک ردیف pets

### Expected UI State
پیام موفقیت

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

## TEST-PET-017

### Test ID
`TEST-PET-017`

### Related Task
`P14-T006`

### Related Requirement
FR-024

### Test Objective
نمایش خطاهای اعتبارسنجی فرم افزودن حیوان

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ورودی نامعتبر

### When
POST /customer/pets

### Then
خطاهای فیلدی با پیام فارسی

### Expected Database State
—

### Expected UI State
پیام‌های خطا زیر فیلد

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-PET-005

### Test ID
`TEST-PET-005`

### Related Task
`P14-T006`

### Related Requirement
FR-024

### Test Objective
اعتبارسنجی کامل فرم افزودن حیوان (کلاینت و سرور)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
ورودی‌های نامعتبر نوع/نژاد/تاریخ تولد آینده/وزن منفی

### When
ارسال فرم Modal

### Then
خطاهای فیلدی فارسی در کلاینت و رد در سرور

### Expected Database State
—

### Expected UI State
پیام خطا زیر فیلد

### Test Type
Validation (اعتبارسنجی)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---

## TEST-PET-006

### Test ID
`TEST-PET-006`

### Related Task
`P14-T006`

### Related Requirement
FR-024

### Test Objective
جلوگیری از ثبت مکرر در Modal و به‌روزرسانی فهرست پس از موفقیت

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
کاربر دوبار روی ذخیره کلیک می‌کند

### When
POST /customer/pets

### Then
دکمه در حین ارسال غیرفعال؛ فقط یک حیوان؛ فهرست به‌روز

### Expected Database State
یک ردیف pets

### Expected UI State
Toast موفقیت + کارت جدید

### Test Type
UI (رابط کاربری)

### Execution Method
خودکار (PHPUnit Feature/Unit) در محیط تست؛ در حالت PLAN: اجرا نشده.

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
