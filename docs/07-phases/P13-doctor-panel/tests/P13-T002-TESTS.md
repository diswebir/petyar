# Tests for P13-T002 — پیاده‌سازی مدیریت نوبت‌های پزشک (تأیید، رد، لغو، شروع، تکمیل، عدم حضور)

- Phase: P13 (Doctor Panel)
- Task Document: `../tasks/P13-T002.md`
- Related Requirements: FR-016, FR-015

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-012

| Field | Value |
|---|---|
| Related Task | P13-T002 |
| Related Requirement | FR-016, FR-015 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** تأیید نوبت توسط پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Pending پزشک

**When:** پزشک تأیید می‌کند

**Then:** وضعیت Confirmed و history ثبت

**Expected Database State:** appointments.status=confirmed

**Expected UI State:** بج جدید

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-013

| Field | Value |
|---|---|
| Related Task | P13-T002 |
| Related Requirement | FR-016, FR-015 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** لغو با دلیل اجباری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نوبت Confirmed

**When:** لغو بدون دلیل

**Then:** خطای اعتبارسنجی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-DOC-014

| Field | Value |
|---|---|
| Related Task | P13-T002 |
| Related Requirement | FR-016, FR-015 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** عدم دسترسی به نوبت پزشک دیگر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک B

**When:** اکشن روی نوبت پزشک A

**Then:** 403/404

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
