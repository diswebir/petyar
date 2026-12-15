# Tests for P10-T001 — پیاده‌سازی و تست کتابخانه تبدیل تاریخ شمسی/میلادی

- Phase: P10 (Calendar & Scheduling)
- Task Document: `../tasks/P10-T001.md`
- Related Requirements: FR-020

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CALENDAR-001

| Field | Value |
|---|---|
| Related Task | P10-T001 |
| Related Requirement | FR-020 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** تبدیل دوطرفه دقیق با حالت‌های مرزی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تاریخ‌های شمسی نمونه شامل ۱۴۰۳/۱۲/۲۹، ۱۴۰۳/۱۲/۳۰ (کبیسه)، ۱۴۰۴/۰۱/۰۱

**When:** به میلادی و مجدداً به شمسی تبدیل می‌شوند

**Then:** تاریخ خروجی دقیقاً برابر ورودی باشد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CALENDAR-002

| Field | Value |
|---|---|
| Related Task | P10-T001 |
| Related Requirement | FR-020 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد تاریخ نامعتبر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ۱۴۰۳/۰۲/۳۱ یا ۱۴۰۳/۰۰/۱۰

**When:** parse انجام می‌شود

**Then:** InvalidArgumentException

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CALENDAR-003

| Field | Value |
|---|---|
| Related Task | P10-T001 |
| Related Requirement | FR-020 |
| Test Type | UNIT |
| Execution Method | خودکار PHPUnit |

**Test Objective:** نام ماه و شروع هفته

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** تاریخ نمونه

**When:** نام ماه و روز هفته شمسی خوانده می‌شود

**Then:** نام فارسی صحیح و شنبه به‌عنوان روز اول هفته

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
