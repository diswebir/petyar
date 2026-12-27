# پیشرفت فاز `P09` — مدیریت پزشکان و اختصاص مشتری (Doctor Management)

**شناسه فاز:** `P09` | **وضعیت فاز:** `NOT_STARTED`  
**آخرین به‌روزرسانی:** `2026-12-15` (`1405/09/24`)

## ۱. خلاصه عددی واقعی

- **Total Tasks:** `9`
- **Completed Tasks:** `0`
- **In Review Tasks:** `0`
- **In Progress Tasks:** `0`
- **Not Started Tasks:** `9`
- **Failed Tasks:** `0`
- **Blocked Tasks:** `0`
- **Progress Percentage (فقط `COMPLETED / TOTAL`):** `0.0%`
- **Total Tests:** `27` (`Passed: 0`, `Failed: 0`, `Not Run: 27`, `Blocked: 0`)

> **فرمول محاسبه:** `(Completed Tasks / Total Tasks) * 100 = (0 / 9) * 100 = 0.0%`. 

## ۲. جدول وضعیت تسک‌ها

| تسک | عنوان | اولویت | وضعیت تسک | تست‌های PASSED | نتیجه DoD |
|---|---|---|---|---|---|
| `P09-T001` | ایجاد Migrationها و مدل‌های `doctors` و `doctor_customer_assignments` | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T002` | پیاده‌سازی سرویس CRUD پزشکان (`DoctorService`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T003` | پیاده‌سازی صفحه فهرست پزشکان (`ADM-08`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T004` | پیاده‌سازی فرم ایجاد و ویرایش پزشک (`ADM-10`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T005` | پیاده‌سازی صفحه پروفایل پزشک در پنل ادمین (`ADM-09`) | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T006` | پیاده‌سازی سرویس اختصاص و تغییر پزشک به مشتری (`DoctorAssignmentService`) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T007` | پیاده‌سازی `DoctorAccessService` (مرجع واحد دسترسی پزشک قبلی/جدید/غیراختصاصی) | `CRITICAL` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T008` | اتصال `DoctorAccessService` به `PetPolicy`، `CustomerPolicy` و `PrivateFilePolicy` | `HIGH` | `NOT_STARTED` | `0 / 3` | `PENDING` |
| `P09-T009` | پیاده‌سازی ویرایش پروفایل شخصی پزشک و Endpoint لیست پزشکان مجاز برای رزرو | `MEDIUM` | `NOT_STARTED` | `0 / 3` | `PENDING` |
