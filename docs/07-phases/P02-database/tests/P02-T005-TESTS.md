# Tests for P02-T005 — طراحی سازوکار یکپارچگی ضد تداخل رزرو در سطح دیتابیس

- Phase: P02 (Database Design)
- Task Document: `../tasks/P02-T005.md`
- Related Requirements: FR-013, NFR-006

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DB-007

| Field | Value |
|---|---|
| Related Task | P02-T005 |
| Related Requirement | FR-013, NFR-006 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** اثبات نظری جلوگیری از Race

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DATABASE_RULES.md

**When:** بررسی سناریوی دو تراکنش هم‌زمان برای یک اسلات

**Then:** حداقل یک لایه (قفل/قید) مانع ثبت دو رزرو فعال هم‌پوشان می‌شود و مسیر خطای قابل پیش‌بینی تعریف شده است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
