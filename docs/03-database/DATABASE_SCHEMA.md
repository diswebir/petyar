# Database Schema (logical draft)

All proposed tables InnoDB; exact SQL types depend on stack/version. UTC for instants; SQL DATE for birthdays and clinic-local calendar dates. Mutable rows use created/updated timestamps, actors where sensitive.

| Table | Purpose / key fields |
|---|---|
| users | login ID, password hash, status, last login |
| roles, permissions | stable keys/names |
| role_permissions, user_roles | unique role-permission/user-role pairs |
| customers | user relation TBD, customer_no, profile/contact, archive state |
| doctors | user, specialty, professional fields, active |
| doctor_assignments | customer, doctor, effective start/end, actor/reason |
| pet_types, pet_breeds | configurable catalogs; breed linked to type |
| pets | customer, type/breed, name, sex, DOB, weight, identifiers, archive |
| pet_documents | pet, document type, private file ID, issue date/metadata |
| insurance_records | pet, insurer, policy, start/end, status |
| diseases, pet_allergies | catalog and pet-specific allergy facts/author |
| clinic | clinic name, timezone, locale/contact; singleton only if decision |
| clinic_schedules | weekday, interval, effective range |
| clinic_holidays | local date/range, closure/reason |
| doctor_schedules | doctor, weekday/interval, duration, break, effective range |
| doctor_leaves | doctor, interval, status/reason |
| schedule_exceptions | scope/date, open intervals or closure, actor |
| appointment_series | recurrence rule, date/timezone, end/count, state |
| appointments | customer/pet/doctor, UTC start/end, local date, timezone, state, duration/break snapshots, series, creator |
| appointment_events | appointment, from/to state, actor/reason/time; append-only |
| visits | pet, doctor, appointment, start/completion/status/author |
| medical_entries | visit/pet, category/body, author/time, correction link |
| vaccinations | pet/visit, vaccine, administered/due dates, author |
| files | opaque storage key, disk, mime, size, checksum, visibility, owner/creator |
| settings | unique typed key/value/group/encryption flag/updater |
| activity_logs | actor/event/module/target/minimal metadata/time |
| audit_logs | actor/action/target/allowlisted before-after/time |
| system_logs | level/code/correlation/safe context/time |
| backup_schedules | frequency/local time/scope/retention/enabled |
| backup_runs | schedule/status/key/bytes/checksum/encryption/start/end/error code |
| notifications | recipient/channel/template/status/reference/sent time |
| installer_state | installed time/version/one-time lock metadata |

## Integrity
FK ownership chain; verify appointment customer owns pet. `starts_at < ends_at`; assignment and schedule interval checks. Add indexes described in INDEX_STRATEGY. Avoid cascading deletes through clinical/audit history. Appointment interval overlap requires transaction/locking plus query; ordinary unique key alone cannot express arbitrary overlap on all target DB engines. Tenant ID must be added throughout if decision requires multiple clinics.
