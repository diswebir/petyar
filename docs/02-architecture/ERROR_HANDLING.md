# Error Handling

Localized safe validation/domain errors; stable internal codes (`SLOT_TAKEN`, `BOOKING_LIMIT`, `INVALID_TRANSITION`); correlation ID for unexpected failures; allowlisted context only. Never log passwords, tokens, cookies, recovery keys, full clinical notes or file bytes. External integration failures isolated and retry only idempotent work. Installer/migration failures stop safely and do not destructively retry. Audit events remain distinct, immutable and minimal.
