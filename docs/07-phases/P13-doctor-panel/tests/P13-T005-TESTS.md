# Tests for P13-T005 — ساخت صفحه مشتریان اختصاصی و دسترسی به پرونده‌های مجاز در پنل پزشک

- Phase: P13 (Doctor Panel)
- Task Document: `../tasks/P13-T005.md`
- Related Requirements: FR-006, FR-007

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-020

| Field | Value |
|---|---|
| Related Task | P13-T005 |
| Related Requirement | FR-006, FR-007 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** فهرست بیماران با Scope

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دو پزشک با مشتریان متفاوت

**When:** صفحه بیماران پزشک A

**Then:** فقط مشتریان A برگردند

**Expected Database State:** ندارد

**Expected UI State:** جدول بیماران

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
