# Database Integrity Rules

1. Pet ownership checked on every appointment and access query.
2. Appointment start before end; local-date/timezone consistent with instant.
3. Active overlap prevented transactionally; verify selected DB locking strategy under parallel load.
4. State changes appended to appointment_events.
5. Visit completion linked to appointment where applicable and attributed.
6. Medical author/time required; corrections linked, not destructive.
7. Assignment end >= start; primary assignment overlap policy specified.
8. Settings key unique and schema validated.
9. Private file storage key never exposed as unauthenticated URL.
10. Archive rather than cascading deletion of clinical/audit history.
11. Backup metadata excludes credentials/recovery key/PHI.
12. Transactions cover booking, pet cap, visit completion, status/event writes.
