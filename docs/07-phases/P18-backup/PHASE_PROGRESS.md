# پیشرفت فاز `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)

**شناسه فاز:** `P18` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `11`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `11`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `33` (`Passed: 0`, `Failed: 0`, `Not Run: 33`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 11) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P18-T001` | ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T002` | پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T003` | پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T004` | پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T005` | پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T006` | پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T007` | پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T008` | پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T009` | پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T010` | پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی) | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P18-T011` | ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
