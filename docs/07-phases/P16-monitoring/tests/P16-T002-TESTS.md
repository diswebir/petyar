# Tests for P16-T002 — ساخت صفحه مانیتورینگ و جست‌وجوی پیشرفته لاگ‌ها با فیلترهای FR-005

- Phase: P16 (Monitoring & Audit)
- Task Document: `../tasks/P16-T002.md`
- Related Requirements: FR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUDIT-005

| Field | Value |
|---|---|
| Related Task | P16-T002 |
| Related Requirement | FR-005 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** فیلتر ترکیبی لاگ‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** لاگ‌های متنوع

**When:** فیلتر ماژول=booking + نقش=doctor + بازه

**Then:** فقط رکوردهای منطبق با صفحه‌بندی برگردند

**Expected Database State:** خواندن

**Expected UI State:** جدول لاگ

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUDIT-006

| Field | Value |
|---|---|
| Related Task | P16-T002 |
| Related Requirement | FR-005 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم دسترسی نقش غیرمجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک/مشتری

**When:** درخواست /admin/monitoring

**Then:** 403

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUDIT-007

| Field | Value |
|---|---|
| Related Task | P16-T002 |
| Related Requirement | FR-005 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** جست‌وجوی متنی امن

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** رشته حاوی کاراکترهای ویژه SQL

**When:** جست‌وجو

**Then:** پارامتری اجرا و خروجی escape شود

**Expected Database State:** ندارد

**Expected UI State:** نتیجه جست‌وجو

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
