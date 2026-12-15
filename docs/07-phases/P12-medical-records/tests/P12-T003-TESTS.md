# Tests for P12-T003 — پیاده‌سازی ثبت بیماری، حساسیت، یادداشت، اقدام، توصیه و واکسیناسیون در پرونده

- Phase: P12 (Medical Records)
- Task Document: `../tasks/P12-T003.md`
- Related Requirements: FR-003, FR-025

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-MED-005

| Field | Value |
|---|---|
| Related Task | P12-T003 |
| Related Requirement | FR-003, FR-025 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** افزودن چند نوع رکورد بدون بازنویسی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پرونده دارای یادداشت قبلی

**When:** بیماری و حساسیت جدید افزوده می‌شود

**Then:** رکوردهای قبلی حفظ و رکوردهای جدید اضافه شوند

**Expected Database State:** medical_entries

**Expected UI State:** تایم‌لاین پرونده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-006

| Field | Value |
|---|---|
| Related Task | P12-T003 |
| Related Requirement | FR-003, FR-025 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** واکسیناسیون و گزارش سررسید

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** واکسن با next_due_date نزدیک

**When:** گزارش درخواست می‌شود

**Then:** واکسن در فهرست سررسید باشد

**Expected Database State:** vaccination_records

**Expected UI State:** جدول

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-007

| Field | Value |
|---|---|
| Related Task | P12-T003 |
| Related Requirement | FR-003, FR-025 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم ثبت متن پرونده در لاگ

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** افزودن یادداشت پزشکی با متن حساس

**When:** activity log ثبت می‌شود

**Then:** متن پزشکی در لاگ نباشد و فقط نوع/شناسه ثبت شود

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
