# Tests for P08-T002 — طراحی و مایگریشن جداول حیوانات، تصاویر و وضعیت ویزیت

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T002.md`
- Related Requirements: FR-002, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-005

| Field | Value |
|---|---|
| Related Task | P08-T002 |
| Related Requirement | FR-002, FR-023 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** پیش‌فرض وضعیت ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان جدید

**When:** درج می‌شود

**Then:** visit_status=unvisited باشد

**Expected Database State:** pets

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-006

| Field | Value |
|---|---|
| Related Task | P08-T002 |
| Related Requirement | FR-002, FR-023 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم ذخیره ستون سن

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ساختار جدول pets

**When:** بررسی ستون‌ها

**Then:** ستون age وجود ندارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
