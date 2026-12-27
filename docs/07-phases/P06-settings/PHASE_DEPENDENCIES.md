# وابستگی‌های فاز `P06` — تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label)

**شناسه فاز:** `P06`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P05`](../P05-authentication/PHASE_OVERVIEW.md) | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P05`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P06` |
|---|---|---|---|
| [`P04-T002`](../P04-foundation/tasks/P04-T002.md) | `P04` | پیکربندی محیط، `database` session/cache و منطقه زمانی پایه | `P06-T001` |
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P06-T003` |
| [`P04-T007`](../P04-foundation/tasks/P04-T007.md) | `P04` | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `P06-T004` |
| [`P05-T001`](../P05-authentication/tasks/P05-T001.md) | `P05` | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `P06-T006` |
| [`P05-T008`](../P05-authentication/tasks/P05-T008.md) | `P05` | پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny` | `P06-T005` |
| [`P05-T009`](../P05-authentication/tasks/P05-T009.md) | `P05` | پیاده‌سازی صفحه مدیریت نقش‌ها و ماتریس مجوزها (`ADM-20`) | `P06-T008` |

## ۳. نقشه وابستگی داخلی تسک‌های `P06`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P06-T001`](./tasks/P06-T001.md) | ندارد | `P04-T002` |
| [`P06-T002`](./tasks/P06-T002.md) | `P06-T001` | ندارد |
| [`P06-T003`](./tasks/P06-T003.md) | `P06-T002` | `P04-T004` |
| [`P06-T004`](./tasks/P06-T004.md) | `P06-T003` | `P04-T007` |
| [`P06-T005`](./tasks/P06-T005.md) | `P06-T004` | `P05-T008` |
| [`P06-T006`](./tasks/P06-T006.md) | ندارد | `P05-T001` |
| [`P06-T007`](./tasks/P06-T007.md) | `P06-T006` | ندارد |
| [`P06-T008`](./tasks/P06-T008.md) | `P06-T007` | `P05-T009` |
| [`P06-T009`](./tasks/P06-T009.md) | `P06-T007` | ندارد |
