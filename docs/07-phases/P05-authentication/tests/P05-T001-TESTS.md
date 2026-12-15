# Tests for P05-T001 — پیاده‌سازی ورود مبتنی بر شناسه کاربر (موبایل/نام کاربری) با Session امن

- Phase: P05 (Authentication & Authorization)
- Task Document: `../tasks/P05-T001.md`
- Related Requirements: NFR-012, NFR-013, NFR-014, NFR-016, FR-028

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-AUTH-001

| Field | Value |
|---|---|
| Related Task | P05-T001 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-016, FR-028 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** نمایش صفحه ورود بدون داده خصوصی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر وارد نشده

**When:** آدرس اصلی دامنه باز می‌شود

**Then:** صفحه ورود نمایش داده و هیچ داده خصوصی یا لینک پنل دیده نمی‌شود

**Expected Database State:** ندارد

**Expected UI State:** فرم ورود فارسی RTL

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-002

| Field | Value |
|---|---|
| Related Task | P05-T001 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-016, FR-028 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** ورود موفق و هدایت نقش‌محور

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر فعال با رمز صحیح

**When:** فرم ورود ارسال می‌شود

**Then:** نشست ایجاد و به داشبورد همان نقش هدایت می‌شود

**Expected Database State:** last_login_at و auth_logs ثبت شود

**Expected UI State:** داشبورد نقش

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-AUTH-003

| Field | Value |
|---|---|
| Related Task | P05-T001 |
| Related Requirement | NFR-012, NFR-013, NFR-014, NFR-016, FR-028 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** قفل موقت پس از تلاش‌های ناموفق

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر با ۵ تلاش ناموفق

**When:** تلاش ششم انجام می‌شود

**Then:** حساب موقتاً قفل و پیام فارسی مناسب نمایش داده شود

**Expected Database State:** locked_until مقدار دارد

**Expected UI State:** پیام خطای فارسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
