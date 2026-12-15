# Tests for P00-T006 — تدوین فهرست قوانین تجاری کلیدی (Business Rules) و مرجع آن‌ها

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T006.md`
- Related Requirements: FR-013, FR-015, FR-017, FR-018, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-007

| Field | Value |
|---|---|
| Related Task | P00-T006 |
| Related Requirement | FR-013, FR-015, FR-017, FR-018, FR-023 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش قوانین تجاری حیاتی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** BUSINESS_RULES.md

**When:** بررسی وجود قوانین تداخل، State Machine، محدودیت حیوان ویزیت‌نشده، محدودیت رزرو

**Then:** همه قوانین با شناسه و ماژول مالک ثبت شده‌اند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
