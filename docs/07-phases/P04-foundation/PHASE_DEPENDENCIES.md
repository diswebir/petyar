# وابستگی‌های فاز `P04` — زیرساخت پروژه و اثبات نصب cPanel (Foundation & Installation Proof)

**شناسه فاز:** `P04`

## ۱. وابستگی‌های سطح فاز (Declared)

| فاز پیش‌نیاز | عنوان فاز | وضعیت فعلی |
|---|---|---|
| [`P00`](../P00-discovery/PHASE_OVERVIEW.md) | کشف و تحلیل نیازمندی‌ها (Discovery & Requirements Analysis) | `PLAN_DRAFT` |
| [`P01`](../P01-architecture/PHASE_OVERVIEW.md) | معماری محصول و سیستم (Product & System Architecture) | `PLAN_DRAFT` |
| [`P02`](../P02-database/PHASE_OVERVIEW.md) | طراحی پایگاه داده (Database Design) | `PLAN_DRAFT` |
| [`P03`](../P03-ui-ux/PHASE_OVERVIEW.md) | طراحی رابط کاربری و سیستم طراحی (UI/UX & Design System) | `PLAN_DRAFT` |

## ۲. وابستگی‌های تسکی برون‌فازی (Cross-Phase Task Dependencies)

فازهای مبدأ تسک‌های پیش‌نیاز: `P01`, `P02`, `P03`.

| تسک پیش‌نیاز | فاز مبدأ | عنوان | تسک‌های نیازمند در `P04` |
|---|---|---|---|
| [`P01-T006`](../P01-architecture/tasks/P01-T006.md) | `P01` | انتخاب پشته فنی و طراحی ساختار پروژه و مدیریت خطا | `P04-T001` |
| [`P02-T008`](../P02-database/tasks/P02-T008.md) | `P02` | تهیه دیکشنری داده، قوانین، استراتژی ایندکس و Migration | `P04-T001` |
| [`P03-T002`](../P03-ui-ux/tasks/P03-T002.md) | `P03` | طراحی کتابخانه کامپوننت‌ها (Component Library) | `P04-T004` |
| [`P03-T003`](../P03-ui-ux/tasks/P03-T003.md) | `P03` | طراحی سیستم رنگ، White Label و تایپوگرافی فارسی | `P04-T003` |

## ۳. نقشه وابستگی داخلی تسک‌های `P04`

| تسک | پیش‌نیازهای درون‌فازی | پیش‌نیازهای برون‌فازی |
|---|---|---|
| [`P04-T001`](./tasks/P04-T001.md) | ندارد | `P01-T006`, `P02-T008` |
| [`P04-T002`](./tasks/P04-T002.md) | `P04-T001` | ندارد |
| [`P04-T003`](./tasks/P04-T003.md) | `P04-T001` | `P03-T003` |
| [`P04-T004`](./tasks/P04-T004.md) | `P04-T003` | `P03-T002` |
| [`P04-T005`](./tasks/P04-T005.md) | `P04-T004` | ندارد |
| [`P04-T006`](./tasks/P04-T006.md) | `P04-T001` | ندارد |
| [`P04-T007`](./tasks/P04-T007.md) | `P04-T002` | ندارد |
| [`P04-T008`](./tasks/P04-T008.md) | `P04-T007` | ندارد |
| [`P04-T009`](./tasks/P04-T009.md) | `P04-T006`, `P04-T007` | ندارد |
| [`P04-T010`](./tasks/P04-T010.md) | `P04-T003` | ندارد |
