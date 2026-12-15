# Tests for P14-T004 — ساخت جریان رزرو نوبت مشتری (انتخاب حیوان/پزشک/تاریخ شمسی/اسلات آزاد و تأیید)

- Phase: P14 (Customer Panel)
- Task Document: `../tasks/P14-T004.md`
- Related Requirements: FR-012, FR-014, FR-018, FR-020

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-CUS-009

| Field | Value |
|---|---|
| Related Task | P14-T004 |
| Related Requirement | FR-012, FR-014, FR-018, FR-020 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** جریان کامل رزرو

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با حیوان و پزشک فعال

**When:** مراحل انتخاب و تأیید طی می‌شود

**Then:** نوبت با وضعیت Pending ثبت و کد نوبت نمایش داده شود

**Expected Database State:** appointments

**Expected UI State:** صفحه موفقیت

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-010

| Field | Value |
|---|---|
| Related Task | P14-T004 |
| Related Requirement | FR-012, FR-014, FR-018, FR-020 |
| Test Type | UI |
| Execution Method | Playwright |

**Test Objective:** خطای اشغال شدن اسلات

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** اسلات در حین فرم توسط فرد دیگری رزرو شده

**When:** کاربر تأیید می‌کند

**Then:** پیام SlotUnavailable و پیشنهاد انتخاب اسلات دیگر

**Expected Database State:** بدون رکورد

**Expected UI State:** پیام خطا در Modal/صفحه

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-011

| Field | Value |
|---|---|
| Related Task | P14-T004 |
| Related Requirement | FR-012, FR-014, FR-018, FR-020 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** اعمال محدودیت در زمان ثبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری به سقف رزرو فعال رسیده

**When:** POST رزرو مستقیم ارسال می‌شود

**Then:** رد با پیام فارسی

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-CUS-012

| Field | Value |
|---|---|
| Related Task | P14-T004 |
| Related Requirement | FR-012, FR-014, FR-018, FR-020 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** Endpoint اسلات‌ها فقط اسلات معتبر برمی‌گرداند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** پزشک با نوبت و مرخصی

**When:** GET slots

**Then:** فقط اسلات‌های آزاد از Availability Engine

**Expected Database State:** خواندن

**Expected UI State:** دکمه‌های اسلات

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
