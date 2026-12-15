# Tests for P00-T005 — ثبت ریسک‌ها، تحلیل اثر و برنامه کاهش

- Phase: P00 (Discovery & Requirements Analysis)
- Task Document: `../tasks/P00-T005.md`
- Related Requirements: NFR-003, NFR-017

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-006

| Field | Value |
|---|---|
| Related Task | P00-T005 |
| Related Requirement | NFR-003, NFR-017 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش ریسک‌های کلیدی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** RISK_REGISTER.md

**When:** بازبینی فهرست ریسک

**Then:** ریسک‌های cron، محدودیت آپلود، PDF فارسی، هم‌زمانی و تحریم سرویس‌ها حاضر و دارای کاهش هستند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
