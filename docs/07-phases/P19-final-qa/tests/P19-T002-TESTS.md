# Tests for P19-T002 — بهینه‌سازی دیتابیس و عملکرد (EXPLAIN، ایندکس، حذف N+1، کش)

- Phase: P19 (Final QA & Optimization)
- Task Document: `../tasks/P19-T002.md`
- Related Requirements: NFR-004, FR-004, FR-026

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-QA-003

| Field | Value |
|---|---|
| Related Task | P19-T002 |
| Related Requirement | NFR-004, FR-004, FR-026 |
| Test Type | PERFORMANCE |
| Execution Method | اسکریپت بنچمارک |

**Test Objective:** زمان پاسخ صفحات کلیدی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده نمونه ۱۰۰۰ مشتری/۵۰۰۰ نوبت

**When:** صفحات داشبورد/تقویم/گزارش

**Then:** زمان پاسخ در آستانه NFR-004

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-QA-004

| Field | Value |
|---|---|
| Related Task | P19-T002 |
| Related Requirement | NFR-004, FR-004, FR-026 |
| Test Type | PERFORMANCE |
| Execution Method | Query Logger |

**Test Objective:** عدم N+1 در فهرست‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** فهرست ۵۰ ردیفی

**When:** شمارش Queryها

**Then:** تعداد Query ثابت و مستقل از حجم ردیف

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
