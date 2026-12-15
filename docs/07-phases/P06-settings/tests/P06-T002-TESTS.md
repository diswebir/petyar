# Test Plan — P06-T002: SettingsRepository: Cache، اعتبارسنجی و رمزنگاری Secret

- **Task**: `P06-T002` — SettingsRepository: Cache، اعتبارسنجی و رمزنگاری Secret
- **Phase**: `P06` — Core Settings & White Label (+ Activity Log Base)
- **Requirements**: FR-008
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-SET-002

### Test ID
`TEST-SET-002`

### Related Task
`P06-T002`

### Related Requirement
FR-008

### Test Objective
رمزنگاری مقادیر secret

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
مقدار حساس مانند bot_token

### When
ذخیره و خواندن دوباره

### Then
مقدار خام ذخیره نشود و خواندن صحیح باشد

### Expected Database State
ستون value رمزنگاری‌شده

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

## TEST-SET-003

### Test ID
`TEST-SET-003`

### Related Task
`P06-T002`

### Related Requirement
FR-008

### Test Objective
رد مقدار نامعتبر برای تنظیم تایپ‌دار

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
settings

### When
نوشتن مقدار غیرعددی برای کلید int

### Then
استثنای اعتبارسنجی

### Expected Database State
مقدار تغییر نکند

### Expected UI State
پیام خطا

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
