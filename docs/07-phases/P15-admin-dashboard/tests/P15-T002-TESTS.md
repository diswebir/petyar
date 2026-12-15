# Tests for P15-T002 — پیاده‌سازی سرویس کوئری و کش کوتاه‌مدت شاخص‌های مدیریتی

- Phase: P15 (Admin Dashboard)
- Task Document: `../tasks/P15-T002.md`
- Related Requirements: FR-004

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DASH-003

| Field | Value |
|---|---|
| Related Task | P15-T002 |
| Related Requirement | FR-004 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** صحت شاخص‌های شمارشی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده نمونه با استفاده از Factory

**When:** DashboardService::summary(range)

**Then:** همه اعداد با انتظار دستی برابر

**Expected Database State:** خواندن

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DASH-004

| Field | Value |
|---|---|
| Related Task | P15-T002 |
| Related Requirement | FR-004 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** مرز بازه‌های زمانی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تاریخ مرجع مشخص

**When:** TimeRangeResolver

**Then:** شروع/پایان today/week(شنبه)/month شمسی/year شمسی صحیح

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DASH-005

| Field | Value |
|---|---|
| Related Task | P15-T002 |
| Related Requirement | FR-004 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** تفکیک رزرو از مراجعه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Completed بدون visit و نوبت Completed دارای visit

**When:** completed_visits محاسبه می‌شود

**Then:** فقط مورد دارای visit در completed_visits شمرده شود

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
