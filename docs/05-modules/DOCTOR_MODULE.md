# طراحی ماژول مدیریت پزشکان و اختصاص مشتری (`MOD-04` — Doctor Management)

**شناسه سند:** `DOC-MOD-004` | **نیازمندی‌ها:** `FR-006`, `FR-007` | **فاز:** `P09` | **جداول مالک:** `doctors`, `doctor_customer_assignments`

## ۱. مسئولیت‌ها
- ایجاد حساب پزشک (`users` + نقش `doctor` + `doctors` با کد `DOC-0001`).
- مدیریت پروفایل حرفه‌ای (تخصص، شماره نظام دامپزشکی، بیوگرافی، تصویر، رنگ تقویم تجمیعی، وضعیت پذیرش نوبت).
- تنظیم پیش‌فرض مدت ویزیت (`default_visit_duration_minutes`, پیش‌فرض `30`) و فاصله استراحت (`default_buffer_minutes`, پیش‌فرض `10`).
- اختصاص پزشک اصلی به مشتری و تغییر پزشک با ثبت کامل تاریخچه در `doctor_customer_assignments` (تضمین حداکثر یک پزشک فعال با `uq_active_assignment_per_customer`).
- ارائه مرجع واحد دسترسی پزشک به مشتری و حیوان (`DoctorAccessService`).

## ۲. قوانین اختصاص پزشک (`FR-007` و `BR-012..BR-014`)
1. **تغییر پزشک:** درون تراکنش، رکورد فعال قبلی با `is_active=0, unassigned_at=now(), unassigned_by=actor` بسته و رکورد جدید با `reason` ثبت می‌شود. هر دو در `audit_logs` و اعلان برای پزشک جدید و مشتری ثبت می‌شوند.
2. **دسترسی پزشک جدید:** مشاهده پروفایل مشتری (بدون یادداشت‌های فقط-مدیر)، تمام حیوانات او، و کل تاریخچه پرونده پزشکی آن‌ها.
3. **دسترسی پزشک قبلی:** دیگر مشتری را در لیست «مشتریان فعال من» نمی‌بیند و نمی‌تواند ویزیت جدید یا یادداشت جدید ثبت کند؛ صرفاً **Read-Only** به ویزیت‌ها و رکوردهایی که **خودش** قبلاً ثبت کرده (`doctor_id = current_doctor_id`) دسترسی دارد.
4. **مراجعه به پزشک دیگر:** کنترل‌شده با تنظیم `booking.allow_non_assigned_doctor` (پیش‌فرض `true`). اگر مشتری با پزشک B نوبت فعال (`pending`/`confirmed`/`in_progress`) داشته باشد، پزشک B برای **همان حیوان** تا پایان ویزیت دسترسی ثبت و مشاهده پرونده پزشکی دارد و پس از آن فقط Read-Only روی ویزیت‌های خودش.

## ۳. سرویس‌ها
- `DoctorService`: `create`, `update`, `toggleAcceptingBookings`, `archive` (مسدود در صورت داشتن نوبت فعال).
- `DoctorAssignmentService`: `assign(customer, doctor, reason, actor)`, `unassign(customer, reason, actor)`, `getHistory(customer)`.
- `DoctorAccessService`: `canViewCustomer`, `canViewPet`, `canRecordVisit`, `canViewMedicalRecord`, `canViewVisit` (`FULL` | `SELF_READ_ONLY` | `DENY`).
