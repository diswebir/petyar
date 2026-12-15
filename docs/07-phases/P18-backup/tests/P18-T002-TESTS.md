# Tests for P18-T002 — پیاده‌سازی بازیابی کنترل‌شده بکاپ با مجوز مدیریتی و آزمایش بازیابی واقعی

- Phase: P18 (Backup & Integrations)
- Task Document: `../tasks/P18-T002.md`
- Related Requirements: FR-027, NFR-017, NFR-012

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BACKUP-003

| Field | Value |
|---|---|
| Related Task | P18-T002 |
| Related Requirement | FR-027, NFR-017, NFR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit (پردازش جدا) |

**Test Objective:** بازیابی کامل بکاپ

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بکاپ سالم از دیتابیس با داده مشخص

**When:** RestoreService اجرا می‌شود روی دیتابیس تست

**Then:** داده‌ها دقیقاً بازگردند و شمارش جداول برابر

**Expected Database State:** بازگردانی کامل

**Expected UI State:** گزارش نتیجه

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-004

| Field | Value |
|---|---|
| Related Task | P18-T002 |
| Related Requirement | FR-027, NFR-017, NFR-012 |
| Test Type | FEATURE |
| Execution Method | خودکار Feature |

**Test Objective:** تأیید صریح و مجوز

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** کاربر بدون مجوز backup.restore یا بدون تأییدیه

**When:** درخواست بازیابی

**Then:** 403 یا خطای اعتبارسنجی و بدون تغییر دیتابیس

**Expected Database State:** بدون تغییر

**Expected UI State:** صفحه 403/پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-005

| Field | Value |
|---|---|
| Related Task | P18-T002 |
| Related Requirement | FR-027, NFR-017, NFR-012 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** پشتیبان ایمنی پیش از بازیابی

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بازیابی معتبر

**When:** شروع بازیابی

**Then:** یک بکاپ ایمنی قبل از تغییر داده ساخته شود

**Expected Database State:** backup_records

**Expected UI State:** ندارد

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
