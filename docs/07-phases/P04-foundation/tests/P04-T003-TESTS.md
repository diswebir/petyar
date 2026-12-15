# Tests for P04-T003 — پیاده‌سازی لایه دیتابیس PDO با تراکنش و مدیریت خطای یکپارچه

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T003.md`
- Related Requirements: NFR-006, NFR-012, FR-013

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-005

| Field | Value |
|---|---|
| Related Task | P04-T003 |
| Related Requirement | NFR-006, NFR-012, FR-013 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** اتصال PDO و prepared statement

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس تست

**When:** کوئری پارامتری اجرا می‌شود

**Then:** نتیجه صحیح و تزریق SQL غیرفعال است

**Expected Database State:** اتصال برقرار

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-006

| Field | Value |
|---|---|
| Related Task | P04-T003 |
| Related Requirement | NFR-006, NFR-012, FR-013 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** Rollback در خطای داخل تراکنش

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تراکنش باز

**When:** استثنا پرتاب می‌شود

**Then:** همه تغییرات برگردند

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
