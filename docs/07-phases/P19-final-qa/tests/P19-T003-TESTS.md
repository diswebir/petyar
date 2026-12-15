# Tests for P19-T003 — بازبینی امنیتی، تست دسترسی‌ها و تست‌های نفوذ پایه

- Phase: P19 (Final QA & Optimization)
- Task Document: `../tasks/P19-T003.md`
- Related Requirements: NFR-012, NFR-013, NFR-014, NFR-015, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-QA-005

| Field | Value |
|---|---|
| Related Task | P19-T003 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-015, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار PHPUnit |

**Test Objective:** IDOR در همه مسیرهای شناسه‌دار

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر A و منابع B

**When:** درخواست GET/POST/PUT/DELETE به شناسه‌های B

**Then:** همه 403/404 بدون افشا

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-QA-006

| Field | Value |
|---|---|
| Related Task | P19-T003 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-015, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار PHPUnit |

**Test Objective:** XSS و CSRF

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ورودی حاوی اسکریپت و فرم بدون توکن

**When:** ذخیره/ارسال

**Then:** خروجی escape و درخواست بدون CSRF رد شود

**Expected Database State:** بدون تغییر مخرب

**Expected UI State:** متن escape‌شده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-QA-007

| Field | Value |
|---|---|
| Related Task | P19-T003 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-015, NFR-016 |
| Test Type | SECURITY |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم افشای خطا در Production

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** خطای عمدی در حالت Production

**When:** درخواست

**Then:** صفحه خطای عمومی فارسی و بدون Stack Trace/مسیر

**Expected Database State:** ثبت در error_logs

**Expected UI State:** صفحه خطای عمومی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
