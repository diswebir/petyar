# وابستگی‌های فاز `P15` — داشبورد مدیریت و تقویم تجمیعی (Admin Dashboard)

**شناسه فاز:** `P15`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P07`](../P07-customers/PHASE_OVERVIEW.md) | مدیریت مشتریان — CRM (Customer Management) | `NOT_STARTED` |
| [`P08`](../P08-pets/PHASE_OVERVIEW.md) | مدیریت حیوانات، شناسنامه و بیمه (Pet Management) | `NOT_STARTED` |
| [`P09`](../P09-doctors/PHASE_OVERVIEW.md) | مدیریت پزشکان و اختصاص مشتری (Doctor Management) | `NOT_STARTED` |
| [`P10`](../P10-scheduling/PHASE_OVERVIEW.md) | تقویم شمسی و موتور زمان‌بندی (Calendar & Scheduling) | `NOT_STARTED` |
| [`P11`](../P11-booking/PHASE_OVERVIEW.md) | موتور رزرواسیون ضد تداخل (Booking Engine) | `NOT_STARTED` |
| [`P12`](../P12-medical-records/PHASE_OVERVIEW.md) | پرونده پزشکی غیرقابل بازنویسی (Medical Records) | `NOT_STARTED` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P04`, `P06`, `P09`, `P10`, `P11`, `P12`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P15` |
|---|---|---|---|
| [`P04-T004`](../P04-foundation/tasks/P04-T004.md) | `P04` | پیاده‌سازی ۴ Layout پایه و ۲۳ کامپوننت Blade | `P15-T004` |
| [`P06-T009`](../P06-settings/tasks/P06-T009.md) | `P06` | پیاده‌سازی `petyar:cron-heartbeat` و نمایشگر سلامت Cron | `P15-T004` |
| [`P09-T005`](../P09-doctors/tasks/P09-T005.md) | `P09` | پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`) | `P15-T008` |
| [`P10-T001`](../P10-scheduling/tasks/P10-T001.md) | `P10` | پیاده‌سازی سرویس تقویم شمسی (`JalaliDateService`) و تست مرزهای سال/کبیسه | `P15-T001` |
| [`P10-T011`](../P10-scheduling/tasks/P10-T011.md) | `P10` | پیاده‌سازی کامپوننت تقویم شمسی روز/هفته/ماه (`x-jalali-calendar`) | `P15-T005` |
| [`P11-T001`](../P11-booking/tasks/P11-T001.md) | `P11` | ایجاد Migrationها، مدل‌ها و Seeder پایه جداول رزرواسیون (`TBL-25..29`) | `P15-T001` |
| [`P11-T007`](../P11-booking/tasks/P11-T007.md) | `P11` | پیاده‌سازی ثبت نوبت توسط مشتری، پزشک و مدیر (کنترلرها و Policyها) | `P15-T005` |
| [`P12-T001`](../P12-medical-records/tasks/P12-T001.md) | `P12` | ایجاد Migrationها و مدل‌های پرونده پزشکی (`TBL-30..35`) | `P15-T001` |

## ۳. نقشه وابستگی داخلی تسک‌های `P15`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P15-T001`](./tasks/P15-T001.md) | ندارد | `P10-T001`, `P11-T001`, `P12-T001` |
| [`P15-T002`](./tasks/P15-T002.md) | `P15-T001` | ندارد |
| [`P15-T003`](./tasks/P15-T003.md) | `P15-T001` | ندارد |
| [`P15-T004`](./tasks/P15-T004.md) | `P15-T002`, `P15-T003` | `P06-T009`, `P04-T004` |
| [`P15-T005`](./tasks/P15-T005.md) | `P15-T004` | `P10-T011`, `P11-T007` |
| [`P15-T006`](./tasks/P15-T006.md) | `P15-T004` | ندارد |
| [`P15-T007`](./tasks/P15-T007.md) | `P15-T004` | ندارد |
| [`P15-T008`](./tasks/P15-T008.md) | `P15-T002` | `P09-T005` |
