# چک‌لیست اجرای فاز `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)

**شناسه فاز:** `P09` | **آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. چک‌لیست ورود به فاز (Entry Gate)

- [ ] وضعیت فازهای پیش‌نیاز تأیید شده است (`P05`, `P06`, `P07`, `P08`).
- [ ] پروتکل شروع کار `AGENTS.md` مطالعه و با وضعیت واقعی مخزن تطبیق داده شده است.
- [ ] ابهامات مسدودکننده مرتبط در `OPEN_QUESTIONS.md` تعیین تکلیف شده‌اند.
- [ ] محیط اجرایی مناسب آماده است (PHP 8.2+ / Composer / Node.js 22 / MySQL 8.0+ InnoDB).

## ۲. چک‌لیست تسک‌های اتمیک (`0 / 9` تکمیل‌شده)

- [ ] `P09-T001` — ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T002` — پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T003` — پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T004` — پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T005` — پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T006` — پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T007` — پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی) (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T008` — اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy` (وضعیت فعلی: `NOT_STARTED`)
- [ ] `P09-T009` — پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو (وضعیت فعلی: `NOT_STARTED`)

## ۳. چک‌لیست خروج از فاز (Exit Gate)

- [ ] تمام `9` تسک در وضعیت `COMPLETED` هستند.
- [ ] تمام `27` تست فاز در وضعیت `PASSED` قرار دارند.
- [ ] تست‌های بازگشتی مرتبط بدون شکست عبور کرده‌اند.
- [ ] `PHASE_REVIEW.md` و `PHASE_COMPLETION_REPORT.md` تکمیل شده‌اند.
- [ ] `REQUIREMENTS_TRACEABILITY.md`، `TEST_RESULTS.md`، `PROJECT_STATE.md`، `CHANGELOG.md` و `HANDOFF.md` به‌روزرسانی شده‌اند.
