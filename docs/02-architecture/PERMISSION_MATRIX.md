# Permission Matrix — Owner-aligned baseline

Default deny. `all` means single-clinic scope; `assigned` means doctor responsible for relevant visit/appointment; `own` means customer-owned. The policy is enforced server-side for every view/write/export/download.

| Resource/action | Admin | Active doctor | Customer |
|---|---|---|---|
| Customers view/create/edit/archive | all, invite/manage | clinic-wide read if permitted; no account administration | own profile; self-registration request awaits approval |
| Pets view/create/edit/archive | all | clinic-wide read; edit only clinical encounter fields for responsible visit | own; create after approval/account; edit base details only |
| Medical history read | all | all clinic histories | own released summary only |
| Medical encounter write | all with attribution/exception audit | only responsible treating doctor | none |
| Medical correction | manage permission, append-only | append linked correction under policy; never overwrite original | request correction only if later enabled |
| Doctors/assignments | all/manage | clinic-wide read; own profile | view assigned/approved profile only |
| Schedules/holidays | configure | own view/request | view availability only |
| Appointments | all | own schedule/appointments; clinic-wide clinical-history read is a separate permission | own create/view/cancel according to 24h policy |
| Confirm/reject/complete | all | responsible doctor only | no |
| Reports/export | all, subject to audit | own/permitted clinic reports | own data only if approved; default no bulk export |
| Activity/audit | all redacted, elevated access | relevant events only if enabled | own relevant events only if enabled |
| Settings/branding | explicit permission | none | none |
| Backup/restore | senior admin/elevated permission; restore reconfirm | none | none |
| Files | authorized all | clinic read; authorized visit docs | own permitted documents only |

Permission keys should include view/create/edit/delete/archive/approve/cancel/export/configure plus `complete_visit`, `correct_medical_record`, `approve_registration`, `manage_assignments`, `restore_backup`. IP restriction applies to admin routes; exact allowlist is deployed privately. SMS login remains dependent on provider selection.
