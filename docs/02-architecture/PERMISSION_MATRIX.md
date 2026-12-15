# Permission Matrix — ماتریس نقش‌ها و مجوزها

## 1. نقش‌ها

| نقش | شرح | دسترسی پیش‌فرض |
|---|---|---|
| `admin` | مدیر مجموعه | همه مجوزها |
| `doctor` | پزشک | فقط داده‌های مرتبط با خود (مالکیت‌محور) |
| `customer` | مشتری | فقط داده‌های متعلق به خود (مالکیت‌محور) |

> قاعده حاکم: **Deny by default**. هر مجوز تعریف‌نشده = رد. کنترل مجوز در Backend (Middleware/Policy) اجباری است؛ پنهان‌سازی دکمه در UI کافی نیست.

## 2. عمل‌ها (Actions)

`view` (مشاهده) | `create` (ایجاد) | `edit` (ویرایش) | `delete` (حذف نرم) | `archive` (بایگانی/غیرفعال‌سازی) | `approve` (تأیید) | `cancel` (لغو) | `export` (خروجی) | `configure` (پیکربندی)

## 3. ماتریس مجوزها (کلید: `resource.action`)

| منبع | عمل | admin | doctor | customer | دامنه مالکیت (Scope) |
|---|---|---|---|---|---|
| customer | view | ✅ | ✅ (مشتریان اختصاص‌یافته/دارای ویزیت) | ❌ | doctor: assigned/visited |
| customer | create | ✅ | ✅ (اختیاری طبق تنظیم) | ❌ | — |
| customer | edit | ✅ | ✅ (محدود به موارد مجاز) | ❌ | doctor: assigned |
| customer | delete | ✅ | ❌ | ❌ | — |
| customer | archive | ✅ | ❌ | ❌ | — |
| customer | export | ✅ | ❌ | ❌ | — |
| doctor | view | ✅ | ✅ (خودش) | ✅ (فقط پزشک اختصاصی: نام/تخصص) | doctor: self |
| doctor | create | ✅ | ❌ | ❌ | — |
| doctor | edit | ✅ | ✅ (پروفایل خود) | ❌ | doctor: self |
| doctor | archive | ✅ | ❌ | ❌ | — |
| doctor | configure (برنامه کاری) | ✅ | ✅ (خودش) | ❌ | doctor: self |
| pet | view | ✅ | ✅ (حیوانات مشتریان مجاز) | ✅ (حیوانات خود) | customer: owner_id |
| pet | create | ✅ | ✅ (برای مشتری مجاز) | ✅ (با سقف ویزیت‌نشده) | customer: owner_id |
| pet | edit | ✅ | ✅ (مجاز) | ✅ (حیوان خود) | customer: owner_id |
| pet | delete | ✅ | ❌ | ❌ | — |
| pet | archive | ✅ | ❌ | ❌ | — |
| pet_type / pet_breed | configure | ✅ | ❌ | ❌ | — |
| pet_document / insurance | view | ✅ | ✅ (مجاز) | ✅ (حیوان خود) | owner |
| pet_document / insurance | create/edit | ✅ | ✅ (مجاز) | ✅ (حیوان خود) | owner |
| medical_record | view | ✅ | ✅ (حیوانات مجاز) | ✅ (سوابق مجاز حیوان خود) | doctor: scope، customer: summary |
| medical_record | create | ✅ | ✅ (ویزیت خود) | ❌ | — |
| medical_record | edit (با تاریخچه) | ✅ | ✅ (رکورد خود) | ❌ | — |
| medical_record | delete | ❌ (فقط ابطال با دلیل) | ❌ | ❌ | — |
| appointment | view | ✅ | ✅ (نوبت‌های خود) | ✅ (نوبت‌های خود) | doctor/customer: self |
| appointment | create | ✅ | ✅ (از تقویم) | ✅ (با محدودیت‌ها) | customer: own pets |
| appointment | edit | ✅ | ✅ (نوبت خود) | ✅ (قبل از تأیید، محدود) | scope |
| appointment | approve | ✅ | ✅ (نوبت خود) | ❌ | — |
| appointment | cancel | ✅ | ✅ (نوبت خود) | ✅ (طبق سیاست لغو) | scope |
| appointment | reject | ✅ | ✅ (نوبت خود) | ❌ | — |
| appointment | complete (وضعیت مراجعه) | ✅ | ✅ (نوبت خود) | ❌ | — |
| appointment | export | ✅ | ❌ | ❌ | — |
| recurring_booking | view/create/edit/cancel | ✅ | ✅ (خودش) | ✅ (خودش، با محدودیت) | scope |
| schedule (clinic hours/holidays) | configure | ✅ | ❌ | ❌ | — |
| doctor_schedule / leave | view | ✅ | ✅ (خودش) | ✅ (ساعات آزاد) | — |
| doctor_schedule / leave | configure | ✅ | ✅ (خودش) | ❌ | doctor: self |
| settings | view | ✅ | ❌ | ❌ | — |
| settings | configure | ✅ | ❌ | ❌ | — |
| white_label | configure | ✅ | ❌ | ❌ | — |
| activity_log / audit | view | ✅ | ❌ | ❌ | — |
| activity_log | export | ✅ | ❌ | ❌ | — |
| report | view | ✅ | ✅ (عملکرد خود) | ❌ | doctor: self |
| report | export | ✅ | ✅ (عملکرد خود) | ❌ | doctor: self |
| backup | view/configure/run/restore | ✅ | ❌ | ❌ | — |
| user / role / permission | view/configure | ✅ | ❌ | ❌ | — |
| dashboard | view | ✅ | ✅ | ✅ | scoped |
| profile | edit (خود) | ✅ | ✅ | ✅ | self |
| installer | run | فقط قبل از نصب (بدون احراز هویت، قفل پس از نصب) | — | — | — |

## 4. قواعد تکمیلی مالکیت

- **مشتری**: هر کوئری داده باید فیلتر `customer_id = auth()->id` داشته باشد (Scope اجباری در Service/Query).
- **پزشک**: نوبت‌ها `doctor_id = auth()->id`؛ حیوانات قابل دسترسی = حیوانات مشتریان اختصاص‌یافته فعلی + حیواناتی که پزشک سابقه ویزیت دارد.
- **مدیر**: بدون محدودیت مالکیت، اما همه عملیات حساس در Audit Log ثبت می‌شود.

## 5. نگاشت به نقشه پیاده‌سازی

- میزبان مجوز: جدول `permissions` + `role_permissions` (یا `roles.permissions` JSON با Guard مرکزی).
- اعمال: Middleware `can:<permission>` روی Routeها + Policy برای Scope مالکیت + بررسی Service برای قوانین خاص.

## 6. تست‌های الزامی مجوز

- `TEST-PERM-000` رد پیش‌فرض مجوز ناموجود
- `TEST-PERM-001` عدم دسترسی پزشک به پرونده خارج از دامنه
- `TEST-PERM-002` عدم دسترسی مشتری به داده مشتری دیگر
- `TEST-PERM-003` عدم امکان ارتقای نقش توسط مشتری/پزشک
- `TEST-PERM-004` عدم دسترسی ناشناس به مسیرهای محافظت‌شده
