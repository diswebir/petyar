# Tests for P08-T004 — ساخت صفحات مدیریت حیوانات پنل مدیریت (فهرست، پروفایل، ایجاد/ویرایش)

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T004.md`
- Related Requirements: FR-002, FR-023

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-010

| Field | Value |
|---|---|
| Related Task | P08-T004 |
| Related Requirement | FR-002, FR-023 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ایجاد حیوان توسط مدیر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدیر با مجوز pets.create و داده معتبر

**When:** فرم ارسال می‌شود

**Then:** حیوان ثبت و به پروفایل هدایت شود

**Expected Database State:** pets

**Expected UI State:** پیام موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-011

| Field | Value |
|---|---|
| Related Task | P08-T004 |
| Related Requirement | FR-002, FR-023 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش وضعیت ویزیت در فهرست

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوانات visited و unvisited

**When:** صفحه فهرست رندر می‌شود

**Then:** برای هر حیوان Badge با متن و آیکون متمایز نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** بج وضعیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
