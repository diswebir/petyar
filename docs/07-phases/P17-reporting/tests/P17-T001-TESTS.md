# Tests for P17-T001 — ساخت چارچوب گزارش‌گیری مشترک (تعریف گزارش، فیلتر، صفحه‌بندی، مرتب‌سازی)

- Phase: P17 (Reporting Engine)
- Task Document: `../tasks/P17-T001.md`
- Related Requirements: FR-026, FR-004

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-REP-001

| Field | Value |
|---|---|
| Related Task | P17-T001 |
| Related Requirement | FR-026, FR-004 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** فیلتر و صفحه‌بندی گزارش

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده نمونه

**When:** درخواست گزارش با فیلتر و صفحه

**Then:** نتیجه صحیح و metadata صفحه‌بندی برگردد

**Expected Database State:** خواندن

**Expected UI State:** جدول گزارش

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-002

| Field | Value |
|---|---|
| Related Task | P17-T001 |
| Related Requirement | FR-026, FR-004 |
| Test Type | SECURITY |
| Execution Method | خودکار Feature |

**Test Objective:** محدودیت مرتب‌سازی و ورودی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** sort=1;DROP TABLE

**When:** درخواست می‌شود

**Then:** رد/نادیده با allowlist و بدون خطای SQL

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-003

| Field | Value |
|---|---|
| Related Task | P17-T001 |
| Related Requirement | FR-026, FR-004 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** دسترسی گزارش بر اساس نقش

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با گزارش‌های مجاز محدود

**When:** درخواست گزارش مدیریتی

**Then:** 403

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
