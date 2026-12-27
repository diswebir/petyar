# وابستگی‌های فاز `P16` — مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit)

**شناسه فاز:** `P16`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |
| [`P07`](../P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` |
| [`P09`](../P09-doctors/PHASE_OVERVIEW.md) | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` |
| [`P11`](../P11-booking/PHASE_OVERVIEW.md) | موتور رزرواسیون ضد تداخل (Booking Engine) | `NOT_STARTED` |
| [`P12`](../P12-medical-records/PHASE_OVERVIEW.md) | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P06`, `P07`, `P08`, `P09`, `P10`, `P11`, `P12`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P16` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P16-T004` |
| [`P06-T006`](../P06-settings/tasks/P06-T006.md) | `P06` | ایجاد Migrationها و مدل‌های `activity_logs` و `audit_logs` | `P16-T001`, `P16-T002` |
| [`P06-T007`](../P06-settings/tasks/P06-T007.md) | `P06` | پیاده‌سازی `SensitiveDataSanitizer`، `ActivityLogger` و `AuditLogger` | `P16-T006` |
| [`P06-T009`](../P06-settings/tasks/P06-T009.md) | `P06` | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `P16-T005` |
| [`P07-T005`](../P07-customers/tasks/P07-T005.md) | `P07` | پیاده‌سازی غیرفعال‌سازی، بایگانی و بازیابی مشتری | `P16-T006` |
| [`P08-T009`](../P08-pets/tasks/P08-T009.md) | `P08` | پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی | `P16-T006` |
| [`P09-T006`](../P09-doctors/tasks/P09-T006.md) | `P09` | پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) | `P16-T006` |
| [`P10-T001`](../P10-scheduling/tasks/P10-T001.md) | `P10` | پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه | `P16-T001` |
| [`P11-T012`](../P11-booking/tasks/P11-T012.md) | `P11` | پیاده‌سازی ساخت، ویرایش و لغو سری دوره‌ای (تفکیک یادآوری و رزرو قطعی) | `P16-T006` |
| [`P12-T008`](../P12-medical-records/tasks/P12-T008.md) | `P12` | پیاده‌سازی اصلاح کنترل‌شده ویزیت (Amendment) با دلیل و ممیزی | `P16-T006` |

## ۳. نقشه وابستگی داخلی تسک‌های `P16`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P16-T001`](./tasks/P16-T001.md) | ندارد | `P06-T006`, `P10-T001` |
| [`P16-T002`](./tasks/P16-T002.md) | ندارد | `P06-T006` |
| [`P16-T003`](./tasks/P16-T003.md) | `P16-T001` | ندارد |
| [`P16-T004`](./tasks/P16-T004.md) | `P16-T001`, `P16-T002`, `P16-T003` | `P04-T004` |
| [`P16-T005`](./tasks/P16-T005.md) | `P16-T001` | `P06-T009` |
| [`P16-T006`](./tasks/P16-T006.md) | ندارد | `P06-T007`, `P07-T005`, `P08-T009`, `P09-T006`, `P11-T012`, `P12-T008` |
| [`P16-T007`](./tasks/P16-T007.md) | `P16-T005` | ندارد |
| [`P16-T008`](./tasks/P16-T008.md) | `P16-T004` | ندارد |
