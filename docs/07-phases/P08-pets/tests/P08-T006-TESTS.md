# Tests for P08-T006 — پیاده‌سازی شناسنامه و بیمه حیوان با وضعیت اعتبار و گزارش انقضا

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T006.md`
- Related Requirements: FR-025, FR-026

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-014

| Field | Value |
|---|---|
| Related Task | P08-T006 |
| Related Requirement | FR-025, FR-026 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** محاسبه وضعیت بیمه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بیمه‌های با تاریخ پایان گذشته، نزدیک و دور

**When:** InsuranceService::status فراخوانی می‌شود

**Then:** expired/expiring_soon/active صحیح برگردد

**Expected Database State:** ندارد

**Expected UI State:** بج وضعیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-015

| Field | Value |
|---|---|
| Related Task | P08-T006 |
| Related Requirement | FR-025, FR-026 |
| Test Type | VALIDATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد بازه تاریخ نامعتبر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** start بعد از end

**When:** ذخیره انجام می‌شود

**Then:** خطای اعتبارسنجی فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-016

| Field | Value |
|---|---|
| Related Task | P08-T006 |
| Related Requirement | FR-025, FR-026 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** گزارش بیمه‌های در آستانه انقضا

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بیمه با ۱۰ روز باقی‌مانده و آستانه ۳۰

**When:** گزارش درخواست می‌شود

**Then:** بیمه در فهرست برگردد

**Expected Database State:** ندارد

**Expected UI State:** جدول گزارش

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
