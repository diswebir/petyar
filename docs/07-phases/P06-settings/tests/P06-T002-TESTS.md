# Tests for P06-T002 — ساخت صفحه تنظیمات دسته‌بندی‌شده پنل مدیریت با ۱۹ دسته

- Phase: P06 (Core Settings & White Label)
- Task Document: `../tasks/P06-T002.md`
- Related Requirements: FR-008, FR-009

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SET-004

| Field | Value |
|---|---|
| Related Task | P06-T002 |
| Related Requirement | FR-008, FR-009 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ذخیره دسته تنظیمات

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدیر با مجوز settings.edit

**When:** فرم General ذخیره می‌شود

**Then:** مقادیر در settings ثبت و پیام موفقیت نمایش داده شود

**Expected Database State:** مقادیر جدید

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-005

| Field | Value |
|---|---|
| Related Task | P06-T002 |
| Related Requirement | FR-008, FR-009 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** رد ذخیره توسط غیرمجاز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک واردشده

**When:** POST /admin/settings/general

**Then:** 403 و بدون تغییر دیتابیس

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-006

| Field | Value |
|---|---|
| Related Task | P06-T002 |
| Related Requirement | FR-008, FR-009 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش ماسک‌شده مقادیر حساس

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** توکن Integration ذخیره‌شده

**When:** صفحه Integration باز می‌شود

**Then:** مقدار به‌صورت ماسک‌شده نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** فیلد ماسک‌شده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
