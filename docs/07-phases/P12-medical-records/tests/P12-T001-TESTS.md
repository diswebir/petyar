# Tests for P12-T001 — طراحی و مایگریشن جداول پرونده پزشکی، ویزیت‌ها، بیماری‌ها، حساسیت‌ها، واکسیناسیون و مدارک

- Phase: P12 (Medical Records)
- Task Document: `../tasks/P12-T001.md`
- Related Requirements: FR-003, FR-025

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-MED-001

| Field | Value |
|---|---|
| Related Task | P12-T001 |
| Related Requirement | FR-003, FR-025 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ساختار پرونده یکتا به ازای حیوان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان دارای پرونده

**When:** ایجاد پرونده دوم

**Then:** خطای یکتایی

**Expected Database State:** medical_records

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-MED-002

| Field | Value |
|---|---|
| Related Task | P12-T001 |
| Related Requirement | FR-003, FR-025 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم حذف فیزیکی رکورد پزشکی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** رکورد پزشکی

**When:** تلاش حذف

**Then:** عملیات ممنوع (Soft/Archive)

**Expected Database State:** رکورد باقی

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
