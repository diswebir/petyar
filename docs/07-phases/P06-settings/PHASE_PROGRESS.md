# P06 — Core Settings, White Label & Logging Infrastructure — Progress

**Phase status: COMPLETED (9/9 tasks, 100.0%)** — code commit `87fd73d`, CI run `52747371656` SUCCESS (all 3 jobs: PHPUnit 78/78, MySQL 8 schema.sql, cPanel package build). Version `0.4.0`.

| Task | Title | Status | Evidence |
|---|---|---|---|
| P06-T001 | Settings migration additions + DefaultSettingsSeeder | COMPLETED | `000013` typed columns; seeder never overwrites; 75-key catalog / 19 groups seeded |
| P06-T002 | SettingsRepository + SettingsSchema (typed/cached/encrypted) | COMPLETED | casts roundtrip, Crypt storage, cache invalidation incl. legacy writes — `SettingsCatalogTest` |
| P06-T003 | WhiteLabelService + ContrastCalculator + BrandingViewComposer | COMPLETED | `--brand-on-primary`, hover/soft, pre-install fallback, brand on `/login` — `WhiteLabelTest` |
| P06-T004 | BrandingAssetService (secure uploads) | COMPLETED | `public/branding/`, finfo MIME, SVG 400, size caps, old-file deletion, doctor denied |
| P06-T005 | SettingsController + ADM-18 (19 tabs) | COMPLETED | per-category save, masked secret preservation, IP-whitelist anti self-lock — `SettingsAdminTest` |
| P06-T006 | activity_logs alignment + audit_logs | COMPLETED | 6 channels/levels/status, 5 composite indexes, reversible — `MonitoringTest` |
| P06-T007 | SensitiveDataSanitizer + ActivityLogger + AuditLogger | COMPLETED | recursive redaction (passwords/tokens/clinical/national codes), encrypted settings audited masked, DB-failure fallback |
| P06-T008 | Auth/RBAC event wiring | COMPLETED | login/logout/lockout/403-denied/permission_changed with actor/role/IP/correlation |
| P06-T009 | CronHeartbeatCommand + CronHealthService | COMPLETED | `everyFiveMinutes()` in `routes/console.php`; beat stored in settings; health shown on ADM-18; stale after 15 min |

Acceptance: AC-P06-T001-01 … T009-01 all verified by the 25 new tests (suite 53 → 78, all green) plus MySQL schema job (26 tables, typed settings seeds, 15 migrations).

Known equivalences vs spec text (documented, behavior-identical):
- Legacy flat keys (`clinic_name`, `brand_color`, …) are kept as synced aliases of the dotted canonical keys, so pre-P06 consumers (incl. the installer/IP-whitelist) keep working.
- `working_hours`/`holidays` tabs are shortcut panels for ADM-11 (per SETTINGS_MODULE.md), not editable settings.

# پیشرفت فاز `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)

**شناسه فاز:** `P06` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `9`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `9`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `27` (`Passed: 0`, `Failed: 0`, `Not Run: 27`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 9) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P06-T001` | ایجاد Migration و مدل `settings` و `DefaultSettingsSeeder` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T002` | پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T003` | پیاده‌سازی White Label و تزریق سراسری CSS Variables | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T004` | پیاده‌سازی آپلود امن فایل‌های برندینگ (لوگو/Favicon/ورود) | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T005` | پیاده‌سازی کنترلر و صفحه تنظیمات ۱۹دسته‌ای (`ADM-18`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T006` | ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T007` | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T008` | اتصال رویدادهای Auth و RBAC به لاگ‌ها | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P06-T009` | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
