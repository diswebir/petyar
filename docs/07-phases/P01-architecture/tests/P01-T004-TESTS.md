# Tests for P01-T004 — طراحی Permission Matrix و RBAC سه‌نقشی

- Phase: P01 (Product & System Architecture)
- Task Document: `../tasks/P01-T004.md`
- Related Requirements: FR-007, FR-008, FR-015, NFR-014

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-ARCH-005

| Field | Value |
|---|---|
| Related Task | P01-T004 |
| Related Requirement | FR-007, FR-008, FR-015, NFR-014 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش کامل عملیات در ماتریس

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** PERMISSION_MATRIX.md

**When:** بررسی ستون‌های عملیات و ماژول‌ها

**Then:** هر ۹ عملیات برای هر ماژول برای هر سه نقش مشخص است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-ARCH-006

| Field | Value |
|---|---|
| Related Task | P01-T004 |
| Related Requirement | FR-007, FR-008, FR-015, NFR-014 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش قواعد مالکیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** PERMISSION_MATRIX.md و BUSINESS_RULES.md

**When:** مقایسه قواعد مالکیت

**Then:** هر قانون مالکیت به مجوز مشخص و لایه اجرا (Policy/Query Scope) نگاشت شده است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
