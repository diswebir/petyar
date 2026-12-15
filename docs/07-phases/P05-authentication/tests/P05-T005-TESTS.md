# Tests for P05-T005 — قفل نصب‌کننده پس از نصب و محافظت از مسیرهای نصب

- Phase: P05 (Authentication & Authorization)
- Task Document: `../tasks/P05-T005.md`
- Related Requirements: NFR-017, NFR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUTH-011

| Field | Value |
|---|---|
| Related Task | P05-T005 |
| Related Requirement | NFR-017, NFR-012 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** قفل شدن نصب‌کننده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نصب‌شده با فایل lock موجود

**When:** درخواست به /install

**Then:** پاسخ 403 با پیام فارسی

**Expected Database State:** ندارد

**Expected UI State:** صفحه خطای فارسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-012

| Field | Value |
|---|---|
| Related Task | P05-T005 |
| Related Requirement | NFR-017, NFR-012 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** عدم فعال شدن نصب‌کننده با حذف قفل

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس نصب‌شده اما فایل lock حذف شده

**When:** درخواست به /install

**Then:** نصب‌کننده تشخیص می‌دهد نصب قبلی وجود دارد و بدون تأیید بازنویسی نمی‌کند

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام محافظتی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
