# Tests for P01-T005 — تعریف قرارداد سرویس‌ها و رویدادهای بین‌ماژولی

- Phase: P01 (Product & System Architecture)
- Task Document: `../tasks/P01-T005.md`
- Related Requirements: FR-005, FR-015, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-ARCH-007

| Field | Value |
|---|---|
| Related Task | P01-T005 |
| Related Requirement | FR-005, FR-015, FR-023 |
| Test Type | CHECKLIST |
| Execution Method | بازبینی مستند |

**Test Objective:** وجود قرارداد برای رویدادهای حیاتی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** MODULE_ARCHITECTURE.md

**When:** بررسی رویدادهای AppointmentCompleted و PetVisited و SettingsChanged

**Then:** برای هر رویداد ناشر، payload، مصرف‌کننده و قواعد پردازش مستند است

**Expected Database State:** ندارد

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
