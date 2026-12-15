# Tests for P16-T003 — پیاده‌سازی سیاست نگهداری، بایگانی و پاک‌سازی لاگ‌ها

- Phase: P16 (Monitoring & Audit)
- Task Document: `../tasks/P16-T003.md`
- Related Requirements: FR-005, NFR-017

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUDIT-008

| Field | Value |
|---|---|
| Related Task | P16-T003 |
| Related Requirement | FR-005, NFR-017 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** پاک‌سازی طبق سیاست

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** لاگ‌های قدیمی‌تر از سیاست و جدیدتر

**When:** PurgeOldLogs اجرا می‌شود

**Then:** فقط قدیمی‌ها حذف و رویداد ثبت شود

**Expected Database State:** activity_logs کاهش

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUDIT-009

| Field | Value |
|---|---|
| Related Task | P16-T003 |
| Related Requirement | FR-005, NFR-017 |
| Test Type | VALIDATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** محدوده تنظیم نگهداری

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مقدار ۰

**When:** ذخیره

**Then:** رد

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
