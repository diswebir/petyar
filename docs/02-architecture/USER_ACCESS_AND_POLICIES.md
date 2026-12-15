# USER ACCESS AND POLICIES — قواعد دسترسی و Policyها

این سند مکمل `PERMISSION_MATRIX.md` است و نحوه اعمال کنترل دسترسی در کد را تثبیت می‌کند.

## 1. مدل دسترسی

- **سه نقش پایه:** `admin`, `doctor`, `customer` (جدول `roles`).
- **مجوزهای اتمیک** (`permissions`) با کلید `{resource}.{action}`:
  - `view`, `create`, `edit`, `delete`, `archive`, `approve`, `cancel`, `export`, `configure` (طبق بند ۷.۴ MASTER_PROMPT)
- **اتصال نقش-مجوز** در `role_permissions` (Seed از `PERMISSION_MATRIX.md`).
- **مالکیت داده** (Ownership) در Policy و Query Scope اعمال می‌شود و مقدم بر مجوز است:
  - Customer: فقط رکوردهای `customer_id = session.customer_id` یا `pet.customer_id = ...` یا `appointment.customer_id = ...`.
  - Doctor: فقط مشتریان اختصاصی فعال، نوبت‌های خود، ویزیت‌های خود، و پرونده‌های مجاز (با مراجعه/ارجاع).
  - Admin: همه داده‌های کلینیک (تک‌کلینیک، A-01).

## 2. لایه‌های اجرای کنترل

| لایه | ابزار | وظیفه |
|---|---|---|
| مسیر | `AuthGuard` Middleware | کاربر باید وارد شده و Active باشد |
| مسیر | `PermissionGuard` Middleware | `Authorizer::can($user, $permission)`؛ در صورت عدم مجوز `ForbiddenException` |
| Controller | `Authorizer::authorize(...)` برای اقدام‌های خاص | کنترل مجوز دقیق‌تر (مثل approve) |
| Service | کنترل مالکیت و شرایط دامنه | مثلاً `canAccessCustomer`, `canCancelAppointment` |
| Repository | Query Scope | اعمال `WHERE` محدودکننده در همه Queryها |
| View | پنهان‌کردن دکمه‌ها (صرفاً UX) | بازتاب مجوز؛ **جایگزین Backend نیست** |

## 3. Policyهای کلیدی

### 3.1 CustomerPolicy
| عمل | Admin | Doctor | Customer |
|---|---|---|---|
| view list | ✔ | فقط مشتریان اختصاصی/دارای مراجعه (Scope) | ✘ |
| view profile | ✔ | فقط اختصاصی/مراجعه | فقط خود |
| create/edit/archive | ✔ (با مجوز) | ✘ | ✘ |
| assign doctor | ✔ | ✘ | ✘ |

### 3.2 PetPolicy
| عمل | Admin | Doctor | Customer |
|---|---|---|---|
| view | ✔ | حیوانات مشتریان مجاز | فقط حیوانات خود |
| create | ✔ | ✘ | فقط برای خود + سقف unvisited |
| edit | ✔ | ✘ (یا محدود، تصمیم در سند) | فقط حیوانات خود |
| archive | ✔ | ✘ | ✘ |
| upload photo | ✔ | ✘ | فقط حیوانات خود |

### 3.3 AppointmentPolicy
| عمل | Admin | Doctor | Customer |
|---|---|---|---|
| view | ✔ | نوبت‌های خود | نوبت‌های خود |
| create | ✔ | برای مشتریان مجاز | برای حیوان خود + محدودیت‌ها |
| confirm/reject | ✔ | نوبت‌های خود | ✘ |
| cancel | ✔ (هر زمان) | نوبت‌های خود | نوبت خود تا مهلت مجاز |
| complete | ✔ | نوبت‌های خود | ✘ |
| no_show | ✔ | نوبت‌های خود (پس از زمان) | ✘ |

### 3.4 MedicalRecordPolicy
| عمل | Admin | Doctor | Customer |
|---|---|---|---|
| view | ✔ | مشتریان مجاز | خلاصه مجاز حیوان خود (بدون یادداشت داخلی) |
| add entry / complete visit | ✔ | پزشک مسئول نوبت | ✘ |
| attach document | ✔ | ✔ برای مجاز | ✘ |
| view document | ✔ | مجاز | فقط مدارک عمومی حیوان خود |

### 3.5 SettingsPolicy / AuditPolicy / BackupPolicy / ReportPolicy
- `settings.view` / `settings.edit` فقط Admin.
- `monitoring.view` فقط Admin.
- `backup.view/run/restore/configure` فقط Admin (`backup.restore` ویژه).
- گزارش‌های مدیریتی فقط Admin؛ گزارش‌های عملکرد پزشک برای خود پزشک (Scope خود) در صورت تعریف مجوز `reports.doctor_self`.

## 4. قواعد Special Cases

| موقعیت | قاعده |
|---|---|
| پزشک قبلی پس از تغییر پزشک مشتری | فقط `view` سوابق تاریخی؛ `edit`/`add entry` ممنوع (A-13) |
| مراجعه به پزشک دیگر (Cross-doctor) | پزشک B با نوبت معتبر نزد خود، دسترسی موقت به پرونده مرتبط با همان مراجعه؛ ثبت `referral_access` در Audit |
| حذف حساب | حذف فیزیکی ممنوع؛ غیرفعال‌سازی (`users.status=inactive`) با حفظ سوابق |
| مشتری بایگانی‌شده | فقط خواندن؛ ایجاد نوبت جدید ممنوع |
| دسترسی به فایل‌های آپلودشده | Endpoint احراز هویت‌شده با همان Policy مالک/پزشک مجاز؛ ثبت دانلود در Audit |
| نصب‌کننده | فقط پیش از نصب؛ پس از قفل 403/404 |

## 5. قواعد Audit دسترسی

- هر تلاش غیرمجاز (403) → `activity_logs` با `event_type=unauthorized_access`, `actor_id`, `route`, `method`.
- هر دسترسی موردی (referral/cross-doctor) → ثبت با `entity_type=pet/visit`, `reason`.
- تغییر نقش/مجوز کاربر → ثبت با before/after.

## 6. نگاشت مجوزها به مسیرها (خلاصه)

| مسیر نمونه | Middleware مجوز |
|---|---|
| `GET /admin/customers` | `customers.view` |
| `POST /admin/customers` | `customers.create` |
| `PUT /admin/customers/{id}` | `customers.edit` |
| `POST /admin/customers/{id}/archive` | `customers.archive` |
| `POST /admin/doctors/{id}/assign` | `customers.assign_doctor` |
| `POST /doctor/appointments/{id}/confirm` | `appointments.approve` (+ Scope) |
| `POST /doctor/appointments/{id}/cancel` | `appointments.cancel` (+ Scope) |
| `POST /doctor/appointments/{id}/complete` | `visits.complete` (+ Scope) |
| `GET /admin/settings/*` | `settings.view` |
| `POST /admin/settings/*` | `settings.edit` |
| `GET /admin/monitoring` | `monitoring.view` |
| `POST /admin/backup/run` | `backup.run` |
| `POST /admin/backup/{id}/restore` | `backup.restore` |
| `GET /admin/reports/*` | `reports.{key}.view` / `reports.view` |
| `POST /customer/bookings` | `appointments.create` (+ مالکیت حیوان) |

> جدول کامل در `PERMISSION_MATRIX.md`؛ این سند مرجع اجرای کد و تست‌های Permission در P05/P09/P14/P19 است.
