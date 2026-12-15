# Tests for P13-T004 — ساخت صفحه مدیریت برنامه کاری، شیفت‌ها و مرخصی‌ها در پنل پزشک

- Phase: P13 (Doctor Panel)
- Task Document: `../tasks/P13-T004.md`
- Related Requirements: FR-011, FR-010, FR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-018

| Field | Value |
|---|---|
| Related Task | P13-T004 |
| Related Requirement | FR-011, FR-010, FR-012 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ذخیره برنامه کاری پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک واردشده

**When:** برنامه معتبر ذخیره می‌شود

**Then:** doctor_schedules به‌روز و Availability تحت تأثیر

**Expected Database State:** doctor_schedules

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-019

| Field | Value |
|---|---|
| Related Task | P13-T004 |
| Related Requirement | FR-011, FR-010, FR-012 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم امکان ویرایش برنامه پزشک دیگر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** شناسه پزشک دیگر در درخواست

**When:** ذخیره

**Then:** 403/نادیده گرفته شود

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
