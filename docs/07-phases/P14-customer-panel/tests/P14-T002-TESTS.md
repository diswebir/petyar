# Tests for P14-T002 — ساخت بخش «حیوانات من» با طراحی کارت‌محور و تمایز Visited/Unvisited

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T002.md`
- Related Requirements: FR-022, FR-023, FR-025, FR-021

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-003

| Field | Value |
|---|---|
| Related Task | P14-T002 |
| Related Requirement | FR-022, FR-023, FR-025, FR-021 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature + Playwright |

**Test Objective:** نمایش کارت‌های حیوانات و وضعیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با حیوان visited و unvisited

**When:** صفحه رندر می‌شود

**Then:** کارت‌ها با Badge و آیکون و متن متمایز و سن محاسبه‌شده نمایش داده شوند

**Expected Database State:** ندارد

**Expected UI State:** کارت‌ها

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-004

| Field | Value |
|---|---|
| Related Task | P14-T002 |
| Related Requirement | FR-022, FR-023, FR-025, FR-021 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم دسترسی به حیوان غیرمالک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و حیوان B

**When:** درخواست پروفایل حیوان B

**Then:** 403/404

**Expected Database State:** ندارد

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
