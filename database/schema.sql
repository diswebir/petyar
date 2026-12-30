-- Petyar MVP — MySQL/MariaDB schema (mirror of Laravel migrations)
-- Used by the standalone web installer (public/install.php) on cPanel,
-- where artisan/SSH are unavailable. Keep in sync with database/migrations/.
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci

SET NAMES utf8mb4;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `active_mobile` varchar(20) GENERATED ALWAYS AS (IF(`deleted_at` IS NULL, `mobile`, NULL)) STORED,
  `username` varchar(80) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_active_mobile_unique` (`active_mobile`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_is_active_deleted_at_index` (`is_active`,`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL,
  `name_fa` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `module` varchar(60) NOT NULL,
  `action` varchar(40) NOT NULL,
  `name_fa` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_permission` (
  `role_id` bigint unsigned NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `role_permission_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permission_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_role` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `assigned_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_role_role_id_index` (`role_id`),
  CONSTRAINT `user_role_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pet_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_fa` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pet_types_name_fa_unique` (`name_fa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(120) NOT NULL,
  `value` text,
  `type` varchar(40) NOT NULL DEFAULT 'string',
  `group` varchar(60) NOT NULL DEFAULT 'general',
  `value_type` varchar(20) NOT NULL DEFAULT 'string',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `is_encrypted` tinyint(1) NOT NULL DEFAULT 0,
  `description_fa` varchar(255) DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `idx_settings_group` (`group`),
  KEY `settings_updated_by_foreign` (`updated_by`),
  CONSTRAINT `settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `channel` enum('system','activity','auth','error','booking','backup') NOT NULL DEFAULT 'activity',
  `level` enum('info','warning','error','critical') NOT NULL DEFAULT 'info',
  `module` varchar(60) NOT NULL DEFAULT 'core',
  `status` enum('success','failed','denied') NOT NULL DEFAULT 'success',
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `actor_role` varchar(30) NOT NULL DEFAULT 'system',
  `message` varchar(500) DEFAULT NULL,
  `context` json DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `subject_type` varchar(120) DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `correlation_id` varchar(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_actor_user_id_foreign` (`actor_user_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  KEY `idx_act_channel_created` (`channel`,`created_at`),
  KEY `idx_act_actor_created` (`actor_user_id`,`created_at`),
  KEY `idx_act_module_action` (`module`,`action`,`created_at`),
  KEY `idx_act_status` (`status`,`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `activity_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `medical_code` varchar(60) DEFAULT NULL,
  `specialty_fa` varchar(120) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `bio` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctors_user_id_unique` (`user_id`),
  CONSTRAINT `doctors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `customer_code` varchar(30) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `national_code` varchar(15) DEFAULT NULL,
  `phone_secondary` varchar(20) DEFAULT NULL,
  `address` text,
  `notes` text,
  `preferred_doctor_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_user_id_unique` (`user_id`),
  UNIQUE KEY `customers_customer_code_unique` (`customer_code`),
  KEY `customers_last_name_first_name_index` (`last_name`,`first_name`),
  KEY `customers_preferred_doctor_id_foreign` (`preferred_doctor_id`),
  KEY `customers_created_by_foreign` (`created_by`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `customers_preferred_doctor_id_foreign` FOREIGN KEY (`preferred_doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `customers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `code_sequences` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `prefix` varchar(20) NOT NULL,
  `jalali_year` int NOT NULL DEFAULT 0,
  `current_value` bigint UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_sequences_prefix_year_unique` (`prefix`,`jalali_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pet_code` varchar(30) DEFAULT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `pet_type_id` bigint unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `gender` enum('male','female','unknown') DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `color` varchar(60) DEFAULT NULL,
  `description` text,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pets_pet_code_unique` (`pet_code`),
  KEY `pets_customer_id_index` (`customer_id`),
  KEY `pets_pet_type_id_foreign` (`pet_type_id`),
  CONSTRAINT `pets_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `pets_pet_type_id_foreign` FOREIGN KEY (`pet_type_id`) REFERENCES `pet_types` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `appointments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `pet_id` bigint unsigned DEFAULT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `appointment_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed','no_show') NOT NULL DEFAULT 'pending',
  `reason` varchar(255) DEFAULT NULL,
  `notes` text,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_doctor_id_appointment_date_status_index` (`doctor_id`,`appointment_date`,`status`),
  KEY `appointments_customer_id_appointment_date_index` (`customer_id`,`appointment_date`),
  KEY `appointments_pet_id_appointment_date_index` (`pet_id`,`appointment_date`),
  KEY `appointments_created_by_foreign` (`created_by`),
  CONSTRAINT `appointments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `appointments_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `medical_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint unsigned DEFAULT NULL,
  `pet_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `chief_complaint` text,
  `diagnosis` text,
  `treatment` text,
  `notes` text,
  `recorded_at` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medical_records_pet_id_recorded_at_index` (`pet_id`,`recorded_at`),
  KEY `medical_records_doctor_id_index` (`doctor_id`),
  KEY `medical_records_appointment_id_foreign` (`appointment_id`),
  KEY `medical_records_created_by_foreign` (`created_by`),
  CONSTRAINT `medical_records_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `medical_records_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `medical_records_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `medical_records_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `uploaded_files` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `disk` varchar(30) NOT NULL DEFAULT 'private',
  `relative_path` varchar(500) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `extension` varchar(16) NOT NULL,
  `size_bytes` bigint UNSIGNED NOT NULL,
  `checksum_sha256` char(64) NOT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'other',
  `owner_type` varchar(80) DEFAULT NULL,
  `owner_id` bigint UNSIGNED DEFAULT NULL,
  `uploaded_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uploaded_files_uuid_unique` (`uuid`),
  KEY `idx_files_owner` (`owner_type`,`owner_id`),
  KEY `idx_files_category` (`category`),
  KEY `uploaded_files_uploaded_by_foreign` (`uploaded_by`),
  CONSTRAINT `uploaded_files_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(60) NOT NULL,
  `title` varchar(150) NOT NULL,
  `body` varchar(500) DEFAULT NULL,
  `action_url` varchar(255) DEFAULT NULL,
  `severity` enum('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user_read` (`user_id`,`read_at`,`created_at`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `login_attempts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `identifier` varchar(80) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `successful` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `login_attempts_identifier_index` (`identifier`),
  KEY `idx_login_attempts_key` (`identifier`,`ip_address`,`created_at`),
  KEY `login_attempts_user_id_foreign` (`user_id`),
  CONSTRAINT `login_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `auditable_type` varchar(80) NOT NULL,
  `auditable_id` bigint unsigned NOT NULL,
  `event` enum('created','updated','amended','archived','restored','permission_changed','setting_changed') NOT NULL,
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `actor_role` varchar(30) NOT NULL DEFAULT 'system',
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `reason` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `correlation_id` varchar(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_subject` (`auditable_type`,`auditable_id`,`created_at`),
  KEY `idx_audit_actor` (`actor_user_id`,`created_at`),
  KEY `audit_logs_actor_user_id_foreign` (`actor_user_id`),
  CONSTRAINT `audit_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`,`batch`) VALUES
('0001_01_01_000000_create_users_table',1),
('0001_01_01_000001_create_cache_table',1),
('0001_01_01_000002_create_jobs_table',1),
('2026_01_01_000003_create_rbac_tables',1),
('2026_01_01_000004_create_core_tables',1),
('2026_01_01_000005_create_doctors_table',1),
('2026_01_01_000006_create_customers_table',1),
('2026_01_01_000007_create_pets_table',1),
('2026_01_01_000008_create_appointments_table',1),
('2026_01_01_000009_create_medical_records_table',1),
('2026_01_01_000010_create_foundation_tables',1),
('2026_01_01_000011_create_login_attempts_and_active_mobile',1),
('2026_01_01_000012_add_role_permissions',1),
('2026_01_01_000013_add_typed_columns_to_settings',1),
('2026_01_01_000014_create_audit_logs_and_align_activity',1);

INSERT INTO `roles` (`id`,`slug`,`name_fa`,`is_system`,`created_at`,`updated_at`) VALUES
(1,'admin','مدیر سیستم',1,NOW(),NOW()),
(2,'doctor','پزشک',1,NOW(),NOW()),
(3,'customer','مشتری',1,NOW(),NOW());

INSERT INTO `permissions` (`id`,`slug`,`module`,`action`,`name_fa`) VALUES
(1,'dashboard.view','core','view','مشاهده داشبورد'),
(2,'customers.manage','customers','manage','مدیریت مشتریان'),
(3,'customers.view','customers','view','مشاهده مشتریان'),
(4,'pets.manage','pets','manage','مدیریت حیوانات'),
(5,'pets.view','pets','view','مشاهده حیوانات'),
(6,'doctors.manage','doctors','manage','مدیریت پزشکان'),
(7,'pet_types.manage','pets','manage','مدیریت انواع حیوان'),
(8,'appointments.manage','appointments','manage','مدیریت نوبت‌ها'),
(9,'appointments.book','appointments','create','ثبت نوبت'),
(10,'medical.create','medical','create','ثبت پرونده پزشکی'),
(11,'medical.view','medical','view','مشاهده پرونده پزشکی'),
(12,'settings.manage','settings','manage','مدیریت تنظیمات'),
(13,'reports.view','reports','view','مشاهده گزارش‌ها'),
(14,'roles.view','roles','view','مشاهده نقش‌ها و ماتریس مجوزها'),
(15,'roles.edit','roles','edit','ویرایش نقش‌ها'),
(16,'roles.configure','roles','configure','پیکربندی مجوزهای نقش‌ها و حذف نقش');

INSERT INTO `role_permission` (`role_id`,`permission_id`,`created_at`,`updated_at`) VALUES
(1,1,NOW(),NOW()),(1,2,NOW(),NOW()),(1,3,NOW(),NOW()),(1,4,NOW(),NOW()),(1,5,NOW(),NOW()),(1,6,NOW(),NOW()),(1,7,NOW(),NOW()),(1,8,NOW(),NOW()),(1,9,NOW(),NOW()),(1,10,NOW(),NOW()),(1,11,NOW(),NOW()),(1,12,NOW(),NOW()),(1,13,NOW(),NOW()),(1,14,NOW(),NOW()),(1,15,NOW(),NOW()),(1,16,NOW(),NOW()),
(2,1,NOW(),NOW()),(2,3,NOW(),NOW()),(2,5,NOW(),NOW()),(2,8,NOW(),NOW()),(2,10,NOW(),NOW()),(2,11,NOW(),NOW()),
(3,1,NOW(),NOW()),(3,5,NOW(),NOW()),(3,9,NOW(),NOW());

INSERT INTO `pet_types` (`name_fa`,`is_active`,`created_at`,`updated_at`) VALUES
('سگ',1,NOW(),NOW()),('گربه',1,NOW(),NOW()),('پرنده',1,NOW(),NOW()),('خرگوش',1,NOW(),NOW()),('همستر',1,NOW(),NOW()),('ماهی',1,NOW(),NOW()),('سایر',1,NOW(),NOW());

INSERT INTO `settings` (`key`,`value`,`type`,`group`,`value_type`,`is_public`,`is_encrypted`,`description_fa`,`created_at`,`updated_at`) VALUES
('clinic_name','کلینیک دامپزشکی پتیار','string','general','string',0,0,'نام کلینیک',NOW(),NOW()),
('clinic_phone','','string','general','string',0,0,'تلفن کلینیک',NOW(),NOW()),
('clinic_address','','string','general','string',0,0,'نشانی کلینیک',NOW(),NOW()),
('brand_color','#0f766e','string','general','color',0,0,'رنگ برند',NOW(),NOW()),
('appointment_duration_minutes','30','integer','general','integer',0,0,'مدت پیش‌فرض نوبت',NOW(),NOW()),
('booking_notice','نوبت خود را انتخاب کنید؛ پس از تأیید کلینیک پیامک اطلاع‌رسانی ارسال می‌شود.','string','general','string',0,0,'پیام راهنمای رزرو',NOW(),NOW()),
('admin_ip_whitelist_enabled','0','string','security','boolean',0,0,'لیست سفید IP مدیر',NOW(),NOW()),
('admin_ip_whitelist','','string','security','json',0,0,'IPهای مجاز مدیر',NOW(),NOW());

INSERT INTO `settings` (`key`,`value`,`type`,`group`,`value_type`,`is_public`,`is_encrypted`,`description_fa`,`created_at`,`updated_at`) VALUES
('general.app_name','پتیار','string','general','string',0,0,'نام سامانه',NOW(),NOW()),
('general.locale','fa','string','general','string',0,0,'زبان رابط کاربری',NOW(),NOW()),
('general.timezone','Asia/Tehran','string','general','string',0,0,'منطقه زمانی',NOW(),NOW()),
('general.pagination_size','15','integer','general','integer',0,0,'تعداد ردیف در هر صفحه',NOW(),NOW()),
('general.booking_notice','','string','general','string',0,0,'پیام راهنمای رزرو',NOW(),NOW()),
('clinic.name','کلینیک دامپزشکی پتیار','string','clinic','string',0,0,'نام کلینیک',NOW(),NOW()),
('clinic.phone','','string','clinic','string',0,0,'تلفن کلینیک',NOW(),NOW()),
('clinic.address','','string','clinic','string',0,0,'نشانی کلینیک',NOW(),NOW()),
('clinic.email','','string','clinic','string',0,0,'ایمیل کلینیک',NOW(),NOW()),
('clinic.website','','string','clinic','string',0,0,'وب‌سایت کلینیک',NOW(),NOW()),
('user.login_identifier_mode','both','string','user','string',0,0,'حالت شناسه ورود',NOW(),NOW()),
('user.password_min_length','8','integer','user','integer',0,0,'حداقل طول رمز عبور',NOW(),NOW()),
('doctor.default_visit_duration','30','integer','doctor','integer',0,0,'مدت پیش‌فرض ویزیت (دقیقه)',NOW(),NOW()),
('doctor.default_buffer_minutes','10','integer','doctor','integer',0,0,'زمان آماده‌سازی پیش‌فرض (دقیقه)',NOW(),NOW()),
('doctor.schedule_requires_approval','0','boolean','doctor','boolean',0,0,'نیاز به تأیید مدیر برای تغییر شیفت',NOW(),NOW()),
('doctor.visit_amend_window_hours','48','integer','doctor','integer',0,0,'مهلت اصلاح ویزیت (ساعت)',NOW(),NOW()),
('customer.code_prefix','CUS','string','customer','string',0,0,'پیشوند کد مشتری',NOW(),NOW()),
('customer.allow_self_edit_address','1','boolean','customer','boolean',0,0,'اجازه ویرایش نشانی توسط مشتری',NOW(),NOW()),
('pet.max_unvisited_per_customer','3','integer','pet','integer',0,0,'سقف حیوان ویزیت‌نشده هر مشتری',NOW(),NOW()),
('pet.code_prefix','PET','string','pet','string',0,0,'پیشوند کد حیوان',NOW(),NOW()),
('pet.insurance_expiry_alert_days','30','integer','pet','integer',0,0,'هشدار انقضای بیمه (روز)',NOW(),NOW()),
('booking.max_daily_per_customer','2','integer','booking','integer',0,0,'حداکثر رزرو روزانه هر مشتری',NOW(),NOW()),
('booking.max_weekly_per_customer','5','integer','booking','integer',0,0,'حداکثر رزرو هفتگی هر مشتری',NOW(),NOW()),
('booking.max_active_per_customer','5','integer','booking','integer',0,0,'حداکثر رزرو فعال هر مشتری',NOW(),NOW()),
('booking.min_notice_minutes','60','integer','booking','integer',0,0,'حداقل فاصله تا نوبت (دقیقه)',NOW(),NOW()),
('booking.max_advance_days','90','integer','booking','integer',0,0,'حداکثر افق رزرو آینده (روز)',NOW(),NOW()),
('booking.cancellation_deadline_hours','6','integer','booking','integer',0,0,'مهلت لغو توسط مشتری (ساعت)',NOW(),NOW()),
('booking.max_cancellations_per_month','3','integer','booking','integer',0,0,'حداکثر لغو ماهانه هر مشتری',NOW(),NOW()),
('booking.pending_expiry_hours','24','integer','booking','integer',0,0,'اعتبار نوبت در انتظار (ساعت)',NOW(),NOW()),
('booking.auto_confirm_customer_bookings','0','boolean','booking','boolean',0,0,'تأیید خودکار رزرو مشتری',NOW(),NOW()),
('booking.allow_non_assigned_doctor','1','boolean','booking','boolean',0,0,'اجازه رزرو با پزشک دیگر',NOW(),NOW()),
('booking.code_prefix','APT','string','booking','string',0,0,'پیشوند کد نوبت',NOW(),NOW()),
('calendar.week_start','saturday','string','calendar','string',0,0,'شروع هفته',NOW(),NOW()),
('calendar.use_persian_digits','1','boolean','calendar','boolean',0,0,'نمایش ارقام فارسی',NOW(),NOW()),
('calendar.default_view','week','string','calendar','string',0,0,'نمای پیش‌فرض تقویم',NOW(),NOW()),
('security.session_lifetime_minutes','120','integer','security','integer',0,0,'عمر نشست (دقیقه)',NOW(),NOW()),
('security.max_login_attempts','5','integer','security','integer',0,0,'سقف تلاش ورود ناموفق',NOW(),NOW()),
('security.lockout_minutes','15','integer','security','integer',0,0,'مدت قفل موقت (دقیقه)',NOW(),NOW()),
('security.admin_ip_whitelist_enabled','0','boolean','security','boolean',0,0,'فعال‌سازی لیست سفید IP مدیر',NOW(),NOW()),
('security.admin_ip_whitelist','[]','json','security','json',0,0,'لیست IP مجاز مدیر',NOW(),NOW()),
('logging.retention_days','180','integer','logging','integer',0,0,'نگهداری لاگ فعالیت (روز)',NOW(),NOW()),
('logging.audit_retention_days','365','integer','logging','integer',0,0,'نگهداری لاگ ممیزی (روز؛ ۰=دائمی)',NOW(),NOW()),
('logging.archive_before_prune','1','boolean','logging','boolean',0,0,'آرشیو پیش از حذف لاگ',NOW(),NOW()),
('backup.schedule_frequency','daily','string','backup','string',0,0,'تناوب پشتیبان‌گیری خودکار',NOW(),NOW()),
('backup.schedule_time','02:30','string','backup','string',0,0,'ساعت پشتیبان‌گیری',NOW(),NOW()),
('backup.retention_count','14','integer','backup','integer',0,0,'تعداد نسخه پشتیبان نگهداری‌شده',NOW(),NOW()),
('backup.encrypt_local','0','boolean','backup','boolean',0,0,'رمزنگاری نسخه محلی',NOW(),NOW()),
('backup.recovery_key',NULL,'string','backup','encrypted',0,1,'کلید بازیابی رمزنگاری پشتیبان',NOW(),NOW()),
('integration.telegram_enabled','0','boolean','integration','boolean',0,0,'فعال‌سازی ارسال تلگرام',NOW(),NOW()),
('integration.bale_enabled','0','boolean','integration','boolean',0,0,'فعال‌سازی ارسال بله',NOW(),NOW()),
('integration.telegram_bot_token',NULL,'string','integration','encrypted',0,1,'توکن ربات تلگرام',NOW(),NOW()),
('integration.bale_bot_token',NULL,'string','integration','encrypted',0,1,'توکن ربات بله',NOW(),NOW()),
('integration.telegram_chat_id',NULL,'string','integration','string',0,0,'شناسه مقصد تلگرام',NOW(),NOW()),
('integration.bale_chat_id',NULL,'string','integration','string',0,0,'شناسه مقصد بله',NOW(),NOW()),
('appearance.sidebar_collapsed_default','0','boolean','appearance','boolean',0,0,'سایدبار بسته در شروع',NOW(),NOW()),
('appearance.density','comfortable','string','appearance','string',0,0,'تراکم نمایش',NOW(),NOW()),
('white_label.logo_path',NULL,'file','white_label','file',1,0,'لوگوی سامانه',NOW(),NOW()),
('white_label.favicon_path',NULL,'file','white_label','file',1,0,'آیکون صفحه (Favicon)',NOW(),NOW()),
('white_label.login_background_path',NULL,'file','white_label','file',1,0,'تصویر پس‌زمینه ورود',NOW(),NOW()),
('white_label.page_title_template','{page} | {brand}','string','white_label','string',1,0,'قالب عنوان صفحات',NOW(),NOW()),
('white_label.primary_color','#0F766E','color','white_label','color',1,0,'رنگ اصلی برند',NOW(),NOW()),
('white_label.secondary_color','#1E293B','color','white_label','color',1,0,'رنگ ثانویه برند',NOW(),NOW()),
('white_label.brand_name','پتیار','string','white_label','string',1,0,'نام برند',NOW(),NOW()),
('white_label.clinic_tagline','','string','white_label','string',1,0,'شعار کلینیک',NOW(),NOW()),
('white_label.footer_text','','string','white_label','string',1,0,'متن پاصفحه',NOW(),NOW()),
('white_label.report_accent_color','#0F766E','color','white_label','color',1,0,'رنگ لهجه گزارش‌ها',NOW(),NOW()),
('report.pdf_max_rows','2000','integer','report','integer',0,0,'حداکثر ردیف PDF',NOW(),NOW()),
('report.include_logo_in_pdf','1','boolean','report','boolean',0,0,'درج لوگو در PDF',NOW(),NOW()),
('report.footer_text','','string','report','string',0,0,'پاصفحه گزارش چاپی',NOW(),NOW()),
('file_upload.max_pet_image_kb','3072','integer','file_upload','integer',0,0,'سقف تصویر حیوان (کیلوبایت)',NOW(),NOW()),
('file_upload.max_document_kb','5120','integer','file_upload','integer',0,0,'سقف مدارک (کیلوبایت)',NOW(),NOW()),
('file_upload.allowed_document_mimes','["image/jpeg", "image/png", "image/webp", "application/pdf"]','json','file_upload','json',0,0,'MIMEهای مجاز مدارک',NOW(),NOW()),
('notification.in_app_enabled','1','boolean','notification','boolean',0,0,'اعلان درون‌سامانه‌ای',NOW(),NOW()),
('notification.notify_on_booking_created','1','boolean','notification','boolean',0,0,'اعلان ثبت نوبت جدید',NOW(),NOW()),
('system.cron_last_beat_at',NULL,'string','system','string',0,0,'آخرین نبض Cron (داخلی)',NOW(),NOW());
