# Tests for P19-T004 — کنترل کیفیت UI، RTL، Responsive و دسترس‌پذیری در سه پنل

- Phase: P19 (Final QA & Optimization)
- Task Document: `../tasks/P19-T004.md`
- Related Requirements: NFR-008, NFR-009, NFR-010

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-QA-008

| Field | Value |
|---|---|
| Related Task | P19-T004 |
| Related Requirement | NFR-008, NFR-009, NFR-010 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** تست Responsive صفحات کلیدی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** Playwright با سه Viewport

**When:** صفحات داشبورد/فهرست/فرم/تقویم

**Then:** بدون سرریز افقی و بدون عنصر پنهان‌شده ناخواسته

**Expected Database State:** ندارد

**Expected UI State:** صفحات

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-QA-009

| Field | Value |
|---|---|
| Related Task | P19-T004 |
| Related Requirement | NFR-008, NFR-009, NFR-010 |
| Test Type | UI |
| Execution Method | Playwright + بازبینی |

**Test Objective:** RTL و دسترس‌پذیری پایه

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** صفحات نمونه

**When:** بررسی dir، فوکوس کیبورد، ARIA و کنتراست

**Then:** موارد بحرانی برطرف

**Expected Database State:** ندارد

**Expected UI State:** صفحات

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
