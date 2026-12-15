# Tests for P08-T005 — پیاده‌سازی آپلود و مدیریت امن تصاویر حیوانات با پیش‌نمایش

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T005.md`
- Related Requirements: FR-002, FR-024, NFR-012, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-012

| Field | Value |
|---|---|
| Related Task | P08-T005 |
| Related Requirement | FR-002, FR-024, NFR-012, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** آپلود تصویر معتبر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فایل PNG واقعی زیر حد حجم

**When:** آپلود می‌شود

**Then:** ذخیره در storage و رکورد uploaded_files و نمایش از Endpoint مجاز

**Expected Database State:** uploaded_files

**Expected UI State:** پیش‌نمایش

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-013

| Field | Value |
|---|---|
| Related Task | P08-T005 |
| Related Requirement | FR-002, FR-024, NFR-012, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد فایل جعلی و دسترسی غیرمجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فایل PHP با پسوند .png و کاربر غیرمالک

**When:** آپلود یا دریافت تلاش می‌شود

**Then:** آپلود رد و دریافت 403

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
