# Tests for P11-T002 — پیاده‌سازی State Machine وضعیت نوبت و قواعد انتقال مجاز

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T002.md`
- Related Requirements: FR-015, FR-016, FR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-003

| Field | Value |
|---|---|
| Related Task | P11-T002 |
| Related Requirement | FR-015, FR-016, FR-005 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** انتقال‌های مجاز و نامجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Pending

**When:** به Confirmed یا به Completed

**Then:** اول مجاز، دوم InvalidTransition

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-004

| Field | Value |
|---|---|
| Related Task | P11-T002 |
| Related Requirement | FR-015, FR-016, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت تاریخچه و Audit

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Pending

**When:** پزشک Confirmed می‌کند

**Then:** appointment_history و activity_logs ثبت شود

**Expected Database State:** appointment_history

**Expected UI State:** بج وضعیت جدید

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-005

| Field | Value |
|---|---|
| Related Task | P11-T002 |
| Related Requirement | FR-015, FR-016, FR-005 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** نقش غیرمجاز نمی‌تواند تأیید کند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Pending و کاربر مشتری

**When:** تأیید تلاش می‌شود

**Then:** 403

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
