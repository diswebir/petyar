# Tests for P19-T001 — اجرای تست‌های یکپارچگی سرتاسری سه پنل

- Phase: P19 (Final QA & Optimization)
- Task Document: `../tasks/P19-T001.md`
- Related Requirements: NFR-018, FR-014, FR-003, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-QA-001

| Field | Value |
|---|---|
| Related Task | P19-T001 |
| Related Requirement | NFR-018, FR-014, FR-003, FR-023 |
| Test Type | E2E |
| Execution Method | Playwright |

**Test Objective:** سناریوی کامل مشتری تا ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محیط تست تازه

**When:** مشتری وارد، حیوان اضافه، نوبت رزرو؛ پزشک تأیید و ویزیت تکمیل می‌کند

**Then:** حیوان Visited و همه رکوردها صحیح

**Expected Database State:** pets/appointments/visits

**Expected UI State:** همه صفحات بدون خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-QA-002

| Field | Value |
|---|---|
| Related Task | P19-T001 |
| Related Requirement | NFR-018, FR-014, FR-003, FR-023 |
| Test Type | E2E |
| Execution Method | Playwright + PHPUnit |

**Test Objective:** سناریوی بکاپ و بازیابی از UI

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده نمونه

**When:** مدیر بکاپ می‌گیرد، داده را تغییر و بازیابی می‌کند

**Then:** داده اولیه بازگردد

**Expected Database State:** بازگردانی

**Expected UI State:** صفحه بکاپ

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
