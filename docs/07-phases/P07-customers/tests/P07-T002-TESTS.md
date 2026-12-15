# Tests for P07-T002 — پیاده‌سازی سرویس و عملیات CRUD مشتریان با اعتبارسنجی و Audit

- Phase: P07 (Customer Management)
- Task Document: `../tasks/P07-T002.md`
- Related Requirements: FR-001, FR-005

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUST-003

| Field | Value |
|---|---|
| Related Task | P07-T002 |
| Related Requirement | FR-001, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ایجاد مشتری و تولید کد

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده معتبر

**When:** CustomerService::create

**Then:** مشتری با کد یکتا و تاریخچه اولیه

**Expected Database State:** customers + customer_history

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-004

| Field | Value |
|---|---|
| Related Task | P07-T002 |
| Related Requirement | FR-001, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت تاریخچه تغییر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری موجود

**When:** نام تغییر می‌کند

**Then:** رکورد history با old/new ثبت شود

**Expected Database State:** customer_history

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUST-005

| Field | Value |
|---|---|
| Related Task | P07-T002 |
| Related Requirement | FR-001, FR-005 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** بایگانی و جلوگیری از حذف سخت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری دارای پرونده

**When:** archive صدا زده می‌شود

**Then:** وضعیت archived و حذف فیزیکی ممکن نیست

**Expected Database State:** status=archived

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
