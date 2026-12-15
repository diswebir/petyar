# Tests for P11-T006 — پیاده‌سازی لغو، رد، عدم حضور و آزادسازی ظرفیت

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T006.md`
- Related Requirements: FR-016, FR-015, FR-013

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-016

| Field | Value |
|---|---|
| Related Task | P11-T006 |
| Related Requirement | FR-016, FR-015, FR-013 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** لغو توسط مشتری و آزادسازی اسلات

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Confirmed آینده

**When:** مشتری لغو می‌کند

**Then:** وضعیت Cancelled، history ثبت، اسلات در Availability آزاد

**Expected Database State:** appointments.status=cancelled

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-017

| Field | Value |
|---|---|
| Related Task | P11-T006 |
| Related Requirement | FR-016, FR-015, FR-013 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** لغو نوبت دیگری ممنوع

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و نوبت B

**When:** لغو تلاش می‌شود

**Then:** 403

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-018

| Field | Value |
|---|---|
| Related Task | P11-T006 |
| Related Requirement | FR-016, FR-015, FR-013 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** NoShow فقط پس از زمان نوبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Confirmed آینده

**When:** ثبت NoShow

**Then:** رد شود

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
