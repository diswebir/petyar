# Tests for P08-T001 — پیاده‌سازی فهرست‌های قابل تنظیم انواع حیوان، گونه و نژاد

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T001.md`
- Related Requirements: FR-002

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-003

| Field | Value |
|---|---|
| Related Task | P08-T001 |
| Related Requirement | FR-002 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** CRUD فهرست‌ها با وابستگی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوع سگ و گونه Canis

**When:** نژاد Labradoodle برای گونه ثبت می‌شود

**Then:** با FK صحیح و قابل واکشی وابسته

**Expected Database State:** breeds

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-004

| Field | Value |
|---|---|
| Related Task | P08-T001 |
| Related Requirement | FR-002 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** جلوگیری از حذف نوع دارای ارجاع

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوع دارای حیوان

**When:** حذف صدا زده می‌شود

**Then:** خطای دامنه فارسی و پیشنهاد غیرفعال‌سازی

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
