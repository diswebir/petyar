# پنل مدیریت — مشخصات صفحات (Admin Panel Page Specs)

> هر صفحه با ۱۸ فیلد قالب Page Spec (بند ۱۴.۴ MASTER_PROMPT) مستند شده است: Page ID، Page Name، Purpose، Target Role، Route، Layout، Components، User Flow، Data Source، Required Permissions، Actions، Validation Rules، Loading State، Empty State، Error State، Responsive Behavior، Acceptance Criteria، UI Test Cases.  
> این مستند پیش از پیاده‌سازی صفحات و مبنای تست‌های UI در فازهای P13/P14/P15/P19 است. طراحی بصری مشترک در `docs/04-ui-ux/DESIGN_SYSTEM.md` و `RESPONSIVE_RULES.md` آمده است.


## فهرست صفحات

| Page ID | Page Name | Route | Permissions |
|---|---|---|---|
| [ADM-DASH-001](#adm-dash-001) | داشبورد مدیریت | `GET /admin/dashboard` | dashboard.view |
| [ADM-CUST-001](#adm-cust-001) | فهرست مشتریان | `GET /admin/customers` | customers.view |
| [ADM-CUST-002](#adm-cust-002) | ایجاد مشتری | `GET/POST /admin/customers/create` | customers.create |
| [ADM-CUST-003](#adm-cust-003) | پروفایل مشتری | `GET /admin/customers/{id}` | customers.view (+ customers.edit/archive/assign_doctor برای اکشن‌ها) |
| [ADM-CUST-004](#adm-cust-004) | ویرایش مشتری | `GET/PUT /admin/customers/{id}/edit` | customers.edit |
| [ADM-CUST-005](#adm-cust-005) | بایگانی / بازفعال‌سازی مشتری | `POST /admin/customers/{id}/archive` | customers.archive |
| [ADM-CUST-006](#adm-cust-006) | اختصاص پزشک به مشتری | `POST /admin/customers/{id}/assign-doctor` | customers.assign_doctor |
| [ADM-PET-001](#adm-pet-001) | فهرست حیوانات | `GET /admin/pets` | pets.view |
| [ADM-PET-002](#adm-pet-002) | ایجاد حیوان (مدیر) | `GET/POST /admin/pets/create` | pets.create |
| [ADM-PET-003](#adm-pet-003) | پروفایل حیوان (مدیر) | `GET /admin/pets/{id}` | pets.view (+pets.edit/manage_insurance/view_medical) |
| [ADM-PET-004](#adm-pet-004) | ویرایش حیوان (مدیر) | `GET/PUT /admin/pets/{id}/edit` | pets.edit |
| [ADM-PET-005](#adm-pet-005) | شناسنامه و بیمه حیوان | `GET/POST /admin/pets/{id}/identity-insurance` | pets.manage_insurance |
| [ADM-PET-006](#adm-pet-006) | مدیریت انواع/گونه/نژاد | `GET/POST /admin/pet-taxonomy` | pets.configure_taxonomy |
| [ADM-DOC-001](#adm-doc-001) | فهرست پزشکان | `GET /admin/doctors` | doctors.view |
| [ADM-DOC-002](#adm-doc-002) | ایجاد پزشک | `GET/POST /admin/doctors/create` | doctors.create |
| [ADM-DOC-003](#adm-doc-003) | پروفایل پزشک (مدیر) | `GET /admin/doctors/{id}` | doctors.view |
| [ADM-DOC-004](#adm-doc-004) | ویرایش پزشک | `GET/PUT /admin/doctors/{id}/edit` | doctors.edit |
| [ADM-DOC-005](#adm-doc-005) | برنامه کاری پزشک (مدیر) | `GET/POST /admin/doctors/{id}/schedule` | doctors.configure_schedule |
| [ADM-DOC-006](#adm-doc-006) | مرخصی‌های پزشک (مدیر) | `GET/POST /admin/doctors/{id}/leaves` | doctors.configure_schedule |
| [ADM-SCHED-001](#adm-sched-001) | ساعات کاری کلینیک | `GET/POST /admin/clinic-schedule` | clinic_schedules.configure |
| [ADM-SCHED-002](#adm-sched-002) | تعطیلات و استثناها | `GET/POST /admin/holidays` | holidays.configure |
| [ADM-CAL-001](#adm-cal-001) | تقویم تجمیعی و پزشکان | `GET /admin/calendar?doctor=all|{id}&view=day|week|month` | calendar.view_all |
| [ADM-BOOK-001](#adm-book-001) | فهرست نوبت‌ها (مدیر) | `GET /admin/appointments` | appointments.view |
| [ADM-BOOK-002](#adm-book-002) | جزئیات نوبت (مدیر) | `GET /admin/appointments/{id}` | appointments.view (+approve/cancel/no_show) |
| [ADM-BOOK-003](#adm-book-003) | ثبت نوبت (مدیر) | `GET/POST /admin/appointments/create` | appointments.create |
| [ADM-BOOK-004](#adm-book-004) | رزرو دوره‌ای (مدیر/پزشک/مشتری) | `GET/POST /admin/recurring-appointments (و مسیرهای نقش‌محور)` | appointments.recurring |
| [ADM-MED-001](#adm-med-001) | جست‌وجوی پرونده‌های پزشکی | `GET /admin/medical-records` | medical_records.view |
| [ADM-MED-002](#adm-med-002) | پرونده پزشکی حیوان (مدیر) | `GET /admin/pets/{id}/medical-record` | medical_records.view (+medical_entries.create) |
| [ADM-MED-003](#adm-med-003) | ثبت ویزیت مستقیم (مدیر) | `GET/POST /admin/visits/create` | visits.create |
| [ADM-MON-001](#adm-mon-001) | مانیتورینگ و لاگ‌ها | `GET /admin/monitoring` | monitoring.view |
| [ADM-MON-002](#adm-mon-002) | جزئیات لاگ | `GET /admin/monitoring/{id}` | monitoring.view |
| [ADM-REP-001](#adm-rep-001) | فهرست گزارش‌ها | `GET /admin/reports` | reports.view |
| [ADM-REP-002](#adm-rep-002) | گزارش استاندارد | `GET /admin/reports/{key}` | reports.view |
| [ADM-REP-003](#adm-rep-003) | خروجی گزارش | `GET /admin/reports/{key}/export?format=csv|xlsx|pdf|print` | reports.export |
| [ADM-SET-001](#adm-set-001) | تنظیمات (صفحه اصلی) | `GET /admin/settings` | settings.view |
| [ADM-SET-002](#adm-set-002) | ویرایش دسته تنظیمات | `GET/POST /admin/settings/{group}` | settings.edit |
| [ADM-SET-003](#adm-set-003) | White Label / برند | `GET/POST /admin/settings/white-label` | branding.configure |
| [ADM-BAK-001](#adm-bak-001) | فهرست و تاریخچه بکاپ | `GET /admin/backups` | backup.view |
| [ADM-BAK-002](#adm-bak-002) | اجرای بکاپ دستی | `POST /admin/backups/run` | backup.run |
| [ADM-BAK-003](#adm-bak-003) | بازیابی بکاپ | `GET/POST /admin/backups/{id}/restore` | backup.restore |
| [ADM-BAK-004](#adm-bak-004) | اتصال پیام‌رسان (Integration) | `GET/POST /admin/settings/integration` | backup.configure |
| [ADM-PROF-001](#adm-prof-001) | پروفایل کاربر جاری (مدیر) | `GET/PUT /admin/profile` | واردشده |
| [ADM-LOGOUT](#adm-logout) | خروج (مدیر) | `POST /logout` | واردشده |
| [ADM-ERR-403](#adm-err-403) | عدم دسترسی (مدیر) | `GET /403` | — |

## مشخصات کامل صفحات (Page Specs)

### ADM-DASH-001 — داشبورد مدیریت

| Field | Value |
|---|---|
| **Page ID** | ADM-DASH-001 |
| **Page Name** | داشبورد مدیریت |
| **Purpose** | نمایش شاخص‌های واقعی عملکرد کلینیک با فیلتر زمانی و نمودارها |
| **Target Role** | Admin |
| **Route** | GET /admin/dashboard |
| **Layout** | admin + Sidebar/Topbar |
| **Components** | 7 Filter chips (today/yesterday/week/month/3mo/year/custom) + Date range picker؛ 8+ Stat Card؛ Chart line (روند مراجعات)؛ Chart donut (نوع حیوان)؛ Chart bar (پزشکان برتر)؛ جدول عملکرد پزشکان؛ Skeleton/Empty/Error |
| **User Flow** | UF-08 settings not needed؛ ورود → انتخاب بازه → مشاهده شاخص‌ها → کلیک شاخص → صفحه جزئیات/گزارش |
| **Data Source** | DashboardService::summary(range) از appointments, visits, customers, pets, doctor_profiles |
| **Required Permissions** | dashboard.view |
| **Actions** | تغییر فیلتر بازه، انتخاب بازه سفارشی، رفتن به گزارش/تقویم، refresh |
| **Validation Rules** | range فقط از مقادیر مجاز؛ بازه سفارشی: start ≤ end و حداکثر ۲ سال |
| **Loading State** | Skeleton کارت‌ها و نمودارها (بدون پرش چیدمان) |
| **Empty State** | «هنوز داده‌ای برای این بازه ثبت نشده» + دکمه تغییر بازه/رفتن به ثبت نوبت |
| **Error State** | Alert خطای اتصال + دکمه تلاش مجدد؛ خطای مجوز → صفحه 403 |
| **Responsive Behavior** | کارت‌ها 1/2/4 ستونه؛ نمودارها ۲۲۰px موبایل/۳۲۰px دسکتاپ؛ فیلترها Drawer موبایل |
| **Acceptance Criteria** | اعداد دقیقاً برابر Query مرجع برای بازه؛ تفکیک رزرو از مراجعه؛ هیچ داده Mock؛ هفت شاخص زمانی کار کند |
| **UI Test Cases** | TEST-DASH-006 (اعمال فیلتر)، TEST-DASH-007 (Empty/Skeleton)، TEST-DASH-001..005 پشتوانه محاسبه |

### ADM-CUST-001 — فهرست مشتریان

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-001 |
| **Page Name** | فهرست مشتریان |
| **Purpose** | جست‌وجو، فیلتر و مدیریت مشتریان |
| **Target Role** | Admin |
| **Route** | GET /admin/customers |
| **Layout** | admin |
| **Components** | Filter bar (جست‌وجوی نام/موبایل/کد، وضعیت، پزشک، بازه عضویت)؛ Data table با ستون‌ها (کد، نام، موبایل، پزشک، تعداد حیوان، وضعیت، اقدام)؛ Pagination؛ Empty/No-results |
| **User Flow** | UF-10 مشابه؛ فهرست → فیلتر → انتخاب مشتری → پروفایل؛ یا ایجاد مشتری |
| **Data Source** | CustomerRepository جست‌وجو/فیلتر با Scope کامل (Admin) و صفحه‌بندی |
| **Required Permissions** | customers.view |
| **Actions** | جست‌وجو/فیلتر/پاک‌سازی فیلتر، مرتب‌سازی، رفتن به ایجاد، مشاهده پروفایل، بایگانی (با مجوز) |
| **Validation Rules** | طول جست‌وجو ≤ 100؛ فیلترهای تاریخ شمسی → میلادی |
| **Loading State** | Skeleton ردیف‌های جدول |
| **Empty State** | «هنوز مشتری‌ای ثبت نشده» + دکمه «افزودن مشتری» |
| **Error State** | Alert خطا + Retry؛ 403 برای بدون مجوز |
| **Responsive Behavior** | جدول → کارت در موبایل؛ فیلترها در Drawer؛ Pagination فشرده |
| **Acceptance Criteria** | جست‌وجو با نام/موبایل/کد نتیجه صحیح؛ فیلتر ترکیبی؛ صفحه‌بندی؛ مشتری بایگانی‌شده فقط با فیلتر |
| **UI Test Cases** | TEST-CUST-006 (جست‌وجو)، TEST-CUST-008 (Empty/خطا) |

### ADM-CUST-002 — ایجاد مشتری

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-002 |
| **Page Name** | ایجاد مشتری |
| **Purpose** | ثبت مشتری جدید با کد یکتا |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/customers/create |
| **Layout** | admin |
| **Components** | Form card با بخش‌های اطلاعات هویتی/تماس/توضیحات؛ دکمه ذخیره/انصراف؛ خطاهای فیلد |
| **User Flow** | فهرست → افزودن مشتری → فرم → ذخیره → پروفایل |
| **Data Source** | CustomerService::create؛ تولید customer_code |
| **Required Permissions** | customers.create |
| **Actions** | ذخیره، انصراف، بازنشانی |
| **Validation Rules** | نام ≥ 2 کاراکتر؛ موبایل ۱۱ رقمی 09xxxxxxxxx؛ ایمیل معتبر (اختیاری)؛ موبایل غیرتکراری در غیربایگانی‌ها |
| **Loading State** | Spinner دکمه + غیرفعال‌سازی |
| **Empty State** | — |
| **Error State** | خطای فیلد فارسی کنار هر فیلد + خلاصه بالای فرم |
| **Responsive Behavior** | یک‌ستونه موبایل، دوستونه دسکتاپ؛ دکمه‌ها Sticky پایین در موبایل |
| **Acceptance Criteria** | ثبت موفق → پروفایل + Toast؛ خطای موبایل تکراری بدون ثبت؛ CSRF فعال |
| **UI Test Cases** | TEST-CUST-007 (ایجاد از فرم)، TEST-CUST-008 (خطای اعتبارسنجی) |

### ADM-CUST-003 — پروفایل مشتری

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-003 |
| **Page Name** | پروفایل مشتری |
| **Purpose** | نمای کامل مشتری با حیوانات، نوبت‌ها و تاریخچه |
| **Target Role** | Admin |
| **Route** | GET /admin/customers/{id} |
| **Layout** | admin |
| **Components** | Header (نام، کد، وضعیت badge، پزشک فعلی)؛ Tabs: اطلاعات تماس، حیوانات، نوبت‌ها، تاریخچه تغییرات؛ دکمه‌های ویرایش/بایگانی/اختصاص پزشک؛ Timeline تاریخچه |
| **User Flow** | فهرست → پروفایل → انتخاب Tab → اکشن‌های مربوط |
| **Data Source** | customers، pets، appointments، customer_history، doctor_assignments |
| **Required Permissions** | customers.view (+ customers.edit/archive/assign_doctor برای اکشن‌ها) |
| **Actions** | ویرایش، بایگانی/بازفعال‌سازی، اختصاص/تغییر پزشک، رفتن به حیوان/نوبت، ثبت توضیح مدیریتی |
| **Validation Rules** | — |
| **Loading State** | Skeleton هدر و Tabs |
| **Empty State** | «این مشتری هنوز حیوان یا نوبتی ندارد» در هر Tab |
| **Error State** | 404 برای شناسه ناموجود؛ Alert خطا در تاریخچه |
| **Responsive Behavior** | Tabs اسکرول افقی؛ کارت‌های حیوان ۱ ستونه؛ هدر عمودی موبایل |
| **Acceptance Criteria** | همه داده‌های مشتری با صفحه‌بندی/Scope صحیح؛ تاریخچه تغییرات با before/after؛ دکمه‌های غیرمجاز پنهان/غیرفعال |
| **UI Test Cases** | TEST-CUST-004 (تاریخچه)، TEST-CUST-009 (اختصاص پزشک) |

### ADM-CUST-004 — ویرایش مشتری

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-004 |
| **Page Name** | ویرایش مشتری |
| **Purpose** | به‌روزرسانی اطلاعات مشتری با ثبت تاریخچه |
| **Target Role** | Admin |
| **Route** | GET/PUT /admin/customers/{id}/edit |
| **Layout** | admin |
| **Components** | فرم پیش‌پرشده؛ دکمه ذخیره/انصراف |
| **User Flow** | پروفایل → ویرایش → ذخیره → پروفایل با Toast |
| **Data Source** | CustomerService::update + customer_history |
| **Required Permissions** | customers.edit |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | مانند ایجاد؛ بررسی عدم تغییر customer_code |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد + عدم ذخیره در خطا |
| **Responsive Behavior** | مشابه فرم ایجاد |
| **Acceptance Criteria** | فقط فیلدهای تغییر یافته در تاریخچه ثبت شوند؛ کد مشتری تغییرناپذیر |
| **UI Test Cases** | TEST-CUST-004 |

### ADM-CUST-005 — بایگانی / بازفعال‌سازی مشتری

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-005 |
| **Page Name** | بایگانی / بازفعال‌سازی مشتری |
| **Purpose** | بایگانی نرم یا بازگرداندن مشتری |
| **Target Role** | Admin |
| **Route** | POST /admin/customers/{id}/archive |
| **Layout** | admin (Modal تأیید) |
| **Components** | Modal تأیید با توضیح اثر؛ Alert نتیجه |
| **User Flow** | پروفایل → بایگانی → Modal → تأیید → بازگشت به پروفایل با وضعیت جدید |
| **Data Source** | CustomerService::archive/restore |
| **Required Permissions** | customers.archive |
| **Actions** | تأیید بایگانی، انصراف |
| **Validation Rules** | CSRF؛ وجود مشتری |
| **Loading State** | Spinner در Modal |
| **Empty State** | — |
| **Error State** | خطای دامنه (مثلاً مشتری دارای نوبت آینده فعال) با پیام فارسی و راهنما |
| **Responsive Behavior** | Modal تمام‌صفحه موبایل |
| **Acceptance Criteria** | وضعیت archived و آزادسازی موبایل برای مشتری جدید؛ رکورد حذف نمی‌شود؛ Audit ثبت |
| **UI Test Cases** | TEST-CUST-005 |

### ADM-CUST-006 — اختصاص پزشک به مشتری

| Field | Value |
|---|---|
| **Page ID** | ADM-CUST-006 |
| **Page Name** | اختصاص پزشک به مشتری |
| **Purpose** | تعیین/تغییر پزشک اصلی مشتری |
| **Target Role** | Admin |
| **Route** | POST /admin/customers/{id}/assign-doctor |
| **Layout** | admin (Modal) |
| **Components** | Modal انتخاب پزشک (فقط فعال‌ها) + یادداشت دلیل؛ نمایش تاریخچه اختصاص در Tab |
| **User Flow** | پروفایل → «اختصاص پزشک» → انتخاب → تأیید |
| **Data Source** | DoctorAssignmentService::assign؛ doctor_assignments |
| **Required Permissions** | customers.assign_doctor |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | پزشک باید Active باشد؛ حداکثر یک پزشک اصلی فعال |
| **Loading State** | Spinner |
| **Empty State** | «هنوز پزشکی اختصاص نیافته» |
| **Error State** | خطای دامنه/اعتبارسنجی فارسی |
| **Responsive Behavior** | Modal تمام‌صفحه موبایل |
| **Acceptance Criteria** | بستن انتساب قبلی و ایجاد انتساب جدید؛ تاریخچه کامل؛ دسترسی‌ها مطابق BR-05 |
| **UI Test Cases** | TEST-CUST-009، TEST-CUST-010 |

### ADM-PET-001 — فهرست حیوانات

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-001 |
| **Page Name** | فهرست حیوانات |
| **Purpose** | مشاهده و فیلتر همه حیوانات با وضعیت ویزیت |
| **Target Role** | Admin |
| **Route** | GET /admin/pets |
| **Layout** | admin |
| **Components** | Filter bar (نوع، وضعیت ویزیت، مشتری، پزشک، جست‌وجوی نام)؛ Table/Card hybrid؛ Badge وضعیت (آیکون+متن)؛ Pagination |
| **User Flow** | فهرست → فیلتر → پروفایل حیوان |
| **Data Source** | pets با JOIN taxonomy/customers |
| **Required Permissions** | pets.view |
| **Actions** | جست‌وجو/فیلتر، مرتب‌سازی، رفتن به ایجاد/پروفایل/بایگانی |
| **Validation Rules** | فیلترها معتبرسازی می‌شوند |
| **Loading State** | Skeleton |
| **Empty State** | «هنوز حیوانی ثبت نشده» + CTA |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | جدول→کارت موبایل؛ فیلتر Drawer |
| **Acceptance Criteria** | وضعیت ویزیت با Badge+آیکون+متن؛ فیلتر نوع/وضعیت/مشتری دقیق |
| **UI Test Cases** | TEST-PET-011 |

### ADM-PET-002 — ایجاد حیوان (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-002 |
| **Page Name** | ایجاد حیوان (مدیر) |
| **Purpose** | ثبت حیوان برای مشتری با طبقه‌بندی وابسته |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/pets/create |
| **Layout** | admin |
| **Components** | فرم بخش‌بندی‌شده (مالک، مشخصات پایه، طبقه‌بندی، سلامت، تصویر)؛ Select وابسته نوع→گونه→نژاد؛ DatePicker شمسی؛ Upload با پیش‌نمایش |
| **User Flow** | فهرست → ایجاد → انتخاب مشتری → تکمیل فرم → ذخیره → پروفایل |
| **Data Source** | PetService::create؛ TaxonomyService؛ UploadService |
| **Required Permissions** | pets.create |
| **Actions** | ذخیره، انصراف، آپلود/حذف تصویر |
| **Validation Rules** | مشتری موجود؛ نوع/گونه/نژاد سازگار؛ تولد ≤ امروز؛ وزن 0.01..500؛ تصویر معتبر |
| **Loading State** | Spinner + وضعیت آپلود |
| **Empty State** | — |
| **Error State** | خطای فیلد فارسی؛ خطای تصویر |
| **Responsive Behavior** | یک‌ستونه موبایل، دوستونه دسکتاپ |
| **Acceptance Criteria** | ثبت موفق با وضعیت unvisited؛ انتخاب وابسته درست؛ اعتبارسنجی سمت سرور |
| **UI Test Cases** | TEST-PET-010 |

### ADM-PET-003 — پروفایل حیوان (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-003 |
| **Page Name** | پروفایل حیوان (مدیر) |
| **Purpose** | نمای کامل حیوان با وضعیت ویزیت، سوابق و دسترسی‌ها |
| **Target Role** | Admin |
| **Route** | GET /admin/pets/{id} |
| **Layout** | admin |
| **Components** | Header (تصویر، نام، کد، Badge وضعیت، نوع/نژاد، سن محاسبه‌شده)؛ Tabs: اطلاعات، شناسنامه/بیمه، پرونده پزشکی، نوبت‌ها؛ لینک به ویزیت |
| **User Flow** | فهرست → پروفایل → Tabs |
| **Data Source** | pets، pet_insurances، pet_identities، medical_records، appointments |
| **Required Permissions** | pets.view (+pets.edit/manage_insurance/view_medical) |
| **Actions** | ویرایش، مدیریت شناسنامه/بیمه، مشاهده پرونده، رزرو نوبت، بایگانی |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «سابقه‌ای ثبت نشده» در هر Tab |
| **Error State** | 404 برای شناسه ناموجود |
| **Responsive Behavior** | Tabs اسکرول؛ هدر عمودی موبایل |
| **Acceptance Criteria** | سن محاسبه‌شده؛ وضعیت ویزیت با نشانه‌های غیررنگی؛ دسترسی به پرونده پزشکی |
| **UI Test Cases** | TEST-PET-005، TEST-PET-011 |

### ADM-PET-004 — ویرایش حیوان (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-004 |
| **Page Name** | ویرایش حیوان (مدیر) |
| **Purpose** | به‌روزرسانی اطلاعات حیوان |
| **Target Role** | Admin |
| **Route** | GET/PUT /admin/pets/{id}/edit |
| **Layout** | admin |
| **Components** | فرم پیش‌پرشده مشابه ایجاد |
| **User Flow** | پروفایل → ویرایش → ذخیره → پروفایل |
| **Data Source** | PetService::update |
| **Required Permissions** | pets.edit |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | مانند ایجاد |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | مشابه ایجاد |
| **Acceptance Criteria** | ویرایش بدون تغییر visit_status؛ اعتبارسنجی سرور |
| **UI Test Cases** | TEST-PET-010 (تعمیم) |

### ADM-PET-005 — شناسنامه و بیمه حیوان

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-005 |
| **Page Name** | شناسنامه و بیمه حیوان |
| **Purpose** | ثبت/ویرایش شناسنامه و بیمه‌نامه‌ها با وضعیت اعتبار |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/pets/{id}/identity-insurance |
| **Layout** | admin |
| **Components** | بخش شناسنامه (شماره، تاریخ صدور، مدرک)؛ فهرست بیمه‌نامه‌ها با Badge وضعیت (فعال/نزدیک انقضا/منقضی)؛ فرم افزودن بیمه؛ آپلود مدرک |
| **User Flow** | پروفایل حیوان → Tab شناسنامه/بیمه → ثبت/ویرایش |
| **Data Source** | pet_identities، pet_insurances، InsuranceService::status |
| **Required Permissions** | pets.manage_insurance |
| **Actions** | ذخیره شناسنامه، افزودن/ویرایش بیمه، آپلود مدرک |
| **Validation Rules** | شماره بیمه و شرکت الزامی؛ end_date ≥ start_date؛ تاریخ صدور معتبر |
| **Loading State** | Spinner |
| **Empty State** | «بیمه‌نامه‌ای ثبت نشده» |
| **Error State** | خطای فیلد؛ خطای آپلود |
| **Responsive Behavior** | کارت بیمه ۱ ستونه موبایل |
| **Acceptance Criteria** | وضعیت اعتبار خودکار محاسبه و نمایش داده شود؛ تاریخ‌ها معتبر |
| **UI Test Cases** | TEST-PET-014..016 |

### ADM-PET-006 — مدیریت انواع/گونه/نژاد

| Field | Value |
|---|---|
| **Page ID** | ADM-PET-006 |
| **Page Name** | مدیریت انواع/گونه/نژاد |
| **Purpose** | CRUD فهرست‌های قابل تنظیم حیوانات |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/pet-taxonomy |
| **Layout** | admin |
| **Components** | سه ستون/بخش (انواع، گونه‌ها، نژادها) با Add/Edit/Deactivate؛ جست‌وجو |
| **User Flow** | تنظیمات/منو → Taxonomy → انتخاب نوع → گونه → نژاد |
| **Data Source** | pet_types، species، breeds |
| **Required Permissions** | pets.configure_taxonomy |
| **Actions** | افزودن، ویرایش نام، فعال/غیرفعال‌سازی |
| **Validation Rules** | نام یکتا در سطح؛ عدم حذف دارای ارجاع (فقط غیرفعال) |
| **Loading State** | Skeleton |
| **Empty State** | «موردی ثبت نشده» + افزودن |
| **Error State** | خطای یکتایی/ارجاع با پیام فارسی |
| **Responsive Behavior** | ستون‌ها به Tabs در موبایل |
| **Acceptance Criteria** | CRUD کامل؛ حذف دارای ارجاع مسدود و پیشنهاد غیرفعال‌سازی |
| **UI Test Cases** | TEST-PET-003، TEST-PET-004 |

### ADM-DOC-001 — فهرست پزشکان

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-001 |
| **Page Name** | فهرست پزشکان |
| **Purpose** | مشاهده و مدیریت پزشکان |
| **Target Role** | Admin |
| **Route** | GET /admin/doctors |
| **Layout** | admin |
| **Components** | Table (نام، تخصص، موبایل، وضعیت، تعداد نوبت امروز/هفته، اقدام)؛ جست‌وجو؛ فیلتر وضعیت؛ Badge فعال/غیرفعال |
| **User Flow** | فهرست → پروفایل/ویرایش/برنامه کاری |
| **Data Source** | doctor_profiles JOIN users + شمارش نوبت‌ها |
| **Required Permissions** | doctors.view |
| **Actions** | جست‌وجو، ایجاد، ویرایش، غیرفعال‌سازی، رفتن به برنامه کاری |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «هنوز پزشکی ثبت نشده» + CTA |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | جدول→کارت موبایل |
| **Acceptance Criteria** | نمایش صحیح وضعیت و تعداد نوبت؛ دسترسی به اکشن‌ها با مجوز |
| **UI Test Cases** | TEST-DOC-003/004 (تکمیل) |

### ADM-DOC-002 — ایجاد پزشک

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-002 |
| **Page Name** | ایجاد پزشک |
| **Purpose** | ساخت حساب پزشک و پروفایل حرفه‌ای |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/doctors/create |
| **Layout** | admin |
| **Components** | فرم (نام، موبایل، نام کاربری، ایمیل اختیاری، تخصص، شماره پروانه، مدت ویزیت، buffer، بیو)؛ گزینه ارسال/نمایش رمز موقت |
| **User Flow** | فهرست پزشکان → ایجاد → فرم → ذخیره → پروفایل |
| **Data Source** | DoctorService::create (users role=doctor + doctor_profiles) |
| **Required Permissions** | doctors.create |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | موبایل/نام کاربری یکتا؛ مدت ویزیت 5..120؛ buffer 0..60 |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد/یکتایی |
| **Responsive Behavior** | فرم دوستونه دسکتاپ/یک‌ستونه موبایل |
| **Acceptance Criteria** | حساب با نقش doctor و پروفایل ساخته شود؛ must_change_password در صورت رمز موقت |
| **UI Test Cases** | TEST-DOC-003، TEST-DOC-004 |

### ADM-DOC-003 — پروفایل پزشک (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-003 |
| **Page Name** | پروفایل پزشک (مدیر) |
| **Purpose** | نمای کامل پزشک، عملکرد و برنامه |
| **Target Role** | Admin |
| **Route** | GET /admin/doctors/{id} |
| **Layout** | admin |
| **Components** | Header (نام، تخصص، وضعیت، مدت ویزیت/buffer)؛ Tabs: اطلاعات، برنامه کاری، مرخصی‌ها، نوبت‌ها/عملکرد؛ دکمه‌های ویرایش/غیرفعال‌سازی |
| **User Flow** | فهرست → پروفایل → Tabs |
| **Data Source** | doctor_profiles، doctor_schedules، doctor_leaves، appointments |
| **Required Permissions** | doctors.view |
| **Actions** | ویرایش، غیرفعال‌سازی، تنظیم برنامه، مشاهده عملکرد |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «برنامه‌ای تنظیم نشده» |
| **Error State** | 404 |
| **Responsive Behavior** | Tabs اسکرول؛ کارت‌ها ۱ ستونه |
| **Acceptance Criteria** | اطلاعات حرفه‌ای و عملکرد صحیح؛ هشدار غیرفعال‌سازی با نوبت آینده |
| **UI Test Cases** | TEST-DOC-005 |

### ADM-DOC-004 — ویرایش پزشک

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-004 |
| **Page Name** | ویرایش پزشک |
| **Purpose** | ویرایش پروفایل و وضعیت پزشک |
| **Target Role** | Admin |
| **Route** | GET/PUT /admin/doctors/{id}/edit |
| **Layout** | admin |
| **Components** | فرم پیش‌پرشده + سوییچ وضعیت فعالیت |
| **User Flow** | پروفایل → ویرایش → ذخیره |
| **Data Source** | DoctorService::update |
| **Required Permissions** | doctors.edit |
| **Actions** | ذخیره، غیرفعال/فعال‌سازی |
| **Validation Rules** | مانند ایجاد؛ کنترل غیرفعال‌سازی دارای نوبت آینده |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | پیام راهنمای نوبت آینده |
| **Responsive Behavior** | مشابه ایجاد |
| **Acceptance Criteria** | به‌روزرسانی امن؛ عدم از دست رفتن نوبت‌ها |
| **UI Test Cases** | TEST-DOC-005 |

### ADM-DOC-005 — برنامه کاری پزشک (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-005 |
| **Page Name** | برنامه کاری پزشک (مدیر) |
| **Purpose** | تنظیم روزها و ساعات کاری پزشک |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/doctors/{id}/schedule |
| **Layout** | admin |
| **Components** | جدول روزهای هفته با افزودن بازه (start/end)؛ نمایش ساعات کلینیک مرجع؛ دکمه ذخیره؛ اعتبارسنجی inline |
| **User Flow** | پروفایل پزشک → برنامه کاری → تنظیم → ذخیره |
| **Data Source** | DoctorScheduleService؛ clinic_schedules به‌عنوان مرجع |
| **Required Permissions** | doctors.configure_schedule |
| **Actions** | افزودن/حذف بازه، کپی روز، ذخیره |
| **Validation Rules** | start<end؛ درون ساعات کلینیک (رد/برش با پیام)؛ عدم هم‌پوشانی |
| **Loading State** | Spinner |
| **Empty State** | «برنامه‌ای تنظیم نشده» |
| **Error State** | پیام فارسی کنار روز مربوط |
| **Responsive Behavior** | جدول روزها به لیست عمودی موبایل |
| **Acceptance Criteria** | ذخیره صحیح؛ سازگاری با کلینیک؛ اثر فوری در Availability |
| **UI Test Cases** | TEST-SCHED-003/004 |

### ADM-DOC-006 — مرخصی‌های پزشک (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-DOC-006 |
| **Page Name** | مرخصی‌های پزشک (مدیر) |
| **Purpose** | ثبت و مدیریت مرخصی پزشک |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/doctors/{id}/leaves |
| **Layout** | admin |
| **Components** | فهرست مرخصی‌ها (بازه شمسی، دلیل، وضعیت)؛ فرم افزودن با DatePicker/Time؛ دکمه لغو |
| **User Flow** | پروفایل پزشک → مرخصی‌ها → افزودن → ذخیره |
| **Data Source** | DoctorLeaveService؛ doctor_leaves |
| **Required Permissions** | doctors.configure_schedule |
| **Actions** | افزودن، لغو، حذف آینده |
| **Validation Rules** | end ≥ start؛ عدم تداخل مرخصی |
| **Loading State** | Spinner |
| **Empty State** | «مرخصی ثبت نشده» |
| **Error State** | پیام تداخل/اعتبارسنجی |
| **Responsive Behavior** | لیست کارتی موبایل |
| **Acceptance Criteria** | مرخصی در Availability مسدود شود؛ نوبت‌های موجود حذف نشوند |
| **UI Test Cases** | TEST-SCHED-005 |

### ADM-SCHED-001 — ساعات کاری کلینیک

| Field | Value |
|---|---|
| **Page ID** | ADM-SCHED-001 |
| **Page Name** | ساعات کاری کلینیک |
| **Purpose** | تنظیم روزها، شیفت‌ها و بازه‌های کاری کلینیک |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/clinic-schedule |
| **Layout** | admin |
| **Components** | جدول ۷ روز با چند بازه (صبح/عصر)؛ برچسب شیفت؛ ذخیره؛ وضعیت فعال هر روز |
| **User Flow** | منو/تنظیمات → ساعات کاری → ویرایش → ذخیره |
| **Data Source** | ClinicScheduleService؛ clinic_schedules |
| **Required Permissions** | clinic_schedules.configure |
| **Actions** | افزودن بازه، حذف، فعال/غیرفعال روز، ذخیره |
| **Validation Rules** | start<end؛ عدم هم‌پوشانی در یک روز |
| **Loading State** | Spinner |
| **Empty State** | «روز تعطیل» نمایش داده شود |
| **Error State** | خطای هم‌پوشانی کنار روز |
| **Responsive Behavior** | جدول ۷ روزه → لیست عمودی موبایل |
| **Acceptance Criteria** | ذخیره چند شیفت در روز؛ هم‌پوشانی رد؛ Availability بر اساس آن |
| **UI Test Cases** | TEST-SCHED-001/002 |

### ADM-SCHED-002 — تعطیلات و استثناها

| Field | Value |
|---|---|
| **Page ID** | ADM-SCHED-002 |
| **Page Name** | تعطیلات و استثناها |
| **Purpose** | مدیریت تعطیلات رسمی/اختصاصی/اضطراری |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/holidays |
| **Layout** | admin |
| **Components** | جدول تعطیلات (تاریخ شمسی، عنوان، نوع، بسته بودن)؛ فرم افزودن با DatePicker؛ فیلتر سال؛ دکمه حذف/ویرایش |
| **User Flow** | ساعات کاری/منو → تعطیلات → افزودن/ویرایش |
| **Data Source** | HolidayService؛ holidays |
| **Required Permissions** | holidays.configure |
| **Actions** | افزودن، ویرایش، حذف، تغییر is_closed |
| **Validation Rules** | تاریخ یکتا؛ تاریخ معتبر |
| **Loading State** | Skeleton |
| **Empty State** | «تعطیلی ثبت نشده» |
| **Error State** | پیام یکتایی/اعتبارسنجی |
| **Responsive Behavior** | جدول→کارت موبایل |
| **Acceptance Criteria** | تعطیلات در Availability بسته شوند؛ تاریخ شمسی نمایش صحیح |
| **UI Test Cases** | TEST-SCHED-006/007 |

### ADM-CAL-001 — تقویم تجمیعی و پزشکان

| Field | Value |
|---|---|
| **Page ID** | ADM-CAL-001 |
| **Page Name** | تقویم تجمیعی و پزشکان |
| **Purpose** | نمای روز/هفته/ماه نوبت‌ها برای همه یا یک پزشک |
| **Target Role** | Admin |
| **Route** | GET /admin/calendar?doctor=all|{id}&view=day|week|month |
| **Layout** | admin |
| **Components** | Calendar views؛ فیلتر پزشک/وضعیت؛ Legend وضعیت؛ Modal ثبت نوبت؛ Drawer جزئیات نوبت؛ ناوبری شمسی |
| **User Flow** | UF-06 |
| **Data Source** | Booking/CalendarController + AvailabilityEngine + appointments |
| **Required Permissions** | calendar.view_all |
| **Actions** | تغییر نما/تاریخ، انتخاب پزشک، فیلتر وضعیت، ثبت نوبت از اسلات، مشاهده جزئیات |
| **Validation Rules** | پارامترهای تاریخ/پزشک معتبر |
| **Loading State** | Skeleton تقویم |
| **Empty State** | «نوبتی در این بازه نیست» |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | موبایل نمای روز/لیست؛ هفته/ماه فشرده |
| **Acceptance Criteria** | نمایش صحیح نوبت/تعطیل/شیفت؛ وضعیت رنگ+برچسب+آیکون؛ ثبت از تقویم ایمن |
| **UI Test Cases** | TEST-DASH-008، TEST-BOOK-019..021 |

### ADM-BOOK-001 — فهرست نوبت‌ها (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-BOOK-001 |
| **Page Name** | فهرست نوبت‌ها (مدیر) |
| **Purpose** | مدیریت و جست‌وجوی همه نوبت‌ها |
| **Target Role** | Admin |
| **Route** | GET /admin/appointments |
| **Layout** | admin |
| **Components** | Filter bar (بازه شمسی، وضعیت، پزشک، مشتری، حیوان)؛ جدول (کد، مشتری، حیوان، پزشک، زمان شمسی، وضعیت Badge، اقدام)؛ Pagination |
| **User Flow** | فهرست → فیلتر → جزئیات نوبت → اکشن وضعیت |
| **Data Source** | AppointmentRepository با JOIN |
| **Required Permissions** | appointments.view |
| **Actions** | فیلتر، مشاهده، تأیید/لغو/NoShow مطابق مجوز |
| **Validation Rules** | فیلترها معتبر |
| **Loading State** | Skeleton |
| **Empty State** | «نوبتی یافت نشد» |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | جدول→کارت موبایل |
| **Acceptance Criteria** | فیلتر ترکیبی دقیق؛ وضعیت با Badge؛ اکشن‌های مجاز |
| **UI Test Cases** | TEST-BOOK-019 (تقویم/فهرست) |

### ADM-BOOK-002 — جزئیات نوبت (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-BOOK-002 |
| **Page Name** | جزئیات نوبت (مدیر) |
| **Purpose** | مشاهده و مدیریت یک نوبت |
| **Target Role** | Admin |
| **Route** | GET /admin/appointments/{id} |
| **Layout** | admin |
| **Components** | کارت اطلاعات نوبت؛ Timeline تاریخچه وضعیت؛ دکمه‌های اکشن (تأیید، لغو با دلیل، NoShow، تکمیل، ویرایش)؛ لینک پرونده حیوان |
| **User Flow** | فهرست/تقویم → جزئیات → اکشن |
| **Data Source** | appointments، appointment_history، appointment_status |
| **Required Permissions** | appointments.view (+approve/cancel/no_show) |
| **Actions** | تأیید، رد/لغو با دلیل، NoShow، شروع/تکمیل، ویرایش توضیح |
| **Validation Rules** | دلیل الزامی برای لغو/رد؛ انتقال مجاز State Machine |
| **Loading State** | Skeleton |
| **Empty State** | — |
| **Error State** | پیام انتقال نامعتبر/403 |
| **Responsive Behavior** | کارت تک‌ستونه موبایل |
| **Acceptance Criteria** | همه انتقال‌های مجاز؛ تاریخچه ثبت؛ ظرفیت آزاد در لغو |
| **UI Test Cases** | TEST-BOOK-003..005 |

### ADM-BOOK-003 — ثبت نوبت (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-BOOK-003 |
| **Page Name** | ثبت نوبت (مدیر) |
| **Purpose** | ثبت نوبت برای هر مشتری/حیوان/پزشک |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/appointments/create |
| **Layout** | admin |
| **Components** | فرم: جست‌وجوی مشتری → حیوان، پزشک، تاریخ شمسی، انتخاب اسلات (از سرور)، نوع مراجعه، توضیحات |
| **User Flow** | فرم → انتخاب‌ها → GET اسلات‌ها → ذخیره → جزئیات نوبت |
| **Data Source** | BookingService::createByAdmin؛ AvailabilityEngine |
| **Required Permissions** | appointments.create |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | حیوان متعلق به مشتری؛ پزشک فعال؛ اسلات آزاد (بررسی سرور) |
| **Loading State** | Spinner/بارگذاری اسلات‌ها |
| **Empty State** | «اسلات آزاد نیست» |
| **Error State** | SlotUnavailable / LimitExceeded فارسی |
| **Responsive Behavior** | فرم یک‌ستونه موبایل |
| **Acceptance Criteria** | نوبت Confirmed ساخته شود؛ ثبت‌کننده admin؛ قفل/قید رعایت |
| **UI Test Cases** | TEST-BOOK-011 |

### ADM-BOOK-004 — رزرو دوره‌ای (مدیر/پزشک/مشتری)

| Field | Value |
|---|---|
| **Page ID** | ADM-BOOK-004 |
| **Page Name** | رزرو دوره‌ای (مدیر/پزشک/مشتری) |
| **Purpose** | ساخت و مدیریت مجموعه نوبت‌های دوره‌ای |
| **Target Role** | Admin/Doctor/Customer |
| **Route** | GET/POST /admin/recurring-appointments (و مسیرهای نقش‌محور) |
| **Layout** | admin/doctor/customer |
| **Components** | فرم الگو (حیوان، پزشک، نوع تکرار، بازه/تعداد، ساعت، سیاست برخورد)؛ پیش‌نمایش رخدادها؛ فهرست مجموعه‌ها؛ اکشن‌های مجموعه |
| **User Flow** | فرم → پیش‌نمایش → تأیید → ثبت مجموعه → رخدادها |
| **Data Source** | RecurringBookingService::preview/create |
| **Required Permissions** | appointments.recurring |
| **Actions** | پیش‌نمایش، ثبت، توقف/لغو مجموعه، تغییر رخدادها |
| **Validation Rules** | حداقل end_date یا max_occurrences؛ حداکثر ۲۴ رخداد؛ ساعت معتبر |
| **Loading State** | Spinner پیش‌نمایش |
| **Empty State** | «رخدادی تولید نشد» |
| **Error State** | SlotUnavailable/گزارش رخدادهای ردشده |
| **Responsive Behavior** | فرم و پیش‌نمایش کارتی موبایل |
| **Acceptance Criteria** | رخدادها بر مبنای شمسی؛ عبور از BookingService؛ گزارش برخورد |
| **UI Test Cases** | TEST-REC-001..005 |

### ADM-MED-001 — جست‌وجوی پرونده‌های پزشکی

| Field | Value |
|---|---|
| **Page ID** | ADM-MED-001 |
| **Page Name** | جست‌وجوی پرونده‌های پزشکی |
| **Purpose** | دسترسی مدیر به پرونده‌های حیوانات |
| **Target Role** | Admin |
| **Route** | GET /admin/medical-records |
| **Layout** | admin |
| **Components** | جست‌وجو (کد/نام حیوان، مشتری، پزشک)؛ جدول با آخرین ویزیت/تاریخ؛ لینک پرونده |
| **User Flow** | جست‌وجو → پرونده |
| **Data Source** | medical_records JOIN pets/visits |
| **Required Permissions** | medical_records.view |
| **Actions** | جست‌وجو/فیلتر، مشاهده پرونده |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «پرونده‌ای یافت نشد» |
| **Error State** | Alert |
| **Responsive Behavior** | جدول→کارت |
| **Acceptance Criteria** | جست‌وجو دقیق؛ دسترسی فقط با مجوز |
| **UI Test Cases** | TEST-MED-005 (تعمیم دسترسی) |

### ADM-MED-002 — پرونده پزشکی حیوان (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-MED-002 |
| **Page Name** | پرونده پزشکی حیوان (مدیر) |
| **Purpose** | مشاهده کامل پرونده و تایم‌لاین |
| **Target Role** | Admin |
| **Route** | GET /admin/pets/{id}/medical-record |
| **Layout** | admin |
| **Components** | Timeline رکوردها (آیکون+برچسب نوع)؛ فیلتر نوع/بازه؛ دکمه افزودن رکورد؛ لینک مدارک |
| **User Flow** | پروفایل حیوان/جست‌وجو → پرونده → افزودن رکورد |
| **Data Source** | medical_entries، visits، vaccination_records، pet_documents |
| **Required Permissions** | medical_records.view (+medical_entries.create) |
| **Actions** | افزودن یادداشت/توصیه/واکسن، مشاهده مدرک |
| **Validation Rules** | نوع رکورد معتبر؛ تاریخ تزریق ≤ امروز |
| **Loading State** | Skeleton |
| **Empty State** | «رکوردی ثبت نشده» |
| **Error State** | پیام خطا |
| **Responsive Behavior** | تایم‌لاین تک‌ستونه موبایل |
| **Acceptance Criteria** | append-only؛ رکورد قبلی حفظ؛ ثبت‌کننده/زمان |
| **UI Test Cases** | TEST-MED-005..007 |

### ADM-MED-003 — ثبت ویزیت مستقیم (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-MED-003 |
| **Page Name** | ثبت ویزیت مستقیم (مدیر) |
| **Purpose** | ثبت ویزیت بدون نوبت در صورت مجاز بودن |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/visits/create |
| **Layout** | admin |
| **Components** | فرم انتخاب حیوان/پزشک + فیلدهای ویزیت؛ هشدار «ثبت مستقیم» |
| **User Flow** | فرم → ذخیره → پرونده |
| **Data Source** | VisitService::complete (is_direct=1) |
| **Required Permissions** | visits.create |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | حیوان و پزشک معتبر؛ حداقل یک فیلد بالینی |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | فرم تک‌ستونه موبایل |
| **Acceptance Criteria** | ویزیت مستقیم ثبت و وضعیت حیوان به‌روز؛ audit کامل |
| **UI Test Cases** | TEST-MED-003 (تعمیم) |

### ADM-MON-001 — مانیتورینگ و لاگ‌ها

| Field | Value |
|---|---|
| **Page ID** | ADM-MON-001 |
| **Page Name** | مانیتورینگ و لاگ‌ها |
| **Purpose** | مشاهده و فیلتر همه انواع لاگ |
| **Target Role** | Admin |
| **Route** | GET /admin/monitoring |
| **Layout** | admin |
| **Components** | Tabs نوع (Activity/Auth/Audit/Booking/System/Backup)؛ Filter bar (نقش، ماژول، نوع رویداد، وضعیت، بازه شمسی، جست‌وجو، شناسه رکورد)؛ جدول؛ Pagination؛ Drawer جزئیات |
| **User Flow** | UF-10 |
| **Data Source** | activity_logs، error_logs، backup_logs |
| **Required Permissions** | monitoring.view |
| **Actions** | فیلتر/جست‌وجو، مشاهده جزئیات، خروجی (با monitoring.export) |
| **Validation Rules** | فیلتر تاریخ و صفحه معتبر |
| **Loading State** | Skeleton ردیف‌ها |
| **Empty State** | «لاگی با این فیلترها یافت نشد» |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | جدول→کارت؛ فیلترها Drawer؛ Drawer تمام‌صفحه |
| **Acceptance Criteria** | همه فیلترهای FR-005؛ ماسک اطلاعات حساس؛ صفحه‌بندی |
| **UI Test Cases** | TEST-AUDIT-005..007 |

### ADM-MON-002 — جزئیات لاگ

| Field | Value |
|---|---|
| **Page ID** | ADM-MON-002 |
| **Page Name** | جزئیات لاگ |
| **Purpose** | نمایش کامل یک رکورد لاگ (ماسک‌شده) |
| **Target Role** | Admin |
| **Route** | GET /admin/monitoring/{id} |
| **Layout** | admin (Drawer/صفحه) |
| **Components** | Drawer/صفحه جزئیات با فیلدهای actor/role/module/action/entity/status/ip/meta؛ دکمه بستن |
| **User Flow** | از فهرست → جزئیات |
| **Data Source** | activity_logs (meta ماسک‌شده) |
| **Required Permissions** | monitoring.view |
| **Actions** | بستن، رفتن به موجودیت مرتبط (در صورت وجود) |
| **Validation Rules** | — |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | 404 |
| **Responsive Behavior** | تمام‌صفحه موبایل |
| **Acceptance Criteria** | اطلاعات حساس نمایش داده نشود؛ لینک موجودیت مرتبط معتبر |
| **UI Test Cases** | TEST-AUDIT-004 |

### ADM-REP-001 — فهرست گزارش‌ها

| Field | Value |
|---|---|
| **Page ID** | ADM-REP-001 |
| **Page Name** | فهرست گزارش‌ها |
| **Purpose** | انتخاب گزارش از میان ۱۷ گزارش استاندارد |
| **Target Role** | Admin |
| **Route** | GET /admin/reports |
| **Layout** | admin |
| **Components** | کارت‌های دسته‌بندی‌شده گزارش (مراجعات، رزروها، پزشکان، حیوانات، بیمه، فعالیت، پشتیبان‌گیری) با توضیح و آیکون |
| **User Flow** | منو → گزارش‌ها → انتخاب |
| **Data Source** | ReportRegistry |
| **Required Permissions** | reports.view |
| **Actions** | انتخاب گزارش |
| **Validation Rules** | — |
| **Loading State** | — |
| **Empty State** | — |
| **Error State** | — |
| **Responsive Behavior** | کارت‌ها ۱/۲/۳ ستونه |
| **Acceptance Criteria** | همه ۱۷ گزارش قابل دسترسی؛ دسترسی نقش‌محور |
| **UI Test Cases** | TEST-REP-003 |

### ADM-REP-002 — گزارش استاندارد

| Field | Value |
|---|---|
| **Page ID** | ADM-REP-002 |
| **Page Name** | گزارش استاندارد |
| **Purpose** | نمایش جدول و نمودار گزارش با فیلتر |
| **Target Role** | Admin |
| **Route** | GET /admin/reports/{key} |
| **Layout** | admin |
| **Components** | Filter bar (بازه، فیلترهای اختصاصی گزارش)؛ جدول قابل مرتب‌سازی/صفحه‌بندی؛ نمودار؛ دکمه‌های خروجی CSV/Excel/PDF/چاپ |
| **User Flow** | انتخاب گزارش → فیلتر → مشاهده → خروجی |
| **Data Source** | ReportService::run (Scope نقش) |
| **Required Permissions** | reports.view |
| **Actions** | فیلتر، مرتب‌سازی، صفحه‌بندی، خروجی، چاپ |
| **Validation Rules** | key معتبر؛ فیلترها معتبر؛ مرتب‌سازی allowlist |
| **Loading State** | Skeleton جدول/نمودار |
| **Empty State** | «داده‌ای در این بازه نیست» |
| **Error State** | Alert + Retry؛ 404 برای key نامعتبر |
| **Responsive Behavior** | جدول→کارت؛ نمودار فشرده؛ خروجی‌ها در منوی «...» |
| **Acceptance Criteria** | اعداد صحیح؛ خروجی‌ها فارسی؛ دسترسی Scope؛ Audit خروجی |
| **UI Test Cases** | TEST-REP-004..009 |

### ADM-REP-003 — خروجی گزارش

| Field | Value |
|---|---|
| **Page ID** | ADM-REP-003 |
| **Page Name** | خروجی گزارش |
| **Purpose** | تولید فایل خروجی امن |
| **Target Role** | Admin |
| **Route** | GET /admin/reports/{key}/export?format=csv|xlsx|pdf|print |
| **Layout** | admin (Stream/Page) |
| **Components** | Modal انتخاب فرمت و بازه؛ صفحه چاپ؛ دانلود Stream |
| **User Flow** | گزارش → خروجی → انتخاب فرمت → دانلود/چاپ |
| **Data Source** | CsvExporter/XlsxExporter/PdfExporter |
| **Required Permissions** | reports.export |
| **Actions** | دانلود، چاپ |
| **Validation Rules** | format در allowlist؛ بازه معتبر |
| **Loading State** | Spinner ساخت فایل |
| **Empty State** | — |
| **Error State** | پیام خطا در صورت محدودیت حجم |
| **Responsive Behavior** | — |
| **Acceptance Criteria** | CSV با BOM؛ PDF فارسی معتبر؛ ثبت Audit export |
| **UI Test Cases** | TEST-REP-008..010 |

### ADM-SET-001 — تنظیمات (صفحه اصلی)

| Field | Value |
|---|---|
| **Page ID** | ADM-SET-001 |
| **Page Name** | تنظیمات (صفحه اصلی) |
| **Purpose** | ناوبری به ۱۹ دسته تنظیمات |
| **Target Role** | Admin |
| **Route** | GET /admin/settings |
| **Layout** | admin |
| **Components** | Sidebar/Tabs دسته‌ها؛ کارت توضیح هر دسته؛ نمایش وضعیت |
| **User Flow** | منو → تنظیمات → انتخاب دسته |
| **Data Source** | SettingsRegistry |
| **Required Permissions** | settings.view |
| **Actions** | انتخاب دسته |
| **Validation Rules** | — |
| **Loading State** | — |
| **Empty State** | — |
| **Error State** | — |
| **Responsive Behavior** | منوی دسته‌ها Drawer موبایل |
| **Acceptance Criteria** | همه ۱۹ دسته قابل دسترسی؛ دسترسی فقط Admin |
| **UI Test Cases** | TEST-SET-005 |

### ADM-SET-002 — ویرایش دسته تنظیمات

| Field | Value |
|---|---|
| **Page ID** | ADM-SET-002 |
| **Page Name** | ویرایش دسته تنظیمات |
| **Purpose** | تغییر مقادیر یک دسته با اعتبارسنجی |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/settings/{group} |
| **Layout** | admin |
| **Components** | فرم پویا بر اساس نوع کلیدها (string/int/bool/time/color/enum)؛ توضیح هر کلید؛ ذخیره/بازنشانی؛ نمایش مقادیر حساس ماسک‌شده |
| **User Flow** | تنظیمات → دسته → تغییر → ذخیره → Toast |
| **Data Source** | SettingsService::setMany |
| **Required Permissions** | settings.edit |
| **Actions** | ذخیره، بازنشانی پیش‌فرض |
| **Validation Rules** | نوع/محدوده هر کلید؛ کلید ناشناخته رد |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد فارسی |
| **Responsive Behavior** | فرم تک‌ستونه موبایل |
| **Acceptance Criteria** | ذخیره + Audit + ابطال کش؛ اعتبارسنجی سرور |
| **UI Test Cases** | TEST-SET-004..006 |

### ADM-SET-003 — White Label / برند

| Field | Value |
|---|---|
| **Page ID** | ADM-SET-003 |
| **Page Name** | White Label / برند |
| **Purpose** | شخصی‌سازی نام، لوگو، رنگ‌ها و ظاهر |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/settings/white-label |
| **Layout** | admin |
| **Components** | فرم نام سامانه/مجموعه، آپلود لوگو/favicon/تصویر ورود با پیش‌نمایش، انتخاب رنگ اصلی/ثانویه، متن Footer، اطلاعات تماس؛ پیش‌نمایش زنده |
| **User Flow** | تنظیمات → White Label → تغییر → پیش‌نمایش → ذخیره |
| **Data Source** | Branding؛ Settings group=white_label؛ uploaded_files |
| **Required Permissions** | branding.configure |
| **Actions** | آپلود/حذف تصویر، انتخاب رنگ، ذخیره |
| **Validation Rules** | HEX معتبر؛ فایل تصویری معتبر و زیر حد حجم؛ متن محدود |
| **Loading State** | Spinner آپلود |
| **Empty State** | — |
| **Error State** | خطای فایل/رنگ |
| **Responsive Behavior** | پیش‌نمایش زیر فرم در موبایل |
| **Acceptance Criteria** | اعمال یکپارچه در همه Layoutها/عنوان/ورود؛ آپلود امن |
| **UI Test Cases** | TEST-SET-007..009 |

### ADM-BAK-001 — فهرست و تاریخچه بکاپ

| Field | Value |
|---|---|
| **Page ID** | ADM-BAK-001 |
| **Page Name** | فهرست و تاریخچه بکاپ |
| **Purpose** | مشاهده بکاپ‌ها، وضعیت و سلامت |
| **Target Role** | Admin |
| **Route** | GET /admin/backups |
| **Layout** | admin |
| **Components** | CTA «بکاپ دستی»؛ جدول (نوع، وضعیت، حجم، زمان شمسی، سلامت/checksum، اقدام‌ها: دانلود/بازیابی/حذف)؛ سیاست نگهداری خلاصه |
| **User Flow** | منو → پشتیبان‌گیری → مشاهده/اجرا/بازیابی |
| **Data Source** | backup_records، backup_logs |
| **Required Permissions** | backup.view |
| **Actions** | اجرای بکاپ، دانلود، رفتن به بازیابی، حذف منطقی |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «هنوز بکاپی گرفته نشده» + CTA |
| **Error State** | Alert |
| **Responsive Behavior** | جدول→کارت موبایل |
| **Acceptance Criteria** | نمایش وضعیت/حجم/سلامت؛ دسترسی به بازیابی با مجوز |
| **UI Test Cases** | TEST-BACKUP-001/002 |

### ADM-BAK-002 — اجرای بکاپ دستی

| Field | Value |
|---|---|
| **Page ID** | ADM-BAK-002 |
| **Page Name** | اجرای بکاپ دستی |
| **Purpose** | ساخت بکاپ با انتخاب بخش‌ها |
| **Target Role** | Admin |
| **Route** | POST /admin/backups/run |
| **Layout** | admin (Modal) |
| **Components** | Modal انتخاب بخش‌ها (Database/Files/Images/Documents/Settings)؛ نوار پیشرفت/وضعیت؛ پیام نتیجه |
| **User Flow** | فهرست بکاپ → اجرای بکاپ → انتخاب → شروع → نتیجه |
| **Data Source** | BackupService::run |
| **Required Permissions** | backup.run |
| **Actions** | شروع، انصراف |
| **Validation Rules** | حداقل یک بخش انتخاب شود |
| **Loading State** | وضعیت running + spinner |
| **Empty State** | — |
| **Error State** | پیام خطا + ثبت backup_logs failed |
| **Responsive Behavior** | Modal تمام‌صفحه موبایل |
| **Acceptance Criteria** | فایل سالم با checksum؛ قفل اجرای هم‌زمان؛ ثبت رکورد |
| **UI Test Cases** | TEST-BACKUP-001/002 |

### ADM-BAK-003 — بازیابی بکاپ

| Field | Value |
|---|---|
| **Page ID** | ADM-BAK-003 |
| **Page Name** | بازیابی بکاپ |
| **Purpose** | بازگرداندن داده از بکاپ با تأیید صریح |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/backups/{id}/restore |
| **Layout** | admin |
| **Components** | صفحه/Modal هشدار با فیلد تأیید (تایپ نام مجموعه)؛ توضیح بکاپ ایمنی خودکار؛ گزارش نتیجه |
| **User Flow** | فهرست بکاپ → بازیابی → تأیید → اجرا → گزارش |
| **Data Source** | RestoreService::restore |
| **Required Permissions** | backup.restore |
| **Actions** | تأیید و اجرا، انصراف |
| **Validation Rules** | تأیید صریح؛ checksum سالم |
| **Loading State** | وضعیت اجرا |
| **Empty State** | — |
| **Error State** | پیام خطا با حفظ امکان بازگشت |
| **Responsive Behavior** | تمام‌صفحه موبایل |
| **Acceptance Criteria** | بکاپ ایمنی قبل از بازیابی؛ بازگردانی کامل؛ Audit |
| **UI Test Cases** | TEST-BACKUP-003..005 |

### ADM-BAK-004 — اتصال پیام‌رسان (Integration)

| Field | Value |
|---|---|
| **Page ID** | ADM-BAK-004 |
| **Page Name** | اتصال پیام‌رسان (Integration) |
| **Purpose** | تنظیم Telegram/Bale برای ارسال بکاپ رمزگذاری‌شده |
| **Target Role** | Admin |
| **Route** | GET/POST /admin/settings/integration |
| **Layout** | admin |
| **Components** | فرم provider (تلگرام/بله)، توکن (ماسک)، chat_id، فعال‌سازی ارسال خودکار، زمان‌بندی؛ دکمه «تست اتصال»؛ وضعیت آخرین ارسال |
| **User Flow** | تنظیمات → Integration → ورود اطلاعات → تست → ذخیره |
| **Data Source** | Settings group=integration؛ MessengerSender؛ backup_logs |
| **Required Permissions** | backup.configure |
| **Actions** | ذخیره، تست اتصال، فعال/غیرفعال |
| **Validation Rules** | الگوی توکن Bot؛ chat_id معتبر |
| **Loading State** | Spinner تست اتصال |
| **Empty State** | — |
| **Error State** | پیام فارسی با علت (بدون افشای توکن) |
| **Responsive Behavior** | فرم تک‌ستونه موبایل |
| **Acceptance Criteria** | توکن ماسک‌شده؛ ارسال آزمایشی؛ ثبت وضعیت؛ شکست ارسال نسخه محلی را از بین نبرد |
| **UI Test Cases** | TEST-BACKUP-010/011 |

### ADM-PROF-001 — پروفایل کاربر جاری (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-PROF-001 |
| **Page Name** | پروفایل کاربر جاری (مدیر) |
| **Purpose** | مشاهده/ویرایش اطلاعات حساب و تغییر رمز |
| **Target Role** | Admin |
| **Route** | GET/PUT /admin/profile |
| **Layout** | admin |
| **Components** | فرم نام/موبایل/ایمیل؛ بخش تغییر رمز (رمز فعلی/جدید/تکرار)؛ نمایش آخرین ورود |
| **User Flow** | منوی کاربر → پروفایل → ذخیره |
| **Data Source** | users |
| **Required Permissions** | واردشده |
| **Actions** | ذخیره اطلاعات، تغییر رمز |
| **Validation Rules** | رمز جدید ≥ 8 با حرف و عدد؛ تطابق تکرار؛ رمز فعلی صحیح |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | فرم تک‌ستونه موبایل |
| **Acceptance Criteria** | به‌روزرسانی امن و Audit تغییر رمز |
| **UI Test Cases** | TEST-AUTH-002 (تعمیم) |

### ADM-LOGOUT — خروج (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-LOGOUT |
| **Page Name** | خروج (مدیر) |
| **Purpose** | پایان نشست امن |
| **Target Role** | Admin |
| **Route** | POST /logout |
| **Layout** | — |
| **Components** | دکمه خروج در منوی کاربر + CSRF |
| **User Flow** | کلیک خروج → POST → /login |
| **Data Source** | AuthService::logout |
| **Required Permissions** | واردشده |
| **Actions** | خروج |
| **Validation Rules** | CSRF |
| **Loading State** | — |
| **Empty State** | — |
| **Error State** | — |
| **Responsive Behavior** | — |
| **Acceptance Criteria** | تخریب نشست، ثبت auth_logs، هدایت به ورود |
| **UI Test Cases** | TEST-AUTH-004 |

### ADM-ERR-403 — عدم دسترسی (مدیر)

| Field | Value |
|---|---|
| **Page ID** | ADM-ERR-403 |
| **Page Name** | عدم دسترسی (مدیر) |
| **Purpose** | نمایش صفحه Permission Denied |
| **Target Role** | همه |
| **Route** | GET /403 |
| **Layout** | error |
| **Components** | پیام فارسی + آیکون قفل + دکمه بازگشت داشبورد |
| **User Flow** | — |
| **Data Source** | — |
| **Required Permissions** | — |
| **Actions** | بازگشت |
| **Validation Rules** | — |
| **Loading State** | — |
| **Empty State** | — |
| **Error State** | — |
| **Responsive Behavior** | مرکز صفحه |
| **Acceptance Criteria** | ثبت رویداد unauthorized_access |
| **UI Test Cases** | TEST-AUTH-007 |
