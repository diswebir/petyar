# Tests for P10-T002 — ساخت کامپوننت Date Picker شمسی و نمایش تاریخ در جدول‌ها

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T002.md`
- Related Requirements: FR-020, FR-022, FR-024

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CALENDAR-004

| Field | Value |
|---|---|
| Related Task | P10-T002 |
| Related Requirement | FR-020, FR-022, FR-024 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** انتخاب تاریخ در Date Picker

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فرم دارای Date Picker شمسی

**When:** کاربر تاریخ ۱۴۰۴/۰۵/۱۲ را انتخاب می‌کند

**Then:** نمایش شمسی در فیلد و مقدار میلادی معادل در payload

**Expected Database State:** ندارد

**Expected UI State:** کامپوننت شمسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CALENDAR-005

| Field | Value |
|---|---|
| Related Task | P10-T002 |
| Related Requirement | FR-020, FR-022, FR-024 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** فرمت‌بندی نمایش

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DateHelper با تاریخ میلادی

**When:** فرمت شمسی کوتاه/بلند

**Then:** خروجی فارسی صحیح

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
