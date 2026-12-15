# Tests for P08-T003 — پیاده‌سازی PetService: ایجاد، ویرایش، مالکیت و محدودیت حیوانات ویزیت‌نشده

- Phase: P08 (Pet Management)
- Task Document: `../tasks/P08-T003.md`
- Related Requirements: FR-023, FR-002, FR-024

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-PET-001

| Field | Value |
|---|---|
| Related Task | P08-T003 |
| Related Requirement | FR-023, FR-002, FR-024 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** رد حیوان چهارم ویزیت‌نشده

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** محدودیت ۳ و مشتری دارای ۳ حیوان unvisited

**When:** مشتری درخواست افزودن حیوان چهارم می‌دهد

**Then:** درخواست با خطای دامنه LimitationExceeded و پیام فارسی رد شود

**Expected Database State:** بدون رکورد جدید

**Expected UI State:** پیام فارسی

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-007

| Field | Value |
|---|---|
| Related Task | P08-T003 |
| Related Requirement | FR-023, FR-002, FR-024 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** آزادسازی ظرفیت پس از ویزیت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری با ۳ حیوان unvisited

**When:** یکی از آن‌ها visited می‌شود

**Then:** افزودن حیوان جدید مجاز شود

**Expected Database State:** visit_status=visited

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-008

| Field | Value |
|---|---|
| Related Task | P08-T003 |
| Related Requirement | FR-023, FR-002, FR-024 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** عدم تغییر وضعیت با ثبت/تأیید نوبت

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** حیوان unvisited با نوبت confirmed

**When:** نوبت تأیید می‌شود

**Then:** وضعیت همچنان unvisited بماند

**Expected Database State:** بدون تغییر

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-PET-009

| Field | Value |
|---|---|
| Related Task | P08-T003 |
| Related Requirement | FR-023, FR-002, FR-024 |
| Test Type | PERMISSION |
| Execution Method | خودکار Feature |

**Test Objective:** کنترل مالکیت حیوان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** مشتری A و حیوان متعلق به B

**When:** A تلاش می‌کند حیوان B را ببیند/ویرایش کند

**Then:** 403 یا 404 بدون افشا

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
