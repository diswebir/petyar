# طراحی ماژول تنظیمات و White Label (`MOD-10`)

**شناسه سند:** `DOC-MOD-010` | **نیازمندی‌ها:** `FR-008`, `FR-009` | **فاز:** `P06` | **جدول مالک:** `settings`

## ۱. کاتالوگ ۱۹ دسته تنظیمات (نوع، پیش‌فرض، محدودیت، اعتبارسنجی، دسترسی، اثر)
دسترسی پایه برای تمام دسته‌ها: `admin` با مجوز `settings.configure` (به‌جز `backups.configure_messengers` برای توکن‌های ربات).

| دسته | کلید نمونه | نوع | پیش‌فرض | محدودیت / اعتبارسنجی | اثر تغییر |
|---|---|---|---|---|---|
| 1. `general` | `general.app_name` | `string` | `پتیار` | `2..100` کاراکتر | عنوان و نام سامانه |
| | `general.locale` | `string` | `fa` | فقط `fa` | زبان UI |
| | `general.timezone` | `string` | `Asia/Tehran` | منطقه زمانی معتبر PHP | تبدیل نمایش زمان‌ها |
| | `general.pagination_size` | `integer` | `15` | `10..100` | تعداد ردیف جداول |
| 2. `clinic` | `clinic.name` | `string` | `کلینیک دامپزشکی پتیار` | `2..150` | سربرگ و گزارش‌ها |
| | `clinic.phone` / `clinic.address` / `clinic.email` / `clinic.website` | `string` | `""` | فرمت معتبر | اطلاعات تماس و PDF |
| 3. `user` | `user.login_identifier_mode` | `string` | `both` | `mobile\|username\|both` | پذیرش شناسه در ورود |
| | `user.password_min_length` | `integer` | `8` | `8..64` | حداقل طول رمز |
| 4. `doctor` | `doctor.default_visit_duration` | `integer` | `30` | `5..480` | پیش‌فرض پزشک جدید |
| | `doctor.default_buffer_minutes` | `integer` | `10` | `0..180` | پیش‌فرض پزشک جدید |
| | `doctor.schedule_requires_approval` | `boolean` | `false` | boolean | الزام تأیید مدیر برای تغییر شیفت |
| | `doctor.visit_amend_window_hours` | `integer` | `48` | `0..720` | مهلت اصلاح ویزیت توسط پزشک |
| 5. `customer` | `customer.code_prefix` | `string` | `CUS` | `2..6` حرف لاتین | پیشوند کد مشتریان جدید |
| | `customer.allow_self_edit_address` | `boolean` | `true` | boolean | مجوز ویرایش نشانی توسط مشتری |
| 6. `pet` | `pet.max_unvisited_per_customer` | `integer` | `3` | `0..50` | سقف حیوانات ویزیت‌نشده |
| | `pet.code_prefix` | `string` | `PET` | `2..6` حرف لاتین | پیشوند کد حیوانات جدید |
| | `pet.insurance_expiry_alert_days` | `integer` | `30` | `1..180` | آستانه «نزدیک به انقضا» |
| 7. `booking` | `booking.max_daily_per_customer` | `integer` | `2` | `1..20` | سقف رزرو روزانه |
| | `booking.max_weekly_per_customer` | `integer` | `5` | `1..50` | سقف رزرو هفتگی |
| | `booking.max_active_per_customer` | `integer` | `5` | `1..50` | سقف رزرو فعال |
| | `booking.min_notice_minutes` | `integer` | `60` | `0..10080` | حداقل فاصله تا نوبت |
| | `booking.max_advance_days` | `integer` | `90` | `1..365` | حداکثر افق رزرو آینده |
| | `booking.cancellation_deadline_hours` | `integer` | `6` | `0..168` | مهلت لغو توسط مشتری |
| | `booking.max_cancellations_per_month` | `integer` | `3` | `0..50` | سقف لغو ماهانه مشتری |
| | `booking.pending_expiry_hours` | `integer` | `24` | `1..168` | اعتبار نوبت در انتظار |
| | `booking.auto_confirm_customer_bookings` | `boolean` | `false` | boolean | تأیید خودکار رزرو مشتری |
| | `booking.allow_non_assigned_doctor` | `boolean` | `true` | boolean | اجازه رزرو با پزشک دیگر |
| | `booking.code_prefix` | `string` | `APT` | `2..6` حرف لاتین | پیشوند کد نوبت جدید |
| 8. `calendar` | `calendar.week_start` | `string` | `saturday` | `saturday` | شروع هفته شمسی |
| | `calendar.use_persian_digits` | `boolean` | `true` | boolean | نمایش ارقام فارسی در UI |
| | `calendar.default_view` | `string` | `week` | `day\|week\|month` | نمای پیش‌فرض تقویم |
| 9. `working_hours` | (ارجاع به `clinic_schedules` در `ADM-11`) | — | — | — | نمایش میان‌بر و خلاصه در تب |
| 10. `holidays` | (ارجاع به `holidays_and_exceptions` در `ADM-11`) | — | — | — | نمایش میان‌بر و شمارنده |
| 11. `security` | `security.session_lifetime_minutes` | `integer` | `120` | `15..1440` | انقضای نشست بی‌فعالیت |
| | `security.max_login_attempts` | `integer` | `5` | `3..20` | سقف تلاش ورود ناموفق |
| | `security.lockout_minutes` | `integer` | `15` | `1..1440` | مدت قفل موقت |
| | `security.admin_ip_whitelist_enabled` | `boolean` | `false` | boolean | فعال‌سازی محدودیت IP مدیر |
| | `security.admin_ip_whitelist` | `json` | `[]` | آرایه IP/CIDR معتبر | لیست IP مجاز |
| 12. `logging` | `logging.retention_days` | `integer` | `180` | `7..3650` | نگهداری `activity_logs` |
| | `logging.audit_retention_days` | `integer` | `365` | `0..3650` | نگهداری `audit_logs` (0=دائمی) |
| | `logging.archive_before_prune` | `boolean` | `true` | boolean | آرشیو `.gz` پیش از حذف |
| 13. `backup` | `backup.schedule_frequency` | `string` | `daily` | `disabled\|daily\|weekly\|monthly` | دوره بکاپ خودکار |
| | `backup.schedule_time` | `string` | `02:30` | `HH:MM` (Tehran) | ساعت اجرا |
| | `backup.retention_count` | `integer` | `14` | `1..100` | تعداد نسخه نگهداری‌شده |
| | `backup.encrypt_local` | `boolean` | `false` | boolean | رمزنگاری نسخه محلی |
| | `backup.recovery_key` | `encrypted` | `null` | حداقل ۱۶ کاراکتر | کلید رمزنگاری `AES-256-GCM` |
| 14. `integration` | `integration.telegram_enabled` / `bale_enabled` | `boolean` | `false` | boolean | فعال‌سازی ارسال |
| | `integration.telegram_bot_token` / `bale_bot_token` | `encrypted` | `null` | ماسک کامل در UI | توکن ربات |
| | `integration.telegram_chat_id` / `bale_chat_id` | `string` | `null` | ماسک جزئی در UI | شناسه مقصد |
| 15. `appearance` | `appearance.sidebar_collapsed_default` | `boolean` | `false` | boolean | حالت پیش‌فرض سایدبار |
| | `appearance.density` | `string` | `comfortable` | `compact\|comfortable` | تراکم جداول |
| 16. `white_label` | ۱۳ مؤلفه (جدول بخش ۲) | متنوع | — | `is_public=1` برای نمایش در ورود | اعمال در تمام پنل‌ها و PDF |
| 17. `report` | `report.pdf_max_rows` | `integer` | `2000` | `100..5000` | سقف ردیف PDF |
| | `report.include_logo_in_pdf` | `boolean` | `true` | boolean | درج لوگو در سربرگ PDF |
| | `report.footer_text` | `string` | `""` | `0..250` | پاورقی گزارش چاپی/PDF |
| 18. `file_upload` | `file_upload.max_pet_image_kb` | `integer` | `3072` | `256..10240` | سقف تصویر حیوان |
| | `file_upload.max_document_kb` | `integer` | `5120` | `256..20480` | سقف مدارک |
| | `file_upload.allowed_document_mimes` | `json` | `["image/jpeg","image/png","image/webp","application/pdf"]` | زیرمجموعه لیست سفید امن | پسوندهای مجاز |
| 19. `notification` | `notification.in_app_enabled` | `boolean` | `true` | boolean | اعلان درون‌سامانه‌ای |
| | `notification.notify_on_booking_created` | `boolean` | `true` | boolean | اعلان ثبت نوبت جدید |

## ۲. پوشش کامل ۱۳ مؤلفه White Label (`FR-009`)
1. نام سامانه (`general.app_name`)
2. نام مجموعه (`clinic.name`)
3. لوگو (`white_label.logo_path` — ذخیره در `public/branding/`)
4. Favicon (`white_label.favicon_path`)
5. عنوان صفحات (`white_label.page_title_template`، پیش‌فرض `{page} | {brand}`)
6. رنگ اصلی (`white_label.primary_color`، پیش‌فرض `#0F766E` — تزریق به‌عنوان CSS variable `--color-primary`)
7. رنگ ثانویه (`white_label.secondary_color`، پیش‌فرض `#1E293B` — `--color-secondary`)
8. تصویر صفحه ورود (`white_label.login_background_path`)
9. اطلاعات تماس (`clinic.phone`, `clinic.email`)
10. اطلاعات کلینیک (`clinic.address`, `white_label.clinic_tagline`)
11. متن Footer (`white_label.footer_text`)
12. نام برند (`white_label.brand_name`)
13. تنظیمات ظاهری گزارش‌ها (`report.include_logo_in_pdf`, `white_label.report_accent_color`, `report.footer_text`)
