# Customer Module — ماژول مشتریان (FR-001, FR-007)

## 1. دامنه
- CRUD مشتری (ایجاد/ویرایش/مشاهده/بایگانی)، جست‌وجوی سریع و فیلتر پیشرفته، توضیحات مدیریتی، تاریخچه تغییرات.
- مدیریت اختصاص پزشک و تاریخچه آن.
- نمایش حیوانات، نوبت‌ها و تاریخچه مراجعات مشتری در پروفایل.

## 2. قواعد
- شماره موبایل یکتا در ردیف‌های غیرحذف‌شده (BR-02).
- مشتری بایگانی/غیرفعال نمی‌تواند وارد شود یا نوبت بگیرد (BR-01).
- هر تغییر مهم در `change_histories` و `activity_logs` ثبت می‌شود.
- اختصاص پزشک: فقط یک پزشک اصلی فعال؛ تغییر پزشک ردیف قبلی را می‌بندد (`ended_at`) و ردیف جدید با `assigned_by`, `reason` ثبت می‌کند (P09/P07).

## 3. Serviceها
- `CustomerService`: create/update/archive/restore/find/list/search
- `CustomerAssignmentService`: assignDoctor/changeDoctor/getCurrent/history
- `CustomerSearchQuery` (Builder با فیلترهای نام، موبایل، کد، فعال بودن، پزشک، تاریخ ثبت)

## 4. اعتبارسنجی
| فیلد | قاعده |
|---|---|
| first_name, last_name | الزامی، حداکثر 100 |
| mobile | الزامی، قالب موبایل ایران/بین‌المللی ساده، یکتا |
| email | اختیاری، قالب ایمیل |
| national_code | اختیاری، ۱۰ رقم با بررسی الگوریتمی (اختیاری) |
| birth_date | اختیاری، تاریخ معتبر |
| manager_notes | اختیاری، حداکثر ۲۰۰۰ |

## 5. API داخلی/Routeها (نمونه)
- `GET /admin/customers` فهرست + فیلتر + صفحه‌بندی
- `POST /admin/customers` ایجاد
- `GET /admin/customers/{id}` پروفایل
- `PUT /admin/customers/{id}` ویرایش
- `POST /admin/customers/{id}/archive` بایگانی
- `POST /admin/customers/{id}/assign-doctor` اختصاص پزشک

## 6. Edge Cases و تست‌ها
- TEST-CUST-001: ایجاد/اعتبارسنجی/یکتایی موبایل.
- TEST-CUST-002: پروفایل شامل بخش‌های درست.
- TEST-CUST-003: بایگانی، عدم ورود، عدم رزرو.
- TEST-CUST-004: جست‌وجو و فیلتر ترکیبی.
- TEST-CUST-005: ثبت تاریخچه تغییرات.
- TEST-CUST-006: محدودیت دسترسی مشتری به داده دیگران (Scope).
- TEST-DOCTOR-004: تاریخچه اختصاص پزشک.
