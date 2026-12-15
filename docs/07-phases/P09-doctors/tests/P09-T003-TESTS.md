# Tests for P09-T003 — پیاده‌سازی Scope دسترسی پزشک به مشتریان اختصاصی و پرونده‌های مجاز

- Phase: P09 (Doctor Management)
- Task Document: `../tasks/P09-T003.md`
- Related Requirements: FR-007, FR-006, NFR-014

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-1006

| Field | Value |
|---|---|
| Related Task | P09-T003 |
| Related Requirement | FR-007, FR-006, NFR-014 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** پزشک به مشتری غیراختصاصی دسترسی ندارد

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک A و مشتری اختصاصی B

**When:** A تلاش می‌کند پرونده را ببیند

**Then:** 403

**Expected Database State:** ثبت رویداد unauthorized

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-1007

| Field | Value |
|---|---|
| Related Task | P09-T003 |
| Related Requirement | FR-007, FR-006, NFR-014 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** دسترسی پزشک قبلی پس از انتقال

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری منتقل‌شده از A به B

**When:** A سوابق تاریخی را می‌خواند

**Then:** فقط خواندن مجاز و ویرایش ممنوع

**Expected Database State:** بدون تغییر

**Expected UI State:** حالت فقط‌خواندنی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-1008

| Field | Value |
|---|---|
| Related Task | P09-T003 |
| Related Requirement | FR-007, FR-006, NFR-014 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** مراجعه به پزشک دیگر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری پزشک A با نوبت نزد پزشک B

**When:** B پرونده را باز می‌کند

**Then:** دسترسی موقت به پرونده مرتبط با مراجعه برقرار و Audit ثبت شود

**Expected Database State:** activity_logs

**Expected UI State:** دسترسی موردی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
