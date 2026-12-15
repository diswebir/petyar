# Tests for P17-T003 — پیاده‌سازی خروجی CSV فارسی، Excel و PDF/چاپ RTL

- Phase: P17 (Reporting Engine)
- Task Document: `../tasks/P17-T003.md`
- Related Requirements: FR-026, FR-009, NFR-003

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-REP-008

| Field | Value |
|---|---|
| Related Task | P17-T003 |
| Related Requirement | FR-026, FR-009, NFR-003 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** CSV فارسی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** گزارش با نام‌های فارسی

**When:** خروجی CSV

**Then:** شامل BOM UTF-8 و کدگذاری صحیح

**Expected Database State:** ندارد

**Expected UI State:** دانلود فایل

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-009

| Field | Value |
|---|---|
| Related Task | P17-T003 |
| Related Requirement | FR-026, FR-009, NFR-003 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit + بازبینی بصری |

**Test Objective:**  تولید PDF فارسی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** گزارش با متن فارسی

**When:** خروجی PDF

**Then:** فایل PDF معتبر تولید و حروف متصل صحیح باشند (بررسی اندازه/ساختار و تست بصری)

**Expected Database State:** ندارد

**Expected UI State:** دانلود PDF

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-REP-010

| Field | Value |
|---|---|
| Related Task | P17-T003 |
| Related Requirement | FR-026, FR-009, NFR-003 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ثبت Audit خروجی و محدودیت Scope

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر پزشک

**When:** خروجی گزارش مجاز

**Then:** رویداد export ثبت و داده فقط Scope پزشک باشد

**Expected Database State:** activity_logs

**Expected UI State:** دانلود

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
