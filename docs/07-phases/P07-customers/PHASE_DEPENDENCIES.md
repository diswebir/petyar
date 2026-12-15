# وابستگی‌های فاز `P07` — مدیریت مشتریان — CRM (Customer Management)

**شناسه فاز:** `P07`

> **یادداشت ترتیب زیرفاز اختصاص پزشک به مشتری:** تسک `P07-T009` (تب پزشک اختصاصی در پروفایل مشتری) به `P09-T006` (سرویس اختصاص پزشک) وابسته است، و `P09-T001` به `P07-T001` (جدول `customers`). بنابراین ترتیب بدون چرخه به این صورت است: `P07-T001..T008` ← `P09-T001..T008` ← `P07-T009` و `P09-T009`.

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P05`](../P05-authentication/PHASE_OVERVIEW.md) | احراز هویت و کنترل دسترسی (Authentication & Authorization) | `NOT_STARTED` |
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P05`, `P06`, `P09`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P07` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P07-T007` |
| [`P04-T008`](../P04-foundation/tasks/P04-T008.md) | `P04` | پیاده‌سازی `SequenceCodeGenerator` و `NotificationService` | `P07-T001` |
| [`P05-T001`](../P05-authentication/tasks/P05-T001.md) | `P05` | ایجاد Migrationها و مدل‌های `users`, `sessions`, `login_attempts` | `P07-T001` |
| [`P05-T006`](../P05-authentication/tasks/P05-T006.md) | `P05` | پیاده‌سازی تغییر رمز و الزام تغییر رمز اجباری (`SHD-04`) | `P07-T008` |
| [`P06-T007`](../P06-settings/tasks/P06-T007.md) | `P06` | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `P07-T002` |
| [`P09-T006`](../P09-doctors/tasks/P09-T006.md) | `P09` | پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) | `P07-T009` |

## ۳. نقشه وابستگی داخلی تسک‌های `P07`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P07-T001`](./tasks/P07-T001.md) | ندارد | `P05-T001`, `P04-T008` |
| [`P07-T002`](./tasks/P07-T002.md) | `P07-T001` | `P06-T007` |
| [`P07-T003`](./tasks/P07-T003.md) | `P07-T002` | ندارد |
| [`P07-T004`](./tasks/P07-T004.md) | `P07-T001` | ندارد |
| [`P07-T005`](./tasks/P07-T005.md) | `P07-T003` | ندارد |
| [`P07-T006`](./tasks/P07-T006.md) | `P07-T003` | ندارد |
| [`P07-T007`](./tasks/P07-T007.md) | `P07-T004` | `P04-T004` |
| [`P07-T008`](./tasks/P07-T008.md) | `P07-T007`, `P07-T003` | `P05-T006` |
| [`P07-T009`](./tasks/P07-T009.md) | `P07-T008`, `P07-T006` | `P09-T006` |
