# Tests for P04-T007 — راه‌اندازی محیط تست خودکار (PHPUnit) و پایگاه تست

- Phase: P04 (Project Foundation & Installation Proof)
- Task Document: `../tasks/P04-T007.md`
- Related Requirements: NFR-018

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-FOUND-013

| Field | Value |
|---|---|
| Related Task | P04-T007 |
| Related Requirement | NFR-018 |
| Test Type | INTEGRATION |
| Execution Method | خودکار CLI توسعه |

**Test Objective:** اجرای PHPUnit روی تست پایه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محیط تست پیکربندی‌شده

**When:** vendor/bin/phpunit اجرا می‌شود

**Then:** تست نمونه سبز و خروجی پایدار است

**Expected Database State:** دیتابیس تست

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
