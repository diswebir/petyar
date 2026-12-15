# Tests for P10-T005 — پیاده‌سازی تعطیلات رسمی، اختصاصی و استثناهای تقویمی و بستن کلینیک

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T005.md`
- Related Requirements: FR-010, FR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SCHED-006

| Field | Value |
|---|---|
| Related Task | P10-T005 |
| Related Requirement | FR-010, FR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** بررسی تعطیلی روز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تعطیل رسمی ثبت‌شده برای ۱۴۰۴/۰۱/۱۳

**When:** HolidayService::isClosed صدا زده می‌شود

**Then:** true برگردد

**Expected Database State:** holidays

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SCHED-007

| Field | Value |
|---|---|
| Related Task | P10-T005 |
| Related Requirement | FR-010, FR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** بستن اضطراری بازه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** استثنای اضطراری برای یک روز

**When:** closedDates خوانده می‌شود

**Then:** روز در فهرست بسته باشد

**Expected Database State:** holidays

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
