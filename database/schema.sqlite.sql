-- Petyar MVP schema (SQLite variant for local/dev/tests; production uses schema.mysql.sql)

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  full_name TEXT NOT NULL,
  mobile TEXT NULL,
  username TEXT NULL,
  email TEXT NULL,
  password TEXT NOT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  must_change_password INTEGER NOT NULL DEFAULT 0,
  last_login_at TEXT NULL,
  last_login_ip TEXT NULL,
  remember_token TEXT NULL,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (mobile, active_flag),
  UNIQUE (username, active_flag),
  CONSTRAINT chk_users_identifier CHECK (mobile IS NOT NULL OR username IS NOT NULL)
);

CREATE TABLE roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL,
  name_fa TEXT NOT NULL,
  description TEXT NULL,
  is_system INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (slug)
);

CREATE TABLE permissions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL,
  module TEXT NOT NULL,
  action TEXT NOT NULL,
  name_fa TEXT NOT NULL,
  description TEXT NULL,
  UNIQUE (slug)
);

CREATE TABLE role_permission (
  role_id INTEGER NOT NULL,
  permission_id INTEGER NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE user_role (
  user_id INTEGER NOT NULL,
  role_id INTEGER NOT NULL,
  assigned_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, role_id),
  CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE sessions (
  id TEXT NOT NULL,
  user_id INTEGER NULL,
  ip_address TEXT NULL,
  user_agent TEXT NULL,
  payload TEXT NOT NULL,
  last_activity INTEGER NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE login_attempts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NULL,
  identifier TEXT NOT NULL,
  ip_address TEXT NOT NULL,
  was_successful INTEGER NOT NULL DEFAULT 0,
  failure_reason TEXT NULL,
  attempted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_la_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE customers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  customer_code TEXT NOT NULL,
  first_name TEXT NOT NULL,
  last_name TEXT NOT NULL,
  national_code TEXT NULL,
  phone_secondary TEXT NULL,
  address TEXT NULL,
  emergency_contact_name TEXT NULL,
  emergency_contact_phone TEXT NULL,
  source TEXT NULL,
  created_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (user_id),
  UNIQUE (customer_code),
  CONSTRAINT fk_cust_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cust_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE customer_notes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL,
  author_user_id INTEGER NOT NULL,
  body TEXT NOT NULL,
  visible_to_doctor INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  CONSTRAINT fk_cn_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cn_author FOREIGN KEY (author_user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE doctors (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  doctor_code TEXT NOT NULL,
  first_name TEXT NOT NULL,
  last_name TEXT NOT NULL,
  specialty TEXT NOT NULL,
  license_number TEXT NULL,
  bio TEXT NULL,
  avatar_file_id INTEGER NULL,
  default_visit_duration_minutes INTEGER NOT NULL DEFAULT 30,
  default_buffer_minutes INTEGER NOT NULL DEFAULT 10,
  is_accepting_bookings INTEGER NOT NULL DEFAULT 1,
  calendar_color TEXT NOT NULL DEFAULT '#0F766E',
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (user_id),
  UNIQUE (doctor_code),
  CONSTRAINT chk_doc_duration CHECK (default_visit_duration_minutes BETWEEN 5 AND 480),
  CONSTRAINT chk_doc_buffer CHECK (default_buffer_minutes BETWEEN 0 AND 180),
  CONSTRAINT fk_doc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE doctor_customer_assignments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL,
  doctor_id INTEGER NOT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  active_marker INTEGER GENERATED ALWAYS AS (CASE WHEN is_active = 1 THEN 1 ELSE NULL END) STORED,
  reason TEXT NULL,
  assigned_by INTEGER NOT NULL,
  assigned_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  unassigned_by INTEGER NULL,
  unassigned_at TEXT NULL,
  UNIQUE (customer_id, active_marker),
  CONSTRAINT fk_dca_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_assigner FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dca_unassigner FOREIGN KEY (unassigned_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE pet_types (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name_fa TEXT NOT NULL,
  name_en TEXT NULL,
  icon TEXT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (name_fa, active_flag)
);

CREATE TABLE pet_breeds (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_type_id INTEGER NOT NULL,
  name_fa TEXT NOT NULL,
  name_en TEXT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (pet_type_id, name_fa, active_flag),
  CONSTRAINT fk_breed_type FOREIGN KEY (pet_type_id) REFERENCES pet_types(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE uploaded_files (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  uuid TEXT NOT NULL,
  disk TEXT NOT NULL DEFAULT 'private',
  relative_path TEXT NOT NULL,
  original_name TEXT NOT NULL,
  mime_type TEXT NOT NULL,
  extension TEXT NOT NULL,
  size_bytes INTEGER NOT NULL,
  checksum_sha256 TEXT NOT NULL,
  category TEXT NOT NULL,
  owner_type TEXT NULL,
  owner_id INTEGER NULL,
  uploaded_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (uuid),
  CONSTRAINT chk_file_size CHECK (size_bytes > 0),
  CONSTRAINT fk_file_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE pets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL,
  pet_code TEXT NOT NULL,
  name TEXT NOT NULL,
  avatar_file_id INTEGER NULL,
  pet_type_id INTEGER NOT NULL,
  species TEXT NULL,
  pet_breed_id INTEGER NULL,
  gender TEXT NOT NULL DEFAULT 'unknown',
  is_neutered INTEGER NULL,
  birth_date TEXT NULL,
  weight_kg REAL NULL,
  color TEXT NULL,
  microchip_number TEXT NULL,
  initial_allergies_summary TEXT NULL,
  notes TEXT NULL,
  visit_status TEXT NOT NULL DEFAULT 'unvisited',
  first_visited_at TEXT NULL,
  created_by INTEGER NULL,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (pet_code),
  UNIQUE (microchip_number, active_flag),
  CONSTRAINT chk_pet_weight CHECK (weight_kg IS NULL OR weight_kg > 0),
  CONSTRAINT fk_pet_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_type FOREIGN KEY (pet_type_id) REFERENCES pet_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_breed FOREIGN KEY (pet_breed_id) REFERENCES pet_breeds(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pet_avatar FOREIGN KEY (avatar_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_pet_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE pet_documents (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  visit_id INTEGER NULL,
  file_id INTEGER NOT NULL,
  document_type TEXT NOT NULL DEFAULT 'other',
  title TEXT NOT NULL,
  description TEXT NULL,
  is_visible_to_customer INTEGER NOT NULL DEFAULT 1,
  uploaded_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  CONSTRAINT fk_doc_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_doc_file FOREIGN KEY (file_id) REFERENCES uploaded_files(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_doc_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE pet_passports (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  passport_number TEXT NOT NULL,
  issued_date TEXT NULL,
  issuing_authority TEXT NULL,
  document_file_id INTEGER NULL,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (pet_id, active_flag),
  UNIQUE (passport_number, active_flag),
  CONSTRAINT fk_pass_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pass_file FOREIGN KEY (document_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE insurance_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  policy_number TEXT NOT NULL,
  provider_name TEXT NOT NULL,
  coverage_type TEXT NOT NULL,
  start_date TEXT NOT NULL,
  end_date TEXT NOT NULL,
  document_file_id INTEGER NULL,
  notes TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  CONSTRAINT chk_ins_dates CHECK (start_date <= end_date),
  CONSTRAINT fk_ins_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_ins_file FOREIGN KEY (document_file_id) REFERENCES uploaded_files(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE clinic_schedules (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  day_of_week INTEGER NOT NULL,
  shift_label TEXT NULL,
  start_time TEXT NOT NULL,
  end_time TEXT NOT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_clinic_day CHECK (day_of_week BETWEEN 0 AND 6),
  CONSTRAINT chk_clinic_time CHECK (start_time < end_time)
);

CREATE TABLE holidays_and_exceptions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  exception_date TEXT NOT NULL,
  exception_type TEXT NOT NULL,
  title TEXT NOT NULL,
  start_time TEXT NULL,
  end_time TEXT NULL,
  notes TEXT NULL,
  created_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hol_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE doctor_schedules (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  doctor_id INTEGER NOT NULL,
  day_of_week INTEGER NOT NULL,
  shift_label TEXT NULL,
  start_time TEXT NOT NULL,
  end_time TEXT NOT NULL,
  break_start_time TEXT NULL,
  break_end_time TEXT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  approval_status TEXT NOT NULL DEFAULT 'approved',
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_dsched_day CHECK (day_of_week BETWEEN 0 AND 6),
  CONSTRAINT chk_dsched_time CHECK (start_time < end_time),
  CONSTRAINT fk_dsched_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE doctor_leaves_and_exceptions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  doctor_id INTEGER NOT NULL,
  exception_type TEXT NOT NULL,
  start_date TEXT NOT NULL,
  end_date TEXT NOT NULL,
  start_time TEXT NULL,
  end_time TEXT NULL,
  reason TEXT NULL,
  approval_status TEXT NOT NULL DEFAULT 'approved',
  approved_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_dleave_dates CHECK (start_date <= end_date),
  CONSTRAINT fk_dleave_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dleave_approver FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE doctor_booking_locks (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  doctor_id INTEGER NOT NULL,
  lock_date TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (doctor_id, lock_date),
  CONSTRAINT fk_lock_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE visit_types (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name_fa TEXT NOT NULL,
  duration_override_minutes INTEGER NULL,
  buffer_override_minutes INTEGER NULL,
  is_clinical INTEGER NOT NULL DEFAULT 1,
  allow_customer_booking INTEGER NOT NULL DEFAULT 1,
  is_active INTEGER NOT NULL DEFAULT 1,
  color TEXT NOT NULL DEFAULT '#0284C7',
  sort_order INTEGER NOT NULL DEFAULT 0,
  active_flag INTEGER GENERATED ALWAYS AS (CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END) STORED,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  UNIQUE (name_fa, active_flag)
);

CREATE TABLE recurring_appointment_series (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL,
  pet_id INTEGER NOT NULL,
  doctor_id INTEGER NOT NULL,
  visit_type_id INTEGER NOT NULL,
  series_mode TEXT NOT NULL DEFAULT 'confirmed_booking',
  recurrence_type TEXT NOT NULL,
  interval_value INTEGER NOT NULL DEFAULT 1,
  anchor_jalali_day INTEGER NULL,
  start_date TEXT NOT NULL,
  end_date TEXT NULL,
  max_occurrences INTEGER NULL,
  preferred_start_time TEXT NOT NULL,
  conflict_policy TEXT NOT NULL DEFAULT 'skip',
  max_shift_days INTEGER NOT NULL DEFAULT 7,
  status TEXT NOT NULL DEFAULT 'active',
  notes TEXT NULL,
  created_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT NULL,
  CONSTRAINT chk_rec_interval CHECK (interval_value >= 1),
  CONSTRAINT fk_rec_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_visit_type FOREIGN KEY (visit_type_id) REFERENCES visit_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rec_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE appointments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  appointment_code TEXT NOT NULL,
  customer_id INTEGER NOT NULL,
  pet_id INTEGER NOT NULL,
  doctor_id INTEGER NOT NULL,
  visit_type_id INTEGER NOT NULL,
  recurring_series_id INTEGER NULL,
  is_reminder_only INTEGER NOT NULL DEFAULT 0,
  appointment_date TEXT NOT NULL,
  start_time TEXT NOT NULL,
  end_time TEXT NOT NULL,
  duration_minutes INTEGER NOT NULL,
  buffer_minutes INTEGER NOT NULL,
  blocked_until TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'pending',
  source TEXT NOT NULL,
  customer_notes TEXT NULL,
  internal_notes TEXT NULL,
  cancellation_reason TEXT NULL,
  cancelled_by INTEGER NULL,
  cancelled_by_role TEXT NULL,
  expires_at TEXT NULL,
  created_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (appointment_code),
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
);

CREATE TABLE appointment_status_history (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  appointment_id INTEGER NOT NULL,
  from_status TEXT NULL,
  to_status TEXT NOT NULL,
  changed_by INTEGER NULL,
  changed_by_role TEXT NOT NULL DEFAULT 'system',
  reason TEXT NULL,
  changed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ash_apt FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_ash_actor FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE visits (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  appointment_id INTEGER NULL,
  pet_id INTEGER NOT NULL,
  customer_id INTEGER NOT NULL,
  doctor_id INTEGER NOT NULL,
  visited_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  weight_kg REAL NULL,
  temperature_c REAL NULL,
  chief_complaint TEXT NOT NULL,
  examination_summary TEXT NULL,
  actions_taken TEXT NOT NULL,
  recommendations TEXT NULL,
  internal_doctor_note TEXT NULL,
  next_visit_date TEXT NULL,
  recorded_by INTEGER NOT NULL,
  amended_at TEXT NULL,
  amendment_reason TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (appointment_id),
  CONSTRAINT fk_visit_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_visit_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE medical_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  blood_type TEXT NULL,
  chronic_summary TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (pet_id),
  CONSTRAINT fk_mr_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE medical_record_entries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  medical_record_id INTEGER NOT NULL,
  visit_id INTEGER NULL,
  doctor_id INTEGER NOT NULL,
  entry_type TEXT NOT NULL DEFAULT 'clinical_note',
  title TEXT NOT NULL,
  content TEXT NOT NULL,
  is_internal_note INTEGER NOT NULL DEFAULT 0,
  recorded_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mre_record FOREIGN KEY (medical_record_id) REFERENCES medical_records(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_mre_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_mre_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_mre_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE pet_diseases (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  visit_id INTEGER NULL,
  doctor_id INTEGER NOT NULL,
  disease_name TEXT NOT NULL,
  severity TEXT NOT NULL DEFAULT 'moderate',
  status TEXT NOT NULL DEFAULT 'active',
  diagnosed_date TEXT NOT NULL,
  resolved_date TEXT NULL,
  notes TEXT NULL,
  is_visible_to_customer INTEGER NOT NULL DEFAULT 1,
  recorded_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dis_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dis_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_dis_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_dis_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE pet_allergies (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  visit_id INTEGER NULL,
  doctor_id INTEGER NULL,
  allergen TEXT NOT NULL,
  allergy_type TEXT NOT NULL DEFAULT 'other',
  severity TEXT NOT NULL DEFAULT 'moderate',
  reaction TEXT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  recorded_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_alg_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_alg_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_alg_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_alg_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE vaccination_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  visit_id INTEGER NULL,
  doctor_id INTEGER NOT NULL,
  vaccine_name TEXT NOT NULL,
  batch_number TEXT NULL,
  manufacturer TEXT NULL,
  administered_date TEXT NOT NULL,
  next_due_date TEXT NULL,
  notes TEXT NULL,
  recorded_by INTEGER NOT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vac_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_vac_visit FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_vac_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_vac_recorder FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE settings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  setting_group TEXT NOT NULL,
  setting_key TEXT NOT NULL,
  setting_value TEXT NULL,
  value_type TEXT NOT NULL DEFAULT 'string',
  is_public INTEGER NOT NULL DEFAULT 0,
  is_encrypted INTEGER NOT NULL DEFAULT 0,
  description_fa TEXT NULL,
  updated_by INTEGER NULL,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (setting_key),
  CONSTRAINT fk_set_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE activity_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  channel TEXT NOT NULL,
  level TEXT NOT NULL DEFAULT 'info',
  module TEXT NOT NULL,
  action TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'success',
  actor_user_id INTEGER NULL,
  actor_role TEXT NOT NULL DEFAULT 'system',
  subject_type TEXT NULL,
  subject_id INTEGER NULL,
  message TEXT NOT NULL,
  context TEXT NULL,
  ip_address TEXT NULL,
  user_agent TEXT NULL,
  correlation_id TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_act_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE audit_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  actor_user_id INTEGER NULL,
  actor_role TEXT NOT NULL DEFAULT 'system',
  auditable_type TEXT NOT NULL,
  auditable_id INTEGER NOT NULL,
  event TEXT NOT NULL,
  old_values TEXT NULL,
  new_values TEXT NULL,
  reason TEXT NULL,
  ip_address TEXT NULL,
  correlation_id TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_aud_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE backup_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  file_name TEXT NOT NULL,
  relative_path TEXT NOT NULL,
  trigger_type TEXT NOT NULL,
  includes_database INTEGER NOT NULL DEFAULT 1,
  includes_files INTEGER NOT NULL DEFAULT 1,
  includes_settings INTEGER NOT NULL DEFAULT 1,
  is_encrypted INTEGER NOT NULL DEFAULT 0,
  size_bytes INTEGER NULL,
  checksum_sha256 TEXT NULL,
  status TEXT NOT NULL DEFAULT 'running',
  error_message TEXT NULL,
  triggered_by INTEGER NULL,
  started_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at TEXT NULL,
  deleted_at TEXT NULL,
  CONSTRAINT fk_bak_trigger FOREIGN KEY (triggered_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE backup_deliveries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  backup_record_id INTEGER NOT NULL,
  channel TEXT NOT NULL,
  destination_masked TEXT NULL,
  status TEXT NOT NULL DEFAULT 'pending',
  encrypted_size_bytes INTEGER NULL,
  remote_message_id TEXT NULL,
  error_message TEXT NULL,
  attempted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bdel_backup FOREIGN KEY (backup_record_id) REFERENCES backup_records(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE notifications (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  type TEXT NOT NULL,
  title TEXT NOT NULL,
  body TEXT NOT NULL,
  action_url TEXT NULL,
  severity TEXT NOT NULL DEFAULT 'info',
  read_at TEXT NULL,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
);
