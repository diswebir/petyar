# Tests for P15-T001 — تدوین کاتالوگ شاخص‌های داشبورد با فرمول، منبع داده و بازه زمانی

- Phase: P15 (Admin Dashboard)
- Task Document: `../tasks/P15-T001.md`
- Related Requirements: FR-004, FR-026

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DASH-001

| Field | Value |
|---|---|
| Related Task | P15-T001 |
| Related Requirement | FR-004, FR-026 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** کامل بودن کاتالوگ شاخص‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DASHBOARD_METRICS.md

**When:** بررسی شاخص‌های بند FR-004 MASTER_PROMPT

**Then:** هر شاخص فرمول، منبع، بازه و وضعیت‌های شمرده‌شده دارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DASH-002

| Field | Value |
|---|---|
| Related Task | P15-T001 |
| Related Requirement | FR-004, FR-026 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** تفکیک رزرو از مراجعه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاتالوگ

**When:** بررسی شاخص‌های appointments_* و completed_visits

**Then:** تعاریف کاملاً تفکیک‌شده و غیر مبهم هستند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
