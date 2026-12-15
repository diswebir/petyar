# Tests for P03-T001 — طراحی Design System فارسی/RTL (رنگ، تایپوگرافی، فاصله‌ها، Componentها)

- Phase: P03 (UI/UX & Design System)
- Task Document: `../tasks/P03-T001.md`
- Related Requirements: NFR-008, NFR-009, NFR-010, FR-009

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-UI-001

| Field | Value |
|---|---|
| Related Task | P03-T001 |
| Related Requirement | NFR-008, NFR-009, NFR-010, FR-009 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش کامل کامپوننت‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** COMPONENT_LIBRARY.md

**When:** بررسی فهرست ۲۵ کامپوننت الزامی

**Then:** همه کامپوننت‌های فهرست MASTER_PROMPT (۱۴.۲) تعریف و حالت‌هایشان مستند شده‌اند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-UI-002

| Field | Value |
|---|---|
| Related Task | P03-T001 |
| Related Requirement | NFR-008, NFR-009, NFR-010, FR-009 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** مستقل نبودن انتقال وضعیت از رنگ

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DESIGN_SYSTEM.md

**When:** بررسی بخش وضعیت‌ها و بج‌ها

**Then:** برای هر وضعیت (Visited/Unvisited، Pending/Confirmed/Cancelled و ...) حداقل دو نشانه غیررنگی تعریف شده است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
