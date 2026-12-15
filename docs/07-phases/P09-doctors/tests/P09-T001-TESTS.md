# Tests for P09-T001 — طراحی و مایگریشن جداول پزشکان و پروفایل حرفه‌ای

- Phase: P09 (Doctor Management)
- Task Document: `../tasks/P09-T001.md`
- Related Requirements: FR-006, FR-007

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-1001

| Field | Value |
|---|---|
| Related Task | P09-T001 |
| Related Requirement | FR-006, FR-007 |
| Test Type | DB |
| Execution Method | خودکار PHPUnit |

**Test Objective:** یکتایی پروفایل پزشک به ازای کاربر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با پروفایل

**When:** درج پروفایل دوم برای همان user_id

**Then:** خطای یکتایی

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-1002

| Field | Value |
|---|---|
| Related Task | P09-T001 |
| Related Requirement | FR-006, FR-007 |
| Test Type | VALIDATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** محدوده مدت ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مقدار ۳۰۰ دقیقه

**When:** ذخیره می‌شود

**Then:** رد با پیام فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
