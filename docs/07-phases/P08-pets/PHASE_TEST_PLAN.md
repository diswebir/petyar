# Phase Test Plan — P08: Pet Management

## خلاصه
- تعداد تست طراحی‌شده: **13**
- وضعیت‌ها: PASSED=0، NOT_RUN=13

## تست‌های این فاز
| Test ID | Task | نوع | هدف | وضعیت |
|---|---|---|---|---|
| `TEST-PET-003` | `P08-T001` | Feature (فیچر) | ایجاد نوع/نژاد و رد نژاد نامرتبط | `NOT_RUN` |
| `TEST-PET-004` | `P08-T002` | Database (دیتابیس) | ایجاد حیوان و محاسبه سن از تاریخ تولد | `NOT_RUN` |
| `TEST-PET-007` | `P08-T003` | Validation (اعتبارسنجی) | اعتبارسنجی‌های ایجاد حیوان | `NOT_RUN` |
| `TEST-PET-008` | `P08-T004` | Unit (واحد) | محاسبه صحیح سن | `NOT_RUN` |
| `TEST-PET-009` | `P08-T005` | Feature (فیچر) | دسترسی محافظت‌شده به فایل حیوان | `NOT_RUN` |
| `TEST-PET-010` | `P08-T006` | Feature (فیچر) | فهرست حیوانات با فیلتر وضعیت ویزیت | `NOT_RUN` |
| `TEST-PET-001` | `P08-T007` | Feature (فیچر) | محدودیت ۳ حیوان ویزیت‌نشده | `NOT_RUN` |
| `TEST-PET-011` | `P08-T008` | Unit (واحد) | عدم امکان بازگشت وضعیت Visited به Unvisited | `NOT_RUN` |
| `TEST-PET-012` | `P08-T009` | Feature (فیچر) | اعمال سقف در مسیر مدیر | `NOT_RUN` |
| `TEST-PET-002` | `P08-T010` | Feature (فیچر) | تکمیل اولین ویزیت → Visited و آزادسازی ظرفیت | `NOT_RUN` |
| `TEST-INS-001` | `P08-T011` | Unit (واحد) | محاسبه وضعیت اعتبار بیمه | `NOT_RUN` |
| `TEST-INS-002` | `P08-T011` | Feature (فیچر) | گزارش بیمه‌های نزدیک انقضا | `NOT_RUN` |
| `TEST-PET-013` | `P08-T012` | Feature (فیچر) | آپلود مدرک حیوان و دسترسی مجاز | `NOT_RUN` |

## رویه اجرا
- تست‌های خودکار (Unit/Feature/Integration/Concurrency) در `tests/` پروژه با PHPUnit اجرا می‌شوند.
- تست‌های UI/E2E با Playwright در محیط توسعه.
- چک‌لیست‌های مستند (ManualChecklist) با شواهد فایل/اسکرین‌شات/خروجی دستور ثبت می‌شوند.
- هیچ تستی بدون شواهد PASSED اعلام نمی‌شود؛ در غیر این صورت `NOT_RUN` یا `BLOCKED` ثبت می‌گردد.

## تست‌های اجباری مرتبط
- `TEST-PET-001`
- `TEST-PET-002`
