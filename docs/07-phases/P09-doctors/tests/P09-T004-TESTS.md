# Tests for P09-T004 — ساخت پروفایل پزشک و صفحه مشاهده مشتریان اختصاصی

- Phase: P09 (Doctor Management)
- Task Document: `../tasks/P09-T004.md`
- Related Requirements: FR-006

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-DOC-1009

| Field | Value |
|---|---|
| Related Task | P09-T004 |
| Related Requirement | FR-006 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ویرایش محدود پروفایل توسط پزشک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک واردشده

**When:** تلاش می‌کند فیلد وضعیت حساب را تغییر دهد

**Then:** فیلد نادیده گرفته/رد شود و تغییرات مجاز ذخیره شوند

**Expected Database State:** doctor_profiles

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
