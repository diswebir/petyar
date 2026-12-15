# Tests for P03-T003 — ترسیم User Flowهای کلیدی هر سه پنل

- Phase: P03 (UI/UX & Design System)
- Task Document: `../tasks/P03-T003.md`
- Related Requirements: FR-014, FR-016, FR-023, FR-024

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-UI-004

| Field | Value |
|---|---|
| Related Task | P03-T003 |
| Related Requirement | FR-014, FR-016, FR-023, FR-024 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش جریان‌های حیاتی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** USER_FLOWS.md

**When:** بررسی جریان رزرو و افزودن حیوان

**Then:** جریان‌ها شامل حالت‌های خطا و تصمیم هستند و با قوانین FR-012، FR-013، FR-023 هم‌راستا هستند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
