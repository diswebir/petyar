# Test Plan — P20-T006: Web Installer - Step7 Verification و Step8 Complete + قفل‌کردن نصب

- **Task**: `P20-T006` — Web Installer - Step7 Verification و Step8 Complete + قفل‌کردن نصب
- **Phase**: `P20` — Installer & Production Release
- **Requirements**: NFR-21
- **Status کلی**: NOT_RUN (در حالت PLAN طراحی شده‌اند؛ اجرا پس از IMPLEMENT)
- **نکته**: این فایل جایگزین تست‌های اجرایی کد نیست؛ تست‌های خودکار باید در پوشه `tests/` پروژه پیاده‌سازی شوند.

---

## TEST-INSTALL-001

### Test ID
`TEST-INSTALL-001`

### Related Task
`P20-T006`

### Related Requirement
NFR-21

### Test Objective
نصب کامل محصول بدون ابزار خط فرمان روی محیط سازگار cPanel

### Preconditions
محیط تست آماده؛ داده‌های پایه (نقش‌ها، تنظیمات پیش‌فرض، کاربران آزمایشی) موجود.

### Test Data
داده‌های آزمایشی طبق Given؛ بدون داده واقعی کاربر.

### Given
محیط سازگار با دیتابیس خالی و بسته ZIP استخراج‌شده

### When
اجرای کامل Web Installer از Step1 تا Step8

### Then
سامانه بدون SSH نصب شود، Installer قفل شود و مدیر اولیه بتواند وارد شود

### Expected Database State
جداول + مدیر + تنظیمات

### Expected UI State
داشبورد مدیر پس از ورود

### Test Type
Installation (نصب)

### Execution Method
دستی/شبیه‌سازی محیط پاک + اسکریپت نصب — در PLAN: NOT_RUN

### Actual Result
PENDING

### Status
`NOT_RUN`

### Evidence
PENDING — خروجی واقعی اجرا پس از IMPLEMENT ثبت می‌شود.

---
