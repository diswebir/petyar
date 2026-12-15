# ماژول پایش، Audit و لاگ‌ها (Monitoring Module)

- **کد ماژول:** `Monitoring`
- **فازها:** P04 (جدول پایه + Logger در هسته)، P05 (auth_logs)، P16 (UI/فیلتر/Retention)
- **مالکیت داده:** `activity_logs`, `error_logs`, `backup_logs` (نویسنده: Backup)؛ Viewهای منطقی `auth_logs` و `booking_logs` = دسته‌های `activity_logs`
- **وابستگی:** Auth (Actor), Core (Request/CorrelationId)

## 1. هدف و دامنه

- ثبت و مشاهده شش دسته لاگ (FR-005، FR-007): Activity, Auth, Audit, Booking, System(Error), Backup.
- Audit تغییرات موجودیت‌ها (before/after ایمن) + ثبت خودکار Writerها.
- جست‌وجو/فیلتر ترکیبی (نقش، ماژول، نوع رویداد، وضعیت، بازه شمسی، شناسه رکورد، متن امن) + صفحه‌بندی + Drawer جزئیات.
- سیاست نگهداری (Retention) با Cron پاک‌سازی؛ لاگ‌ها فقط اضافه‌شدنی و غیرقابل ویرایش توسط کاربران.

## 2. مدل داده

**activity_logs**: `id`, `category` (activity/auth/audit/booking/system), `module`, `action`, `entity_type`, `entity_id`, `actor_id` (nullable), `actor_role` (admin/doctor/customer/system/guest), `status` (success/failure/denied), `ip_address`, `user_agent` (کوتاه‌شده), `meta_json` (ماسک‌شده), `correlation_id`, `created_at`.

**error_logs**: `id`, `level`, `message` (کوتاه‌شده/عمومی), `exception_class`, `file`, `line`, `correlation_id`, `user_id` (nullable), `url`, `method`, `created_at`. (Stack trace فقط در فایل `storage/logs/app-*.log`، نه DB، با ماسک.)

**backup_logs**: نویسنده ماژول Backup (`provider`, `action`, `backup_id`, `status`, `message`, `created_at`).

## 3. EventCatalog (نمونه کلیدی)

| action | category | module | entity |
|---|---|---|---|
| auth.login_success / login_failed / logout / password_changed / account_locked | auth | auth | users |
| unauthorized_access | auth | auth | route |
| customer.created / updated / archived / restored / doctor_assigned | audit | customers | customers |
| pet.created / updated / archived / visit_status_changed | activity | pets | pets |
| booking.created / confirmed / rejected / cancelled / no_show / expired | booking | booking | appointments |
| visit.completed / medical_entry.added | activity | medical | visits |
| medical_record.viewed_by_customer | audit | medical | medical_records |
| report.exported | activity | reporting | reports |
| settings.updated / branding.updated | audit | settings | settings |
| backup.created / restored / failed / purged | audit | backup | backups |
| installer.completed | audit | installer | — |

> catalog کامل به‌صورت `const` در `app/Modules/Monitoring/EventCatalog.php` تعریف و در P04/P16 تست می‌شود.

## 4. Service API

```php
Logger::activity(string $module, string $action, array $ctx = []): void
Logger::audit(string $module, string $action, string $entityType, ?int $entityId, array $before = [], array $after = []): void
Logger::error(\Throwable $e, array $ctx = []): void
LogQuery::search(LogFilter $f, int $page): Paginated<LogRow> // allowlisted columns
RetentionService::purge(): array // per category policy
AuditDiff::safe(array $before, array $after): array // فقط فیلدهای allowlist غیرحساس
```

## 5. قواعد دامنه

1. **ماسک‌سازی (الزامی):** کلیدهای `password`, `password_hash`, `token`, `api_token`, `csrf`, `session`, `secret`, `recovery_key`, `authorization`, `cookie` هرگز ذخیره نمی‌شوند (مقدار `[REDACTED]`). فیلدهای لاگین به‌صورت hash کوتاه یا حذف.
2. **متن پزشکی ذخیره نشود:** در Audit فقط نوع/شناسه (TEST-MED-007، TEST-AUDIT-004).
3. **مقاومت خطا:** خطای نوشتن لاگ نباید عملیات اصلی را متوقف کند؛ در صورت شکست لاگ، خطا در فایل لاگ می‌نشیند (TEST-AUTH-010).
4. فیلترها با Prepared Statements؛ جست‌وجوی متنی با escape کاراکترهای LIKE (`% _ \`)؛ نام ستون‌ها/مرتب‌سازی از allowlist (TEST-AUDIT-007).
5. صفحه‌بندی ۲۵/۵۰/۱۰۰؛ پیش‌فرض ۲۵.
6. **Retention:** تنظیمات `logs.retention_days_activity` (پیش‌فرض ۳۶۵)، `logs.retention_days_auth` (۳۶۵)، `logs.retention_days_error` (۱۸۰)، `logs.retention_days_booking` (۷۳۰)، `logs.audit_retention_days` (۱۸۰۰). Cron `cron/cleanup.php` در دسته‌های حذفی batch حذف می‌کند (بیش از حداقل ۳۰ روز و حداکثر ۵ سال؛ TEST-AUDIT-008/009). Audit بکاپ/مالی هرگز کوتاه‌تر از ۳۶۵ روز.
7. دسترسی فقط Admin (`monitoring.view`)؛ تلاش نقش دیگر → 403 + ثبت `unauthorized_access` (TEST-AUDIT-006).
8. Viewهای `auth_logs` و `booking_logs`: `CREATE VIEW ... SELECT ... WHERE category='auth'` (پشتیبانی MySQL/MariaDB)؛ جایگزین SQL امن برای گزارش‌های FR-005. در صورت عدم دسترسی CREATE VIEW، از Query با فیلتر category استفاده می‌شود (جایگزین مستند).

## 6. رویدادها

لاگ‌ها خود رویداد نیستند؛ Logger مصرف‌کننده رویدادهای دامنه و Writeها است.

## 7. صفحات مرتبط

ADM-MON-001/002، ADM-DASH-001 (شاخص‌های فعالیت)، ADM-REP-002 (گزارش‌های فعالیت/بکاپ).

## 8. تست‌های طراحی‌شده

TEST-AUDIT-001 (ثبت ساختاریافته)، TEST-AUDIT-002 (فیلترپذیری با ایندکس)، TEST-AUDIT-003 (ثبت خودکار Write)، TEST-AUDIT-004 (عدم ثبت مقادیر حساس)، TEST-AUDIT-005 (فیلتر ترکیبی)، TEST-AUDIT-006 (دسترسی)، TEST-AUDIT-007 (جست‌وجوی امن)، TEST-AUDIT-008 (پاک‌سازی)، TEST-AUDIT-009 (محدوده Retention)، TEST-AUTH-009/010 (ثبت/مقاومت خطا).

## 9. ریسک‌ها

- R-14 (حجم لاگ در هاست مشترک): Retention + ایندکس‌های `INDEX_STRATEGY` + Batch delete.
- R-15 (نشت داده در لاگ): ماسک متمرکز در Logger + تست‌های AUDIT-004/MED-007.
