# Tests for P05-T004 — ثبت رویدادهای احراز هویت و مجوز در Activity Log

- Phase: P05 (Authentication & Authorization)
- Task Document: `../tasks/P05-T004.md`
- Related Requirements: FR-005, NFR-015, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUTH-009

| Field | Value |
|---|---|
| Related Task | P05-T004 |
| Related Requirement | FR-005, NFR-015, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** ثبت و ماسک اطلاعات حساس

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** Logger با محتوای حاوی password

**When:** رویداد ثبت می‌شود

**Then:** رکورد بدون مقدار رمز ذخیره شود

**Expected Database State:** activity_logs بدون اطلاعات حساس

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-010

| Field | Value |
|---|---|
| Related Task | P05-T004 |
| Related Requirement | FR-005, NFR-015, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم توقف عملیات در خطای لاگ

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** جدول لاگ در دسترس نیست

**When:** ورود موفق انجام می‌شود

**Then:** ورود موفق باقی می‌ماند و خطای لاگ گزارش می‌شود

**Expected Database State:** users.last_login_at به‌روز

**Expected UI State:** هدایت موفق

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
