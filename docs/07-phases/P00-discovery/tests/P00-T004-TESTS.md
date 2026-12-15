# Tests for P00-T004 — تدوین دامنه، اهداف، ذی‌نفعان و خارج از دامنه پروژه

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T004.md`
- Related Requirements: —

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-005

| Field | Value |
|---|---|
| Related Task | P00-T004 |
| Related Requirement | — |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** شفافیت دامنه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** PROJECT_SCOPE.md

**When:** بازبینی فهرست in/out of scope

**Then:** هر قابلیت اصلی MASTER_PROMPT در In-Scope یا Out-of-Scope مستند است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
