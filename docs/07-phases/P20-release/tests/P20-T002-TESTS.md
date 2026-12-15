# Tests for P20-T002 — آماده‌سازی نسخه Production و ساخت بسته ZIP انتشار

- Phase: P20 (Installer & Production Release)
- Task Document: `../tasks/P20-T002.md`
- Related Requirements: NFR-001, NFR-002, NFR-003, NFR-017, NFR-018

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-RELEASE-001

| Field | Value |
|---|---|
| Related Task | P20-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018 |
| Test Type | INSTALLATION |
| Execution Method | دستی + اسکریپت |

**Test Objective:** نصب ZIP روی محیط پاک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ZIP نهایی و محیط شبیه‌سازی cPanel با دیتابیس خالی

**When:** استخراج، تنظیم دسترسی‌ها و اجرای نصب‌کننده

**Then:** نصب بدون خطا و ورود مدیر

**Expected Database State:** جداول کامل

**Expected UI State:** صفحه پایان نصب

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-RELEASE-002

| Field | Value |
|---|---|
| Related Task | P20-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | اسکریپت بازبینی |

**Test Objective:** پاک بودن بسته

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محتویات ZIP

**When:** جست‌وجوی فایل‌های تست، .env، رمز، log و node_modules

**Then:** هیچ‌کدام در بسته نباشند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-RELEASE-003

| Field | Value |
|---|---|
| Related Task | P20-T002 |
| Related Requirement | NFR-001, NFR-002, NFR-003, NFR-017, NFR-018 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** صحت مستند راهنما

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** راهنمای نصب فارسی

**When:** بازبینی گام‌به‌گام

**Then:** راهنما برای فرد بدون دانش برنامه‌نویسی کامل و دقیق باشد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
