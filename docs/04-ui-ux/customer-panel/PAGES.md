# پنل مشتری — مشخصات صفحات (Customer Panel Page Specs)

> هر صفحه با ۱۸ فیلد قالب Page Spec (بند ۱۴.۴ MASTER_PROMPT) مستند شده است: Page ID، Page Name، Purpose، Target Role، Route، Layout، Components، User Flow، Data Source، Required Permissions، Actions، Validation Rules، Loading State، Empty State، Error State، Responsive Behavior، Acceptance Criteria، UI Test Cases.  
> این مستند پیش از پیاده‌سازی صفحات و مبنای تست‌های UI در فازهای P13/P14/P15/P19 است. طراحی بصری مشترک در `docs/04-ui-ux/DESIGN_SYSTEM.md` و `RESPONSIVE_RULES.md` آمده است.


## فهرست صفحات

| Page ID | Page Name | Route | Permissions |
|---|---|---|---|
| [CUS-DASH-001](#cus-dash-001) | داشبورد مشتری | `GET /customer/dashboard` | واردشده (Scope خود) |
| [CUS-PETS-001](#cus-pets-001) | حیوانات من | `GET /customer/pets` | pets.view_own |
| [CUS-PETS-002](#cus-pets-002) | Modal افزودن حیوان | `POST /customer/pets (Modal روی CUS-PETS-001)` | pets.create_own |
| [CUS-PETS-003](#cus-pets-003) | پروفایل حیوان من | `GET /customer/pets/{id}` | pets.view_own |
| [CUS-PETS-004](#cus-pets-004) | ویرایش حیوان من | `GET/PUT /customer/pets/{id}/edit` | pets.edit_own |
| [CUS-PETS-005](#cus-pets-005) | سوابق مجاز حیوان | `GET /customer/pets/{id}/records` | medical_records.view_own |
| [CUS-BOOK-001](#cus-book-001) | رزرو نوبت | `GET/POST /customer/book` | appointments.create |
| [CUS-APPT-001](#cus-appt-001) | نوبت‌های من | `GET /customer/appointments` | appointments.view_own |
| [CUS-APPT-002](#cus-appt-002) | جزئیات و لغو نوبت | `GET /customer/appointments/{id}` | appointments.view_own |
| [CUS-PROF-001](#cus-prof-001) | پروفایل من (مشتری) | `GET/PUT /customer/profile` | واردشده |
| [CUS-LOGOUT](#cus-logout) | خروج (مشتری) | `POST /logout` | واردشده |

## مشخصات کامل صفحات (Page Specs)

### CUS-DASH-001 — داشبورد مشتری

| Field | Value |
|---|---|
| **Page ID** | CUS-DASH-001 |
| **Page Name** | داشبورد مشتری |
| **Purpose** | نمای کلی حیوانات، نوبت‌ها و دسترسی سریع |
| **Target Role** | Customer |
| **Route** | GET /customer/dashboard |
| **Layout** | customer |
| **Components** | Stat cards (تعداد حیوانات، ویزیت‌شده، ویزیت‌نشده)؛ کارت نزدیک‌ترین نوبت؛ فهرست نوبت‌های آینده؛ آخرین مراجعات؛ پزشک اختصاصی؛ دکمه‌های رزرو/افزودن حیوان؛ اعلان‌ها |
| **User Flow** | ورود → داشبورد → اقدام سریع |
| **Data Source** | pets، appointments، visits، doctor_assignments (Scope customer_id) |
| **Required Permissions** | واردشده (Scope خود) |
| **Actions** | رزرو نوبت، افزودن حیوان، مشاهده نوبت‌ها/سوابق |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «هنوز حیوانی ثبت نکرده‌اید» + CTA افزودن |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | کارت‌ها ۱/۲/۴ ستونه؛ فهرست‌ها کارتی |
| **Acceptance Criteria** | اعداد فقط داده خود مشتری؛ نزدیک‌ترین نوبت شمسی؛ اعلان سررسید |
| **UI Test Cases** | TEST-CUS-001/002 |

### CUS-PETS-001 — حیوانات من

| Field | Value |
|---|---|
| **Page ID** | CUS-PETS-001 |
| **Page Name** | حیوانات من |
| **Purpose** | نمایش کارت‌محور حیوانات مشتری |
| **Target Role** | Customer |
| **Route** | GET /customer/pets |
| **Layout** | customer |
| **Components** | Header + دکمه «افزودن حیوان» + نمایش ظرفیت باقی‌مانده unvisited؛ Grid کارت حیوان (تصویر، نام، نوع/نژاد، سن، Badge وضعیت با آیکون+متن، آخرین مراجعه، نوبت بعدی، دکمه‌های پروفایل/رزرو)؛ Empty State |
| **User Flow** | داشبورد → حیوانات من → کارت → پروفایل/رزرو/افزودن |
| **Data Source** | pets (Scope) + pet_photos + آخرین ویزیت/نوبت |
| **Required Permissions** | pets.view_own |
| **Actions** | افزودن حیوان (باز کردن Modal)، مشاهده پروفایل، رزرو نوبت |
| **Validation Rules** | — |
| **Loading State** | Skeleton کارت‌ها |
| **Empty State** | «هنوز حیوانی ندارید» + CTA |
| **Error State** | Alert |
| **Responsive Behavior** | کارت ۱/۲/۳ ستونه؛ Modal تمام‌صفحه موبایل |
| **Acceptance Criteria** | تمایز Visited/Unvisited با حداقل ۳ نشانه غیررنگی؛ سن محاسبه‌شده؛ فقط حیوانات خود |
| **UI Test Cases** | TEST-CUS-003/004 |

### CUS-PETS-002 — Modal افزودن حیوان

| Field | Value |
|---|---|
| **Page ID** | CUS-PETS-002 |
| **Page Name** | Modal افزودن حیوان |
| **Purpose** | افزودن حیوان با فرم دسته‌بندی‌شده |
| **Target Role** | Customer |
| **Route** | POST /customer/pets (Modal روی CUS-PETS-001) |
| **Layout** | Modal |
| **Components** | Modal با بخش‌ها: اطلاعات پایه (نام، نوع، گونه، نژاد وابسته، جنسیت، تاریخ تولد شمسی)، مشخصات (وزن، رنگ، میکروچیپ)، سلامت (حساسیت‌ها)، تصویر (آپلود/پیش‌نمایش)؛ دکمه ذخیره با حالت Loading؛ Toast موفقیت |
| **User Flow** | UF-02 |
| **Data Source** | PetService::create (Scope customer)؛ TaxonomyService؛ UploadService |
| **Required Permissions** | pets.create_own |
| **Actions** | آپلود/حذف تصویر، ذخیره، انصراف |
| **Validation Rules** | نام 2..60؛ نوع/گونه/نژاد سازگار؛ تولد ≤ امروز؛ وزن معتبر؛ تصویر معتبر؛ سقف unvisited سمت سرور |
| **Loading State** | Loading دکمه + غیرفعال‌سازی جلوگیری از دوبار ثبت |
| **Empty State** | — |
| **Error State** | خطای فارسی زیر فیلد؛ Toast خطای سقف unvisited؛ Toast خطای آپلود |
| **Responsive Behavior** | تمام‌صفحه موبایل؛ دوستونه دسکتاپ |
| **Acceptance Criteria** | مسیر موفق با Toast و کارت جدید؛ جلوگیری از ثبت چندباره؛ خطای سقف از سرور |
| **UI Test Cases** | TEST-CUS-005..008 |

### CUS-PETS-003 — پروفایل حیوان من

| Field | Value |
|---|---|
| **Page ID** | CUS-PETS-003 |
| **Page Name** | پروفایل حیوان من |
| **Purpose** | مشاهده اطلاعات کامل حیوان |
| **Target Role** | Customer |
| **Route** | GET /customer/pets/{id} |
| **Layout** | customer |
| **Components** | Header (تصویر، نام، وضعیت Badge، سن، نوع/نژاد)؛ Tabs: مشخصات، شناسنامه/بیمه، سوابق (خواندنی)، نوبت‌ها |
| **User Flow** | حیوانات من → پروفایل |
| **Data Source** | pets، pet_identities، pet_insurances، visits (خلاصه)، appointments |
| **Required Permissions** | pets.view_own |
| **Actions** | ویرایش، رزرو نوبت، مشاهده سوابق |
| **Validation Rules** | مالکیت |
| **Loading State** | Skeleton |
| **Empty State** | «اطلاعاتی ثبت نشده» |
| **Error State** | 403/404 برای حیوان غیرمالک |
| **Responsive Behavior** | Tabs اسکرول؛ هدر عمودی |
| **Acceptance Criteria** | فقط حیوان خود؛ وضعیت و سن صحیح |
| **UI Test Cases** | TEST-CUS-003/004 |

### CUS-PETS-004 — ویرایش حیوان من

| Field | Value |
|---|---|
| **Page ID** | CUS-PETS-004 |
| **Page Name** | ویرایش حیوان من |
| **Purpose** | به‌روزرسانی اطلاعات حیوان |
| **Target Role** | Customer |
| **Route** | GET/PUT /customer/pets/{id}/edit |
| **Layout** | customer |
| **Components** | فرم پیش‌پرشده مشابه افزودن |
| **User Flow** | پروفایل → ویرایش → ذخیره |
| **Data Source** | PetService::update (Scope) |
| **Required Permissions** | pets.edit_own |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | مانند افزودن |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | تک‌ستونه موبایل |
| **Acceptance Criteria** | ویرایش امن با مالکیت؛ عدم تغییر وضعیت ویزیت |
| **UI Test Cases** | TEST-CUS-003 |

### CUS-PETS-005 — سوابق مجاز حیوان

| Field | Value |
|---|---|
| **Page ID** | CUS-PETS-005 |
| **Page Name** | سوابق مجاز حیوان |
| **Purpose** | نمایش خواندنی ویزیت‌ها، واکسن‌ها، بیمه و شناسنامه |
| **Target Role** | Customer |
| **Route** | GET /customer/pets/{id}/records |
| **Layout** | customer |
| **Components** | Timeline ویزیت‌ها/واکسن‌ها/مدارک عمومی؛ کارت بیمه و شناسنامه؛ دکمه چاپ خلاصه |
| **User Flow** | پروفایل → سوابق |
| **Data Source** | visits، medical_entries (is_internal=0)، vaccination_records، pet_insurances |
| **Required Permissions** | medical_records.view_own |
| **Actions** | مشاهده، چاپ، دانلود مدرک مجاز |
| **Validation Rules** | مالکیت |
| **Loading State** | Skeleton |
| **Empty State** | «سابقه‌ای ثبت نشده» |
| **Error State** | 403/404 |
| **Responsive Behavior** | تایم‌لاین تک‌ستونه |
| **Acceptance Criteria** | سوابق خواندنی؛ یادداشت‌های داخلی پنهان؛ فقط حیوان خود |
| **UI Test Cases** | TEST-CUS-015/016 |

### CUS-BOOK-001 — رزرو نوبت

| Field | Value |
|---|---|
| **Page ID** | CUS-BOOK-001 |
| **Page Name** | رزرو نوبت |
| **Purpose** | رزرو نوبت با انتخاب حیوان/پزشک/تاریخ/اسلات |
| **Target Role** | Customer |
| **Route** | GET/POST /customer/book |
| **Layout** | customer |
| **Components** | Stepper/فرم: انتخاب حیوان → پزشک (اختصاصی یا مجاز) → تاریخ شمسی → اسلات‌های سرور → نوع مراجعه/توضیح → تأیید؛ صفحه موفقیت با کد نوبت |
| **User Flow** | UF-03 |
| **Data Source** | AvailabilityEngine (/api/slots)، BookingService::createByCustomer |
| **Required Permissions** | appointments.create |
| **Actions** | انتخاب‌ها، ثبت، انصراف |
| **Validation Rules** | حیوان متعلق به مشتری؛ پزشک فعال؛ محدودیت‌های رزرو؛ اسلات آزاد در ثبت |
| **Loading State** | Spinner بارگذاری اسلات‌ها |
| **Empty State** | «برای این روز زمان آزادی نیست» |
| **Error State** | SlotUnavailable/LimitExceeded با پیام فارسی |
| **Responsive Behavior** | مرحله‌ای تک‌ستونه موبایل |
| **Acceptance Criteria** | جریان کامل با Playwright سبز؛ اسلات‌ها فقط از سرور؛ ثبت با قفل |
| **UI Test Cases** | TEST-CUS-009..012 |

### CUS-APPT-001 — نوبت‌های من

| Field | Value |
|---|---|
| **Page ID** | CUS-APPT-001 |
| **Page Name** | نوبت‌های من |
| **Purpose** | فهرست نوبت‌های آینده و گذشته مشتری |
| **Target Role** | Customer |
| **Route** | GET /customer/appointments |
| **Layout** | customer |
| **Components** | Tabs/فیلتر (آینده، گذشته، لغوشده)؛ کارت نوبت (کد، پزشک، حیوان، زمان شمسی، Badge وضعیت، اقدام)؛ Empty |
| **User Flow** | داشبورد → نوبت‌های من → جزئیات/لغو |
| **Data Source** | appointments (Scope customer) |
| **Required Permissions** | appointments.view_own |
| **Actions** | مشاهده جزئیات، لغو (تا مهلت) |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «نوبتی ندارید» + CTA رزرو |
| **Error State** | Alert |
| **Responsive Behavior** | کارت موبایل |
| **Acceptance Criteria** | فقط نوبت‌های خود؛ وضعیت‌ها با Badge؛ لغو مطابق مهلت |
| **UI Test Cases** | TEST-CUS-013/014 |

### CUS-APPT-002 — جزئیات و لغو نوبت

| Field | Value |
|---|---|
| **Page ID** | CUS-APPT-002 |
| **Page Name** | جزئیات و لغو نوبت |
| **Purpose** | مشاهده جزئیات و لغو نوبت |
| **Target Role** | Customer |
| **Route** | GET /customer/appointments/{id} |
| **Layout** | customer |
| **Components** | کارت جزئیات؛ Timeline وضعیت؛ دکمه لغو با Modal دلیل |
| **User Flow** | فهرست → جزئیات → لغو |
| **Data Source** | appointments، appointment_history |
| **Required Permissions** | appointments.view_own |
| **Actions** | لغو تا مهلت |
| **Validation Rules** | مالکیت؛ مهلت لغو |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | پیام «مهلت لغو گذشته؛ با کلینیک تماس بگیرید» |
| **Responsive Behavior** | تک‌ستونه موبایل |
| **Acceptance Criteria** | لغو موفق ظرفیت را آزاد؛ پس از مهلت رد |
| **UI Test Cases** | TEST-CUS-013/014 |

### CUS-PROF-001 — پروفایل من (مشتری)

| Field | Value |
|---|---|
| **Page ID** | CUS-PROF-001 |
| **Page Name** | پروفایل من (مشتری) |
| **Purpose** | مشاهده/ویرایش اطلاعات تماس و تغییر رمز |
| **Target Role** | Customer |
| **Route** | GET/PUT /customer/profile |
| **Layout** | customer |
| **Components** | فرم اطلاعات تماس (موبایل، تلفن، ایمیل، آدرس)؛ بخش تغییر رمز |
| **User Flow** | منوی کاربر → پروفایل → ذخیره |
| **Data Source** | customers (Scope) / users |
| **Required Permissions** | واردشده |
| **Actions** | ذخیره، تغییر رمز |
| **Validation Rules** | موبایل معتبر؛ رمز جدید قوی |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | تک‌ستونه موبایل |
| **Acceptance Criteria** | تغییر فقط اطلاعات مجاز و خود؛ Audit |
| **UI Test Cases** | TEST-CUST-004 (تعمیم) |

### CUS-LOGOUT — خروج (مشتری)

| Field | Value |
|---|---|
| **Page ID** | CUS-LOGOUT |
| **Page Name** | خروج (مشتری) |
| **Purpose** | پایان نشست |
| **Target Role** | Customer |
| **Route** | POST /logout |
| **Layout** | — |
| **Components** | دکمه خروج |
| **User Flow** | خروج → /login |
| **Data Source** | AuthService::logout |
| **Required Permissions** | واردشده |
| **Actions** | خروج |
| **Validation Rules** | CSRF |
| **Loading State** | — |
| **Empty State** | — |
| **Error State** | — |
| **Responsive Behavior** | — |
| **Acceptance Criteria** | تخریب نشست و ثبت رویداد |
| **UI Test Cases** | TEST-AUTH-004 |
