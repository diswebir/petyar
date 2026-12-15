# Tests for P07-T001 — طراحی و مایگریشن جداول مشتریان و تاریخچه تغییرات

- Phase: P07 (Customer Management)
- Task Document: `../tasks/P07-T001.md`
- Related Requirements: FR-001

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUST-001

| Field | Value |
|---|---|
| Related Task | P07-T001 |
| Related Requirement | FR-001 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** یکتایی customer_code

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با کد موجود

**When:** درج مشتری با همان کد

**Then:** خطای یکتایی

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-002

| Field | Value |
|---|---|
| Related Task | P07-T001 |
| Related Requirement | FR-001 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ساختار تاریخچه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری موجود

**When:** درج رکورد history

**Then:** با FK صحیح ذخیره شود

**Expected Database State:** customer_history

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
