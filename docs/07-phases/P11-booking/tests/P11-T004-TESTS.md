# Tests for P11-T004 — پیاده‌سازی ثبت نوبت از سه مسیر (مشتری، پزشک، مدیر) با ثبت‌کننده و قواعد مالکیت

- Phase: P11 (Booking Engine)
- Task Document: `../tasks/P11-T004.md`
- Related Requirements: FR-014, FR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BOOK-009

| Field | Value |
|---|---|
| Related Task | P11-T004 |
| Related Requirement | FR-014, FR-016 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** رزرو توسط مشتری برای حیوان خود

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با حیوان خود

**When:** POST رزرو معتبر

**Then:** نوبت Pending با created_by_role=customer

**Expected Database State:** appointments

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-010

| Field | Value |
|---|---|
| Related Task | P11-T004 |
| Related Requirement | FR-014, FR-016 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** رزرو برای حیوان غیرمالک

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و حیوان B

**When:** رزرو تلاش می‌شود

**Then:** 403

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BOOK-011

| Field | Value |
|---|---|
| Related Task | P11-T004 |
| Related Requirement | FR-014, FR-016 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** رزرو توسط پزشک/مدیر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک/مدیر با مجوز

**When:** نوبت ثبت می‌شود

**Then:** وضعیت اولیه Confirmed و created_by_role صحیح

**Expected Database State:** appointments

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
