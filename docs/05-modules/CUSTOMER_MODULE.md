# ماژول مشتریان (Customer Module)

- **کد ماژول:** `Customer`
- **فازها:** P07، بازبینی P19
- **مالکیت داده:** `customers`, `customer_history`, `doctor_assignments`
- **وابستگی:** Auth, Settings (کد/شماره‌گذاری/محدودیت‌ها)

## 1. هدف و دامنه

- CRUD مشتری، جست‌وجوی سریع، بایگانی نرم/بازفعال‌سازی، تاریخچه تغییرات (FR-004، FR-022).
- اختصاص پزشک به مشتری (PrimaryDoctor) و نگهداشت تاریخچه انتساب — مبنای Scope پزشک (FR-020، BR-05).
- تولید `customer_code` یکتا (الگو از تنظیمات).

**خارج از دامنه:** ادغام مشتریان تکراری (خارج از ۱.۰)، ورود مشتری با شماره پیامکی (A-05).

## 2. موجودیت‌ها و قواعد

| موجودیت | قواعد |
|---|---|
| customers | `customer_code` یکتا؛ `mobile` یکتا در غیربایگانی‌ها (ستون تولیدشده `mobile_active`)؛ `status` active/inactive/archived؛ `archived_at`؛ `created_by` |
| customer_history | هر تغییر: `changed_by`, `changed_at`, `field_changes` (JSON before/after فیلدهای غیرحساس) |
| doctor_assignments | `customer_id`, `doctor_id`, `is_primary`, `assigned_by`, `assigned_at`, `unassigned_at`, `reason`؛ حداکثر یک Primary فعال (ستون تولیدشده `active_primary_key`) |

## 3. Service API

```php
CustomerService::list(CustomerFilter $f, int $page): Paginated<Customer>
CustomerService::create(CustomerInput $in): Customer
CustomerService::update(int $id, CustomerInput $in): Customer
CustomerService::archive(int $id, string $reason): void
CustomerService::restore(int $id): void
DoctorAssignmentService::assign(int $customerId, int $doctorId, ?string $reason): DoctorAssignment
DoctorAssignmentService::changePrimary(int $customerId, int $doctorId): void
DoctorAssignmentService::history(int $customerId): array
CustomerScope::visibleCustomers(User $actor): CustomerScope // All | Assigned | Own
```

## 4. قواعد دامنه

- `customer_code` پس از ایجاد تغییر نمی‌کند (BR-02).
- حذف فیزیکی ممنوع؛ بایگانی `status=archived` باعث آزادسازی موبایل برای مشتری جدید و خروج از فهرست پیش‌فرض می‌شود.
- بایگانی مشتری دارای نوبت آینده فعال: **مسدود** با پیام «ابتدا نوبت‌های آینده را لغو/جابه‌جا کنید» (یا با تأیید صریح — تصمیم در `BUSINESS_RULES`؛ پیاده‌سازی: مسدود در MVP).
- اختصاص پزشک فقط با پزشک `active`؛ تغییر پزشک، انتساب قبلی را می‌بندد (`unassigned_at`) و انتساب جدید می‌سازد؛ حداکثر یک `is_primary=1` فعال.
- تغییر موبایل به موبایل مشتری دیگر → خطای یکتایی با پیام فارسی.
- جست‌وجوی نام/موبایل/کد با نرمال‌سازی ارقام فارسی/عربی و ی/ک.
- Scope پزشک: مشتریان Assignشده + مشتریانی که حیوانشان ویزیت توسط پزشک داشته (مرجع/ارجاع).

## 5. رویدادها

`customer.created`, `customer.updated`, `customer.archived`, `customer.restored`, `customer.doctor_assigned`, `customer.doctor_changed`.

## 6. صفحات مرتبط

ADM-CUST-001..006، DOC-PAT-001، CUS-DASH-001، CUS-PROF-001.

## 7. Validation

| فیلد | قاعده |
|---|---|
| full_name | الزامی، 2..120، بدون فقط فاصله |
| mobile | الزامی، نرمال‌سازی → `^09\d{9}$`، یکتا |
| phone | اختیاری، ارقام/خط تیره |
| email | اختیاری، فرمت معتبر، یکتا در صورت وجود |
| address | اختیاری، ≤ 500 |
| notes | فقط Admin، ≤ 1000 (در تاریخچه عمومی ثبت نشود) |

## 8. تست‌های طراحی‌شده

TEST-CUST-001 (ایجاد)، TEST-CUST-002 (یکتایی موبایل)، TEST-CUST-003 (ویرایش/تاریخچه)، TEST-CUST-004 (تاریخچه فیلدها)، TEST-CUST-005 (بایگانی/بازفعالی/آزادسازی موبایل)، TEST-CUST-006 (جست‌وجو/فیلتر)، TEST-CUST-007 (دسترسی مستقیم به فرم)، TEST-CUST-008 (اعتبارسنجی/خطا)، TEST-CUST-009 (اختصاص پزشک)، TEST-CUST-010 (تغییر پزشک/تاریخچه)، TEST-CUST-011 (Scope پزشک)، TEST-CUST-012 (عدم دسترسی مشتری به مشتری دیگر).

## 9. ریسک‌ها و تصمیم‌های باز

- R-06 (کیفیت داده فارسی جست‌وجو) — نرمال‌سازی در Repository.
- Q-02 (ثبت‌نام مستقل مشتری — خیر)، Q-13 (دسترسی پزشک قبلی پس از تغییر).
