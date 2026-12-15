# نیازمندی‌های عملکردی (Baseline)

نیازمندی‌های منبع حفظ شده‌اند. تصمیم‌های مالک درباره محدوده v1 و موارد خارج از scope در `APPROVED_SCOPE_DECISIONS.md` آمده است؛ آن موارد نباید به‌عنوان قابلیت v1 پیاده‌سازی شوند.

## FR-001 — Customer CRM
Create/edit/search/filter/profile/archive customers, unique internal ID, pets, visits, appointments, doctor assignment and change history.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-002 — Pets
Independent pet identity and owner; type/breed catalogs; species, breed, sex, DOB, weight, color, microchip, allergies, disease, visits, insurance, documents and image. Derive age.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-003 — Medical records
Visits, diagnoses, allergies, notes, actions, recommendations, follow-up, vaccination and documents linked to pet/doctor/author/time. Preserve history.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-004 — Admin dashboard
Real KPIs and formulas for customers, pets, doctors, appointments, completed visits, cancellations/no-show and trends; date filters; distinguish bookings from visits.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-005 — Monitoring and activity logs
System/activity/auth/audit/error/booking/backup events; filter by actor, role, action, module, target, date and status; redact secrets and unnecessary medical content.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-006 — Doctor management
Accounts, specialty, professional profile, active status, schedule, calendar, appointments, allowed records and performance.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-007 — Doctor assignment
Primary doctor, history, reassignment, historical/new doctor access and cross-doctor visit policy.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-008 — Settings
Typed, validated, permissioned settings for clinic/users/pets/booking/calendar/security/logging/backup/integrations/appearance/reports/files/notifications.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-009 — White label
Name, clinic, logo, favicon, titles, colors, login image, contact, footer and reports branding.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-010 — Clinic hours
Workdays, split shifts, intervals, holidays, closures, emergency dates and exceptions.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-011 — Doctor hours
Shifts, duration, breaks, day off, leave and exceptions constrained by clinic hours.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-012 — Availability
Backend slots computed from clinic/doctor schedules, holidays, leave, appointments, duration, break, limits and current time; snapshot effective settings.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-013 — Concurrency
Prevent double-booking with transactions/locking/constraints and whole occupied interval; competing requests have one winner.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-014 — Booking
Customer/doctor/admin create appointments with customer, pet, doctor, local date/time, type, status, notes, actor and timestamps.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-015 — Appointment states
Pending, Confirmed, In Progress, Completed, Cancelled, Rejected, No Show, Expired; role-aware transition machine and history.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-016 — Appointment actions
Doctor confirms/rejects/cancels/completes allowed appointment and records cancellation reason; release capacity correctly.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-017 — Recurring bookings
Weekly/monthly/yearly/custom intervals; end/count, holidays, conflicts, edit one/future, cancel one/series; reminders distinct from confirmed reservations.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-018 — Booking limits
Daily/weekly/active caps, lead time, future horizon, cancellation window, pending expiry; server-side and status inclusion specified.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-019 — Doctor calendar
Day/week/month, slots, bookings, holidays, shifts, status, details, create, filters; admin aggregate.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-020 — Jalali calendar
Persian date picker, RTL, Persian months, Saturday start, leap years; Gregorian storage; UTC instants with Asia/Tehran; date-only birthday.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-021 — Customer dashboard
Pet counts/status, next/upcoming appointments, recent visits, recurrence, assigned doctor and shortcuts.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-022 — My pets
Responsive pet cards with image, identity, age, visited state, last visit, next appointment and profile/booking.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-023 — Visited state and cap
Only completed real visit marks visited; default max 3 unvisited pets; booking does not count; cap frees after visit.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-024 — Add pet modal
Categorized form, image preview, dependent breed, Jalali DOB, validation both tiers, loading, duplicate-submit prevention, success refresh.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-025 — Identity and insurance
Pet ID, issue date, private docs, insurer/type/policy/start/end/status; expired/expiring report.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-026 — Reporting
Customer/pet/visit/doctor/booking/cancel/no-show/disease/type/insurance/activity/backup, filters, pagination, charts, CSV/Excel/PDF/print with access control.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.

## FR-027 — Backup
Manual/scheduled database/files/settings, daily/weekly/monthly, retention, integrity, history, restore, optional encrypted Telegram/Bale, cPanel Cron.

**معیار پذیرش:** رفتار server-side و دسترسی مرتبط آزموده شود؛ تاریخچه/داده نامعتبر/تداخل نباید silently قبول شود.
