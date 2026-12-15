# Tests for P01-T002 — ارزیابی و انتخاب تکنولوژی سازگار با cPanel و ثبت ADR

- Phase: P01 (Product & System Architecture)
- Task Document: `../tasks/P01-T002.md`
- Related Requirements: NFR-001, NFR-002, NFR-003, NFR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-ARCH-001

| Field | Value |
|---|---|
| Related Task | P01-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-005 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** سازگاری انتخاب با محدودیت cPanel

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** TECHNOLOGY_STACK.md

**When:** بررسی هر وابستگی در برابر قواعد NFR-001..003

**Then:** هیچ وابستگی ممنوعه در مسیر runtime وجود ندارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-ARCH-002

| Field | Value |
|---|---|
| Related Task | P01-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-005 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** ثبت ADR

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ARCHITECTURE_DECISIONS.md

**When:** بررسی وجود ADR-001

**Then:** ADR شامل Context، Decision، Alternatives، Consequences است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
