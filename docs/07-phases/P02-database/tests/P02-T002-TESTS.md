# Tests for P02-T002 — تدوین Database Schema و Data Dictionary کامل

- Phase: P02 (Database Design)
- Task Document: `../tasks/P02-T002.md`
- Related Requirements: FR-003, FR-013, FR-015, FR-018, FR-020, FR-023, FR-027

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DB-003

| Field | Value |
|---|---|
| Related Task | P02-T002 |
| Related Requirement | FR-003, FR-013, FR-015, FR-018, FR-020, FR-023, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** کامل بودن مشخصات جدول

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DATABASE_SCHEMA.md

**When:** بررسی ۲۹ جدول

**Then:** هر جدول همه بخش‌های الزامی (هدف، ستون‌ها، قیود، روابط، حذف/به‌روزرسانی) را دارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DB-004

| Field | Value |
|---|---|
| Related Task | P02-T002 |
| Related Requirement | FR-003, FR-013, FR-015, FR-018, FR-020, FR-023, FR-027 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** پوشش دیکشنری داده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** DATA_DICTIONARY.md

**When:** بررسی ستون‌های جدول appointments و pets و medical_records

**Then:** هر ستون نوع، مقادیر مجاز، توضیح و منبع نوشتن دارد

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
