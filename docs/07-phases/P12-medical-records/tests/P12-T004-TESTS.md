# Tests for P12-T004 — پیاده‌سازی آپلود و مدیریت مدارک پزشکی (تصویر/PDF) با دسترسی کنترل‌شده

- Phase: P12 (Medical Records)
- Task Document: `../tasks/P12-T004.md`
- Related Requirements: FR-003, NFR-012, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-MED-008

| Field | Value |
|---|---|
| Related Task | P12-T004 |
| Related Requirement | FR-003, NFR-012, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار Feature |

**Test Objective:** کنترل دسترسی دانلود مدرک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدرک متعلق به حیوان مشتری A

**When:** مشتری B درخواست دانلود می‌دهد

**Then:** 403

**Expected Database State:** ثبت تلاش غیرمجاز

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-009

| Field | Value |
|---|---|
| Related Task | P12-T004 |
| Related Requirement | FR-003, NFR-012, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** آپلود مدرک معتبر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** PDF/PNG زیر حد حجم

**When:** آپلود می‌شود

**Then:** در storage ذخیره و در پرونده قابل مشاهده شود

**Expected Database State:** pet_documents

**Expected UI State:** پیوست در تایم‌لاین

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-010

| Field | Value |
|---|---|
| Related Task | P12-T004 |
| Related Requirement | FR-003, NFR-012, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار Feature |

**Test Objective:** رد فایل اجرایی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فایل PHP با پسوند .png

**When:** آپلود می‌شود

**Then:** رد با پیام فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
