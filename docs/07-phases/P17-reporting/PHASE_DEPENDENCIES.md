# وابستگی‌های فاز `P17` — موتور گزارش‌گیری و خروجی‌ها (Reporting Engine)

**شناسه فاز:** `P17`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P06`](../P06-settings/PHASE_OVERVIEW.md) | تنظیمات مرکزی، White Label و زیرساخت لاگ (Core Settings & White Label) | `NOT_STARTED` |
| [`P12`](../P12-medical-records/PHASE_OVERVIEW.md) | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` |
| [`P15`](../P15-admin-dashboard/PHASE_OVERVIEW.md) | داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard) | `NOT_STARTED` |
| [`P16`](../P16-monitoring/PHASE_OVERVIEW.md) | مانیتورینگ، لاگ‌ها و ممیزی (Monitoring & Audit) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P06`, `P08`, `P12`, `P15`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P17` |
|---|---|---|---|
| [`P06-T003`](../P06-settings/tasks/P06-T003.md) | `P06` | پیاده‌سازی White Label و تزریق سراسری CSS Variables | `P17-T007`, `P17-T008` |
| [`P06-T009`](../P06-settings/tasks/P06-T009.md) | `P06` | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `P17-T010` |
| [`P08-T009`](../P08-pets/tasks/P08-T009.md) | `P08` | پیاده‌سازی مدیریت بیمه‌نامه حیوان (`insurance_records`) و مدارک عمومی | `P17-T004` |
| [`P12-T004`](../P12-medical-records/tasks/P12-T004.md) | `P12` | پیاده‌سازی مدیریت بیماری‌ها (`pet_diseases`) با وضعیت و شدت | `P17-T004` |
| [`P15-T001`](../P15-admin-dashboard/tasks/P15-T001.md) | `P15` | پیاده‌سازی سرویس شاخص‌های کلان داشبورد (`AdminDashboardService` — ۱ تا ۱۳) | `P17-T001` |
| [`P15-T002`](../P15-admin-dashboard/tasks/P15-T002.md) | `P15` | پیاده‌سازی کوئری‌های رتبه‌بندی و عملکرد پزشکان (شاخص‌های ۱۴ تا ۱۷) | `P17-T003` |

## ۳. نقشه وابستگی داخلی تسک‌های `P17`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P17-T001`](./tasks/P17-T001.md) | ندارد | `P15-T001` |
| [`P17-T002`](./tasks/P17-T002.md) | `P17-T001` | ندارد |
| [`P17-T003`](./tasks/P17-T003.md) | `P17-T001` | `P15-T002` |
| [`P17-T004`](./tasks/P17-T004.md) | `P17-T001` | `P12-T004`, `P08-T009` |
| [`P17-T005`](./tasks/P17-T005.md) | `P17-T001` | ندارد |
| [`P17-T006`](./tasks/P17-T006.md) | `P17-T001` | ندارد |
| [`P17-T007`](./tasks/P17-T007.md) | `P17-T001` | `P06-T003` |
| [`P17-T008`](./tasks/P17-T008.md) | `P17-T001` | `P06-T003` |
| [`P17-T009`](./tasks/P17-T009.md) | `P17-T002`, `P17-T003`, `P17-T004`, `P17-T005`, `P17-T006`, `P17-T007`, `P17-T008` | ندارد |
| [`P17-T010`](./tasks/P17-T010.md) | `P17-T004` | `P06-T009` |
