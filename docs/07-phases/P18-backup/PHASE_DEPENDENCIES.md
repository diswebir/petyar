# وابستگی‌های فاز `P18` — پشتیبان‌گیری خودکار، رمزنگاری و پیام‌رسان‌ها (Backup & Integrations)

**شناسه فاز:** `P18`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |
| [`P16`](../P16-monitoring/PHASE_OVERVIEW.md) | مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P05`, `P06`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P18` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P18-T009` |
| [`P05-T001`](../P05-authentication/tasks/P05-T001.md) | `P05` | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `P18-T001` |
| [`P06-T007`](../P06-settings/tasks/P06-T007.md) | `P06` | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `P18-T005` |
| [`P06-T009`](../P06-settings/tasks/P06-T009.md) | `P06` | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `P18-T006` |

## ۳. نقشه وابستگی داخلی تسک‌های `P18`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P18-T001`](./tasks/P18-T001.md) | ندارد | `P05-T001` |
| [`P18-T002`](./tasks/P18-T002.md) | `P18-T001` | ندارد |
| [`P18-T003`](./tasks/P18-T003.md) | `P18-T002` | ندارد |
| [`P18-T004`](./tasks/P18-T004.md) | `P18-T003` | ندارد |
| [`P18-T005`](./tasks/P18-T005.md) | `P18-T004` | `P06-T007` |
| [`P18-T006`](./tasks/P18-T006.md) | `P18-T005` | `P06-T009` |
| [`P18-T007`](./tasks/P18-T007.md) | `P18-T005` | ندارد |
| [`P18-T008`](./tasks/P18-T008.md) | `P18-T004`, `P18-T005` | ندارد |
| [`P18-T009`](./tasks/P18-T009.md) | `P18-T006`, `P18-T007`, `P18-T008` | `P04-T004` |
| [`P18-T010`](./tasks/P18-T010.md) | `P18-T009` | ندارد |
| [`P18-T011`](./tasks/P18-T011.md) | `P18-T010` | ندارد |
