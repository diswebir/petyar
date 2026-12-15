# Tests for P14-T005 — ساخت بخش «نوبت‌های من» با تاریخچه، لغو و جزئیات

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T005.md`
- Related Requirements: FR-016, FR-014, FR-021

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-013

| Field | Value |
|---|---|
| Related Task | P14-T005 |
| Related Requirement | FR-016, FR-014, FR-021 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** لغو نوبت آینده توسط مشتری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Confirmed آینده

**When:** مشتری لغو می‌کند

**Then:** وضعیت Cancelled و اسلات آزاد

**Expected Database State:** appointments

**Expected UI State:** بج Cancelled

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-014

| Field | Value |
|---|---|
| Related Task | P14-T005 |
| Related Requirement | FR-016, FR-014, FR-021 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم دسترسی به نوبت دیگری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و نوبت B

**When:** مشاهده/لغو

**Then:** 403/404

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
