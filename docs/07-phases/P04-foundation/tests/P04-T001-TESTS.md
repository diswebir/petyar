# Tests for P04-T001 — ایجاد اسکلت پروژه، Front Controller و Bootstrap بدون وابستگی Runtime به Node/Composer

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T001.md`
- Related Requirements: NFR-001, NFR-002, NFR-003

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-001

| Field | Value |
|---|---|
| Related Task | P04-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003 |
| Test Type | FEATURE |
| Execution Method | خودکار PHPUnit |

**Test Objective:** مسیریابی پایه و پاسخ 404

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پروژه بوت‌شده

**When:** درخواست به مسیر ناموجود ارسال می‌شود

**Then:** پاسخ 404 با صفحه خطای فارسی و بدون افشای Stack Trace برگردد

**Expected Database State:** ندارد

**Expected UI State:** صفحه خطای فارسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-FOUND-002

| Field | Value |
|---|---|
| Related Task | P04-T001 |
| Related Requirement | NFR-001, NFR-002, NFR-003 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Integration |

**Test Objective:** عدم دسترسی مستقیم به فایل‌های داخلی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پروژه روی وب‌سرور

**When:** درخواست مستقیم به /config/app.php یا /app/Core/Router.php

**Then:** پاسخ 403/404 و هیچ افشای محتوا

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
