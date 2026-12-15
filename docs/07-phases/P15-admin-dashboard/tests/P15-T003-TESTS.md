# Tests for P15-T003 — ساخت داشبورد مدیریت با کارت‌ها، فیلترهای زمانی و نمودارها

- Phase: P15 (Admin Dashboard)
- Task Document: `../tasks/P15-T003.md`
- Related Requirements: FR-004, NFR-008

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DASH-006

| Field | Value |
|---|---|
| Related Task | P15-T003 |
| Related Requirement | FR-004, NFR-008 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature + Playwright |

**Test Objective:** اعمال فیلتر زمانی در داشبورد

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** داده در بازه‌های مختلف

**When:** range=week انتخاب می‌شود

**Then:** اعداد و نمودارها مطابق همان بازه باشند

**Expected Database State:** ندارد

**Expected UI State:** کارت‌ها/نمودار

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DASH-007

| Field | Value |
|---|---|
| Related Task | P15-T003 |
| Related Requirement | FR-004, NFR-008 |
| Test Type | FEATURE |
| Execution Method | Playwright |

**Test Objective:** حالت خالی و Skeleton

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس بدون داده

**When:** داشبورد باز می‌شود

**Then:** Shows Empty State فارسی و اعداد صفر بدون خطا

**Expected Database State:** ندارد

**Expected UI State:** Empty State

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
