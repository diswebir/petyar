# Tests for P18-T001 — پیاده‌سازی موتور پشتیبان‌گیری دیتابیس و فایل‌ها (SQL dump + آرشیو) بدون نیاز به SSH

- Phase: P18 (Backup & Integrations)
- Task Document: `../tasks/P18-T001.md`
- Related Requirements: FR-027, NFR-017

> این سند مشخصات تست‌ها را پیش از پیاده‌سازی ثبت می‌کند. پیاده‌سازی اجرایی تست‌ها در پوشه `tests/` پروژه و در فاز اجرایی مربوطه انجام می‌شود؛ این سند جایگزین کد تست نیست.

## TEST-BACKUP-001

| Field | Value |
|---|---|
| Related Task | P18-T001 |
| Related Requirement | FR-027, NFR-017 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** پشتیبان‌گیری دیتابیس و فایل

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** دیتابیس نمونه با داده

**When:** BackupService::run

**Then:** فایل ZIP/SQL تولید، رکورد ثبت، checksum ثبت

**Expected Database State:** backup_records

**Expected UI State:** فهرست بکاپ

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)

## TEST-BACKUP-002

| Field | Value |
|---|---|
| Related Task | P18-T001 |
| Related Requirement | FR-027, NFR-017 |
| Test Type | INTEGRATION |
| Execution Method | خودکار PHPUnit |

**Test Objective:** قفل اجرای هم‌زمان

**Preconditions:**
- محیط تست آماده و داده‌های پایه Seed شده باشد.
- دسترسی و نقش کاربر مطابق سناریو موجود باشد.

**Test Data:** داده‌های موردنیاز در سناریوی زیر توصیف شده و در فاز تست به‌صورت Factory/Seeder ساخته می‌شود.

**Given:** بکاپ در حال اجرا

**When:** درخواست بکاپ دوم

**Then:** رد با پیام فارسی

**Expected Database State:** بدون رکورد دوم در حال اجرا

**Expected UI State:** پیام خطا

**Actual Result:** PENDING

**Status:** NOT_RUN

**Evidence:** PENDING (خروجی PHPUnit/Playwright یا شاهد بازبینی)
