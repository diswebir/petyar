# Tests for P13-T003 — ساخت فرم ثبت ویزیت و پرونده پزشکی در پنل پزشک

- Phase: P13 (Doctor Panel)
- Task Document: `../tasks/P13-T003.md`
- Related Requirements: FR-003, FR-016, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-015

| Field | Value |
|---|---|
| Related Task | P13-T003 |
| Related Requirement | FR-003, FR-016, FR-023 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ثبت ویزیت و تکمیل نوبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Confirmed پزشک

**When:** فرم ویزیت معتبر ارسال می‌شود

**Then:** ویزیت ثبت، نوبت Completed و حیوان Visited

**Expected Database State:** visits + appointments + pets

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-016

| Field | Value |
|---|---|
| Related Task | P13-T003 |
| Related Requirement | FR-003, FR-016, FR-023 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش تایم‌لاین پرونده در فرم

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان دارای سوابق

**When:** فرم باز می‌شود

**Then:** سوابق قبلی بدون امکان ویرایش نمایش داده شوند

**Expected Database State:** ندارد

**Expected UI State:** تایم‌لاین

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-017

| Field | Value |
|---|---|
| Related Task | P13-T003 |
| Related Requirement | FR-003, FR-016, FR-023 |
| Test Type | VALIDATION |
| Execution Method | خودکار Feature |

**Test Objective:** فرم خالی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فرم بدون محتوا

**When:** ذخیره می‌شود

**Then:** خطای اعتبارسنجی فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** خطای فیلد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
