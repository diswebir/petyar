# Tests for P20-T001 — ساخت Web Installer هشت‌مرحله‌ای بدون نیاز به SSH

- Phase: P20 (Installer & Production Release)
- Task Document: `../tasks/P20-T001.md`
- Related Requirements: NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-INSTALL-001

| Field | Value |
|---|---|
| Related Task | P20-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029 |
| Test Type | ACCEPTANCE |
| Execution Method | Playwright + تست دستی |

**Test Objective:** نصب کامل بدون ترمینال

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محیط پاک سازگار (PHP 8.1+، MySQL خالی) شبیه‌سازی cPanel

**When:** مراحل نصب‌کننده از مرورگر طی می‌شود

**Then:** نصب کامل، حساب مدیر ساخته و ورود موفق انجام شود

**Expected Database State:** همه جداول و Seedها

**Expected UI State:** صفحه پایان نصب

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-INSTALL-002

| Field | Value |
|---|---|
| Related Task | P20-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** قفل نصب‌کننده پس از نصب

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نصب موفق

**When:** دسترسی مجدد به /install

**Then:** 403/404 و عدم امکان نصب مجدد

**Expected Database State:** ندارد

**Expected UI State:** صفحه خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-INSTALL-003

| Field | Value |
|---|---|
| Related Task | P20-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** خطای اتصال دیتابیس و توقف

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** اطلاعات دیتابیس نادرست

**When:** مرحله Database Configuration

**Then:** پیام فارسی و عدم عبور به مرحله بعد

**Expected Database State:** ندارد

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-INSTALL-004

| Field | Value |
|---|---|
| Related Task | P20-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018, FR-029 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** حفاظت از دیتابیس دارای داده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس دارای جداول قبلی

**When:** نصب‌کننده اجرا می‌شود

**Then:** هشدار و نیاز به تأیید صریح؛ بدون تأیید تغییری رخ ندهد

**Expected Database State:** بدون تغییر

**Expected UI State:** هشدار

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
