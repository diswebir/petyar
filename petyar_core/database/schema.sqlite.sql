-- Petyar MVP schema (SQLite - local/demo/small installs)
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(50) NOT NULL UNIQUE,
  label VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS permissions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(80) NOT NULL UNIQUE,
  label VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS role_permissions (
  role_id INTEGER NOT NULL,
  permission_id INTEGER NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  role_id INTEGER NOT NULL REFERENCES roles(id),
  full_name VARCHAR(120) NOT NULL,
  mobile VARCHAR(20) UNIQUE,
  username VARCHAR(60) UNIQUE,
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  assigned_doctor_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  last_login_at DATETIME,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_users_role ON users(role_id);
CREATE INDEX IF NOT EXISTS idx_users_assigned_doctor ON users(assigned_doctor_id);

CREATE TABLE IF NOT EXISTS doctor_profiles (
  user_id INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
  specialty VARCHAR(120),
  license_no VARCHAR(60),
  bio TEXT,
  buffer_minutes INTEGER NOT NULL DEFAULT 0,
  booking_enabled INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS login_attempts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  login VARCHAR(80) NOT NULL,
  ip_address VARCHAR(45),
  successful INTEGER NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_login_attempts ON login_attempts(login, created_at);

CREATE TABLE IF NOT EXISTS settings (
  "key" VARCHAR(80) PRIMARY KEY,
  "value" TEXT
);

CREATE TABLE IF NOT EXISTS pet_types (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(80) NOT NULL UNIQUE,
  is_active INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS pet_breeds (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_type_id INTEGER NOT NULL REFERENCES pet_types(id) ON DELETE CASCADE,
  name VARCHAR(120) NOT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  UNIQUE(pet_type_id, name)
);

CREATE TABLE IF NOT EXISTS pets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  owner_user_id INTEGER NOT NULL REFERENCES users(id),
  assigned_doctor_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  name VARCHAR(100) NOT NULL,
  pet_type_id INTEGER REFERENCES pet_types(id) ON DELETE SET NULL,
  breed_id INTEGER REFERENCES pet_breeds(id) ON DELETE SET NULL,
  breed_custom VARCHAR(120),
  gender VARCHAR(20),
  birth_date DATE,
  color VARCHAR(80),
  weight_kg DECIMAL(6,2),
  status VARCHAR(20) NOT NULL DEFAULT 'unvisited',
  insurance_company VARCHAR(120),
  insurance_policy_no VARCHAR(80),
  insurance_expiry_date DATE,
  notes_admin TEXT,
  photo_path VARCHAR(255),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_pets_owner ON pets(owner_user_id);
CREATE INDEX IF NOT EXISTS idx_pets_doctor ON pets(assigned_doctor_id);
CREATE INDEX IF NOT EXISTS idx_pets_status ON pets(status);
CREATE INDEX IF NOT EXISTS idx_pets_insurance_expiry ON pets(insurance_expiry_date);

CREATE TABLE IF NOT EXISTS service_types (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(120) NOT NULL UNIQUE,
  duration_minutes INTEGER NOT NULL DEFAULT 30,
  is_active INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS appointments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_user_id INTEGER NOT NULL REFERENCES users(id),
  pet_id INTEGER NOT NULL REFERENCES pets(id),
  doctor_user_id INTEGER NOT NULL REFERENCES users(id),
  service_type_id INTEGER REFERENCES service_types(id) ON DELETE SET NULL,
  service_title VARCHAR(150) NOT NULL,
  starts_at DATETIME NOT NULL,
  ends_at DATETIME NOT NULL,
  appointment_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  source VARCHAR(30) NOT NULL DEFAULT 'admin',
  notes TEXT,
  created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  recurrence_group_id VARCHAR(36),
  recurrence_index INTEGER,
  recurrence_rule VARCHAR(255),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_appt_recurrence_group ON appointments(recurrence_group_id);
CREATE INDEX IF NOT EXISTS idx_appt_doctor_time ON appointments(doctor_user_id, starts_at);
CREATE INDEX IF NOT EXISTS idx_appt_pet ON appointments(pet_id);
CREATE INDEX IF NOT EXISTS idx_appt_customer ON appointments(customer_user_id);
CREATE INDEX IF NOT EXISTS idx_appt_date_doctor ON appointments(appointment_date, doctor_user_id);

CREATE TABLE IF NOT EXISTS appointment_status_history (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  appointment_id INTEGER NOT NULL REFERENCES appointments(id) ON DELETE CASCADE,
  old_status VARCHAR(20),
  new_status VARCHAR(20) NOT NULL,
  changed_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  notes TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_hist_appt ON appointment_status_history(appointment_id);

CREATE TABLE IF NOT EXISTS medical_visits (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
  doctor_user_id INTEGER NOT NULL REFERENCES users(id),
  visited_at DATETIME NOT NULL,
  chief_complaint TEXT,
  diagnosis TEXT,
  treatment TEXT,
  notes TEXT,
  created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_visit_pet ON medical_visits(pet_id, visited_at);

CREATE TABLE IF NOT EXISTS medical_documents (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
  visit_id INTEGER REFERENCES medical_visits(id) ON DELETE SET NULL,
  title VARCHAR(150),
  file_path VARCHAR(255) NOT NULL,
  mime_type VARCHAR(80),
  file_size INTEGER,
  uploaded_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_doc_pet ON medical_documents(pet_id);

CREATE TABLE IF NOT EXISTS audit_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(60),
  entity_id INTEGER,
  description TEXT,
  ip_address VARCHAR(45),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_audit_created ON audit_logs(created_at);
CREATE INDEX IF NOT EXISTS idx_audit_user ON audit_logs(user_id);

CREATE TABLE IF NOT EXISTS backup_runs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  filename VARCHAR(150) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_size INTEGER,
  created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'completed',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctor_schedules (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  weekday INTEGER NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  is_active INTEGER NOT NULL DEFAULT 1,
  UNIQUE(user_id, weekday, start_time)
);
CREATE INDEX IF NOT EXISTS idx_schedule_user_weekday ON doctor_schedules(user_id, weekday);

CREATE TABLE IF NOT EXISTS schedule_exceptions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  doctor_user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
  exception_type VARCHAR(20) NOT NULL,
  exception_date DATE NOT NULL,
  start_time TIME,
  end_time TIME,
  title VARCHAR(150),
  notes TEXT,
  created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_exception_date_doctor ON schedule_exceptions(exception_date, doctor_user_id);

CREATE TABLE IF NOT EXISTS notification_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  channel VARCHAR(20) NOT NULL,
  event_type VARCHAR(40) NOT NULL,
  chat_id VARCHAR(64) NOT NULL,
  appointment_id INTEGER REFERENCES appointments(id) ON DELETE SET NULL,
  message_text TEXT,
  status VARCHAR(20) NOT NULL DEFAULT 'failed',
  error_message VARCHAR(500),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_notif_created ON notification_logs(created_at);
CREATE INDEX IF NOT EXISTS idx_notif_status ON notification_logs(status);
