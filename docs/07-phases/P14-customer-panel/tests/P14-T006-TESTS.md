# Tests for P14-T006 — ساخت بخش سوابق مجاز مشتری (ویزیت‌ها، واکسن‌ها، بیمه و شناسنامه)

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T006.md`
- Related Requirements: FR-003, FR-021, FR-025

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-015

| Field | Value |
|---|---|
| Related Task | P14-T006 |
| Related Requirement | FR-003, FR-021, FR-025 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش سوابق مجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان دارای ویزیت و واکسن

**When:** مشتری صفحه سوابق را باز می‌کند

**Then:** سوابق خواندنی و بدون یادداشت داخلی نمایش داده شوند

**Expected Database State:** ندارد

**Expected UI State:** تایم‌لاین

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-016

| Field | Value |
|---|---|
| Related Task | P14-T006 |
| Related Requirement | FR-003, FR-021, FR-025 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم دسترسی به سوابق حیوان دیگر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و حیوان B

**When:** درخواست سوابق

**Then:** 403/404

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
