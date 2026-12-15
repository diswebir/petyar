# Tests for P07-T004 — پیاده‌سازی اختصاص پزشک به مشتری با تاریخچه و قواعد دسترسی

- Phase: P07 (Customer Management)
- Task Document: `../tasks/P07-T004.md`
- Related Requirements: FR-007, FR-001

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUST-009

| Field | Value |
|---|---|
| Related Task | P07-T004 |
| Related Requirement | FR-007, FR-001 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** اختصاص و تغییر پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری بدون پزشک

**When:** پزشک A و سپس B اختصاص می‌یابد

**Then:** دو رکورد تاریخچه و فقط یک is_primary فعال

**Expected Database State:** doctor_assignments

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-010

| Field | Value |
|---|---|
| Related Task | P07-T004 |
| Related Requirement | FR-007, FR-001 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** قواعد دسترسی پس از تغییر پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری از A به B منتقل شده

**When:** A تلاش می‌کند پرونده را ویرایش کند

**Then:** 403؛ خواندن سوابق تاریخی مطابق PERMISSION_MATRIX اعمال شود

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
