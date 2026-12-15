# Tests for P00-T002 — تدوین نیازمندی‌های غیرعملکردی NFR (امنیت، عملکرد، قابلیت استقرار، نگهداشت‌پذیری)

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T002.md`
- Related Requirements: NFR-001, NFR-002, NFR-003, NFR-004, NFR-005, NFR-006, NFR-007, NFR-008, NFR-009, NFR-010, NFR-011, NFR-012, NFR-013, NFR-014, NFR-015, NFR-016, NFR-017, NFR-018

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-003

| Field | Value |
|---|---|
| Related Task | P00-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-004, NFR-005, NFR-006, NFR-007, NFR-008, NFR-009, NFR-010, NFR-011, NFR-012, NFR-013, NFR-014, NFR-015, NFR-016, NFR-017, NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** سنجش‌پذیری NFRها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** NON_FUNCTIONAL_REQUIREMENTS.md

**When:** بازبینی هر ردیف

**Then:** هر NFR سنجه عددی یا چک‌لیست روشن دارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
