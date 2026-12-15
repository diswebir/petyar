# Tests for P12-T002 — پیاده‌سازی تکمیل ویزیت با تغییر نوبت به Completed و وضعیت حیوان به Visited

- Phase: P12 (Medical Records)
- Task Document: `../tasks/P12-T002.md`
- Related Requirements: FR-003, FR-015, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-002

| Field | Value |
|---|---|
| Related Task | P12-T002 |
| Related Requirement | FR-003, FR-015, FR-023 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** تغییر وضعیت حیوان پس از اولین ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان unvisited دارای نوبت Confirmed

**When:** پزشک ویزیت را تکمیل می‌کند

**Then:** حیوان visited، first_visit_at ثبت و ظرفیت افزودن حیوان جدید آزاد شود

**Expected Database State:** pets.visit_status=visited

**Expected UI State:** Badge Visited

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-003

| Field | Value |
|---|---|
| Related Task | P12-T002 |
| Related Requirement | FR-003, FR-015, FR-023 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** تکمیل مکرر نوبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Completed

**When:** تکمیل مجدد تلاش می‌شود

**Then:** خطای دامنه/بی‌اثر و بدون ویزیت دوم

**Expected Database State:** یک رکورد visit

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-004

| Field | Value |
|---|---|
| Related Task | P12-T002 |
| Related Requirement | FR-003, FR-015, FR-023 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** پزشک غیرمسئول نمی‌تواند تکمیل کند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت پزشک A

**When:** پزشک B تلاش می‌کند

**Then:** 403

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
