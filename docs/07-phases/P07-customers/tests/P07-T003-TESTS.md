# Tests for P07-T003 — ساخت صفحات مدیریت مشتریان (فهرست، جست‌وجو، فیلتر، پروفایل، ایجاد/ویرایش)

- Phase: P07 (Customer Management)
- Task Document: `../tasks/P07-T003.md`
- Related Requirements: FR-001

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUST-006

| Field | Value |
|---|---|
| Related Task | P07-T003 |
| Related Requirement | FR-001 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** جست‌وجوی مشتری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** چند مشتری نمونه

**When:** جست‌وجو با نام یا موبایل

**Then:** نتایج صحیح با صفحه‌بندی برگردد

**Expected Database State:** خواندن

**Expected UI State:** جدول نتایج

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-007

| Field | Value |
|---|---|
| Related Task | P07-T003 |
| Related Requirement | FR-001 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ایجاد مشتری از فرم

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدیر با مجوز customers.create

**When:** فرم معتبر ارسال می‌شود

**Then:** مشتری ثبت و به پروفایل هدایت شود

**Expected Database State:** رکورد جدید

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-008

| Field | Value |
|---|---|
| Related Task | P07-T003 |
| Related Requirement | FR-001 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** Empty State و خطای اعتبارسنجی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فیلتر بدون نتیجه یا فرم نامعتبر

**When:** صفحه رندر می‌شود

**Then:** پیام Empty State یا خطای فارسی کنار فیلدها نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** حالت خالی/خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
