# Tests for P14-T001 — ساخت داشبورد مشتری با شاخص‌های حیوانات و نوبت‌های واقعی

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T001.md`
- Related Requirements: FR-021, FR-022

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-001

| Field | Value |
|---|---|
| Related Task | P14-T001 |
| Related Requirement | FR-021, FR-022 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** شاخص‌های داشبورد مشتری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با ۲ حیوان و ۱ نوبت آینده

**When:** داشبورد رندر می‌شود

**Then:** اعداد دقیقاً با دیتابیس هم‌خوان

**Expected Database State:** خواندن

**Expected UI State:** کارت‌ها

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-002

| Field | Value |
|---|---|
| Related Task | P14-T001 |
| Related Requirement | FR-021, FR-022 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم نمایش داده مشتری دیگر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دو مشتری با داده متفاوت

**When:** داشبورد مشتری A

**Then:** هیچ داده B دیده نشود

**Expected Database State:** ندارد

**Expected UI State:** داشبورد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
