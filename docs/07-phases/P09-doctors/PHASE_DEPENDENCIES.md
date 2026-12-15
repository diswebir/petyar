# وابستگی‌های فاز `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)

**شناسه فاز:** `P09`

> **یادداشت ترتیب زیرفاز اختصاص پزشک به مشتری:** تسک `P07-T009` (تب پزشک اختصاصی در پروفایل مشتری) به `P09-T006` (سرویس اختصاص پزشک) وابسته است، و `P09-T001` به `P07-T001` (جدول `customers`). بنابراین ترتیب بدون چرخه به این صورت است: `P07-T001..T008` ← `P09-T001..T008` ← `P07-T009` و `P09-T009`.

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P05`](../P05-authentication/PHASE_OVERVIEW.md) | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `NOT_STARTED` |
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |
| [`P07`](../P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` |
| [`P08`](../P08-pets/PHASE_OVERVIEW.md) | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P05`, `P06`, `P07`, `P08`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P09` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P09-T003` |
| [`P04-T007`](../P04-foundation/tasks/P04-T007.md) | `P04` | پیاده‌سازی جداول فایل/اعلان و `PrivateStorageService` | `P09-T001` |
| [`P05-T001`](../P05-authentication/tasks/P05-T001.md) | `P05` | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `P09-T001` |
| [`P06-T007`](../P06-settings/tasks/P06-T007.md) | `P06` | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `P09-T002`, `P09-T006` |
| [`P07-T001`](../P07-customers/tasks/P07-T001.md) | `P07` | ایجاد Migrationها و مدل‌های `customers` و `customer_notes` | `P09-T001`, `P09-T006` |
| [`P08-T005`](../P08-pets/tasks/P08-T005.md) | `P08` | پیاده‌سازی آپلود و نمایش امن تصویر حیوان و Policy دانلود فایل خصوصی | `P09-T008` |

## ۳. نقشه وابستگی داخلی تسک‌های `P09`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P09-T001`](./tasks/P09-T001.md) | ندارد | `P05-T001`, `P04-T007`, `P07-T001` |
| [`P09-T002`](./tasks/P09-T002.md) | `P09-T001` | `P06-T007` |
| [`P09-T003`](./tasks/P09-T003.md) | `P09-T002` | `P04-T004` |
| [`P09-T004`](./tasks/P09-T004.md) | `P09-T003` | ندارد |
| [`P09-T005`](./tasks/P09-T005.md) | `P09-T004`, `P09-T006` | ندارد |
| [`P09-T006`](./tasks/P09-T006.md) | `P09-T001` | `P07-T001`, `P06-T007` |
| [`P09-T007`](./tasks/P09-T007.md) | `P09-T006` | ندارد |
| [`P09-T008`](./tasks/P09-T008.md) | `P09-T007` | `P08-T005` |
| [`P09-T009`](./tasks/P09-T009.md) | `P09-T006` | ندارد |
