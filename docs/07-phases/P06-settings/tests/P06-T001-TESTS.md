# Tests for P06-T001 — پیاده‌سازی هسته تنظیمات ماژولار (تعریف، نوع داده، اعتبارسنجی، کش، Audit)

- Phase: P06 (Core Settings & White Label)
- Task Document: `../tasks/P06-T001.md`
- Related Requirements: FR-008, NFR-006

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SET-001

| Field | Value |
|---|---|
| Related Task | P06-T001 |
| Related Requirement | FR-008, NFR-006 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** اعتبارسنجی نوع و محدوده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کلید از نوع int با محدوده 1..20

**When:** مقدار 50 یا رشته نامعتبر ذخیره می‌شود

**Then:** ValidationException فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-002

| Field | Value |
|---|---|
| Related Task | P06-T001 |
| Related Requirement | FR-008, NFR-006 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ابطال کش پس از تغییر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مقدار کش‌شده

**When:** Settings::set اجرا می‌شود

**Then:** خواندن بعدی مقدار جدید را برگرداند

**Expected Database State:** settings به‌روز

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-003

| Field | Value |
|---|---|
| Related Task | P06-T001 |
| Related Requirement | FR-008, NFR-006 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت Audit تغییر تنظیم

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تنظیم موجود

**When:** مقدار تغییر می‌کند

**Then:** رکورد activity_logs با کلید و مقدار قبلی/جدید ثبت شود

**Expected Database State:** activity_logs

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
