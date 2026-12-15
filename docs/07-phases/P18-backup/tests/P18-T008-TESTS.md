# Test Plan — P18-T008: RemoteSender: اتصال Telegram و Bale، تست اتصال و ارسال بکاپ رمزنگاری‌شده

- **Task**: `P18-T008` — RemoteSender: اتصال Telegram و Bale، تست اتصال و ارسال بکاپ رمزنگاری‌شده
- **Phase**: `P18` — Backup & Integrations
- **Requirements**: FR-027، NFR-22
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-NOTIFY-001

### Test ID
`TEST-NOTIFY-001`

### Related Task
`P18-T008`

### Related Requirement
FR-027، NFR-22

### Test Objective
ارسال بکاپ رمزنگاری‌شده به Telegram (mock)

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
توکن و chat_id معتبر شبیه‌سازی‌شده

### When
RemoteSender::send

### Then
فایل رمزنگاری‌شده ارسال و remote_status=sent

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

## TEST-NOTIFY-002

### Test ID
`TEST-NOTIFY-002`

### Related Task
`P18-T008`

### Related Requirement
FR-027، NFR-22

### Test Objective
شکست ارسال نسخه محلی را از بین نمی‌برد

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
سرویس پیام‌رسان خطا می‌دهد

### When
ارسال

### Then
remote_status=failed، فایل محلی باقی، خطا در لاگ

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
