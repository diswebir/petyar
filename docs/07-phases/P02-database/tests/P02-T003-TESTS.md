# Tests for P02-T003 — تدوین استراتژی ایندکس و بهینه‌سازی Query

- Phase: P02 (Database Design)
- Task Document: `../tasks/P02-T003.md`
- Related Requirements: FR-004, FR-012, FR-013, FR-026, NFR-004

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DB-005

| Field | Value |
|---|---|
| Related Task | P02-T003 |
| Related Requirement | FR-004, FR-012, FR-013, FR-026, NFR-004 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** نگاشت ایندکس به Query

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** INDEX_STRATEGY.md

**When:** بررسی هر ایندکس و Query مبنا

**Then:** هر ایندکس به حداقل یک Query مرجع متصل است و Queryهای رزرو/availability/داشبورد پوشش دارند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
