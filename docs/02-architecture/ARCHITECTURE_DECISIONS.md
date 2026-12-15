# Architecture Decision Records

- ADR-001 Modular monolith — PROPOSED; cPanel simplicity, module boundaries retained; revisit if approved multi-tenant scale changes.
- ADR-002 Server-rendered + prebuilt assets — PROPOSED; no Node runtime on host; build tool remains release-side.
- ADR-003 InnoDB relational DB — PROPOSED pending exact host/version and transaction test.
- ADR-004 Jalali UI/Gregorian persistence — PROPOSED; date-only vs instant rules explicit.
- ADR-005 No-SSH install — REQUIRED; prebuilt ZIP and guarded web installer.

Pending: SMS provider; actual staging PHP/MySQL versions/extensions/limits and document-root/private-storage proof; booking locking strategy test on target DB; legal retention review. Tenancy, recurring calendar policy, backup policy and v1 reporting scope are owner-decided.
