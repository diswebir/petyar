# Tests for P02-T001 — طراحی ERD و مدل داده منطقی

- Phase: P02 (Database Design)
- Task Document: `../tasks/P02-T001.md`
- Related Requirements: FR-002, FR-003, FR-013, FR-014, FR-017, FR-025, FR-027

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DB-001

| Field | Value |
|---|---|
| Related Task | P02-T001 |
| Related Requirement | FR-002, FR-003, FR-013, FR-014, FR-017, FR-025, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش موجودیت‌های الزامی MASTER_PROMPT

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ERD.md و فهرست موجودیت‌های بند ۱۵ MASTER_PROMPT

**When:** تطبیق موجودیت‌ها

**Then:** همه موجودیت‌های الزامی یا در ERD هستند یا حذف/ادغام آن‌ها با دلیل مستند شده است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DB-002

| Field | Value |
|---|---|
| Related Task | P02-T001 |
| Related Requirement | FR-002, FR-003, FR-013, FR-014, FR-017, FR-025, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** نبود ستون مشتق‌شده غیرضروری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** ERD.md

**When:** جست‌وجوی ستون‌های age، duration و امثال آن

**Then:** هیچ ستون محاسبه‌شده ذخیره‌شده غیرضروری وجود ندارد و اسنپ‌شات‌های لازم (مدت ویزیت رزرو) مستندند

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
