-- Petyar MVP schema (MySQL 8.0+ / MariaDB 10.6+, InnoDB, utf8mb4_unicode_ci)
-- Derived from docs/03-database/DATABASE_SCHEMA.md (42 tables; cache/cache_locks/migrations omitted in framework-free MVP).

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(150) NOT NULL,
  mobile VARCHAR(20) NULL,
  username VARCHAR(80) NULL,
  email VARCHAR(190) NULL,
  password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  must_change_password TINYINT(1) NOT NULL DEFAULT 0,
  last_login_at DATETIME NULL,
  last_login_ip VARCHAR(45) NULL,
  remember_token VARCHAR(100) NULL,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_mobile_active (mobile, active_flag),
  UNIQUE KEY uq_users_username_active (username, active_flag),
  KEY idx_users_active (is_active, deleted_at),
  CONSTRAINT chk_users_identifier CHECK (mobile IS NOT NULL OR username IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE roles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(60) NOT NULL,
  name_fa VARCHAR(100) NOT NULL,
  description VARCHAR(255) NULL,
  is_system TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(100) NOT NULL,
  module VARCHAR(60) NOT NULL,
  action VARCHAR(40) NOT NULL,
  name_fa VARCHAR(120) NOT NULL,
  description VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_permissions_slug (slug),
  KEY idx_permissions_module (module)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE role_permission (
  role_id BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_role (
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, role_id),
  KEY idx_user_role_role (role_id),
  CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sessions (
  id VARCHAR(255) NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_sessions_user (user_id),
  KEY idx_sessions_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  identifier VARCHAR(120) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  was_successful TINYINT(1) NOT NULL DEFAULT 0,
  failure_reason VARCHAR(60) NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_login_attempts_lookup (identifier, ip_address, attempted_at),
  KEY idx_login_attempts_time (attempted_at),
  CONSTRAINT fk_la_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  customer_code VARCHAR(30) NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  national_code VARCHAR(15) NULL,
  phone_secondary VARCHAR(20) NULL,
  address TEXT NULL,
  emergency_contact_name VARCHAR(120) NULL,
  emergency_contact_phone VARCHAR(20) NULL,
  source VARCHAR(60) NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_customers_user (user_id),
  UNIQUE KEY uq_customers_code (customer_code),
  KEY idx_customers_name (last_name, first_name),
  KEY idx_customers_archived (deleted_at),
  CONSTRAINT fk_cust_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cust_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customer_notes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id BIGINT UNSIGNED NOT NULL,
  author_user_id BIGINT UNSIGNED NOT NULL,
  body TEXT NOT NULL,
  visible_to_doctor TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_cn_customer (customer_id, created_at),
  CONSTRAINT fk_cn_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cn_author FOREIGN KEY (author_user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doctors (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  doctor_code VARCHAR(30) NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  specialty VARCHAR(120) NOT NULL,
  license_number VARCHAR(60) NULL,
  bio TEXT NULL,
  avatar_file_id BIGINT UNSIGNED NULL,
  default_visit_duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  default_buffer_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  is_accepting_bookings TINYINT(1) NOT NULL DEFAULT 1,
  calendar_color VARCHAR(7) NOT NULL DEFAULT '#0F766E',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_doctors_user (user_id),
  UNIQUE KEY uq_doctors_code (doctor_code),
  KEY idx_doctors_active (is_accepting_bookings, deleted_at),
  CONSTRAINT chk_doc_duration CHECK (default_visit_duration_minutes BETWEEN 5 AND 480),
  CONSTRAINT chk_doc_buffer CHECK (default_buffer_minutes BETWEEN 0 AND 180),
  CONSTRAINT fk_doc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doctor_customer_assignments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id BIGINT UNSIGNED NOT NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  active_marker TINYINT GENERATED ALWAYS AS (IF(is_active = 1, 1, NULL)) STORED,
  reason VARCHAR(255) NULL,
  assigned_by BIGINT UNSIGNED NOT NULL,
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  unassigned_by BIGINT UNSIGNED NULL,
  unassigned_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_active_assignment_per_customer (customer_id, active_marker),
  KEY idx_dca_doctor_active (doctor_id, is_active),
  KEY idx_dca_customer_hist (customer_id, assigned_at),
  CONSTRAINT fk_dca_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_assigner FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_unassigner FOREIGN KEY (unassigned_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name_fa VARCHAR(80) NOT NULL,
  name_en VARCHAR(80) NULL,
  icon VARCHAR(40) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pet_types_name (name_fa, active_flag),
  KEY idx_pet_types_active (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_breeds (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_type_id BIGINT UNSIGNED NOT NULL,
  name_fa VARCHAR(100) NOT NULL,
  name_en VARCHAR(100) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pet_breeds_type_name (pet_type_id, name_fa, active_flag),
  KEY idx_pet_breeds_type_active (pet_type_id, is_active),
  CONSTRAINT fk_breed_type FOREIGN KEY (pet_type_id) REFERENCES pet_types(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE uploaded_files (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  uuid CHAR(36) NOT NULL,
  disk VARCHAR(30) NOT NULL DEFAULT 'private',
  relative_path VARCHAR(500) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  extension VARCHAR(16) NOT NULL,
  size_bytes BIGINT UNSIGNED NOT NULL,
  checksum_sha256 CHAR(64) NOT NULL,
  category VARCHAR(40) NOT NULL,
  owner_type VARCHAR(80) NULL,
  owner_id BIGINT UNSIGNED NULL,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_files_uuid (uuid),
  KEY idx_files_owner (owner_type, owner_id),
  KEY idx_files_category (category),
  CONSTRAINT chk_file_size CHECK (size_bytes > 0),
  CONSTRAINT fk_file_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pets (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id BIGINT UNSIGNED NOT NULL,
  pet_code VARCHAR(30) NOT NULL,
  name VARCHAR(100) NOT NULL,
  avatar_file_id BIGINT UNSIGNED NULL,
  pet_type_id BIGINT UNSIGNED NOT NULL,
  species VARCHAR(100) NULL,
  pet_breed_id BIGINT UNSIGNED NULL,
  gender ENUM('male','female','unknown') NOT NULL DEFAULT 'unknown',
  is_neutered TINYINT(1) NULL,
  birth_date DATE NULL,
  weight_kg DECIMAL(6,2) NULL,
  color VARCHAR(80) NULL,
  microchip_number VARCHAR(64) NULL,
  initial_allergies_summary TEXT NULL,
  notes TEXT NULL,
  visit_status ENUM('unvisited','visited') NOT NULL DEFAULT 'unvisited',
  first_visited_at DATETIME NULL,
  created_by BIGINT UNSIGNED NULL,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pets_code (pet_code),
  UNIQUE KEY uq_pets_microchip (microchip_number, active_flag),
  KEY idx_pets_customer_visit_status (customer_id, visit_status, deleted_at),
  KEY idx_pets_type_breed (pet_type_id, pet_breed_id),
  CONSTRAINT chk_pet_weight CHECK (weight_kg IS NULL OR weight_kg > 0),
  CONSTRAINT fk_pet_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_type FOREIGN KEY (pet_type_id) REFERENCES pet_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_breed FOREIGN KEY (pet_breed_id) REFERENCES pet_breeds(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_avatar FOREIGN KEY (avatar_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_pet_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_documents (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  visit_id BIGINT UNSIGNED NULL,
  file_id BIGINT UNSIGNED NOT NULL,
  document_type ENUM('passport','insurance','lab_result','imaging','prescription','vaccination_card','other') NOT NULL DEFAULT 'other',
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  is_visible_to_customer TINYINT(1) NOT NULL DEFAULT 1,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_pet_docs_pet (pet_id, document_type),
  KEY idx_pet_docs_visit (visit_id),
  CONSTRAINT fk_doc_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_doc_file FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_doc_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_passports (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  passport_number VARCHAR(64) NOT NULL,
  issued_date DATE NULL,
  issuing_authority VARCHAR(150) NULL,
  document_file_id BIGINT UNSIGNED NULL,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pet_passport_pet (pet_id, active_flag),
  UNIQUE KEY uq_pet_passport_number (passport_number, active_flag),
  KEY idx_passport_pet (pet_id, deleted_at),
  CONSTRAINT fk_pass_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pass_file FOREIGN KEY (document_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE insurance_records (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  policy_number VARCHAR(80) NOT NULL,
  provider_name VARCHAR(150) NOT NULL,
  coverage_type VARCHAR(100) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  document_file_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_insurance_pet (pet_id, end_date),
  KEY idx_insurance_end_date (end_date, deleted_at),
  CONSTRAINT chk_ins_dates CHECK (start_date <= end_date),
  CONSTRAINT fk_ins_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_ins_file FOREIGN KEY (document_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE clinic_schedules (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  day_of_week TINYINT UNSIGNED NOT NULL,
  shift_label VARCHAR(60) NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_clinic_sched_day (day_of_week, is_active),
  CONSTRAINT chk_clinic_day CHECK (day_of_week BETWEEN 0 AND 6),
  CONSTRAINT chk_clinic_time CHECK (start_time < end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE holidays_and_exceptions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  exception_date DATE NOT NULL,
  exception_type ENUM('official_holiday','custom_holiday','emergency_closure','special_hours') NOT NULL,
  title VARCHAR(150) NOT NULL,
  start_time TIME NULL,
  end_time TIME NULL,
  notes VARCHAR(255) NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_holiday_date (exception_date),
  CONSTRAINT fk_hol_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doctor_schedules (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  doctor_id BIGINT UNSIGNED NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL,
  shift_label VARCHAR(60) NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  break_start_time TIME NULL,
  break_end_time TIME NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  approval_status ENUM('approved','pending','rejected') NOT NULL DEFAULT 'approved',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_doc_sched_day (doctor_id, day_of_week, is_active),
  CONSTRAINT chk_dsched_day CHECK (day_of_week BETWEEN 0 AND 6),
  CONSTRAINT chk_dsched_time CHECK (start_time < end_time),
  CONSTRAINT fk_dsched_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doctor_leaves_and_exceptions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  doctor_id BIGINT UNSIGNED NOT NULL,
  exception_type ENUM('full_day_leave','partial_leave','custom_shift') NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  start_time TIME NULL,
  end_time TIME NULL,
  reason VARCHAR(255) NULL,
  approval_status ENUM('approved','pending','rejected') NOT NULL DEFAULT 'approved',
  approved_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_doc_leave_range (doctor_id, start_date, end_date),
  CONSTRAINT chk_dleave_dates CHECK (start_date <= end_date),
  CONSTRAINT fk_dleave_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dleave_approver FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doctor_booking_locks (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  doctor_id BIGINT UNSIGNED NOT NULL,
  lock_date DATE NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_doc_lock_day (doctor_id, lock_date),
  CONSTRAINT fk_lock_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE visit_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name_fa VARCHAR(100) NOT NULL,
  duration_override_minutes SMALLINT UNSIGNED NULL,
  buffer_override_minutes SMALLINT UNSIGNED NULL,
  is_clinical TINYINT(1) NOT NULL DEFAULT 1,
  allow_customer_booking TINYINT(1) NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  color VARCHAR(7) NOT NULL DEFAULT '#0284C7',
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  active_flag TINYINT GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, NULL)) STORED,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_visit_types_name (name_fa, active_flag)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recurring_appointment_series (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id BIGINT UNSIGNED NOT NULL,
  pet_id BIGINT UNSIGNED NOT NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  visit_type_id BIGINT UNSIGNED NOT NULL,
  series_mode ENUM('confirmed_booking','reminder_only') NOT NULL DEFAULT 'confirmed_booking',
  recurrence_type ENUM('weekly','every_n_weeks','monthly_jalali','every_n_months_jalali','yearly_jalali','custom_days') NOT NULL,
  interval_value SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  anchor_jalali_day TINYINT UNSIGNED NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  max_occurrences SMALLINT UNSIGNED NULL,
  preferred_start_time TIME NOT NULL,
  conflict_policy ENUM('skip','shift_next_available','fail_series') NOT NULL DEFAULT 'skip',
  max_shift_days TINYINT UNSIGNED NOT NULL DEFAULT 7,
  status ENUM('active','paused','completed','cancelled') NOT NULL DEFAULT 'active',
  notes TEXT NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_rec_customer (customer_id, status),
  KEY idx_rec_doctor (doctor_id, status),
  CONSTRAINT chk_rec_interval CHECK (interval_value >= 1),
  CONSTRAINT fk_rec_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_visit_type FOREIGN KEY (visit_type_id) REFERENCES visit_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  appointment_code VARCHAR(30) NOT NULL,
  customer_id BIGINT UNSIGNED NOT NULL,
  pet_id BIGINT UNSIGNED NOT NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  visit_type_id BIGINT UNSIGNED NOT NULL,
  recurring_series_id BIGINT UNSIGNED NULL,
  is_reminder_only TINYINT(1) NOT NULL DEFAULT 0,
  appointment_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  duration_minutes SMALLINT UNSIGNED NOT NULL,
  buffer_minutes SMALLINT UNSIGNED NOT NULL,
  blocked_until TIME NOT NULL,
  status ENUM('pending','confirmed','in_progress','completed','cancelled','rejected','no_show','expired') NOT NULL DEFAULT 'pending',
  source ENUM('customer_panel','doctor_panel','admin_panel','recurring') NOT NULL,
  customer_notes TEXT NULL,
  internal_notes TEXT NULL,
  cancellation_reason VARCHAR(500) NULL,
  cancelled_by BIGINT UNSIGNED NULL,
  cancelled_by_role VARCHAR(30) NULL,
  expires_at DATETIME NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_appointments_code (appointment_code),
  KEY idx_apt_doctor_date_status (doctor_id, appointment_date, status, start_time, blocked_until),
  KEY idx_apt_customer_date_status (customer_id, appointment_date, status),
  KEY idx_apt_pet_date_status (pet_id, appointment_date, status),
  KEY idx_apt_pending_expiry (status, expires_at),
  KEY idx_apt_date_status (appointment_date, status),
  CONSTRAINT chk_apt_time CHECK (start_time < end_time),
  CONSTRAINT chk_apt_blocked CHECK (end_time <= blocked_until),
  CONSTRAINT chk_apt_duration CHECK (duration_minutes > 0),
  CONSTRAINT fk_apt_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_apt_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_apt_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_apt_visit_type FOREIGN KEY (visit_type_id) REFERENCES visit_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_apt_series FOREIGN KEY (recurring_series_id) REFERENCES recurring_appointment_series(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_apt_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_apt_canceller FOREIGN KEY (cancelled_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointment_status_history (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  appointment_id BIGINT UNSIGNED NOT NULL,
  from_status VARCHAR(30) NULL,
  to_status VARCHAR(30) NOT NULL,
  changed_by BIGINT UNSIGNED NULL,
  changed_by_role VARCHAR(30) NOT NULL DEFAULT 'system',
  reason VARCHAR(500) NULL,
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ash_apt (appointment_id, changed_at),
  CONSTRAINT fk_ash_apt FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_ash_actor FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE visits (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  appointment_id BIGINT UNSIGNED NULL,
  pet_id BIGINT UNSIGNED NOT NULL,
  customer_id BIGINT UNSIGNED NOT NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  visited_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  weight_kg DECIMAL(6,2) NULL,
  temperature_c DECIMAL(4,1) NULL,
  chief_complaint TEXT NOT NULL,
  examination_summary TEXT NULL,
  actions_taken TEXT NOT NULL,
  recommendations TEXT NULL,
  internal_doctor_note TEXT NULL,
  next_visit_date DATE NULL,
  recorded_by BIGINT UNSIGNED NOT NULL,
  amended_at DATETIME NULL,
  amendment_reason VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_visits_appointment (appointment_id),
  KEY idx_visits_pet_date (pet_id, visited_at),
  KEY idx_visits_doctor_date (doctor_id, visited_at),
  CONSTRAINT fk_visit_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE medical_records (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  blood_type VARCHAR(30) NULL,
  chronic_summary TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_med_rec_pet (pet_id),
  CONSTRAINT fk_mr_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE medical_record_entries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  medical_record_id BIGINT UNSIGNED NOT NULL,
  visit_id BIGINT UNSIGNED NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  entry_type ENUM('clinical_note','procedure','follow_up','prescription_summary','lab_note','amendment') NOT NULL DEFAULT 'clinical_note',
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  is_internal_note TINYINT(1) NOT NULL DEFAULT 0,
  recorded_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mre_record_created (medical_record_id, created_at),
  KEY idx_mre_visit (visit_id),
  CONSTRAINT fk_mre_record FOREIGN KEY (medical_record_id) REFERENCES medical_records(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_mre_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_mre_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_mre_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_diseases (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  visit_id BIGINT UNSIGNED NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  disease_name VARCHAR(180) NOT NULL,
  severity ENUM('mild','moderate','severe') NOT NULL DEFAULT 'moderate',
  status ENUM('active','chronic','resolved') NOT NULL DEFAULT 'active',
  diagnosed_date DATE NOT NULL,
  resolved_date DATE NULL,
  notes TEXT NULL,
  is_visible_to_customer TINYINT(1) NOT NULL DEFAULT 1,
  recorded_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_diseases_pet (pet_id, status),
  KEY idx_diseases_name (disease_name, diagnosed_date),
  CONSTRAINT fk_dis_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dis_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_dis_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dis_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_allergies (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  visit_id BIGINT UNSIGNED NULL,
  doctor_id BIGINT UNSIGNED NULL,
  allergen VARCHAR(150) NOT NULL,
  allergy_type ENUM('drug','food','environmental','other') NOT NULL DEFAULT 'other',
  severity ENUM('mild','moderate','severe','life_threatening') NOT NULL DEFAULT 'moderate',
  reaction VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  recorded_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_allergies_pet (pet_id, is_active),
  CONSTRAINT fk_alg_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_alg_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_alg_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_alg_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vaccination_records (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pet_id BIGINT UNSIGNED NOT NULL,
  visit_id BIGINT UNSIGNED NULL,
  doctor_id BIGINT UNSIGNED NOT NULL,
  vaccine_name VARCHAR(150) NOT NULL,
  batch_number VARCHAR(80) NULL,
  manufacturer VARCHAR(120) NULL,
  administered_date DATE NOT NULL,
  next_due_date DATE NULL,
  notes TEXT NULL,
  recorded_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_vacc_pet (pet_id, administered_date),
  KEY idx_vacc_next_due (next_due_date),
  CONSTRAINT fk_vac_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_vac_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_vac_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_vac_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_group VARCHAR(50) NOT NULL,
  setting_key VARCHAR(100) NOT NULL,
  setting_value LONGTEXT NULL,
  value_type ENUM('string','integer','boolean','json','color','file','encrypted') NOT NULL DEFAULT 'string',
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  is_encrypted TINYINT(1) NOT NULL DEFAULT 0,
  description_fa VARCHAR(255) NULL,
  updated_by BIGINT UNSIGNED NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_settings_key (setting_key),
  KEY idx_settings_group (setting_group),
  CONSTRAINT fk_set_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  channel ENUM('system','activity','auth','error','booking','backup') NOT NULL,
  level ENUM('info','warning','error','critical') NOT NULL DEFAULT 'info',
  module VARCHAR(60) NOT NULL,
  action VARCHAR(80) NOT NULL,
  status ENUM('success','failed','denied') NOT NULL DEFAULT 'success',
  actor_user_id BIGINT UNSIGNED NULL,
  actor_role VARCHAR(30) NOT NULL DEFAULT 'system',
  subject_type VARCHAR(80) NULL,
  subject_id BIGINT UNSIGNED NULL,
  message VARCHAR(500) NOT NULL,
  context JSON NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  correlation_id VARCHAR(36) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_act_channel_created (channel, created_at),
  KEY idx_act_actor_created (actor_user_id, created_at),
  KEY idx_act_module_action (module, action, created_at),
  KEY idx_act_subject (subject_type, subject_id),
  KEY idx_act_status (status, created_at),
  CONSTRAINT fk_act_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  actor_user_id BIGINT UNSIGNED NULL,
  actor_role VARCHAR(30) NOT NULL DEFAULT 'system',
  auditable_type VARCHAR(80) NOT NULL,
  auditable_id BIGINT UNSIGNED NOT NULL,
  event ENUM('created','updated','amended','archived','restored','permission_changed','setting_changed') NOT NULL,
  old_values JSON NULL,
  new_values JSON NULL,
  reason VARCHAR(500) NULL,
  ip_address VARCHAR(45) NULL,
  correlation_id VARCHAR(36) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_subject (auditable_type, auditable_id, created_at),
  KEY idx_audit_actor (actor_user_id, created_at),
  CONSTRAINT fk_aud_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE backup_records (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  file_name VARCHAR(255) NOT NULL,
  relative_path VARCHAR(500) NOT NULL,
  trigger_type ENUM('manual','scheduled','pre_restore') NOT NULL,
  includes_database TINYINT(1) NOT NULL DEFAULT 1,
  includes_files TINYINT(1) NOT NULL DEFAULT 1,
  includes_settings TINYINT(1) NOT NULL DEFAULT 1,
  is_encrypted TINYINT(1) NOT NULL DEFAULT 0,
  size_bytes BIGINT UNSIGNED NULL,
  checksum_sha256 CHAR(64) NULL,
  status ENUM('running','completed','failed','pruned') NOT NULL DEFAULT 'running',
  error_message TEXT NULL,
  triggered_by BIGINT UNSIGNED NULL,
  started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at DATETIME NULL,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_backup_status_created (status, created_at),
  CONSTRAINT fk_bak_trigger FOREIGN KEY (triggered_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE backup_deliveries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  backup_record_id BIGINT UNSIGNED NOT NULL,
  channel ENUM('telegram','bale') NOT NULL,
  destination_masked VARCHAR(80) NULL,
  status ENUM('pending','sent','failed','skipped_size_limit') NOT NULL DEFAULT 'pending',
  encrypted_size_bytes BIGINT UNSIGNED NULL,
  remote_message_id VARCHAR(80) NULL,
  error_message VARCHAR(500) NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_bdel_backup (backup_record_id, channel),
  KEY idx_bdel_status (status, created_at),
  CONSTRAINT fk_bdel_backup FOREIGN KEY (backup_record_id) REFERENCES backup_records(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  type VARCHAR(60) NOT NULL,
  title VARCHAR(150) NOT NULL,
  body VARCHAR(500) NOT NULL,
  action_url VARCHAR(255) NULL,
  severity ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  read_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notif_user_read (user_id, read_at, created_at),
  CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deferred FKs (referenced tables created later in file order)
ALTER TABLE pet_documents ADD CONSTRAINT fk_doc_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE doctors ADD CONSTRAINT fk_doc_avatar FOREIGN KEY (avatar_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE;
