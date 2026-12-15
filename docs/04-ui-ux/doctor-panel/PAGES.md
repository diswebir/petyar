# پنل پزشک — مشخصات صفحات (Doctor Panel Page Specs)

> هر صفحه با ۱۸ فیلد قالب Page Spec (بند ۱۴.۴ MASTER_PROMPT) مستند شده است: Page ID، Page Name، Purpose، Target Role، Route، Layout، Components، User Flow، Data Source، Required Permissions، Actions، Validation Rules، Loading State، Empty State، Error State، Responsive Behavior، Acceptance Criteria، UI Test Cases.  
> این مستند پیش از پیاده‌سازی صفحات و مبنای تست‌های UI در فازهای P13/P14/P15/P19 است. طراحی بصری مشترک در `docs/04-ui-ux/DESIGN_SYSTEM.md` و `RESPONSIVE_RULES.md` آمده است.


## فهرست صفحات

| Page ID | Page Name | Route | Permissions |
|---|---|---|---|
| [DOC-DASH-001](#doc-dash-001) | داشبورد پزشک | `GET /doctor/dashboard` | dashboard.view (Scope خود) |
| [DOC-CAL-001](#doc-cal-001) | تقویم اختصاصی پزشک | `GET /doctor/calendar` | calendar.view_own |
| [DOC-APPT-001](#doc-appt-001) | نوبت‌های من | `GET /doctor/appointments` | appointments.view_own |
| [DOC-APPT-002](#doc-appt-002) | جزئیات نوبت (پزشک) | `GET /doctor/appointments/{id}` | appointments.view_own |
| [DOC-APPT-003](#doc-appt-003) | ثبت نوبت سریع (پزشک) | `POST /doctor/appointments` | appointments.create |
| [DOC-VISIT-001](#doc-visit-001) | فرم ثبت ویزیت | `GET/POST /doctor/appointments/{id}/visit` | visits.complete (Scope) |
| [DOC-VISIT-002](#doc-visit-002) | ویرایش/تکمیل ویزیت جاری | `PUT /doctor/visits/{id}` | visits.complete |
| [DOC-PAT-001](#doc-pat-001) | بیماران اختصاصی | `GET /doctor/customers` | customers.view (Scope) |
| [DOC-PAT-002](#doc-pat-002) | پرونده حیوان مجاز (پزشک) | `GET /doctor/customers/{customerId}/pets/{petId}` | medical_records.view (Scope) |
| [DOC-SCHED-001](#doc-sched-001) | برنامه کاری من | `GET/POST /doctor/schedule` | doctors.manage_own_schedule |
| [DOC-SCHED-002](#doc-sched-002) | مرخصی‌های من | `GET/POST /doctor/leaves` | doctors.manage_own_leaves |
| [DOC-REP-001](#doc-rep-001) | گزارش عملکرد من | `GET /doctor/reports` | reports.doctor_self |
| [DOC-PROF-001](#doc-prof-001) | پروفایل من (پزشک) | `GET/PUT /doctor/profile` | doctors.edit_self |
| [DOC-NOTIF-001](#doc-notif-001) | اعلان‌های من | `GET /doctor/notifications` | واردشده |
| [DOC-LOGOUT](#doc-logout) | خروج (پزشک) | `POST /logout` | واردشده |

## مشخصات کامل صفحات (Page Specs)

### DOC-DASH-001 — داشبورد پزشک

| Field | Value |
|---|---|
| **Page ID** | DOC-DASH-001 |
| **Page Name** | داشبورد پزشک |
| **Purpose** | نمای سریع نوبت‌های امروز/هفته و شاخص‌های شخصی |
| **Target Role** | Doctor |
| **Route** | GET /doctor/dashboard |
| **Layout** | doctor |
| **Components** | Stat cards (نوبت امروز، در انتظار تأیید، مراجعات هفته/ماه، بیماران فعال)؛ فهرست نوبت‌های امروز با اکشن سریع؛ دسترسی به تقویم |
| **User Flow** | ورود → داشبورد → نوبت امروز → جزئیات/ویزیت |
| **Data Source** | AppointmentRepository (Scope doctor_id=جاری)، visits |
| **Required Permissions** | dashboard.view (Scope خود) |
| **Actions** | تأیید/رد سریع، باز کردن ویزیت، رفتن به تقویم |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «امروز نوبتی ندارید» + لینک تقویم |
| **Error State** | Alert + Retry |
| **Responsive Behavior** | کارت‌ها ۱/۲/۴ ستونه؛ فهرست کارتی موبایل |
| **Acceptance Criteria** | اعداد فقط از داده پزشک جاری؛ اکشن‌های سریع معتبر |
| **UI Test Cases** | TEST-DOC-010، TEST-DOC-011 |

### DOC-CAL-001 — تقویم اختصاصی پزشک

| Field | Value |
|---|---|
| **Page ID** | DOC-CAL-001 |
| **Page Name** | تقویم اختصاصی پزشک |
| **Purpose** | نمای روز/هفته/ماه نوبت‌ها، اسلات آزاد، شیفت و تعطیلات |
| **Target Role** | Doctor |
| **Route** | GET /doctor/calendar |
| **Layout** | doctor |
| **Components** | Calendar (day/week/month)؛ Legend؛ فیلتر وضعیت؛ جست‌وجوی مشتری؛ Modal ثبت نوبت؛ Drawer جزئیات؛ دکمه انتقال به پرونده مجاز |
| **User Flow** | داشبورد/منو → تقویم → انتخاب روز/نما → نوبت |
| **Data Source** | AvailabilityEngine + appointments (Scope physician) |
| **Required Permissions** | calendar.view_own |
| **Actions** | تغییر نما/تاریخ، ثبت نوبت، فیلتر، مشاهده جزئیات |
| **Validation Rules** | — |
| **Loading State** | Skeleton تقویم |
| **Empty State** | «نوبتی در این روز نیست» |
| **Error State** | Alert |
| **Responsive Behavior** | موبایل نمای روز/لیست؛ هفته/ماه فشرده |
| **Acceptance Criteria** | فقط داده پزشک جاری؛ وضعیت با رنگ+برچسب+آیکون؛ اسلات‌ها از سرور |
| **UI Test Cases** | TEST-BOOK-019..021 |

### DOC-APPT-001 — نوبت‌های من

| Field | Value |
|---|---|
| **Page ID** | DOC-APPT-001 |
| **Page Name** | نوبت‌های من |
| **Purpose** | فهرست و مدیریت نوبت‌های پزشک |
| **Target Role** | Doctor |
| **Route** | GET /doctor/appointments |
| **Layout** | doctor |
| **Components** | Filter (وضعیت، بازه شمسی، جست‌وجوی مشتری)؛ جدول/کارت (زمان، مشتری، حیوان، وضعیت، اقدام)؛ Pagination |
| **User Flow** | فهرست → جزئیات/اکشن |
| **Data Source** | appointments (Scope) |
| **Required Permissions** | appointments.view_own |
| **Actions** | تأیید، رد، لغو (با دلیل)، NoShow، شروع، تکمیل |
| **Validation Rules** | دلیل الزامی برای لغو/رد |
| **Loading State** | Skeleton |
| **Empty State** | «نوبتی یافت نشد» |
| **Error State** | پیام انتقال نامعتبر |
| **Responsive Behavior** | جدول→کارت موبایل |
| **Acceptance Criteria** | فقط نوبت‌های خود؛ تاریخچه ثبت؛ اکشن‌های مجاز |
| **UI Test Cases** | TEST-DOC-012..014 |

### DOC-APPT-002 — جزئیات نوبت (پزشک)

| Field | Value |
|---|---|
| **Page ID** | DOC-APPT-002 |
| **Page Name** | جزئیات نوبت (پزشک) |
| **Purpose** | مشاهده کامل نوبت و تاریخچه |
| **Target Role** | Doctor |
| **Route** | GET /doctor/appointments/{id} |
| **Layout** | doctor |
| **Components** | کارت اطلاعات نوبت؛ Timeline؛ دکمه‌های اکشن؛ لینک پرونده حیوان (اگر مجاز) |
| **User Flow** | فهرست/تقویم → جزئیات |
| **Data Source** | appointments، appointment_history |
| **Required Permissions** | appointments.view_own |
| **Actions** | تأیید/لغو/شروع/تکمیل |
| **Validation Rules** | Scope مالکیت |
| **Loading State** | Skeleton |
| **Empty State** | — |
| **Error State** | 403/404 برای نوبت غیرمجاز |
| **Responsive Behavior** | تک‌ستونه موبایل |
| **Acceptance Criteria** | عدم دسترسی به نوبت دیگران؛ تاریخچه صحیح |
| **UI Test Cases** | TEST-DOC-012..014 |

### DOC-APPT-003 — ثبت نوبت سریع (پزشک)

| Field | Value |
|---|---|
| **Page ID** | DOC-APPT-003 |
| **Page Name** | ثبت نوبت سریع (پزشک) |
| **Purpose** | ایجاد نوبت برای مشتری مجاز از داخل کلینیک |
| **Target Role** | Doctor |
| **Route** | POST /doctor/appointments |
| **Layout** | doctor (Modal) |
| **Components** | Modal: جست‌وجوی مشتری اختصاصی/مجاز، حیوان، تاریخ شمسی، اسلات آزاد، نوع مراجعه |
| **User Flow** | تقویم/نوبت‌ها → ثبت سریع → انتخاب اسلات → ذخیره |
| **Data Source** | BookingService::createByDoctor |
| **Required Permissions** | appointments.create |
| **Actions** | ذخیره، انصراف |
| **Validation Rules** | مشتری در Scope؛ اسلات آزاد؛ قفل سرور |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | SlotUnavailable/403 |
| **Responsive Behavior** | Modal تمام‌صفحه موبایل |
| **Acceptance Criteria** | نوبت Confirmed با created_by_role=doctor |
| **UI Test Cases** | TEST-BOOK-011 |

### DOC-VISIT-001 — فرم ثبت ویزیت

| Field | Value |
|---|---|
| **Page ID** | DOC-VISIT-001 |
| **Page Name** | فرم ثبت ویزیت |
| **Purpose** | ثبت و تکمیل ویزیت نوبت جاری |
| **Target Role** | Doctor |
| **Route** | GET/POST /doctor/appointments/{id}/visit |
| **Layout** | doctor |
| **Components** | فرم بخش‌بندی‌شده (شکایت، تشخیص، یادداشت، اقدام، توصیه، نسخه، واکسن، مراجعه بعدی)؛ تایم‌لاین پرونده کنار فرم؛ دکمه «تکمیل ویزیت»؛ چاپ خلاصه |
| **User Flow** | UF-04 |
| **Data Source** | VisitService::complete؛ medical_entries؛ vaccination_records؛ pets |
| **Required Permissions** | visits.complete (Scope) |
| **Actions** | ذخیره و تکمیل، افزودن واکسن، چاپ |
| **Validation Rules** | حداقل یک محتوای بالینی؛ تاریخ تزریق ≤ امروز؛ next_visit_date آینده |
| **Loading State** | Spinner ارسال |
| **Empty State** | — |
| **Error State** | خطای فیلد؛ پیام تکمیل مکرر |
| **Responsive Behavior** | فرم تک‌ستونه موبایل؛ تایم‌لاین در Tab |
| **Acceptance Criteria** | ویزیت append-only؛ نوبت Completed؛ حیوان Visited در اولین ویزیت؛ idempotent |
| **UI Test Cases** | TEST-DOC-015..017، TEST-PET-002، TEST-MED-003 |

### DOC-VISIT-002 — ویرایش/تکمیل ویزیت جاری

| Field | Value |
|---|---|
| **Page ID** | DOC-VISIT-002 |
| **Page Name** | ویرایش/تکمیل ویزیت جاری |
| **Purpose** | به‌روزرسانی رکوردهای ویزیت در حال انجام |
| **Target Role** | Doctor |
| **Route** | PUT /doctor/visits/{id} |
| **Layout** | doctor |
| **Components** | همان فرم با پیش‌پرکردن؛ افزودن رکورد جدید (نه بازنویسی) |
| **User Flow** | فرم ویزیت → ویرایش رکورد جاری |
| **Data Source** | MedicalRecordService::addEntry |
| **Required Permissions** | visits.complete |
| **Actions** | ذخیره رکورد جدید، انصراف |
| **Validation Rules** | مانند ثبت |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | تک‌ستونه |
| **Acceptance Criteria** | افزودن رکورد بدون حذف سوابق قبلی |
| **UI Test Cases** | TEST-MED-005 |

### DOC-PAT-001 — بیماران اختصاصی

| Field | Value |
|---|---|
| **Page ID** | DOC-PAT-001 |
| **Page Name** | بیماران اختصاصی |
| **Purpose** | فهرست مشتریان اختصاصی پزشک با جست‌وجو |
| **Target Role** | Doctor |
| **Route** | GET /doctor/customers |
| **Layout** | doctor |
| **Components** | جست‌وجو؛ جدول/کارت (نام مشتری، پیامک تماس، تعداد حیوان، آخرین مراجعه)؛ لینک پرونده حیوانات |
| **User Flow** | جست‌وجو → مشتری → حیوانات → پرونده |
| **Data Source** | doctor_assignments (Scope) JOIN customers/pets |
| **Required Permissions** | customers.view (Scope) |
| **Actions** | جست‌وجو، مشاهده |
| **Validation Rules** | Scope در Query |
| **Loading State** | Skeleton |
| **Empty State** | «مشتری اختصاصی ثبت نشده» |
| **Error State** | Alert |
| **Responsive Behavior** | کارت موبایل |
| **Acceptance Criteria** | فقط مشتریان مجاز؛ جست‌وجوی Scope |
| **UI Test Cases** | TEST-DOC-020 |

### DOC-PAT-002 — پرونده حیوان مجاز (پزشک)

| Field | Value |
|---|---|
| **Page ID** | DOC-PAT-002 |
| **Page Name** | پرونده حیوان مجاز (پزشک) |
| **Purpose** | مشاهده پرونده پزشکی حیوان مجاز |
| **Target Role** | Doctor |
| **Route** | GET /doctor/customers/{customerId}/pets/{petId} |
| **Layout** | doctor |
| **Components** | Header حیوان (نام، نوع/نژاد، سن، وضعیت ویزیت)؛ Tabs: خلاصه، ویزیت‌ها، واکسن‌ها، مدارک؛ دکمه افزودن رکورد |
| **User Flow** | بیماران → حیوان → پرونده |
| **Data Source** | medical_records، visits، vaccination_records، pet_documents |
| **Required Permissions** | medical_records.view (Scope) |
| **Actions** | افزودن رکورد، مشاهده مدرک |
| **Validation Rules** | Scope (اختصاص یا مراجعه) |
| **Loading State** | Skeleton |
| **Empty State** | «رکوردی ثبت نشده» |
| **Error State** | 403/404 غیرمجاز |
| **Responsive Behavior** | Tabs اسکرول موبایل |
| **Acceptance Criteria** | دسترسی فقط مجاز؛ append-only |
| **UI Test Cases** | TEST-DOC-006..008 |

### DOC-SCHED-001 — برنامه کاری من

| Field | Value |
|---|---|
| **Page ID** | DOC-SCHED-001 |
| **Page Name** | برنامه کاری من |
| **Purpose** | مدیریت روزها و ساعات کاری پزشک |
| **Target Role** | Doctor |
| **Route** | GET/POST /doctor/schedule |
| **Layout** | doctor |
| **Components** | جدول روزهای هفته با بازه‌ها؛ نمایش ساعات کلینیک؛ ذخیره؛ پیام سازگاری |
| **User Flow** | منو → برنامه کاری → تنظیم → ذخیره |
| **Data Source** | DoctorScheduleService (doctor_id=جاری) |
| **Required Permissions** | doctors.manage_own_schedule |
| **Actions** | افزودن/حذف بازه، ذخیره |
| **Validation Rules** | start<end؛ درون کلینیک؛ عدم هم‌پوشانی |
| **Loading State** | Spinner |
| **Empty State** | «برنامه‌ای تنظیم نشده» |
| **Error State** | پیام فارسی |
| **Responsive Behavior** | لیست عمودی موبایل |
| **Acceptance Criteria** | فقط برنامه خود؛ اثر در Availability؛ نوبت‌های موجود حفظ |
| **UI Test Cases** | TEST-DOC-018/019 |

### DOC-SCHED-002 — مرخصی‌های من

| Field | Value |
|---|---|
| **Page ID** | DOC-SCHED-002 |
| **Page Name** | مرخصی‌های من |
| **Purpose** | ثبت و لغو مرخصی پزشک |
| **Target Role** | Doctor |
| **Route** | GET/POST /doctor/leaves |
| **Layout** | doctor |
| **Components** | فهرست مرخصی‌ها؛ فرم افزودن با تاریخ/ساعت؛ دکمه لغو |
| **User Flow** | منو → مرخصی‌ها → افزودن |
| **Data Source** | DoctorLeaveService |
| **Required Permissions** | doctors.manage_own_leaves |
| **Actions** | افزودن، لغو |
| **Validation Rules** | end ≥ start؛ عدم تداخل |
| **Loading State** | Spinner |
| **Empty State** | «مرخصی ثبت نشده» |
| **Error State** | پیام تداخل |
| **Responsive Behavior** | کارتی موبایل |
| **Acceptance Criteria** | مرخصی در Availability مسدود شود |
| **UI Test Cases** | TEST-SCHED-005 |

### DOC-REP-001 — گزارش عملکرد من

| Field | Value |
|---|---|
| **Page ID** | DOC-REP-001 |
| **Page Name** | گزارش عملکرد من |
| **Purpose** | گزارش شخصی ویزیت‌ها/نوبت‌های پزشک |
| **Target Role** | Doctor |
| **Route** | GET /doctor/reports |
| **Layout** | doctor |
| **Components** | فیلتر بازه شمسی؛ نمودار روند؛ جدول ویزیت‌ها/نوبت‌ها؛ خروجی مجاز (در صورت مجوز) |
| **User Flow** | منو → گزارش من → فیلتر → مشاهده |
| **Data Source** | ReportService (Scope خود) |
| **Required Permissions** | reports.doctor_self |
| **Actions** | فیلتر، خروجی (در صورت مجوز) |
| **Validation Rules** | بازه معتبر |
| **Loading State** | Skeleton |
| **Empty State** | «داده‌ای در این بازه نیست» |
| **Error State** | Alert |
| **Responsive Behavior** | فشرده موبایل |
| **Acceptance Criteria** | فقط داده خود پزشک؛ اعداد صحیح |
| **UI Test Cases** | TEST-REP-003 (Scope)، TEST-DOC-010 |

### DOC-PROF-001 — پروفایل من (پزشک)

| Field | Value |
|---|---|
| **Page ID** | DOC-PROF-001 |
| **Page Name** | پروفایل من (پزشک) |
| **Purpose** | ویرایش فیلدهای مجاز پروفایل |
| **Target Role** | Doctor |
| **Route** | GET/PUT /doctor/profile |
| **Layout** | doctor |
| **Components** | فرم (نام، تخصص، شماره پروانه، بیو، مدت ویزیت، buffer)؛ بخش تغییر رمز |
| **User Flow** | منوی کاربر → پروفایل → ذخیره |
| **Data Source** | DoctorService::updateSelf |
| **Required Permissions** | doctors.edit_self |
| **Actions** | ذخیره، تغییر رمز |
| **Validation Rules** | محدوده مدت/buffer؛ فیلدهای غیرمجاز نادیده |
| **Loading State** | Spinner |
| **Empty State** | — |
| **Error State** | خطای فیلد |
| **Responsive Behavior** | تک‌ستونه |
| **Acceptance Criteria** | تغییر فیلدهای غیرمجاز ممکن نباشد؛ Audit |
| **UI Test Cases** | TEST-DOC-009 |

### DOC-NOTIF-001 — اعلان‌های من

| Field | Value |
|---|---|
| **Page ID** | DOC-NOTIF-001 |
| **Page Name** | اعلان‌های من |
| **Purpose** | نمایش اعلان‌های درون‌برنامه‌ای پزشک |
| **Target Role** | Doctor |
| **Route** | GET /doctor/notifications |
| **Layout** | doctor |
| **Components** | فهرست اعلان‌ها با وضعیت خوانده/نخوانده؛ علامت خواندنی |
| **User Flow** | زنگ اعلان → فهرست → خواندن |
| **Data Source** | notifications (user_id=جاری) |
| **Required Permissions** | واردشده |
| **Actions** | خواندن، علامت همه خوانده |
| **Validation Rules** | — |
| **Loading State** | Skeleton |
| **Empty State** | «اعلانی ندارید» |
| **Error State** | Alert |
| **Responsive Behavior** | کارتی موبایل |
| **Acceptance Criteria** | اعلان‌های مربوط؛ خواندن امن |
| **UI Test Cases** | TEST-DOC-010 (تعمیم) |

### DOC-LOGOUT — خروج (پزشک)

| Field | Value |
|---|---|
| **Page ID** | DOC-LOGOUT |
| **Page Name** | خروج (پزشک) |
| **Purpose** | پایان نشست |
| **Target Role** | Doctor |
| **Route** | POST /logout |
| **Layout** | — |
| **Components** | دکمه خروج در منوی کاربر |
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
