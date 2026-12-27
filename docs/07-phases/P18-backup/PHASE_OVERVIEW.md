# نمای کلی فاز `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)

**شناسه فاز:** `P18` | **پوشه:** `docs/07-phases/P18-backup/`  
**وضعیت فاز:** `NOT_STARTED` | **تاریخ ایجاد:** `2026-12-15` (`1405/09/24`)  
**تعداد تسک‌های اتمیک:** `11` | **تعداد تست‌های طراحی‌شده:** `33`  
**خروجی / محدوده اصلی:** `app/Modules/Backup/ و ADM-19`

## ۱. خلاصه فاز

پیاده‌سازی بکاپ Pure-PHP PDO (بدون `mysqldump`/`exec`)، آرشیو ZIP با `manifest.json`، رمزنگاری `AES-256-GCM`، زمان‌بندی cPanel Cron، نگهداری نسخه‌ها، بازیابی ایمن و اتصال Telegram/Bale.

## ۲. جایگاه در نقشه راه

- **فازهای پیش‌نیاز مستقیم:** [`P06`](../P06-settings/PHASE_OVERVIEW.md), [`P16`](../P16-monitoring/PHASE_OVERVIEW.md)
- **فازهای وابسته به خروجی این فاز:** [`P19`](../P19-final-qa/PHASE_OVERVIEW.md)

## ۳. فهرست کامل تسک‌های اتمیک فاز (`11` تسک)

| شناسه | عنوان تسک | اولویت | وضعیت | تعداد تست |
|---|---|---|---|---|
| [`P18-T001`](./tasks/P18-T001.md) | ایجاد Migrationها و مدل‌های `backup_records` و `backup_deliveries` | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P18-T002`](./tasks/P18-T002.md) | پیاده‌سازی موتور بکاپ دیتابیس Pure-PHP (`PurePhpSqlDumper`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P18-T003`](./tasks/P18-T003.md) | پیاده‌سازی `BackupArchiveBuilder` (ZIP + `manifest.json` + انتخاب اجزا) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P18-T004`](./tasks/P18-T004.md) | پیاده‌سازی رمزنگاری و رمزگشایی قطعه‌ای `AES-256-GCM` (`AesGcmFileEncryptor`) | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P18-T005`](./tasks/P18-T005.md) | پیاده‌سازی `BackupService` (دستی/خودکار) و سیاست نگهداری (`BackupRetentionService`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P18-T006`](./tasks/P18-T006.md) | پیاده‌سازی دستور زمان‌بندی بکاپ خودکار (`petyar:backup-scheduled`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P18-T007`](./tasks/P18-T007.md) | پیاده‌سازی کلاینت Telegram Bot و Bale Bot و تست اتصال | `HIGH` | `NOT_STARTED` | 3 |
| [`P18-T008`](./tasks/P18-T008.md) | پیاده‌سازی سرویس بازیابی ایمن (`RestoreService`) با Pre-Restore Snapshot | `CRITICAL` | `NOT_STARTED` | 3 |
| [`P18-T009`](./tasks/P18-T009.md) | پیاده‌سازی کنترلر و صفحه مدیریت پشتیبان‌گیری (`ADM-19`) | `HIGH` | `NOT_STARTED` | 3 |
| [`P18-T010`](./tasks/P18-T010.md) | پیاده‌سازی آپلود و بازیابی فایل بکاپ خارجی (آرشیو دانلودشده قبلی) | `MEDIUM` | `NOT_STARTED` | 3 |
| [`P18-T011`](./tasks/P18-T011.md) | ممیزی امنیتی کامل ماژول بکاپ و پیام‌رسان‌ها | `HIGH` | `NOT_STARTED` | 3 |

## ۴. پرونده‌های استاندارد این فاز

- [`PHASE_OBJECTIVES.md`](./PHASE_OBJECTIVES.md) — اهداف دقیق و قابل اندازه‌گیری
- [`PHASE_REQUIREMENTS.md`](./PHASE_REQUIREMENTS.md) — نیازمندی‌های مرتبط و پوشش تسکی
- [`PHASE_DEPENDENCIES.md`](./PHASE_DEPENDENCIES.md) — وابستگی‌های سطح فاز و تسک
- [`PHASE_TEST_PLAN.md`](./PHASE_TEST_PLAN.md) — طرح تست فاز و تفکیک انواع آزمون
- [`PHASE_ACCEPTANCE_CRITERIA.md`](./PHASE_ACCEPTANCE_CRITERIA.md) — معیارهای پذیرش فاز
- [`PHASE_CHECKLIST.md`](./PHASE_CHECKLIST.md) — چک‌لیست اجرای فاز و دروازه‌های کیفیت
- [`PHASE_PROGRESS.md`](./PHASE_PROGRESS.md) — پیشرفت واقعی و آمار لحظه‌ای
- [`PHASE_REVIEW.md`](./PHASE_REVIEW.md) — بازبینی مستقل پایان فاز
- [`PHASE_COMPLETION_REPORT.md`](./PHASE_COMPLETION_REPORT.md) — گزارش پایان فاز (قالب بخش ۳۷)
