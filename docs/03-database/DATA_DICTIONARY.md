# Data Dictionary

- **Instant:** UTC persisted, rendered in configured clinic timezone.
- **Local date:** Gregorian `DATE` for calendar day; Jalali only input/display conversion.
- **Status:** controlled and transition-validated value.
- **Actor:** user identifier plus event time for auditability.
- **Private file:** opaque storage key, MIME, size and checksum, not a public URL.
- **Medical entry:** authored immutable event; correction references original.
- **Appointment snapshots:** effective duration and break minutes recorded at creation.
- **Insurance period:** start/end inclusivity policy must be consistent and decided before implementation.
- **Setting:** schema-registered typed value; secrets encrypted at rest and masked on retrieval.

Exact SQL types/nullability/defaults remain pending actual framework/DB compatibility and detailed migrations.
