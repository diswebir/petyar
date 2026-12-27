# وابستگی‌های فاز `P08` — مدیریت حیوانات، شناسنامه و بیمه (Pet Management)

**شناسه فاز:** `P08`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |
| [`P07`](../P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P05`, `P06`, `P07`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P08` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P08-T010` |
| [`P04-T007`](../P04-foundation/tasks/P04-T007.md) | `P04` | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `P08-T005` |
| [`P05-T008`](../P05-authentication/tasks/P05-T008.md) | `P05` | پیاده‌سازی `PermissionService`، Gateها و Middleware `Default-Deny` | `P08-T002` |
| [`P06-T002`](../P06-settings/tasks/P06-T002.md) | `P06` | پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری | `P08-T006` |
| [`P07-T001`](../P07-customers/tasks/P07-T001.md) | `P07` | ایجاد Migrationها و مدل‌های `customers` و `customer_notes` | `P08-T001` |

## ۳. نقشه وابستگی داخلی تسک‌های `P08`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P08-T001`](./tasks/P08-T001.md) | ندارد | `P07-T001` |
| [`P08-T002`](./tasks/P08-T002.md) | `P08-T001` | `P05-T008` |
| [`P08-T003`](./tasks/P08-T003.md) | `P08-T001` | ندارد |
| [`P08-T004`](./tasks/P08-T004.md) | `P08-T003`, `P08-T006` | ندارد |
| [`P08-T005`](./tasks/P08-T005.md) | `P08-T004` | `P04-T007` |
| [`P08-T006`](./tasks/P08-T006.md) | `P08-T003` | `P06-T002` |
| [`P08-T007`](./tasks/P08-T007.md) | `P08-T004` | ندارد |
| [`P08-T008`](./tasks/P08-T008.md) | `P08-T005` | ندارد |
| [`P08-T009`](./tasks/P08-T009.md) | `P08-T005` | ندارد |
| [`P08-T010`](./tasks/P08-T010.md) | `P08-T004` | `P04-T004` |
| [`P08-T011`](./tasks/P08-T011.md) | `P08-T010`, `P08-T008`, `P08-T009` | ندارد |
