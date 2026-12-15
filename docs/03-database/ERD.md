# Logical ERD (proposed)

```mermaid
erDiagram
 USERS }o--o{ ROLES : has
 ROLES }o--o{ PERMISSIONS : grants
 USERS ||--o| CUSTOMERS : profile
 USERS ||--o| DOCTORS : profile
 CUSTOMERS ||--o{ PETS : owns
 CUSTOMERS ||--o{ DOCTOR_ASSIGNMENTS : assigned
 DOCTORS ||--o{ DOCTOR_ASSIGNMENTS : receives
 PETS ||--o{ APPOINTMENTS : booked_for
 DOCTORS ||--o{ APPOINTMENTS : attends
 APPOINTMENTS ||--o{ APPOINTMENT_EVENTS : transitions
 APPOINTMENTS ||--o| VISITS : completes_as
 PETS ||--o{ VISITS : has
 VISITS ||--o{ MEDICAL_ENTRIES : records
 PETS ||--o{ PET_DOCUMENTS : has
 DOCTORS ||--o{ DOCTOR_SCHEDULES : works
 CLINIC ||--o{ CLINIC_SCHEDULES : operates
```

Tenant/clinic cardinality unresolved; if multi-clinic, add scoped foreign keys/uniqueness consistently before migrations. This logical ERD omits optional details.
