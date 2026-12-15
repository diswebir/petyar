# Tests for P09-T002 — پیاده‌سازی سرویس و صفحات مدیریت پزشکان (ایجاد حساب، ویرایش، فعال/غیرفعال)

- Phase: P09 (Doctor Management)
- Task Document: `../tasks/P09-T002.md`
- Related Requirements: FR-006

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-1003

| Field | Value |
|---|---|
| Related Task | P09-T002 |
| Related Requirement | FR-006 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ایجاد حساب پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدیر با مجوز doctors.create

**When:** فرم پزشک معتبر ارسال می‌شود

**Then:** کاربر با نقش doctor و پروفایل ساخته شود

**Expected Database State:** users + doctor_profiles

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-1004

| Field | Value |
|---|---|
| Related Task | P09-T002 |
| Related Requirement | FR-006 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** رد ایجاد توسط غیرمجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر مشتری

**When:** POST /admin/doctors

**Then:** 403

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-1005

| Field | Value |
|---|---|
| Related Task | P09-T002 |
| Related Requirement | FR-006 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** غیرفعال‌سازی پزشک دارای نوبت آینده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با نوبت آینده confirmed

**When:** غیرفعال‌سازی تلاش می‌شود

**Then:** هشدار و نیاز به تصمیم (لغو/انتقال) بدون از بین رفتن نوبت

**Expected Database State:** بدون تغییر ناخواسته

**Expected UI State:** پیام راهنما

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
