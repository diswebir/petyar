# Tests for P06-T003 — پیاده‌سازی White Label: نام سامانه، لوگو، Favicon، رنگ‌ها، تصویر ورود، Footer

- Phase: P06 (Core Settings & White Label)
- Task Document: `../tasks/P06-T003.md`
- Related Requirements: FR-009, NFR-012, NFR-016

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-SET-007

| Field | Value |
|---|---|
| Related Task | P06-T003 |
| Related Requirement | FR-009, NFR-012, NFR-016 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** اعمال نام و لوگو در همه Layoutها

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** نام برند و لوگو تنظیم‌شده

**When:** صفحات ورود، پنل و خطا رندر می‌شوند

**Then:** نام برند در title و هدر و Footer نمایش داده شود

**Expected Database State:** ندارد

**Expected UI State:** برند اعمال‌شده

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-008

| Field | Value |
|---|---|
| Related Task | P06-T003 |
| Related Requirement | FR-009, NFR-012, NFR-016 |
| Test Type | INTEGRATION |
| Execution Method | خودکار Feature |

**Test Objective:** آپلود امن فایل برند

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مدیر با settings.edit

**When:** فایل PNG معتبر آپلود می‌شود

**Then:** ذخیره با نام تصادفی و بازگشت مسیر قابل نمایش

**Expected Database State:** uploaded_files ثبت

**Expected UI State:** پیش‌نمایش لوگو

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-SET-009

| Field | Value |
|---|---|
| Related Task | P06-T003 |
| Related Requirement | FR-009, NFR-012, NFR-016 |
| Test Type | VALIDATION |
| Execution Method | خودکار Feature |

**Test Objective:** رد فایل نامعتبر

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** آپلود فایل PHP با پسوند jpg

**When:** اعتبارسنجی انجام می‌شود

**Then:** رد با پیام فارسی و عدم ذخیره فایل

**Expected Database State:** بدون تغییر

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
