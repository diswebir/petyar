# Tests for P13-T001 — ساخت داشبورد پزشک با شاخص‌های واقعی و نوبت‌های امروز

- Phase: P13 (Doctor Panel)
- Task Document: `../tasks/P13-T001.md`
- Related Requirements: FR-006, FR-004, FR-019

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-010

| Field | Value |
|---|---|
| Related Task | P13-T001 |
| Related Requirement | FR-006, FR-004, FR-019 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** شاخص‌های داشبورد پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با نوبت‌های امروز و دیروز

**When:** داشبورد رندر می‌شود

**Then:** اعداد دقیقاً با داده دیتابیس تست هم‌خوان باشد

**Expected Database State:** خواندن

**Expected UI State:** کارت‌های شاخص

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-011

| Field | Value |
|---|---|
| Related Task | P13-T001 |
| Related Requirement | FR-006, FR-004, FR-019 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** محدودیت داده پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دو پزشک با نوبت

**When:** داشبورد پزشک A

**Then:** فقط داده A نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** داشبورد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
