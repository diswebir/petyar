# Tests for P00-T001 — تدوین کاتالوگ نیازمندی‌های عملکردی FR-001 تا FR-027

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T001.md`
- Related Requirements: FR-001, FR-002, FR-003, FR-004, FR-005, FR-006, FR-007, FR-008, FR-009, FR-010, FR-011, FR-012, FR-013, FR-014, FR-015, FR-016, FR-017, FR-018, FR-019, FR-020, FR-021, FR-022, FR-023, FR-024, FR-025, FR-026, FR-027

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-001

| Field | Value |
|---|---|
| Related Task | P00-T001 |
| Related Requirement | FR-001, FR-002, FR-003, FR-004, FR-005, FR-006, FR-007, FR-008, FR-009, FR-010, FR-011, FR-012, FR-013, FR-014, FR-015, FR-016, FR-017, FR-018, FR-019, FR-020, FR-021, FR-022, FR-023, FR-024, FR-025, FR-026, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** اطمینان از پوشش کامل FRهای اعلام‌شده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** MASTER_PROMPT و FUNCTIONAL_REQUIREMENTS.md

**When:** مرور بند ۸ تا ۱۳ به‌صورت خط‌به‌خط

**Then:** هر بند به حداقل یک FR نگاشت شده باشد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-002

| Field | Value |
|---|---|
| Related Task | P00-T001 |
| Related Requirement | FR-001, FR-002, FR-003, FR-004, FR-005, FR-006, FR-007, FR-008, FR-009, FR-010, FR-011, FR-012, FR-013, FR-014, FR-015, FR-016, FR-017, FR-018, FR-019, FR-020, FR-021, FR-022, FR-023, FR-024, FR-025, FR-026, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** یکتایی شناسه‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فهرست FRها

**When:** جست‌وجوی شناسه‌های تکراری و خالی

**Then:** همه شناسه‌ها یکتا و غیرخالی هستند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
