# Tests for P10-T003 — پیاده‌سازی ساعات کاری کلینیک، شیفت‌ها و بازه‌های چندگانه

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T003.md`
- Related Requirements: FR-010

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SCHED-001

| Field | Value |
|---|---|
| Related Task | P10-T003 |
| Related Requirement | FR-010 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ذخیره چند شیفت در روز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** شنبه 09:00-13:00 و 16:00-20:00

**When:** ذخیره می‌شود

**Then:** هر دو بازه ذخیره شوند

**Expected Database State:** clinic_schedules

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SCHED-002

| Field | Value |
|---|---|
| Related Task | P10-T003 |
| Related Requirement | FR-010 |
| Test Type | VALIDATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد هم‌پوشانی بازه‌ها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بازه موجود 09:00-13:00

**When:** بازه 12:00-15:00 ذخیره می‌شود

**Then:** خطای اعتبارسنجی فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
