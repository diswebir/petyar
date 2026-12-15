# Tests for P03-T004 — تعریف قواعد Responsive و چیدمان صفحات

- Phase: P03 (UI/UX & Design System)
- Task Document: `../tasks/P03-T004.md`
- Related Requirements: NFR-008, NFR-009

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-UI-005

| Field | Value |
|---|---|
| Related Task | P03-T004 |
| Related Requirement | NFR-008, NFR-009 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش رفتار Responsive

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** RESPONSIVE_RULES.md

**When:** بررسی بخش‌های Sidebar، Table، Modal، Calendar

**Then:** هر بخش رفتار مشخص در سه Breakpoint دارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
