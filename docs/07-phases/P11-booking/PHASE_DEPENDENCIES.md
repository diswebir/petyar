# وابستگی‌های فاز `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)

**شناسه فاز:** `P11`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P07`](../P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` |
| [`P08`](../P08-pets/PHASE_OVERVIEW.md) | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` |
| [`P09`](../P09-doctors/PHASE_OVERVIEW.md) | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` |
| [`P10`](../P10-scheduling/PHASE_OVERVIEW.md) | تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P06`, `P08`, `P09`, `P10`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P11` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P11-T013` |
| [`P06-T002`](../P06-settings/tasks/P06-T002.md) | `P06` | پیاده‌سازی `SettingsRepository` با کش، Cast تایپ و رمزنگاری | `P11-T005` |
| [`P08-T001`](../P08-pets/tasks/P08-T001.md) | `P08` | ایجاد Migrationها، مدل‌ها و Seeder پایه انواع و نژادهای حیوانات | `P11-T001` |
| [`P09-T001`](../P09-doctors/tasks/P09-T001.md) | `P09` | ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments` | `P11-T001` |
| [`P10-T001`](../P10-scheduling/tasks/P10-T001.md) | `P10` | پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه | `P11-T005`, `P11-T011` |
| [`P10-T003`](../P10-scheduling/tasks/P10-T003.md) | `P10` | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول زمان‌بندی (`TBL-21..24`) | `P11-T001` |
| [`P10-T009`](../P10-scheduling/tasks/P10-T009.md) | `P10` | پیاده‌سازی موتور محاسبه زمان‌های آزاد (`AvailabilityEngine`) | `P11-T003` |

## ۳. نقشه وابستگی داخلی تسک‌های `P11`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P11-T001`](./tasks/P11-T001.md) | ندارد | `P08-T001`, `P09-T001`, `P10-T003` |
| [`P11-T002`](./tasks/P11-T002.md) | `P11-T001` | ندارد |
| [`P11-T003`](./tasks/P11-T003.md) | `P11-T001` | `P10-T009` |
| [`P11-T004`](./tasks/P11-T004.md) | `P11-T003`, `P11-T002`, `P11-T005` | ندارد |
| [`P11-T005`](./tasks/P11-T005.md) | `P11-T001` | `P10-T001`, `P06-T002` |
| [`P11-T006`](./tasks/P11-T006.md) | `P11-T005`, `P11-T002` | ندارد |
| [`P11-T007`](./tasks/P11-T007.md) | `P11-T004`, `P11-T006` | ندارد |
| [`P11-T008`](./tasks/P11-T008.md) | `P11-T007` | ندارد |
| [`P11-T009`](./tasks/P11-T009.md) | `P11-T008` | ندارد |
| [`P11-T010`](./tasks/P11-T010.md) | `P11-T004` | ندارد |
| [`P11-T011`](./tasks/P11-T011.md) | `P11-T004` | `P10-T001` |
| [`P11-T012`](./tasks/P11-T012.md) | `P11-T011` | ندارد |
| [`P11-T013`](./tasks/P11-T013.md) | `P11-T009`, `P11-T010` | `P04-T004` |
| [`P11-T014`](./tasks/P11-T014.md) | `P11-T012`, `P11-T013` | ندارد |
