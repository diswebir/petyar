# User Flows

Admin: login → clinic/timezone → doctors → clinic/doctor hours/holidays → permissions → verify slots.
Customer: login → add pet (cap/ownership check) → select pet/service/doctor/date → server slots → confirm → appointment list.
Doctor: login → queue/calendar → authorized detail → In Progress → clinical encounter → complete → visit status and audit.
Cancel: detail → reason → state/policy validation → transactional release → audit/optional notification.
Backup: elevated permission → config/key custody → run/integrity → isolated restore → evidence; production restore requires explicit confirmation and pre-restore backup.
