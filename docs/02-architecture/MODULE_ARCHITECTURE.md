# Module Boundaries

| Module | Owns | Dependencies |
|---|---|---|
| Identity/Access | users, roles, permissions | none |
| Clinic/Settings | clinic, schedules config, settings | identity |
| Customers | customer, doctor assignments | identity |
| Pets | pets, types/breeds, documents | customers, files |
| Doctors | profiles/caseload | identity |
| Scheduling | hours, leaves, exceptions | doctors, clinic |
| Booking | appointment, recurrence, events | scheduling, customers, pets, doctors |
| Clinical | visits, medical entries, vaccination | pets, doctors, booking |
| Files | metadata/private storage | identity, pets, clinical |
| Audit | activity/audit/system events | identity |
| Reporting | scoped aggregates/export | domain read contracts |
| Backup | schedules/runs/archive/integrations | settings/files/DB |

Controllers do not own business rules. One authoritative booking service. Completed-visit event drives visited status. Settings use registered typed keys. Audit accepts allowlisted metadata only; report queries enforce same scope as interactive view.
